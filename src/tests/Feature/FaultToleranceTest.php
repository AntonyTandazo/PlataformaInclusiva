<?php

namespace Tests\Feature;

use App\Models\MediaAsset;
use App\Models\User;
use App\Modules\Gamification\Actions\AwardXpAction;
use App\Modules\Gamification\Events\LessonCompleted;
use App\Modules\Gamification\Listeners\AwardXpListener;
use App\Modules\Gamification\Listeners\EvaluateBadgesListener;
use App\Modules\Gamification\Listeners\FeedPetListener;
use App\Modules\Gamification\Listeners\UpdateStreakListener;
use App\Modules\Gamification\Models\UserStat;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Events\CallQueuedListener;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

/**
 * Fault-tolerance tests:
 *  1. Retry with back-off and failure handling in the queued listeners.
 *  2. Idempotent and atomic XP awarding.
 *  3. Storage fail-over (remote disk down -> local disk) for media uploads.
 */
class FaultToleranceTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{0: class-string}> */
    public static function listeners(): array
    {
        return [
            'xp' => [AwardXpListener::class],
            'streak' => [UpdateStreakListener::class],
            'badges' => [EvaluateBadgesListener::class],
            'pet' => [FeedPetListener::class],
        ];
    }

    /** @dataProvider listeners */
    #[DataProvider('listeners')]
    public function test_listeners_declare_a_retry_policy(string $class): void
    {
        $listener = app($class);

        $this->assertSame(4, $listener->tries);
        $this->assertSame([10, 60, 300], $listener->backoff());
        $this->assertTrue($listener->deleteWhenMissingModels);
    }

    public function test_queued_jobs_carry_the_retry_policy(): void
    {
        Queue::fake();
        $user = User::factory()->create(['role' => 'editor']);

        event(new LessonCompleted($user, 1, 10));

        // Laravel copies the listener's policy onto every queued job.
        Queue::assertPushed(CallQueuedListener::class, 4);
        Queue::assertPushed(CallQueuedListener::class, fn (CallQueuedListener $job): bool => $job->tries === 4
            && $job->backoff === [10, 60, 300]
            && $job->deleteWhenMissingModels === true);
    }

    public function test_failed_handler_logs_the_error_with_context(): void
    {
        Log::spy();
        $user = User::factory()->create(['role' => 'editor']);

        app(AwardXpListener::class)->failed(
            new LessonCompleted($user, 7, 10),
            new RuntimeException('database unavailable')
        );

        Log::shouldHaveReceived('error')
            ->once()
            ->withArgs(fn (string $message, array $context): bool => $context['user_id'] === $user->id
                && $context['lesson_id'] === 7
                && $context['message'] === 'database unavailable');
    }

    public function test_award_xp_is_idempotent_for_the_same_source(): void
    {
        $user = User::factory()->create(['role' => 'editor']);
        $action = new AwardXpAction;

        $action->execute($user, 50, 'lesson', 1);
        $stats = $action->execute($user, 50, 'lesson', 1); // simulated queue retry

        $this->assertSame(50, $stats->total_xp);
        $this->assertDatabaseCount('xp_events', 1);
    }

    public function test_award_xp_still_rewards_different_sources(): void
    {
        $user = User::factory()->create(['role' => 'editor']);
        $action = new AwardXpAction;

        $action->execute($user, 50, 'lesson', 1);
        $stats = $action->execute($user, 50, 'lesson', 2);

        $this->assertSame(100, $stats->total_xp);
        $this->assertDatabaseCount('xp_events', 2);
    }

    public function test_award_xp_rolls_back_the_event_when_the_stats_update_fails(): void
    {
        $user = User::factory()->create(['role' => 'editor']);
        UserStat::create(['user_id' => $user->id, 'total_xp' => 0, 'level' => 1,
            'current_streak' => 0, 'best_streak' => 0, 'coins' => 0]);

        // Simulate a failure after the XP event was written.
        UserStat::saving(function () {
            throw new RuntimeException('connection lost');
        });

        try {
            (new AwardXpAction)->execute($user, 50, 'lesson', 1);
            $this->fail('The exception should have been propagated.');
        } catch (RuntimeException $e) {
            $this->assertSame('connection lost', $e->getMessage());
        } finally {
            UserStat::flushEventListeners();
        }

        // Nothing was half-saved: the transaction was rolled back.
        $this->assertDatabaseMissing('xp_events', ['user_id' => $user->id]);
        $this->assertSame(0, UserStat::where('user_id', $user->id)->value('total_xp'));
    }

    public function test_media_upload_falls_back_to_local_disk_when_remote_disk_fails(): void
    {
        Storage::fake('local');
        Storage::set('s3', $this->failingDisk());
        $user = User::factory()->create(['role' => 'editor']);

        $response = $this->actingAs($user)->post(route('media.store'), [
            'file' => UploadedFile::fake()->create('foto.png', 10, 'image/png'),
            'alt_text' => 'Ilustración de una celda Braille',
            'disk' => 's3',
        ]);

        $response->assertRedirect(route('courses.index'));
        $asset = MediaAsset::firstOrFail();
        $this->assertSame('local', $asset->disk);
        Storage::disk('local')->assertExists($asset->path);
    }

    public function test_media_upload_reports_an_error_when_every_disk_fails(): void
    {
        Storage::set('local', $this->failingDisk());
        Storage::set('s3', $this->failingDisk());
        $user = User::factory()->create(['role' => 'editor']);

        $response = $this->actingAs($user)->from(route('media.upload'))->post(route('media.store'), [
            'file' => UploadedFile::fake()->create('foto.png', 10, 'image/png'),
            'alt_text' => 'Ilustración de una celda Braille',
            'disk' => 's3',
        ]);

        $response->assertRedirect(route('media.upload'));
        $response->assertSessionHasErrors('file');
        $this->assertDatabaseCount('media_assets', 0);
    }

    public function test_media_upload_uses_the_requested_disk_when_it_works(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['role' => 'editor']);

        $this->actingAs($user)->post(route('media.store'), [
            'file' => UploadedFile::fake()->create('foto.png', 10, 'image/png'),
            'alt_text' => 'Texto alternativo',
            'disk' => 'local',
        ])->assertRedirect(route('courses.index'));

        $this->assertSame('local', MediaAsset::firstOrFail()->disk);
    }

    private function failingDisk(): Filesystem
    {
        $disk = Mockery::mock(Filesystem::class);
        $disk->shouldReceive('putFileAs')->andThrow(new RuntimeException('storage unavailable'));

        return $disk;
    }
}
