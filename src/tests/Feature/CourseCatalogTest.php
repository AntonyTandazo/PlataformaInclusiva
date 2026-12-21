<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseCatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(PreventRequestForgery::class);
    }

    public function test_test_suite_uses_isolated_mysql_database(): void
    {
        $connection = config('database.default');

        $this->assertSame('mysql', $connection);
        $this->assertSame('conecta_test', config('database.connections.'.$connection.'.database'));
    }

    public function test_catalog_lists_only_published_courses(): void
    {
        $published = Course::factory()->create(['title' => 'Curso publicado']);
        Course::factory()->unpublished()->create(['title' => 'Curso oculto']);

        $response = $this->get(route('courses.index'));

        $response->assertOk();
        $response->assertSee($published->title);
        $response->assertDontSee('Curso oculto');
    }

    public function test_course_detail_shows_units_and_lessons(): void
    {
        $course = Course::factory()->create(['slug' => 'braille']);
        $unit = Unit::create([
            'course_id' => $course->id,
            'position' => 1,
            'title' => 'Fundamentos del Braille',
        ]);
        Lesson::create([
            'unit_id' => $unit->id,
            'position' => 1,
            'title' => 'Celda y numeración',
            'summary' => 'Aprende la celda Braille',
            'est_minutes' => 5,
            'xp_reward' => 10,
        ]);

        $response = $this->get(route('courses.show', $course->slug));

        $response->assertOk();
        $response->assertSee('Fundamentos del Braille');
        $response->assertSee('Celda y numeración');
    }

    public function test_unknown_course_slug_returns_not_found(): void
    {
        $this->get(route('courses.show', 'no-existe'))->assertNotFound();
    }

    public function test_media_upload_page_renders_for_authenticated_user(): void
    {
        $user = User::factory()->create(['role' => 'editor']);

        $this->actingAs($user)
            ->get(route('media.upload'))
            ->assertOk()
            ->assertSee('Subir Medio');
    }

    public function test_admin_can_create_lesson_without_summary_and_position_is_incremented(): void
    {
        $user = User::factory()->create(['role' => 'editor']);
        $course = Course::factory()->create();
        $unit = Unit::create([
            'course_id' => $course->id,
            'position' => 1,
            'title' => 'Unidad 1',
        ]);
        Lesson::create([
            'unit_id' => $unit->id,
            'position' => 1,
            'title' => 'Lección existente',
            'est_minutes' => 5,
            'xp_reward' => 10,
        ]);

        $this->actingAs($user)
            ->post(route('admin.lessons.store', $course), [
                'unit_id' => $unit->id,
                'title' => 'Lección nueva',
                'est_minutes' => 6,
                'xp_reward' => 12,
            ])
            ->assertRedirect(route('admin.courses.index'));

        $lesson = Lesson::where('title', 'Lección nueva')->first();

        $this->assertNotNull($lesson);
        $this->assertNull($lesson->summary);
        $this->assertSame(2, $lesson->position);
    }

    public function test_admin_can_create_a_course_with_a_generated_slug(): void
    {
        $user = User::factory()->create(['role' => 'editor']);

        $this->actingAs($user)
            ->post(route('admin.courses.store'), [
                'title' => 'Curso de prueba',
                'description' => 'Descripción del curso',
                'language_type' => 'braille',
                'level' => 'beginner',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.courses.index'));

        $course = Course::where('slug', 'curso-de-prueba')->first();

        $this->assertNotNull($course);
        $this->assertSame('Curso de prueba', $course->title);
        $this->assertTrue($course->is_published);
        $this->assertSame(2, $course->units()->count());
    }

    public function test_admin_can_update_a_course_and_unpublish_it(): void
    {
        $user = User::factory()->create(['role' => 'editor']);
        $course = Course::factory()->create(['title' => 'Título anterior']);

        $this->actingAs($user)
            ->put(route('admin.courses.update', $course), [
                'title' => 'Título actualizado',
                'description' => 'Nueva descripción',
                'language_type' => 'sign_language',
                'level' => 'intermediate',
                'is_published' => '0',
            ])
            ->assertRedirect(route('admin.courses.index'));

        $course->refresh();

        $this->assertSame('Título actualizado', $course->title);
        $this->assertSame('sign_language', $course->language_type);
        $this->assertFalse($course->is_published);
    }
}
