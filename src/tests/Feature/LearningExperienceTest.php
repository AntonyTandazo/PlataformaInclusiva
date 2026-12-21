<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use App\Modules\Gamification\Models\UserStat;
use App\Modules\Gamification\Models\XpEvent;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\CourseSeeder;
use Database\Seeders\PetSpeciesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class LearningExperienceTest extends TestCase
{
    use RefreshDatabase;

    public function test_completion_review_and_end_of_course(): void
    {
        $this->seed([CourseSeeder::class, BadgeSeeder::class, PetSpeciesSeeder::class]);
        $this->actingAs(User::factory()->create());
        $lessons = Course::where('slug', 'inclusive-communication')->firstOrFail()->units()->orderBy('position')->get()->flatMap->lessons->values();
        foreach ([1, 1, 2] as $i => $answer) {
            $lesson = $lessons[$i];
            $url = route('study', $lesson);
            $this->post($url, ['answers' => [$answer]])->assertSessionHas('result', 'completed');
            $page = $this->get($url)->assertOk()->assertSee('+'.$lesson->xp_reward.' XP')->assertSee(($i + 1).' de 3 lecciones completadas');
            if ($i < 2) {
                $page->assertSee('Siguiente lección')->assertSee(route('study', $lessons[$i + 1]), false);
            } else {
                $page->assertSee('¡Completaste el curso!')->assertDontSee('Siguiente lección');
            }
        }
        $this->post($url, ['answers' => [2]])->assertSessionHas('result', 'review');
        $this->get($url)->assertOk()->assertSee('Repaso correcto')->assertDontSee('¡Completaste el curso!');
        $this->get('/logros')->assertOk()->assertSee('Desbloqueada')->assertSee('Paso a paso');
        $this->assertDatabaseCount('user_badges', 2);
        $this->seed(BadgeSeeder::class);
        $this->assertDatabaseCount('user_badges', 2);
        $this->get('/mascota')->assertOk()->assertSee('Etapa actual');
        $this->assertDatabaseCount('xp_events', 3);
    }

    public function test_waiting_for_queue_does_not_show_unconfirmed_xp(): void
    {
        $this->seed(CourseSeeder::class);
        Queue::fake();
        $user = User::factory()->create();
        $this->actingAs($user);
        $lesson = Lesson::orderBy('id')->firstOrFail();
        $url = route('study', $lesson);
        $this->post($url, ['answers' => [1]])->assertSessionHas('result', 'completed');
        $page = $this->get($url)->assertOk();
        $this->assertSame(1, preg_match('~<p role="status" id="award">([^<]+)</p>~', $page->getContent(), $matches));
        $this->assertStringContainsString('pendientes de confirmación', $matches[1]);
        $this->assertStringNotContainsString('XP acreditados', $matches[1]);
        $this->getJson(route('study.xp', $lesson))->assertJson(['award' => null]);
        XpEvent::create(['user_id' => $user->id, 'source_type' => 'lesson', 'source_id' => $lesson->id, 'amount' => 12]);
        $this->getJson(route('study.xp', $lesson))->assertJson(['award' => 12]);
        $this->actingAs(User::factory()->create())->getJson(route('study.xp', $lesson))->assertJson(['award' => null]);
    }

    public function test_editor_can_change_video_without_altering_exercises(): void
    {
        $this->seed(CourseSeeder::class);
        foreach (Lesson::all() as $item) {
            $this->assertNotNull($item->supportVideo(), $item->title);
        }
        $lesson = Lesson::orderBy('id')->firstOrFail();
        $url = route('practice.video', $lesson);
        $this->actingAs(User::factory()->create())->put($url, ['mode' => 'off'])->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'editor']));
        $this->put($url, ['mode' => 'custom', 'link' => 'https://another.example/watch?v=ls1e0zQYWe4'])->assertSessionHasErrors('link');
        $this->put($url, ['mode' => 'custom', 'link' => 'https://www.youtube.com/watch?v=2-GN5Z2c4Hg&t=1', 'credit' => 'Canal', 'title' => 'Números', 'summary' => 'Texto de prueba'])->assertSessionHasNoErrors();
        $this->get(route('study', $lesson))->assertOk()->assertSee('youtube-nocookie.com/embed/2-GN5Z2c4Hg', false)->assertSee('Texto de prueba');
        $this->put($url, ['mode' => 'off'])->assertSessionHasNoErrors();
        $this->get(route('study', $lesson))->assertDontSee('youtube-nocookie')->assertSee('Comprobar respuestas');
        $this->put($url, ['mode' => 'default'])->assertSessionHasNoErrors();
        $this->assertSame('ls1e0zQYWe4', $lesson->fresh()->supportVideo()['id']);
    }

    public function test_ranking_uses_current_week_and_immediate_opt_out(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        UserStat::create(['user_id' => $user->id, 'show_in_ranking' => true, 'display_name' => 'Búho Azul']);
        XpEvent::create(['user_id' => $user->id, 'amount' => 17, 'source_type' => 'lesson', 'source_id' => 10]);
        $this->get('/ranking')->assertOk()->assertSee('Búho Azul')->assertSee('17')->assertSee('Tú');
        $this->post(route('leaderboard.preferences'), ['show_in_ranking' => 0, 'display_name' => 'Búho Azul'])->assertSessionHasNoErrors();
        $this->post('/logout');
        $this->get('/ranking')->assertDontSee('Búho Azul');
    }
}
