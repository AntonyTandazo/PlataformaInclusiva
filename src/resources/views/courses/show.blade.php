<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $course->title }} - Conecta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
@include('preferences')
</head>
<body class="bg-light text-dark">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="/">Conecta</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link text-white" href="{{ route('courses.index') }}">Catálogo</a>
            <a class="nav-link text-white" href="{{ route('leaderboard.index') }}">Ranking</a>
            <a class="nav-link text-white" href="{{ route('achievements.index') }}">Logros</a>
        </div>
    </div>
</nav>

<header class="bg-primary text-white py-5">
    <div class="container">
        <p class="mb-2">
            <a href="{{ route('courses.index') }}" class="link-light text-decoration-none">&larr; Volver al catálogo</a>
        </p>
        <h1 class="display-6 mb-2">{{ $course->title }}</h1>
        <p class="lead">{{ $course->description }}</p>

        <p class="mb-0">
            @if ($course->language_type === 'braille')
                <span class="badge text-bg-light text-primary">Braille</span>
            @elseif ($course->language_type === 'sign_language')
                <span class="badge text-bg-light text-primary">Lengua de señas</span>
            @elseif ($course->language_type === 'inclusive_communication')
                <span class="badge text-bg-light text-primary">Comunicación inclusiva</span>
            @endif

            @if ($course->level === 'beginner')
                <span class="badge text-bg-light text-primary">Principiante</span>
            @elseif ($course->level === 'intermediate')
                <span class="badge text-bg-light text-primary">Intermedio</span>
            @elseif ($course->level === 'advanced')
                <span class="badge text-bg-light text-primary">Avanzado</span>
            @endif
        </p>
    </div>
</header>

<main class="container my-5">
    <h2 class="h3 mb-4">Contenido del curso</h2>

    @if ($course->units->isEmpty())
        <div class="alert alert-info" role="status">
            Este curso todavía no tiene unidades publicadas.
        </div>
    @else
        <div class="accordion" id="course-units">
            @foreach ($course->units as $unit)
                <section class="accordion-item" aria-labelledby="unit-{{ $unit->id }}-heading">
                    <h3 class="accordion-header" id="unit-{{ $unit->id }}-heading">
                        <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#unit-{{ $unit->id }}"
                                aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                aria-controls="unit-{{ $unit->id }}">
                            Unidad {{ $unit->position }}: {{ $unit->title }}
                        </button>
                    </h3>

                    <div id="unit-{{ $unit->id }}"
                         class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                         aria-labelledby="unit-{{ $unit->id }}-heading"
                         data-bs-parent="#course-units">
                        <div class="accordion-body">
                            @if ($unit->lessons->isEmpty())
                                <p class="text-body-secondary mb-0">Esta unidad todavía no tiene lecciones.</p>
                            @else
                                <ol class="list-group list-group-numbered">
                                    @foreach ($unit->lessons as $lesson)
                                        <li class="list-group-item">
                                            <h4 class="h6 mb-1"><a href="{{ route('study',$lesson) }}">{{ $lesson->title }}</a></h4>
                                            <p class="mb-2 text-body-secondary">{{ $lesson->summary }}</p>
                                            <p class="mb-0 small text-body-secondary">
                                                <span class="me-3">{{ $lesson->est_minutes }} min</span>
                                                <span>+{{ $lesson->xp_reward }} XP</span>
                                            </p>
                                        </li>
                                    @endforeach
                                </ol>
                            @endif
                        </div>
                    </div>
                </section>
            @endforeach
        </div>
    @endif
</main>

<footer class="text-center py-4 text-body-secondary">
    <p class="mb-0">&copy; 2026 Conecta — Comunicación inclusiva</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
