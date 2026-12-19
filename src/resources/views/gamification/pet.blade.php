<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mascota Virtual - Conecta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl3j1Q4v9v4q6M3A0K2z1v7k6J8l9m5n3p2q1r0s9t8u7v6w5x4y3z2A1B0C9D" crossorigin="anonymous">
    <style>
        @media (prefers-reduced-motion: reduce) {
            .pet-avatar {
                animation: none !important;
            }
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        .pet-avatar {
            animation: float 3s ease-in-out infinite;
        }
    </style>
@include('preferences')
</head>
<body class="bg-light text-dark">
    <header class="bg-warning text-dark py-4 shadow-sm">
        <div class="container">
            <h1 class="h3 mb-0">Mascota Virtual</h1>
            <p class="lead mb-0">Cuida y haz evolucionar a tu compañero de aprendizaje completando lecciones.</p>
        </div>
    </header>

    <main class="container my-5" aria-labelledby="pet-heading">
        @if(session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-warning" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm text-center p-4">
                    <div class="card-body">
                        @if($pet)
                            @php
                                $stageName = 'Huevo';
                                if ($pet->species && $pet->species->stages) {
                                    foreach ($pet->species->stages as $stage) {
                                        if ($stage['stage'] == $pet->stage) {
                                            $stageName = $stage['name'];
                                        }
                                    }
                                }
                            @endphp

                            <h2 id="pet-heading" class="card-title h3 mb-3">{{ $pet->name }}</h2>

                            <div class="display-1 my-4 pet-avatar" aria-label="Avatar de mascota en etapa {{ $stageName }}">
                                @if($pet->stage == 1) 🥚
                                @elseif($pet->stage == 2) 🐣
                                @elseif($pet->stage == 3) 🦊
                                @else 🦊✨
                                @endif
                            </div>

                            <p class="fs-5 text-muted mb-2">Especie: {{ $pet->species->name ?? 'Zorro' }}</p>
                            <p class="fs-5 fw-bold text-primary mb-4">Etapa: {{ $stageName }} (Nivel {{ $pet->stage }})</p>

                            <div class="mb-4">
                                <label for="happiness-bar" class="form-label fw-bold">Felicidad: {{ $pet->happiness }}%</label>
                                <div class="progress" role="progressbar" aria-label="Barra de felicidad de la mascota" aria-valuenow="{{ $pet->happiness }}" aria-valuemin="0" aria-valuemax="100" style="height: 25px;">
                                    <div class="progress-bar bg-success" style="width: {{ $pet->happiness }}%">{{ $pet->happiness }}%</div>
                                </div>
                            </div>

                            <form action="{{ route('pet.feed') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success btn-lg px-4" aria-label="Alimentar a {{ $pet->name }}">
                                    🍽️ Alimentar mascota (+15% Felicidad)
                                </button>
                            </form>
                        @elseif(!empty($requiresAuth))
                            <h2 id="pet-heading" class="h4 mb-3">Mascota Virtual</h2>
                            <p class="text-muted mb-0">Inicia sesión para ver, alimentar y hacer evolucionar a tu mascota.</p>
                        @else
                            <h2 id="pet-heading" class="h4 mb-3">Mascota Virtual</h2>
                            <p class="text-muted mb-0">No tienes ninguna mascota asignada todavía.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-center py-4 text-muted">
        <p>&copy; 2026 Conecta - Comunicación Inclusiva</p>
    </footer>
</body>
</html>
