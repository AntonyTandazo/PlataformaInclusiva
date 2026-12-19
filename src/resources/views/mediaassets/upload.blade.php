<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Subir Medio - Conecta</title>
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
    <h2>Subir Medio</h2>

    <form method="POST" action="{{ route('media.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="file" class="form-label">Archivo <span class="text-danger">*</span></label>
            <input type="file" name="file" id="file" class="form-control" accept="video/*,image/*,audio/*" required>
        </div>

        <div class="mb-3">
            <label for="alt_text" class="form-label">Texto alternativo <span class="text-danger">*</span></label>
            <input type="text" name="alt_text" id="alt_text" class="form-control" placeholder="Describe qué hay en este medio" required>
        </div>

        <div class="mb-3">
            <label for="disk" class="form-label">Almacenamiento <span class="text-danger">*</span></label>
            <select name="disk" id="disk" class="form-control" required>
                <option value="local">Local (desarrollo)</option>
                <option value="s3">S3 (producción)</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-upload me-2"></i> Subir Medio
        </button>

        <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary ms-2">Cancelar</a>
    </form>
</div>

<footer class="mt-5 text-center py-3 text-muted">
    <p>&copy; 2026 Conecta - Subida de Medios</p>
</footer>

</body>
</html>