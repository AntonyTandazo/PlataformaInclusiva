<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    /**
     * Display a listing of the published courses (public catalog).
     */
    public function index()
    {
        $courses = Course::where('is_published', true)
            ->select('id', 'slug', 'title', 'description', 'language_type', 'level')
            ->withCount('units')
            ->orderBy('title')
            ->get();

        return view('courses.index', [
            'courses' => $courses,
        ]);
    }

    /**
     * Display the specified course with its units and lessons.
     */
    public function show(Course $course)
    {
        abort_unless($course->is_published, 404);
        $course->load([
            'units' => fn ($query) => $query->orderBy('position'),
            'units.lessons' => fn ($query) => $query->orderBy('position'),
        ]);

        return view('courses.show', [
            'course' => $course,
        ]);
    }

    /**
     * Show the admin dashboard for courses.
     */
    public function adminIndex()
    {
        $courses = Course::all()->load('units.lessons');

        return view('admin.courses.index', ['courses' => $courses]);
    }

    /**
     * Show the form for creating a new course.
     */
    public function adminCreate()
    {
        return view('admin.courses.create');
    }

    /**
     * Store a newly created course in storage.
     */
    public function adminStore(StoreCourseRequest $request)
    {
        $validated = $request->validated();
        $validated['slug'] = $this->uniqueSlug($validated['title']);
        $validated['description'] = $validated['description'] ?? '';
        $validated['is_published'] = $request->boolean('is_published');

        $course = Course::create($validated);

        // Create default units and lessons based on course type
        $this->createDefaultCourseStructure($course);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Curso creado exitosamente.');
    }

    /**
     * Show the form for editing the specified course.
     */
    public function adminEdit(Course $course)
    {
        return view('admin.courses.edit', ['course' => $course]);
    }

    /**
     * Update the specified course in storage.
     */
    public function adminUpdate(UpdateCourseRequest $request, Course $course)
    {
        $validated = $request->validated();
        $validated['description'] = $validated['description'] ?? '';
        $validated['is_published'] = $request->boolean('is_published');

        $course->update($validated);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Curso actualizado exitosamente.');
    }

    /**
     * Remove the specified course from storage.
     */
    public function adminDestroy(Course $course)
    {
        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Curso eliminado exitosamente.');
    }

    /**
     * Show the form for creating a new lesson.
     */
    public function adminLessonCreate(Course $course)
    {
        return view('admin.lessons.create', ['course' => $course]);
    }

    /**
     * Store a newly created lesson.
     */
    public function adminLessonStore(Request $request, Course $course)
    {
        $validated = $request->validate([
            'unit_id' => ['required', Rule::exists('units', 'id')->where('course_id', $course->id)],
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'est_minutes' => 'required|integer|min:1',
            'xp_reward' => 'required|integer|min:1',
        ]);

        $nextPosition = (int) Lesson::where('unit_id', $validated['unit_id'])->max('position') + 1;

        Lesson::create([
            'unit_id' => $validated['unit_id'],
            'position' => $nextPosition,
            'title' => $validated['title'],
            'summary' => $validated['summary'] ?? null,
            'est_minutes' => $validated['est_minutes'],
            'xp_reward' => $validated['xp_reward'],
        ]);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Lección creada exitosamente.');
    }

    /**
     * Build a unique slug from the course title.
     */
    protected function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'curso';
        $slug = $base;
        $suffix = 2;

        while (Course::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    /**
     * Create the default course structure based on course type.
     */
    protected function createDefaultCourseStructure(Course $course)
    {
        // Basic structure - can be customized per course type
        $positions = [];

        if ($course->language_type === 'braille') {
            // Braille course: 2 units, 3 lessons each
            $unit1 = Unit::create(['course_id' => $course->id, 'position' => 1, 'title' => 'Fundamentos del Braille']);
            $unit2 = Unit::create(['course_id' => $course->id, 'position' => 2, 'title' => 'Alfabeto y Números']);

            Lesson::create(['unit_id' => $unit1->id, 'position' => 1, 'title' => 'Celda y numeración de puntos', 'summary' => 'Aprende la disposición de los 6 puntos en una celda Braille', 'est_minutes' => 5, 'xp_reward' => 10]);
            Lesson::create(['unit_id' => $unit1->id, 'position' => 2, 'title' => 'Alfabeto Braille: letras A-J', 'summary' => 'Las primeras 10 letras usando combinaciones de puntos', 'est_minutes' => 7, 'xp_reward' => 15]);
            Lesson::create(['unit_id' => $unit1->id, 'position' => 3, 'title' => 'Números en Braille', 'summary' => 'Los números del 1 al 9 y el signo numeral', 'est_minutes' => 4, 'xp_reward' => 10]);

            Lesson::create(['unit_id' => $unit2->id, 'position' => 1, 'title' => 'Palabras y frases en Braille', 'summary' => 'Cómo formar palabras básicas', 'est_minutes' => 6, 'xp_reward' => 12]);
            Lesson::create(['unit_id' => $unit2->id, 'position' => 2, 'title' => 'Lectura de textos sencillos', 'summary' => 'Ejercicios de lectura con contenido Braille', 'est_minutes' => 7, 'xp_reward' => 12]);
            Lesson::create(['unit_id' => $unit2->id, 'position' => 3, 'title' => 'Ejercicio final de Braille', 'summary' => 'Compilación de todos los conceptos aprendidos', 'est_minutes' => 8, 'xp_reward' => 15]);
        } elseif ($course->language_type === 'sign_language') {
            // Sign language course: 2 units
            $unit1 = Unit::create(['course_id' => $course->id, 'position' => 1, 'title' => 'Alfabeto Dactilológico']);
            $unit2 = Unit::create(['course_id' => $course->id, 'position' => 2, 'title' => 'Vocabulario Básico']);

            Lesson::create(['unit_id' => $unit1->id, 'position' => 1, 'title' => 'A - F', 'summary' => 'Señas dactilólicas para las letras A través de F', 'est_minutes' => 3, 'xp_reward' => 8]);
            Lesson::create(['unit_id' => $unit1->id, 'position' => 2, 'title' => 'G - Ñ', 'summary' => 'Señas dactilólicas para las letras G a Ñ', 'est_minutes' => 3, 'xp_reward' => 8]);
            Lesson::create(['unit_id' => $unit1->id, 'position' => 3, 'title' => 'A - Ñ completo', 'summary' => 'Todas las letras del alfabeto', 'est_minutes' => 5, 'xp_reward' => 12]);

            Lesson::create(['unit_id' => $unit2->id, 'position' => 1, 'title' => 'Saludos', 'summary' => 'Cómo saludar en lengua de señas', 'est_minutes' => 4, 'xp_reward' => 12]);
            Lesson::create(['unit_id' => $unit2->id, 'position' => 2, 'title' => 'Despedidas', 'summary' => 'Señas de despedida educadas', 'est_minutes' => 3, 'xp_reward' => 8]);
            Lesson::create(['unit_id' => $unit2->id, 'position' => 3, 'title' => 'Frases de cortesía', 'summary' => 'Por favor, gracias, excusame', 'est_minutes' => 4, 'xp_reward' => 10]);
        } elseif ($course->language_type === 'inclusive_communication') {
            // Inclusive communication course: 2 units
            $unit1 = Unit::create(['course_id' => $course->id, 'position' => 1, 'title' => 'Terminología Respetuosa']);
            $unit2 = Unit::create(['course_id' => $course->id, 'position' => 2, 'title' => 'Errores Comunes']);

            Lesson::create(['unit_id' => $unit1->id, 'position' => 1, 'title' => 'Cómo dirigirse a una persona con discapacidad visual', 'summary' => 'Directrices básicas para una comunicación respetuosa', 'est_minutes' => 5, 'xp_reward' => 10]);
            Lesson::create(['unit_id' => $unit1->id, 'position' => 2, 'title' => 'Cómo dirigirse a una persona con discapacidad auditiva', 'summary' => 'Directrices básicas para una comunicación respetuosa', 'est_minutes' => 5, 'xp_reward' => 10]);
            Lesson::create(['unit_id' => $unit1->id, 'position' => 3, 'title' => 'Lectura Fácil', 'summary' => 'Principios para crear contenido accesible', 'est_minutes' => 4, 'xp_reward' => 8]);

            Lesson::create(['unit_id' => $unit2->id, 'position' => 1, 'title' => 'Errores comunes al hablar con personas ciegas', 'summary' => 'Qué evitar en la comunicación', 'est_minutes' => 3, 'xp_reward' => 5]);
            Lesson::create(['unit_id' => $unit2->id, 'position' => 2, 'title' => 'Errores comunes al hablar con personas sordas', 'summary' => 'Qué evitar en la comunicación', 'est_minutes' => 3, 'xp_reward' => 5]);
        }
    }
}
