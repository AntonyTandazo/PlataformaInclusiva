@extends('campus')
@section('title',$lesson->title)
@section('body')
<a href="{{ route('courses.show',$lesson->unit->course->slug) }}">← {{ $lesson->unit->course->title }}</a>
@if($lesson->unit->course->slug === 'braille')
    @php($firstLesson = $lesson->unit->position == 1 && $lesson->position == 1)
    @include('braille-intro')
@endif
@if($firstLesson ?? false)
    <h2>{{ $lesson->title }}</h2>
@else
    <h1>{{ $lesson->title }}</h1>
@endif
<small>{{ $lesson->est_minutes }} minutos @unless($progress['passed']) · {{ $lesson->xp_reward }} XP @endunless</small>
@include('learning.progress')
@foreach($lesson->lessonContents->sortBy('position') as $block)
@if($block->type==='video' && str_starts_with($block->mediaAsset?->path??'','private/media/'))
<video controls playsinline preload="metadata" style="width:100%;max-height:65vh" aria-label="{{ $block->mediaAsset->alt_text }}" src="{{ route('video',$block) }}"></video>
<p>{{ $block->mediaAsset->credit }} · {{ $block->mediaAsset->license }}</p>@endif
@if($block->body)<article>{{ $block->body }}</article>@endif
@endforeach
@if($video = $lesson->supportVideo())
    @include('learning.video')
@endif
@if($lesson->unit->course->slug==='braille')@include('braille')@endif
@if(!$questions)<p class="note">Esta práctica está en preparación. La evaluación se habilitará cuando el equipo valide el material.</p>
@else
<h2>Practica</h2>
@if($errors->any())<p role="alert">Completa todas las preguntas antes de continuar.</p>@endif
<form method="post">@csrf
@foreach($questions as $index=>$q)
<fieldset><legend>{{ $q['prompt'] }}</legend>
@if(count($questions)>1)
<select required name="answers[{{ $index }}]" aria-label="{{ $q['prompt'] }}"><option value="">Selecciona los puntos</option>
@foreach($q['options'] as $k=>$option)<option value="{{ $k }}" @selected(old("answers.$index")===(string)$k)>{{ $option }}</option>@endforeach</select>
@else
@foreach($q['options'] as $k=>$option)<label><input type="radio" required name="answers[{{ $index }}]" value="{{ $k }}" @checked(old("answers.$index")===(string)$k)> {{ $option }}</label>@endforeach
@endif
@if($q['hint'])<details><summary>Ver pista</summary>{{ $q['hint'] }}</details>@endif
</fieldset>
@endforeach
<button>{{ $progress['passed'] ? 'Comprobar repaso' : 'Comprobar respuestas' }}</button>
</form>@endif
@endsection