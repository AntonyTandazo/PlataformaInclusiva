@extends('campus')
@section('title','Ranking semanal')
@section('body')
<small>{{ $weekStart->format('d/m') }} — {{ $weekStart->copy()->endOfWeek()->format('d/m/Y') }}</small>
<h1>Ranking semanal</h1>
<p>Cuenta la experiencia acreditada esta semana. La participación es opcional.</p>
@if(session('success'))<p class="note" role="status">{{ session('success') }}</p>@endif
<article>
    @if($rankings->isEmpty())
        <h2>La semana empieza aquí</h2>
        <p>Aún no hay participantes con XP esta semana. Completa una lección y activa tu participación para aparecer.</p>
        <a class="btn" href="{{ route('courses.index') }}">Elegir curso →</a>
    @else
        <table class="places">
            <caption>{{ $rankings->count() }} participantes · Orden por experiencia</caption>
            <thead><tr><th scope="col">Puesto</th><th scope="col">Estudiante</th><th scope="col">XP</th></tr></thead>
            <tbody>
            @foreach($rankings as $entry)
                @php($mine = auth()->id() === $entry->user_id)
                <tr @if($mine) class="mine" @endif>
                    <td><strong>{{ $loop->iteration }}</strong></td>
                    <th scope="row">{{ $entry->display_name ?: 'Estudiante anónimo' }} @if($mine) · Tú @endif</th>
                    <td>{{ $entry->weekly_xp }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</article>
@auth
<article>
    <h2>Tu participación</h2>
    <p>Tu apodo será público. Si lo dejas vacío aparecerás como estudiante anónimo.</p>
    <form method="post" action="{{ route('leaderboard.preferences') }}">
        @csrf
        <input type="hidden" name="show_in_ranking" value="0">
        <label><input type="checkbox" name="show_in_ranking" value="1" @checked(old('show_in_ranking',$userStat?->show_in_ranking))> Aparecer en el ranking</label>
        <label>Apodo público <input type="text" maxlength="50" name="display_name" value="{{ old('display_name',$userStat?->display_name) }}"></label>
        @include('identity.partials.error-summary')
        <button>Guardar participación</button>
    </form>
</article>
@else
<a href="{{ route('login') }}">Inicia sesión para participar</a>
@endauth
<style>
.places{width:100%;border-collapse:collapse;text-align:left}
.places caption{text-align:left;padding-bottom:1rem}
.places td,.places th{padding:.8rem .3rem;border-bottom:1px solid #ced2e4}
.places tr>:last-child{text-align:right}
.places tbody th{overflow-wrap:anywhere}
.places strong{display:inline-grid;place-items:center;min-width:2.25rem;min-height:2.25rem;border-radius:50%;background:#eef0fa}
.places tbody tr:first-child strong{background:#ffda80}
.places tbody tr:nth-child(2) strong{background:#d4deed}
.places tbody tr:nth-child(3) strong{background:#ffc5a2}
.places .mine{background:#e6e5ff}
</style>
@endsection
