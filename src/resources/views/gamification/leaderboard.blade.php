<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ranking Semanal - Conecta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl3j1Q4v9v4q6M3A0K2z1v7k6J8l9m5n3p2q1r0s9t8u7v6w5x4y3z2A1B0C9D" crossorigin="anonymous">
@include('preferences')
</head>
<body class="bg-light text-dark">
    <header class="bg-primary text-white py-4 shadow-sm">
        <div class="container">
            <h1 class="h3 mb-0">Ranking Semanal de Aprendizaje</h1>
            <p class="lead mb-0">Consulta los estudiantes con mayor XP acumulada esta semana.</p>
        </div>
    </header>

    <main class="container my-5">
        @if(session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @auth
            <section class="card mb-4 shadow-sm" aria-labelledby="preferences-heading">
                <div class="card-body">
                    <h2 id="preferences-heading" class="h5 card-title">Tus preferencias de ranking</h2>
                    <form action="{{ route('leaderboard.preferences') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="display_name" class="form-label">Apodo en el ranking</label>
                            <input type="text" class="form-control" id="display_name" name="display_name" value="{{ $userStat?->display_name }}" maxlength="50">
                        </div>
                        <div class="form-check mb-3">
                            <input type="hidden" name="show_in_ranking" value="0"><input class="form-check-input" type="checkbox" value="1" id="show_in_ranking" name="show_in_ranking" {{ $userStat?->show_in_ranking ?? false ? 'checked' : '' }}>
                            <label class="form-check-label" for="show_in_ranking">
                                Mostrar mi puntaje en el ranking público
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary">Guardar preferencias</button>
                    </form>
                </div>
            </section>
        @endauth

        <section aria-labelledby="ranking-list-heading">
            <h2 id="ranking-list-heading" class="h4 mb-3">Top Estudiantes de la Semana</h2>
            
            @if($rankings->isEmpty())
                <div class="alert alert-info" role="alert">
                    Aún no hay registros en el ranking para esta semana. ¡Completa lecciones para ganar XP!
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle" aria-label="Tabla de clasificación semanal">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">Puesto</th>
                                <th scope="col">Estudiante (Apodo)</th>
                                <th scope="col" class="text-end">XP Ganada</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rankings as $entry)
                                <tr>
                                    <th scope="row">
                                        @if($entry->rank == 1) 🥇 1°
                                        @elseif($entry->rank == 2) 🥈 2°
                                        @elseif($entry->rank == 3) 🥉 3°
                                        @else {{ $entry->rank }}°
                                        @endif
                                    </th>
                                    <td>{{ $entry->user->stats?->display_name ?: 'Estudiante Anónimo' }}</td>
                                    <td class="text-end fw-bold text-success">{{ $entry->xp }} XP</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </main>

    <footer class="text-center py-4 text-muted">
        <p>&copy; 2026 Conecta - Comunicación Inclusiva</p>
    </footer>
</body>
</html>
