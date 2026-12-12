<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catálogo de cursos - Conecta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-light text-dark">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ route('courses.index') }}">Conecta</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link text-white" href="{{ route('leaderboard.index') }}">Ranking</a>
            <a class="nav-link text-white" href="{{ route('achievements.index') }}">Logros</a>
        </div>
    </div>
</nav>

<header class="bg-primary text-white py-5">
    <div class="container">
        <h1 class="display-6 mb-2">Catálogo de cursos</h1>
        <p class="lead mb-0">Explora nuestros cursos de comunicación inclusiva.</p>
    </div>
</header>

<main class="container my-5">
    <h2 class="visually-hidden">Cursos disponibles</h2>

    @if ($courses->isEmpty())
        <div class="alert alert-info" role="status">
            Todavía no hay cursos publicados.
        </div>
    @else
        <div class="row g-4">
            @foreach ($courses as $course)
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <h3 class="h5 card-title">{{ $course->title }}</h3>

                            <p class="mb-2">
                                @if ($course->language_type === 'braille')
                                    <span class="badge text-bg-primary">Braille</span>
                                @elseif ($course->language_type === 'sign_language')
                                    <span class="badge text-bg-primary">Lengua de señas</span>
                                @elseif ($course->language_type === 'inclusive_communication')
                                    <span class="badge text-bg-primary">Comunicación inclusiva</span>
                                @endif

                                @if ($course->level === 'beginner')
                                    <span class="badge text-bg-secondary">Principiante</span>
                                @elseif ($course->level === 'intermediate')
                                    <span class="badge text-bg-secondary">Intermedio</span>
                                @elseif ($course->level === 'advanced')
                                    <span class="badge text-bg-secondary">Avanzado</span>
                                @endif
                            </p>

                            <p class="card-text text-body-secondary">
                                {{ \Illuminate\Support\Str::limit($course->description, 140) }}
                            </p>

                            <p class="small text-body-secondary mb-3">
                                {{ $course->units_count }} {{ $course->units_count === 1 ? 'unidad' : 'unidades' }}
                            </p>

                            <a href="{{ route('courses.show', $course->slug) }}" class="btn btn-outline-primary mt-auto">
                                Ver curso<span class="visually-hidden">: {{ $course->title }}</span>
                            </a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif
</main>

<footer class="text-center py-4 text-body-secondary">
    <p class="mb-0">&copy; 2026 Conecta — Comunicación inclusiva</p>
</footer>

</body>
</html>
