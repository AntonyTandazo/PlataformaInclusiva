<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $course->title }} - Conecta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl3j1Q4v9v4q6M3A0K2z1v7k6J8l9m5n3p2q1r0s9t8u7v6w5x4y3z2A1B0C9D" crossorigin="anonymous">
</head>
<body class="bg-light text-dark">

<header class="bg-primary text-white py-4 shadow-sm">
    <div class="container">
        <h2 class="h2 mb-0">{{ $course->title }}</h2>
        <p>{{ $course->description }}</p>
        
        @if ($course->language_type)
            <p class="text-sm mt-2">
                <span class="font-medium">Tipo:</span> 
                @if ($course->language_type === 'braille')
                    Braille
                @elseif ($course->language_type === 'sign_language')
                    Lengua de Señas
                @elseif ($course->language_type === 'inclusive_communication')
                    Comunicación Inclusiva
                @endif
                @if ($course->variant)
                    - {{ ucfirst($course->variant) }}
                @endif
            </p>
        @endif
        
        @if ($course->level)
            <p class="text-sm mt-2">
                <span class="font-medium">Nivel:</span> 
                @if ($course->level === 'beginner')
                    Principiante
                @elseif ($course->level === 'intermediate')
                    Intermedio
                @elseif ($course->level === 'advanced')
                    Avanzado
                @endif
            </p>
        @endif
    </div>
</header>

<main class="container my-5">

</main>

<footer class="text-center py-4 text-muted">
    <p>&copy; 2026 Conecta - Comunicación Inclusiva</p>
</footer>

</body>
</html>