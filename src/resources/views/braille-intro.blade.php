@if($firstLesson)
    <h1>Te damos la bienvenida al curso de Braille</h1>
@endif
<details class="worksheet" @if($firstLesson && !session('result')) open @endif>
    <summary>Practica en papel · Plantilla A4</summary>
    <div class="worksheet-body">
        <div>
            <p>Prepara un lápiz y una hoja con celdas de seis puntos. Si no tienes una, imprime esta plantilla en papel A4 al 100 %.</p>
            <p>Escribe una letra sobre cada celda y rellena los círculos que le corresponden. Empieza con la <strong>b</strong> marcando los puntos 1 y 2.</p>
            <p>Es una guía visual sin relieve. También puedes practicar directamente en pantalla.</p>
            <a class="btn" href="/materiales/Conecta-Braille-A4.pdf" download>Descargar plantilla A4 (PDF)</a>
        </div>
        <img src="/materiales/braille-a4.png" width="596" height="842"
             alt="Hoja con una celda numerada, la letra b de ejemplo y 48 celdas vacías en seis filas.">
    </div>
</details>
<style>
.worksheet{background:#e6ebfc;border-radius:1rem;margin:1rem 0;padding:.6rem 1.3rem}
.worksheet-body{display:flex;align-items:center;flex-wrap:wrap;gap:1.5rem;padding:.5rem 0 1rem}
.worksheet-body div{flex:1 1 20rem;min-width:0}
.worksheet-body img{width:min(100%,12rem);height:auto;margin:auto;box-shadow:0 3px 12px #24295422}
.worksheet-body p:first-child{margin-top:0}
</style>