@extends('campus')
@section('title','Inicio')
@section('body')
@if(session('status'))
    <p class="note" role="status" tabindex="-1" autofocus>{{ session('status') }}</p>
@endif
<section class="hero row"><div><small>Aprendizaje inclusivo</small>
<h1>Más formas de comunicarnos</h1><p>Explora, practica y avanza a tu ritmo.</p></div>
<svg aria-hidden="true" width="210" viewBox="0 0 210 170"><rect width="142" height="142" x="34" y="14" fill="#ffcc8d" rx="38" transform="rotate(12 105 85)"/>
@foreach([1,2,3,4,5,6] as $n)<circle cx="{{ $n>3?129:81 }}" cy="{{ 44+41*(($n-1)%3) }}" r="15" fill="{{ in_array($n,[1,4])?'#30367f':'#fff8ec' }}"/>@endforeach</svg></section>
<h2>@auth Mis cursos @else Elige un curso @endauth</h2>
<div class="grid">@foreach($courses as $course)
@php($lessons=$course->units->sortBy('position')->flatMap(fn($u)=>$u->lessons->sortBy('position')))
@php($remaining=$lessons->whereNotIn('id',$done))
@php($count=$lessons->count()-$remaining->count())
<article><small>Curso {{ sprintf('%02d',$loop->iteration) }}</small><h2>{{ $course->title }}</h2>
@if($course->slug==='sign-language')<p>Las prácticas se habilitan al validar cada video.</p>@endif
<p>{{ $count }} de {{ $lessons->count() }} lecciones</p>
<progress aria-label="Avance de {{ $course->title }}" value="{{ $count }}" max="{{ max(1,$lessons->count()) }}"></progress>
@if($remaining->first())<p><a href="{{ route('study',$remaining->first()) }}">{{ $count?'Continuar':'Comenzar' }} →</a></p>@endif
<a class="btn" href="{{ route('courses.show',$course->slug) }}">Ver temario<span aria-hidden="true"> ↗</span></a></article>
@endforeach</div>
@include('braille')
@endsection