<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Logros e Insignias - Conecta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl3j1Q4v9v4q6M3A0K2z1v7k6J8l9m5n3p2q1r0s9t8u7v6w5x4y3z2A1B0C9D" crossorigin="anonymous">
@include('preferences')
</head>
<body class="bg-light text-dark">
    <header class="bg-success text-white py-4 shadow-sm">
        <div class="container">
            <h1 class="h3 mb-0">Tus Insignias y Logros</h1>
            <p class="lead mb-0">Revisa las medallas que has ganado completando lecciones y alcanzando metas.</p>
        </div>
    </header>

    <main class="container my-5" aria-labelledby="achievements-heading">
        <h2 id="achievements-heading" class="h4 mb-4">Catálogo de Insignias</h2>

        <div class="row row-cols-1 row-cols-md-3 g-4">
            @foreach($badges as $badge)
                @php
                    $isEarned = in_array($badge->id, $earnedBadgeIds);
                @endphp
                <div class="col">
                    <div class="card h-100 shadow-sm {{ $isEarned ? 'border-success bg-white' : 'border-secondary bg-light opacity-75' }}" aria-label="Insignia {{ $badge->name }}: {{ $isEarned ? 'Desbloqueada' : 'Bloqueada' }}">
                        <div class="card-body text-center">
                            <div class="display-4 mb-3" aria-hidden="true">
                                @if($isEarned) 🏆 @else 🔒 @endif
                            </div>
                            <h3 class="h5 card-title">{{ $badge->name }}</h3>
                            <p class="card-text text-muted">{{ $badge->description }}</p>
                            @if($isEarned)
                                <span class="badge bg-success">¡Desbloqueada!</span>
                            @else
                                <span class="badge bg-secondary">Bloqueada</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <footer class="text-center py-4 text-muted">
        <p>&copy; 2026 Conecta - Comunicación Inclusiva</p>
    </footer>
</body>
</html>
