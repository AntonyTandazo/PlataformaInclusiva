<article>
    <small>Video opcional · {{ $video['credit'] }}</small>
    <h2>{{ $video['title'] }}</h2>
    <p>{{ $video['summary'] }}</p>
    <p>Al cargar el reproductor te conectas a YouTube. Puedes continuar sin reproducirlo.</p>
    <div class="row">
        <button type="button" hidden id="load-video">▶ Cargar video</button>
        <a href="https://www.youtube.com/watch?v={{ $video['id'] }}" rel="noopener noreferrer" target="_blank">Abrir en YouTube (otra pestaña)</a>
    </div>
    <div id="viewer"></div>
</article>
<script>
(() => {
    const button = document.querySelector('#load-video');
    const viewer = document.querySelector('#viewer');
    button.hidden = false;
    button.onclick = () => {
        if (viewer.firstChild) {
            viewer.replaceChildren();
            button.textContent = '▶ Cargar video';
            return;
        }
        const frame = document.createElement('iframe');
        frame.title = @json($video['title']);
        frame.src = 'https://www.youtube-nocookie.com/embed/{{ $video['id'] }}?cc_load_policy=1&cc_lang_pref=es&hl=es';
        frame.referrerPolicy = 'strict-origin-when-cross-origin';
        frame.allowFullscreen = true;
        frame.style.cssText = 'border:0;display:block;width:100%;aspect-ratio:16/9;min-height:210px;margin-top:1rem;border-radius:1rem';
        viewer.append(frame);
        button.textContent = 'Cerrar video';
        frame.focus();
    };
})();
</script>
