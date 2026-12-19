@extends('campus')
@section('title','Catálogo de cursos')
@section('body')
<h1>Explora los cursos</h1>
<p>Consulta los temarios libremente. Para practicar y guardar tu avance, inicia sesión.</p>
@if(session('success'))<p class="note" role="status">{{ session('success') }}</p>@endif
<div class="grid">
@forelse($courses as $course)
    <article>
        <small>{{ $course->units_count }} {{ $course->units_count===1?'unidad':'unidades' }} · {{ ['beginner'=>'Inicial','intermediate'=>'Intermedio','advanced'=>'Avanzado'][$course->level]??$course->level }}</small>
        <h2>{{ $course->title }}</h2>
        <p>{{ $course->description }}</p>
        <a class="btn" href="{{ route('courses.show',$course->slug) }}" aria-label="Ver temario de {{ $course->title }}">Ver temario →</a>
    </article>
@empty
    <p>Aún no hay cursos publicados.</p>
@endforelse
</div>
@endsection