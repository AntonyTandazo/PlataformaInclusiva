@php
    $video = $lesson->supportVideo();
    $mode = old('mode',$lesson->youtube===null ? 'default' : ($video ? 'custom' : 'off'));
@endphp
@if(session('success'))<p role="status" class="note">{{ session('success') }}</p>@endif
<details @if($errors->any() && old('mode')) open @endif>
    <summary>Video de apoyo de YouTube · {{ $video['title'] ?? 'Sin video' }}</summary>
    <form action="{{ route('practice.video',$lesson) }}" method="post">
        @csrf @method('PUT')
        <fieldset>
            <legend>Recurso complementario</legend>
            @if(old('mode')) @include('identity.partials.error-summary') @endif
            <label>Origen
                <select name="mode">
                    @foreach(['default'=>'Usar la selección de Conecta','custom'=>'Usar mi enlace','off'=>'Ocultar video'] as $key=>$text)
                        <option value="{{ $key }}" @selected($mode===$key)>{{ $text }}</option>
                    @endforeach
                </select>
            </label>
            <p>Para cambiar el recurso elige «Usar mi enlace» y completa todos los campos. Revisa el contenido y los subtítulos antes de publicar.</p>
            <label>Enlace de YouTube <input type="text" name="link" style="width:100%" value="{{ old('link',$video ? 'https://youtu.be/'.$video['id'] : '') }}"></label>
            <label>Título <input type="text" name="title" value="{{ old('title',$video['title']??'') }}"></label>
            <label>Canal <input type="text" name="credit" value="{{ old('credit',$video['credit']??'') }}"></label>
            <label>Guía de estudio en texto <textarea rows="4" style="width:100%;font:inherit" name="summary">{{ old('summary',$video['summary']??'') }}</textarea></label>
            <button>Guardar video de apoyo</button>
        </fieldset>
    </form>
</details>
