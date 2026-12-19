@extends('campus')
@section('title','Mi mascota')
@section('body')
<h1>Mi mascota</h1>
@if(session('success'))<p role="status" class="note">{{ session('success') }}</p>@endif
@if(session('error'))<p role="alert">{{ session('error') }}</p>@endif
@if($pet && $pet->species)
@php
    $stages=collect($pet->species->stages);
    $stage=$stages->firstWhere('stage',$pet->stage);
    $next=$stages->firstWhere('stage',$pet->stage+1);
    $xp=$userStat?->total_xp??0;
@endphp
<article class="pet-card">
    <div class="pet-picture">
        @include('gamification.fox')
    </div>
    <div>
        <small>{{ $pet->species->name }} · {{ $stage['name'] }}</small>
        <h2>{{ $pet->name }}</h2>
        <p>{{ $pet->stage===1 ? 'Dentro de este huevo duerme un pequeño zorro. Gana XP para que nazca.' : 'Cada nueva lección alimenta a tu zorro y lo ayuda a crecer.' }}</p>
        <label for="joy">Felicidad · {{ $pet->happiness }} de 100</label>
        <progress id="joy" value="{{ $pet->happiness }}" max="100"></progress>
        @if($pet->happiness < 100)
        <form method="post" action="{{ route('pet.feed') }}">
            @csrf
            <button>Alimentar a {{ $pet->name }}</button>
        </form>
        @else
        <p>¡Felicidad al máximo!</p>
        @endif
    </div>
</article>
<article>
    <small>Tu experiencia · {{ $xp }} XP</small>
    <h2>{{ $next ? 'Próxima etapa · '.$next['name'] : '¡Alcanzaste la última etapa!' }}</h2>
    @if($next)
        <p>Faltan {{ max(0,$next['xp_required']-$xp) }} XP para evolucionar.</p>
        <progress aria-label="Experiencia para evolucionar" max="{{ $next['xp_required'] }}" value="{{ min($xp,$next['xp_required']) }}"></progress>
    @endif
    <ol class="stages">
        @foreach($stages as $step)
            <li @if($pet->stage===$step['stage']) aria-current="step" @endif>
                <strong>{{ $step['name'] }}</strong> · {{ $step['xp_required'] }} XP
                @if($pet->stage===$step['stage'])<br>Etapa actual @endif
            </li>
        @endforeach
    </ol>
    <a class="btn" href="{{ route('home') }}">Seguir aprendiendo →</a>
</article>
@else
<p role="status">Aún no hay una mascota disponible.</p>
@endif
<style>
.pet-card{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,17rem),1fr));align-items:center;gap:2rem}
.pet-card h2{font-size:2.3rem;margin:.3rem 0}
.pet-picture{border-radius:1.25rem;background:#e3e4ff;display:grid;place-items:center}
.pet-picture svg{width:min(100%,21rem)}
.stages{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,10rem),1fr));gap:.6rem;list-style:none;padding:0}
.stages li{background:#f3f4fb;padding:1rem;border-radius:1rem}
.stages [aria-current]{background:#ffe6b5;border:2px solid #72501a}
</style>
@endsection
