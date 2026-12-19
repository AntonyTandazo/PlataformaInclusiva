@extends('campus')
@section('title','Insignias')
@section('body')
@php
    $stats = auth()->user()?->stats;
@endphp
<small>Logros · Tu colección</small>
<h1>Insignias</h1>
@auth
<article>
    <div class="row">
        <strong>{{ count($earnedBadgeIds) }} de {{ $badges->count() }} obtenidas</strong>
        <span>Nivel {{ $stats?->level ?? 1 }}</span><span>{{ $stats?->total_xp ?? 0 }} XP</span>
        <span>Racha de {{ $stats?->current_streak ?? 0 }} días</span>
    </div>
    <progress aria-label="Insignias obtenidas" max="{{ max(1,$badges->count()) }}" value="{{ count($earnedBadgeIds) }}"></progress>
</article>
@else
<p><a href="{{ route('login') }}">Inicia sesión</a> para consultar tu colección.</p>
@endauth
<div class="grid">
@foreach($badges as $badge)
    @php
        $earned=in_array($badge->id,$earnedBadgeIds);
        [$value,$goal] = match($badge->key) {
            'three_lessons'=>[$completed,3],
            'streak_7'=>[$stats?->current_streak ?? 0,7],
            'level_5'=>[$stats?->level ?? 1,5],
            default=>[(int)$earned,1],
        };
    @endphp
    <article>
        <svg viewBox="0 0 100 110" width="92" aria-hidden="true">
            <path fill="#49488c" d="M25 52 14 107l22-10 13 12 6-55 3 54 14-12 17 9-14-51Z"/>
            <circle cx="50" cy="43" r="40" fill="{{ $earned?'#ffcf64':'#f7f8ff' }}" stroke="#493e82" stroke-width="3"/>
            <circle cx="50" cy="43" r="33" fill="none" stroke="#635284" stroke-width="2" stroke-dasharray="2 4"/>
            @if($badge->icon==='fire')
            <path fill="#ad3d22" d="M47 68Q20 60 37 34L42 43Q52 31 48 17Q79 44 65 61Q58 69 47 68Z"/>
            <path fill="#ffdb81" d="M50 66Q38 62 51 45Q67 65 50 66"/>
            @elseif($badge->icon==='star')
            <path fill="#49488c" d="m50 16 8 17 19 3-14 14 3 19-16-9-17 9 4-19-14-14 19-3Z"/>
            @else
            <path fill="none" stroke="#49488c" stroke-width="8" stroke-linecap="round" d="m30 44 13 13 27-29"/>
            @endif
        </svg>
        <h2>{{ $badge->name }}</h2>
        <p>{{ $badge->description }}</p>
        @auth
            <strong style="margin-top:auto">{{ $earned ? '✓ Desbloqueada' : 'En progreso · '.min($value,$goal).' de '.$goal }}</strong>
            <progress aria-label="{{ $badge->name }}" max="{{ $goal }}" value="{{ $earned?$goal:min($value,$goal) }}"></progress>
        @endauth
    </article>
@endforeach
</div>
<p><a href="{{ route('home') }}">Volver a mis cursos →</a></p>
@endsection
