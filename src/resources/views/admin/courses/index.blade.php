<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel de Administración - Cursos - Conecta</title>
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
    </div>
</nav>

<div class="container mt-5">
    <h2>Gestión de Cursos</h2>

    <div class="d-grid gap-2 d-sm-block mb-3">
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i> Nuevo Curso
        </a>
    </div>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Título</th>
                <th>Tipo</th>
                <th>Nivel</th>
                <th>Lecciones</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($courses as $index => $course)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $course->title }}</td>
                <td>
                    @if ($course->language_type === 'braille')
                        Braille
                    @elseif ($course->language_type === 'sign_language')
                        Señas
                    @elseif ($course->language_type === 'inclusive_communication')
                        Inclusiva
                    @endif
                </td>
                <td>{{ $course->level }}</td>
                <td>
                    {{ $course->units->count() }} unidad{{ $course->units->count() === 1 ? '' : 'es' }}
                    · {{ $course->units->sum(fn ($unit) => $unit->lessons->count()) }} lecciones
                </td>
                <td>
                    <a href="{{ route('courses.show', $course->slug) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                    <a href="{{ route('admin.courses.edit', $course->id) }}" class="btn btn-sm btn-outline-info">Editar</a>
                    <details><summary>Prácticas</summary><a href="{{ route('admin.lessons.create',$course) }}">Nueva lección</a>
@foreach($course->units as $unit)@foreach($unit->lessons as $lesson)<p><a href="{{ route('practice',$lesson) }}">{{ $lesson->title }}</a></p>@endforeach @endforeach</details>
@can('delete',$course)<form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                    </form>@endcan
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<footer class="mt-5 text-center py-3 text-muted">
    <p>&copy; 2026 Conecta - Panel de Administración</p>
</footer>

</body>
</html>