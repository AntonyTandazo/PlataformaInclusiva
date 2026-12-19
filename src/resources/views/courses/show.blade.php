@extends('campus')
@section('title',$course->title)
@section('body')
<a href="{{ route('courses.index') }}">← Todos los cursos</a>
<h1>{{ $course->title }}</h1>
<p>{{ $course->description }}</p>
@guest <p class="note">Puedes ver todo el temario. Al elegir una lección, te pediremos que inicies sesión.</p> @endguest
@forelse($course->units as $unit)
<article>
    <small>Unidad {{ $loop->iteration }}</small>
    <h2>{{ $unit->title }}</h2>
    @forelse($unit->lessons as $lesson)
    <div class="lesson-row">
        <h3><a href="{{ route('study',$lesson) }}">{{ $lesson->title }} →</a></h3>
        <p>{{ $lesson->summary }}</p>
        <small>{{ $lesson->est_minutes }} min · {{ $lesson->xp_reward }} XP</small>
    </div>
    @empty <p>Próximamente habrá lecciones en esta unidad.</p>
    @endforelse
</article>
@empty <p>Temario en preparación.</p>
@endforelse
@endsection