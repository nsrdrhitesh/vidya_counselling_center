document.querySelectorAll('[data-initiative-slider]').forEach(slider => {
    const slides = [...slider.querySelectorAll('.initiative-slide')];
    const controls = slider.querySelector('.initiative-controls');
    if (!controls) return;

    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    const pause = controls.querySelector('[data-initiative-pause]');
    const position = controls.querySelector('[data-initiative-position]');
    let index = 0;
    let timer;
    let paused = false;
    let pointer;
    let running = true;

    function canRotate() {
        return running && !paused && !motion.matches && !document.hidden && !pointer &&
            !slider.matches(':hover') && !slider.contains(document.activeElement);
    }

    function schedule() {
        clearTimeout(timer);
        pause.hidden = motion.matches;
        if (canRotate()) {
            timer = setTimeout(() => {
                if (canRotate()) show(1);
            }, 3000);
        }
    }

    function show(step, manual = false) {
        slides[index].hidden = slides[index].inert = true;
        index = (index + step + slides.length) % slides.length;
        slides[index].hidden = slides[index].inert = false;
        position.setAttribute('aria-live', manual ? 'polite' : 'off');
        position.textContent = (index + 1) + ' / ' + slides.length;
        schedule();
    }

    controls.querySelector('[data-initiative-back]').onclick = () => show(-1, true);
    controls.querySelector('[data-initiative-next]').onclick = () => show(1, true);
    pause.onclick = () => {
        paused = !paused;
        pause.textContent = paused ? 'Play' : 'Pause';
        schedule();
    };
    for (const event of ['mouseenter', 'mouseleave', 'focusin']) slider.addEventListener(event, schedule);
    slider.addEventListener('focusout', () => queueMicrotask(schedule));
    slider.addEventListener('pointerdown', event => {
        if (event.pointerType !== 'touch' || event.target.closest('a, button')) return;
        pointer = { id: event.pointerId, x: event.clientX, y: event.clientY };
        schedule();
    });
    slider.addEventListener('pointerup', event => {
        if (pointer?.id !== event.pointerId) return;
        const dx = event.clientX - pointer.x;
        const dy = event.clientY - pointer.y;
        pointer = undefined;
        if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) show(dx < 0 ? 1 : -1, true);
        else schedule();
    });
    slider.addEventListener('pointercancel', () => { pointer = undefined; schedule(); });
    function start() {
        running = true;
        motion.addEventListener('change', schedule);
        document.addEventListener('visibilitychange', schedule);
        schedule();
    }
    window.addEventListener('pagehide', () => {
        running = false;
        pointer = undefined;
        clearTimeout(timer);
        motion.removeEventListener('change', schedule);
        document.removeEventListener('visibilitychange', schedule);
    });
    window.addEventListener('pageshow', start);
    controls.hidden = false;
    start();
});
