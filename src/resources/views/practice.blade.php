@extends('campus')
@section('title','Editar práctica')
@section('body')
<a href="/admin/courses">← Cursos</a><h1>{{ $lesson->title }}</h1>
@include('learning.video-editor')
@if(isset($data['matches']))<p>Esta actividad de emparejamiento se conserva en su formato original.</p>@else
@if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<form method="post">@csrf
<article>
@if($lesson->unit->course->language_type==='sign_language')
<a href="/media/upload">Subir un video al almacenamiento local</a>
<label>Video de LSEC <select required name="video"><option value="">Selecciona</option>@foreach($videos as $video)<option value="{{ $video->id }}" @selected(old('video',$block?->media_asset_id)==$video->id)>{{ $video->id }} · {{ $video->alt_text }}</option>@endforeach</select></label>
@foreach(['credit'=>'Autoría','license'=>'Licencia o autorización'] as $key=>$label)
<label>{{ $label }} <input type="text" name="{{ $key }}" value="{{ old($key,$block?->mediaAsset?->$key) }}" required></label>@endforeach
@endif
<label>Contenido y descripción textual del video<br><textarea style="width:100%;font:inherit" name="body" rows="6" required>{{ old('body',$block?->body) }}</textarea></label>
<label>Pregunta <input style="width:100%" type="text" name="prompt" value="{{ old('prompt',$exercise?->prompt) }}" required></label>
<fieldset><legend>Marca la respuesta correcta</legend>
@foreach(range(0,3) as $i)<div class="row"><input type="radio" aria-label="Correcta {{ $i+1 }}" name="correct" value="{{ $i }}" @checked((string)old('correct',$data['correct']??'')===(string)$i) required>
<label>Opción {{ $i+1 }} <input type="text" name="options[]" required value="{{ old('options.'.$i,$data['options'][$i]??$data['choices'][$i]??'') }}"></label></div>@endforeach
</fieldset><label><input name="validated" type="checkbox" required> Confirmo que el material fue revisado y está autorizado para su publicación.</label>
<button>Guardar práctica</button></article></form>@endif
@endsection