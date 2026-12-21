<article class="lab">
    <small>Laboratorio · Alfabeto español</small>
    <h2>Prueba la celda Braille</h2>
    <div class="lab-grid">
        <section aria-label="Explorar puntos">
            <p>Activa los puntos para formar letras. Para la B, pulsa 1 y 2.</p>
            <div class="row">
                <div class="cell" role="group" aria-label="Celda Braille">
                    @foreach([1,4,2,5,3,6] as $n)
                    <button type="button" data-dot="{{ $n }}" aria-label="Punto {{ $n }}" aria-pressed="false">{{ $n }}</button>
                    @endforeach
                </div>
                <div>
                    <output id="letter" aria-live="polite">Celda vacía</output>
                    <p><button id="clear" type="button">Limpiar celda</button></p>
                </div>
            </div>
        </section>
        <section class="paper" aria-labelledby="sheet-title">
            <h3 id="sheet-title">Hoja Braille</h3>
            <label for="word">Escribe una palabra o frase</label>
            <input id="word" type="text" maxlength="64" placeholder="Ej. abeja" aria-describedby="word-help" autocomplete="off">
            <p id="word-help">De la A a la Z, incluida la Ñ. Se lee en minúsculas.</p>
            <output id="dots" for="word" aria-live="polite" aria-atomic="true"></output>
        </section>
    </div>
</article>
<style>
.lab-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,19rem),1fr));gap:1.5rem}
.lab-grid section{min-width:0}
.lab-grid .row>div:last-child{flex:1;min-width:8rem}
.cell{display:grid;grid-template-columns:auto auto;gap:.55rem}
.cell button{border-radius:50%;width:3.35rem;height:3.35rem;padding:0;background:white;color:#353d97;font-weight:750}
.cell button[aria-pressed=true]{background:#4148a5;color:white;box-shadow:inset 0 0 0 4px currentColor;outline:2px solid #4148a5}
.cell button[aria-pressed=true]::after{content:'✓'}
.paper{background:#fff9eb;border:1px solid #d6c8a9;border-radius:1rem;padding:1.2rem}
.paper h3{margin:0;font-size:1.35rem}
.paper input{width:100%;color:#222a49}
#word-help{font-size:.94rem;margin:.6rem 0 1rem}
#dots{display:flex;align-items:center;flex-wrap:wrap;gap:1rem .85rem;min-height:6.5rem;border-top:1px solid #c9b995;padding-top:1rem}
.glyph{display:flex;align-items:center;flex-direction:column;gap:.55rem;font-size:1.2rem;font-weight:700}
.glyph svg{width:2.25rem;height:3.5rem;fill:currentColor}
.glyph .off{fill:none;stroke:currentColor;stroke-width:1;opacity:.45}
.glyph.space{width:1rem}
.sr-only{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%);white-space:nowrap}
</style>
<script>
(() => {
    const letters = 'abcdefghijklmnñopqrstuvwxyz';
    const patterns = ['1','12','14','145','15','124','1245','125','24','245',
        '13','123','134','1345','12456','135','1234','12345','1235','234','2345',
        '136','1236','2456','1346','13456','1356'];
    const buttons = [...document.querySelectorAll('[data-dot]')];
    const input = document.querySelector('#word');
    const sheet = document.querySelector('#dots');
    function draw() {
        const pattern = buttons.filter(b=>b.getAttribute('aria-pressed')==='true')
            .map(b=>b.dataset.dot).sort().join('');
        const letter = letters[patterns.indexOf(pattern)];
        document.querySelector('#letter').textContent = pattern
            ? 'Puntos '+[...pattern].join(', ')+' · '+(letter?.toUpperCase() ?? 'Sin letra del alfabeto')
            : 'Celda vacía';
    }
    buttons.forEach(b=>b.onclick=()=>{
        b.setAttribute('aria-pressed', b.getAttribute('aria-pressed')!=='true');
        draw();
    });
    document.querySelector('#clear').onclick=()=>{
        buttons.forEach(b=>b.setAttribute('aria-pressed','false'));
        draw();
    };
    function render() {
        const word = input.value.normalize('NFC').toLowerCase();
        const invalid = /[^a-zñ ]/.test(word);
        input.setAttribute('aria-invalid', String(invalid));
        sheet.replaceChildren();
        if (invalid) {
            sheet.textContent='Usa letras sin tilde, ñ y espacios. Los números y signos aún no están disponibles.';
            return;
        }
        const description = document.createElement('span');
        description.className='sr-only';
        for (const letter of word || 'abeja') {
            const tile = document.createElement('span');
            tile.setAttribute('aria-hidden','true');
            if (letter===' ') {
                tile.className='glyph space';
                description.textContent+=' Espacio. ';
            } else {
                const pattern = patterns[letters.indexOf(letter)];
                tile.className='glyph';
                const svg = document.createElementNS('http://www.w3.org/2000/svg','svg');
                svg.setAttribute('viewBox','0 0 36 56');
                for (let n=1;n<=6;n++) {
                    const dot=document.createElementNS(svg.namespaceURI,'circle');
                    dot.setAttribute('cx', n<=3?8:28);
                    dot.setAttribute('cy', 8+20*((n-1)%3));
                    const active=pattern.includes(String(n));
                    dot.setAttribute('r',active?7:3);
                    if (!active) dot.setAttribute('class','off');
                    svg.append(dot);
                }
                tile.append(svg,letter);
                description.textContent+=letter+', puntos '+[...pattern].join(', ')+'. ';
            }
            sheet.append(tile);
        }
        sheet.append(description);
    }
    input.addEventListener('input',render);
    render();
})();
</script>