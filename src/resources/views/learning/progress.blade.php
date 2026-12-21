@php
    $result = session('result_lesson') === $lesson->id ? session('result') : null;
    $finished = $progress['completed'] === $progress['total'];
    $next = $progress['next'];
@endphp
@if($result === 'retry')
    <p class="note" role="alert" tabindex="-1" autofocus>Revisa las respuestas y vuelve a intentarlo. Puedes consultar las pistas.</p>
@endif
<section class="journey {{ $result==='completed' ? 'celebrate' : '' }}" aria-label="Avance del curso" @if(in_array($result,['completed','review'])) tabindex="-1" autofocus @endif>
    @if($progress['passed'])
        @if($result==='completed')
            <div class="row">
                <svg class="prize" width="86" height="86" viewBox="0 0 100 100" aria-hidden="true">
                    <path fill="#6965bf" d="M29 52 14 95l20-8 9 11 12-38 11 38 10-12 17 7-19-47Z"/>
                    <circle cx="50" cy="38" r="35" fill="#ffca60" stroke="#794310" stroke-width="3"/>
                    <path fill="#58366f" d="m50 13 7 16 18 2-14 12 5 17-16-9-16 9 5-17-14-12 18-2Z"/>
                </svg>
                <h2>{{ $finished ? '¡Completaste el curso!' : '¡Lección superada!' }}</h2>
            </div>
        @elseif($result==='review')
            <h2>¡Repaso correcto!</h2><p>El repaso no suma XP adicionales.</p>
        @else
            <strong>✓ {{ $finished ? 'Curso completado' : 'Lección completada' }}</strong>
        @endif
        <p role="status" id="award">
            @if($progress['award'] !== null)
                {{ $result==='completed' ? '+' : '' }}{{ $progress['award'] }} XP acreditados por esta lección
            @else
                Progreso guardado. {{ $lesson->xp_reward }} XP pendientes de confirmación.
            @endif
        </p>
        @if($progress['award'] === null)
        <script>
            (async () => {
                for (const delay of [1500,2500,5000,8000]) {
                    await new Promise(resolve => setTimeout(resolve, delay));
                    try {
                        const response = await fetch(@json(route('study.xp',$lesson)), {headers:{Accept:'application/json'}});
                        if (!response.ok) break;
                        const data = await response.json();
                        if (Number.isInteger(data.award)) {
                            document.getElementById('award').textContent = data.award+' XP acreditados por esta lección';
                            break;
                        }
                    } catch { break; }
                }
            })();
        </script>
        @endif
    @endif
    <label for="course-progress">{{ $progress['completed'] }} de {{ $progress['total'] }} lecciones completadas</label>
    <progress id="course-progress" value="{{ $progress['completed'] }}" max="{{ $progress['total'] }}"></progress>
    @if($progress['passed'])
        <div class="row">
            @if($next)
                <a class="btn" href="{{ route('study',$next) }}">Siguiente lección · {{ $next->title }} →</a>
            @else
                <a class="btn" href="{{ route('home') }}">Explorar otros cursos</a>
            @endif
            <a href="{{ route('achievements.index') }}">Mis insignias</a>
        </div>
    @elseif(!$questions && $progress['following'])
        <a href="{{ route('study',$progress['following']) }}">Ver la siguiente lección →</a>
    @endif
</section>
<style>
.journey{margin:1.2rem 0}
.journey .row{margin-top:.8rem}
.journey h2{margin:0}
.celebrate{padding:clamp(1rem,3vw,2rem);border-radius:1.4rem;background:linear-gradient(120deg,#ffefcb,#eeeaff);border:1px solid #d5c5a4}
#award{font-weight:750;font-size:1.18rem}
@media(prefers-reduced-motion:no-preference){
    .prize{animation:win .65s ease-out}
    @keyframes win{from{transform:scale(.75) rotate(-12deg)}60%{transform:scale(1.08) rotate(5deg)}to{transform:none}}
}
</style>
