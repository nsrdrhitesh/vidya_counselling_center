document.querySelectorAll('[data-initiative-slider]').forEach(slider => {
    const viewport = slider.querySelector('.initiative-viewport');
    const track = viewport.querySelector('.initiative-track');
    const list = track.querySelector('.initiative-list');
    const controls = slider.querySelector('.initiative-controls');
    const pause = controls.querySelector('[data-initiative-pause]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let copy = null;
    let cycle = 0;
    let position = 0;
    let previousTime = 0;
    let manualUntil = 0;
    let pointerDown = false;
    let manuallyPaused = false;
    let visible = !('IntersectionObserver' in window);
    let frame = null;

    function refresh() {
        const overflows = list.scrollWidth > viewport.clientWidth + 1;
        controls.hidden = !overflows;
        const loop = overflows && !reducedMotion.matches && list.children.length > 1;
        pause.hidden = !loop;
        if (loop && !copy) {
            copy = list.cloneNode(true);
            copy.setAttribute('aria-hidden', 'true');
            copy.setAttribute('inert', '');
            track.append(copy);
        } else if (!loop && copy) {
            copy.remove();
            copy = null;
        }
        cycle = copy ? copy.offsetLeft - list.offsetLeft : 0;
        position = viewport.scrollLeft;
        if (visible && cycle && frame === null) {
            frame = requestAnimationFrame(animate);
        }
    }

    function animate(time) {
        frame = null;
        if (!visible || !cycle) {
            previousTime = 0;
            return;
        }
        const elapsed = previousTime ? Math.min(time - previousTime, 50) : 0;
        previousTime = time;
        if (pointerDown || manuallyPaused || time < manualUntil ||
            slider.matches(':hover') || slider.contains(document.activeElement)) {
            position = viewport.scrollLeft;
        } else {
            position = (position + elapsed * .027) % cycle;
            viewport.scrollLeft = position;
        }
        frame = requestAnimationFrame(animate);
    }

    function navigate(direction) {
        const first = list.firstElementChild;
        if (!first) return;
        manualUntil = performance.now() + 2500;
        if (cycle && viewport.scrollLeft >= cycle) viewport.scrollLeft %= cycle;
        const distance = first.getBoundingClientRect().width + parseFloat(getComputedStyle(list).columnGap || 0);
        viewport.scrollBy({left: direction * distance, behavior: reducedMotion.matches ? 'instant' : 'smooth'});
    }

    controls.querySelector('[data-initiative-back]').onclick = () => navigate(-1);
    controls.querySelector('[data-initiative-next]').onclick = () => navigate(1);
    pause.onclick = () => {
        manuallyPaused = !manuallyPaused;
        pause.textContent = manuallyPaused ? 'Resume motion' : 'Pause motion';
    };
    viewport.addEventListener('pointerdown', () => { pointerDown = true; }, {passive: true});
    for (const event of ['pointerup', 'pointercancel']) {
        window.addEventListener(event, () => {
            if (!pointerDown) return;
            pointerDown = false;
            manualUntil = performance.now() + 2500;
        }, {passive: true});
    }
    viewport.addEventListener('wheel', () => { manualUntil = performance.now() + 2500; }, {passive: true});
    reducedMotion.addEventListener('change', refresh);
    new ResizeObserver(refresh).observe(viewport);
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            visible = entry.isIntersecting;
            refresh();
        }).observe(viewport);
    }
    refresh();
});
