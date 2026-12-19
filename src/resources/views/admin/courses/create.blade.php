<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear Nuevo Curso - Conecta</title>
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
    <h2>Crear Nuevo Curso</h2>

    <form method="POST" action="{{ route('admin.courses.store') }}">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Título <span class="text-danger">*</span></label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Descripción</label>
            <textarea name="description" id="description" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label for="language_type" class="form-label">Tipo de curso <span class="text-danger">*</span></label>
            <select name="language_type" id="language_type" class="form-control" required>
                <option value="braille">Braille</option>
                <option value="sign_language">Lengua de Señas</option>
                <option value="inclusive_communication">Comunicación Inclusiva</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="variant" class="form-label">Variante (opcional)</label>
            <input type="text" name="variant" id="variant" class="form-control" placeholder="ej: español, inglés, etc.">
        </div>

        <div class="mb-3">
            <label for="level" class="form-label">Nivel <span class="text-danger">*</span></label>
            <select name="level" id="level" class="form-control" required>
                <option value="beginner">Principiante</option>
                <option value="intermediate">Intermedio</option>
                <option value="advanced">Avanzado</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="is_published" class="form-label">Publicado <span class="text-danger">*</span></label>
            <select name="is_published" id="is_published" class="form-control" required>
                <option value="1">Sí</option>
                <option value="0">No</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-2"></i> Crear Curso
        </button>
    </form>
</div>

<footer class="mt-5 text-center py-3 text-muted">
    <p>&copy; 2026 Conecta - Panel de Administración</p>
</footer>

</body>
</html>