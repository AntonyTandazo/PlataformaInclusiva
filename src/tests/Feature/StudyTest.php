<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Exercise;
use App\Models\MediaAsset;
use App\Models\User;
use Database\Seeders\CourseSeeder;
use Database\Seeders\SignPracticeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudyTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_can_publish_video_and_hide_it_with_course(): void
    {
        Storage::fake('local');
        $this->seed(CourseSeeder::class);
        $this->actingAs(User::factory()->create(['role' => 'editor']));
        $course = Course::where('slug', 'sign-language')->firstOrFail();
        $lesson = $course->units->first()->lessons->first();
        $this->get('/admin/courses')->assertOk();
        $this->get(route('practice', $lesson))->assertOk();
        $this->post('/media', ['file' => UploadedFile::fake()->create('test.mp4', 10, 'video/mp4'), 'disk' => 'local', 'alt_text' => 'Ejemplo'])->assertRedirect();
        $id = MediaAsset::max('id');
        $this->post(route('practice', $lesson), ['video' => $id, 'credit' => 'Autor', 'license' => 'Permiso', 'validated' => 'on', 'body' => 'Descripción', 'options' => ['A', 'B', 'C', 'D'], 'correct' => 0, 'prompt' => '¿Qué letra?'])->assertSessionHasNoErrors();
        $this->seed(SignPracticeSeeder::class);
        $this->get(route('study', $lesson))->assertSee('¿Qué letra?');
        $url = route('video', $lesson->lessonContents->first());
        $this->get($url)->assertOk();
        $course->update(['is_published' => false]);
        $this->get($url)->assertNotFound();
    }

    public function test_guest_can_read_outline_and_returns_to_the_selected_lesson_after_login(): void
    {
        $this->seed(CourseSeeder::class);
        $course = Course::where('slug', 'braille')->firstOrFail();
        $lesson = $course->units->first()->lessons->first();
        $url = route('study', $lesson);
        $this->get(route('courses.show', $course->slug))->assertOk()->assertSee($lesson->title);
        $this->get($url)->assertRedirect(route('login'));
        $this->get(route('login'))->assertSee('Volverás a la lección');
        $user = User::factory()->create();
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])->assertRedirect($url);
        $this->get($url)->assertOk()
            ->assertSee('Te damos la bienvenida al curso de Braille')
            ->assertSee('/materiales/Conecta-Braille-A4.pdf', false)
            ->assertSee('Comprobar respuestas');
        $this->assertFileExists(public_path('materiales/Conecta-Braille-A4.pdf'));
    }

    public function test_student_cannot_manage_or_open_drafts(): void
    {
        $this->actingAs(User::factory()->create());
        $course = Course::factory()->create(['is_published' => false]);
        $this->get('/admin/courses')->assertForbidden();
        $this->post('/media')->assertForbidden();
        $this->delete('/admin/courses/'.$course->id)->assertForbidden();
        $this->get('/courses/'.$course->slug)->assertNotFound();
    }

    public function test_student_can_retry_and_only_earn_once(): void
    {
        $this->seed(CourseSeeder::class);
        $user = User::factory()->create();
        $this->actingAs($user);
        $lesson = Course::where('slug', 'braille')->firstOrFail()->units()->orderBy('position')->first()->lessons()->orderBy('position')->first();
        $url = route('study', $lesson);
        $this->get('/')->assertOk();
        $this->get($url)->assertOk()->assertSee('Practica');
        $this->post($url, ['answers' => [0]])->assertSessionHas('result', 'retry');
        $this->assertDatabaseCount('lesson_progress', 0);
        $this->post($url, ['answers' => [1]])->assertSessionHas('result', 'completed');
        $this->post($url, ['answers' => [1]])->assertSessionHas('result', 'review');
        $this->assertDatabaseCount('lesson_progress', 1);
        $this->assertDatabaseCount('exercise_attempts', 3);
        $this->assertDatabaseCount('xp_events', 1);
        $this->assertDatabaseHas('user_stats', ['user_id' => $user->id, 'total_xp' => $lesson->xp_reward]);
    }

    public function test_sign_lessons_allow_retry_completion_and_review_without_duplicate_xp(): void
    {
        $this->seed(CourseSeeder::class);
        $user = User::factory()->create();
        $this->actingAs($user);
        $lessons = Course::where('slug', 'sign-language')->firstOrFail()->units()
            ->orderBy('position')->get()->flatMap(fn ($unit) => $unit->lessons()->orderBy('position')->get());

        $this->assertCount(3, $lessons);
        $lessons[0]->exercises()->firstOrFail()->update(['payload' => json_encode(['choices' => ['A', 'B', 'C', 'D']])]);
        $this->seed(SignPracticeSeeder::class);
        foreach ([1, 2, 0] as $i => $answer) {
            $url = route('study', $lessons[$i]);
            $this->get($url)->assertOk()->assertSee('Comprobar respuestas')->assertSee('Ver pista');
            $this->post($url, ['answers' => [($answer + 1) % 4]])->assertSessionHas('result', 'retry');
            $this->post($url, ['answers' => [$answer]])->assertSessionHas('result', 'completed');
            $this->get($url)->assertSee(($i + 1).' de 3 lecciones completadas');
            $this->post($url, ['answers' => [$answer]])->assertSessionHas('result', 'review');
        }
        $this->assertDatabaseCount('xp_events', 3);
        $this->assertDatabaseHas('user_stats', ['user_id' => $user->id, 'total_xp' => 28]);
    }

    public function test_seeding_preserves_an_edit_published_after_the_legacy_read(): void
    {
        $this->seed(CourseSeeder::class);
        $lesson = Course::where('slug', 'sign-language')->firstOrFail()->units()
            ->where('position', 1)->firstOrFail()->lessons()->where('position', 1)->firstOrFail();
        $original = $lesson->exercises()->firstOrFail();
        $original->update(['payload' => json_encode(['choices' => ['A', 'B', 'C', 'D']])]);
        $published = ['options' => ['E', 'F', 'A', 'B'], 'correct' => 3];
        $saved = false;
        Exercise::retrieved(function (Exercise $snapshot) use ($original, $published, &$saved) {
            if (! $saved && $snapshot->is($original)) {
                $saved = true;
                $original->update(['prompt' => 'Pregunta del editor', 'payload' => json_encode($published)]);
            }
        });

        $this->seed(SignPracticeSeeder::class);

        $this->assertTrue($saved);
        $this->assertSame('Pregunta del editor', $original->refresh()->prompt);
        $this->assertEquals($published, json_decode($original->payload, true));
        $this->assertSame(1, $lesson->exercises()->count());
    }
}
