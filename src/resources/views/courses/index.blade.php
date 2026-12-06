<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catálogo de Cursos - Conecta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl3j1Q4v9v4q6M3A0K2z1v7k6J8l9m5n3p2q1r0s9t8u7v6w5x4y3z2A1B0C9D" crossorigin="anonymous">
    <title>Catálogo de Cursos - Conecta</title>
</head>
<body class="bg-light text-dark">

<header class="bg-primary text-white py-4 shadow-sm">
    <div class="container">
        <h1 class="h3 mb-0">Catálogo de Cursos</h1>
        <p>Explora nuestros cursos de comunicación inclusiva</p>
    </div>
</header>

<main class="container my-5">
    <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3">

        @foreach ($courses as $course)

        <article class="group border rounded-lg p-6 hover:shadow-lg transition-shadow">

            <h2 class="text-xl font-semibold mb-2">{{ $course->title }}</h2>

            <p class="text-gray-600 mb-4 line-clamp-3">{{ substr($course->description, 0, 150) }}...</p>

            <a href="{{ $course->slug ? route('courses.show', $course->slug) : '#' }}"
               class="text-blue-600 font-medium underline group-hover:underline">
                Ver curso
            </a>

        </article>

        @endforeach

    </div>
</main>

<footer class="text-center py-4 text-muted">
    <p>&copy; 2026 Conecta - Comunicación Inclusiva</p>
</footer>

</body>
</html>