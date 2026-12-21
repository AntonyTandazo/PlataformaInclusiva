<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear Lección - Conecta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
@include('preferences')
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">Conecta Admin</a>
        <span class="navbar-text text-white">
            Bienvenido, {{ auth()->user()->name }}
        </span>
        <a href="{{ route('admin.courses.index') }}" class="navbar-text text-white">Volver</a>
    </div>
</nav>

<div class="container mt-5">
    <h2>Crear Nueva Lección</h2>

    <form method="POST" action="{{ route('admin.lessons.store', $course->id) }}">
        @csrf

        <div class="mb-3">
            <label for="unit_id" class="form-label">Unidad <span class="text-danger">*</span></label>
            <select name="unit_id" id="unit_id" class="form-control" required>
                @foreach ($course->units as $unit)
                    <option value="{{ $unit->id }}">{{ $unit->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="title" class="form-label">Título <span class="text-danger">*</span></label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="summary" class="form-label">Resumen</label>
            <textarea name="summary" id="summary" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label for="est_minutes" class="form-label">Minutos estimados <span class="text-danger">*</span></label>
            <input type="number" name="est_minutes" id="est_minutes" class="form-control" min="1" required>
        </div>

        <div class="mb-3">
            <label for="xp_reward" class="form-label">Recompensa XP <span class="text-danger">*</span></label>
            <input type="number" name="xp_reward" id="xp_reward" class="form-control" min="1" required>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-2"></i> Crear Lección
        </button>

        <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary ms-2">Cancelar</a>
    </form>
</div>

<footer class="mt-5 text-center py-3 text-muted">
    <p>&copy; 2026 Conecta - Panel de Administración</p>
</footer>

</body>
</html>