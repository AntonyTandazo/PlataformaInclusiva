<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title') · Conecta</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f3f4fb;color:#222a49;font:1.08rem/1.55 system-ui,sans-serif}main,nav{max-width:1130px;margin:auto;padding:1.45rem 5%}nav,.row{display:flex;flex-wrap:wrap;align-items:center;gap:1.25rem}nav{border-bottom:1px solid #cbd0e6}a{color:#353d97;text-underline-offset:.23em;font-weight:650}.brand{margin-right:auto;font-size:1.55rem;text-decoration:none;letter-spacing:-.05em}h1,h2{line-height:1.12;letter-spacing:-.04em}h1{font-size:clamp(2.2rem,5vw,4rem);max-width:22ch;margin:.3em 0}h2{font-size:1.6rem}small{font-weight:750;letter-spacing:.09em;text-transform:uppercase;font-size:.8rem}.hero,article,fieldset{border:1px solid #cbd0e6;border-radius:1.45rem;padding:clamp(1rem,3vw,2rem);background:white;min-width:0;margin:1rem 0}.hero{background:#3e468c;color:#fff;border:none;justify-content:space-between}.hero small{color:#ffe2a0}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,16rem),1fr));gap:1rem}.grid article{display:flex;flex-direction:column;margin:0}.grid article:nth-child(2){background:#ffebd2}.grid article:first-child{background:#dceafd}.grid article:nth-child(3){background:#e4e5ff}button,.btn,select,input[type=text]{padding:.75rem 1rem;font:inherit;border-radius:.8rem;border:1px solid;max-width:100%}button,.btn{background:#4148a5;color:white;text-decoration:none;cursor:pointer;font-weight:650;display:inline-block}.grid .btn{margin-top:auto;text-align:center}progress{width:100%;accent-color:#4148a5}label{display:block;padding:.6rem 0}input{accent-color:#006855}input[type=radio]{width:1.25rem;height:1.25rem}legend{font-weight:bold}.skip:not(:focus){position:absolute;left:-9999px}output{overflow-wrap:anywhere}.note{background:#ffebd2;padding:1rem;border-radius:1rem}

.hero.row{display:grid;grid-template-columns:minmax(0,1fr) min(27%,210px);gap:clamp(.5rem,2vw,1.5rem)}
.hero svg{width:100%;height:auto;justify-self:end}
.hero h1{font-size:clamp(1.65rem,5vw,4rem)}
@media(max-width:30rem){.hero.row{display:block}.hero svg{display:none}}
main,nav,.grid>*{overflow-wrap:anywhere}
.btn:hover,button:hover{background:#30367f}
details summary{cursor:pointer;padding:.6rem 0;font-weight:700}
.lesson-row{padding:1rem 0;border-top:1px solid #cbd0e6}
.lesson-row p{margin:.35rem 0}
</style>@include('preferences')</head>
<body><a class="skip" href="#main">Saltar al contenido</a>
<nav aria-label="Principal"><a class="brand" href="/">⠉ Conecta</a><a href="/courses">Cursos</a><a href="/ranking">Ranking</a>
@auth <a href="/logros">Logros</a><a href="/mascota">Mascota</a><a href="/perfil">Perfil</a>@can('manage-content')<a href="/admin/courses">Editar cursos</a>@endcan
<form method="post" action="/logout">@csrf<button>Salir</button></form>
@else <a href="/login">Ingresar</a><a class="btn" href="/registro">Crear cuenta</a>@endauth</nav>
<main id="main">@yield('body')</main></body></html>