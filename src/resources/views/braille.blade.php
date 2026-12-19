<article><small>Laboratorio · A–J</small><h2>Prueba la celda Braille</h2>
<p>Activa los puntos para formar letras. Para la B, pulsa 1 y 2.</p><div class="row">
<div class="cell" role="group" aria-label="Celda Braille">@foreach([1,4,2,5,3,6] as $n)<button type="button" data-dot="{{ $n }}" aria-label="Punto {{ $n }}" aria-pressed="false">{{ $n }}</button>@endforeach</div>
<div><output id="letter" aria-live="polite">Celda vacía</output><p><button id="clear" type="button">Limpiar</button></p></div></div>
<label for="word">Convierte letras de la A a la J en Braille</label>
<input id="word" type="text" maxlength="32" placeholder="Ej. abeja"> <output aria-live="polite" id="dots"></output>
<script>
const alphabet=['1','12','14','145','15','124','1245','125','24','245'];
const buttons=[...document.querySelectorAll('[data-dot]')];
const symbol=p=>String.fromCodePoint(10240+[...p].reduce((s,n)=>s+2**(n-1),0));
function draw(){
 const pattern=buttons.filter(b=>b.ariaPressed==='true').map(b=>b.dataset.dot).sort().join('');
 const index=alphabet.indexOf(pattern);
 document.querySelector('#letter').textContent=pattern?'Puntos '+pattern.split('').join(', ')+' · '+(index<0?'Fuera de A–J':String.fromCharCode(65+index)+' '+symbol(pattern)):'Celda vacía';
}
buttons.forEach(b=>b.onclick=()=>{b.ariaPressed=String(b.ariaPressed!=='true');draw()});
document.querySelector('#clear').onclick=()=>{buttons.forEach(b=>b.ariaPressed='false');draw()};
document.querySelector('#word').oninput=e=>{
 const word=e.target.value.toUpperCase();
 document.querySelector('#dots').textContent=/^[A-J ]*$/.test(word)?[...word].map(c=>c===' '?' ':symbol(alphabet[c.charCodeAt(0)-65])).join(''):'Usa solo letras de A a J y espacios.';
};
</script></article>