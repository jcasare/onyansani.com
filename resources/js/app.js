// Mobile navigation
const toggle = document.querySelector('[data-nav-toggle]');
const menu = document.querySelector('[data-nav-menu]');

toggle?.addEventListener('click', () => {
    const open = toggle.getAttribute('aria-expanded') === 'true';
    toggle.setAttribute('aria-expanded', String(!open));
    menu.classList.toggle('hidden', open);
    document.body.classList.toggle('overflow-hidden', !open);
});

// Product gallery: swap the main image when a thumbnail is chosen
document.querySelectorAll('[data-gallery]').forEach((gallery) => {
    const main = gallery.querySelector('[data-gallery-main]');

    gallery.querySelectorAll('[data-gallery-thumb]').forEach((thumb) => {
        thumb.addEventListener('click', () => {
            main.src = thumb.dataset.src;
            gallery.querySelectorAll('[data-gallery-thumb]').forEach((t) => t.setAttribute('aria-current', 'false'));
            thumb.setAttribute('aria-current', 'true');
        });
    });
});

// Lookbook quick-view dialogs
document.querySelectorAll('[data-look-open]').forEach((trigger) => {
    trigger.addEventListener('click', () => document.getElementById(trigger.dataset.lookOpen)?.showModal());
});

document.querySelectorAll('dialog[data-look]').forEach((dialog) => {
    dialog.querySelector('[data-look-close]')?.addEventListener('click', () => dialog.close());

    // Click on the backdrop closes the dialog
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });

    const image = dialog.querySelector('[data-look-image]');
    const label = dialog.querySelector('[data-look-label]');
    const note = dialog.querySelector('[data-look-note]');
    const whatsapp = dialog.querySelector('[data-look-whatsapp]');
    const variations = dialog.querySelectorAll('[data-look-variation]');

    variations.forEach((button) => {
        button.addEventListener('click', () => {
            variations.forEach((b) => b.setAttribute('aria-pressed', 'false'));
            button.setAttribute('aria-pressed', 'true');
            image.src = button.dataset.src;
            if (label) label.textContent = button.dataset.label;
            if (note) note.textContent = button.dataset.note;

            if (whatsapp) {
                const isOriginal = button === variations[0];
                const text = whatsapp.dataset.message + (isOriginal ? '' : ` in "${button.dataset.label}"`);
                whatsapp.href = `${whatsapp.dataset.base}?text=${encodeURIComponent(text)}`;
            }
        });
    });
});

// Open a piece directly from a shared link, e.g. /#look-12
const shared = document.getElementById(decodeURIComponent(window.location.hash.slice(1)));
if (shared?.matches('dialog[data-look]')) shared.showModal();

// Hero carousel: crossfade, auto-advance, pauses on hover/focus, honours reduced motion
document.querySelectorAll('[data-carousel]').forEach((carousel) => {
    const slides = [...carousel.querySelectorAll('[data-slide]')];
    if (slides.length < 2) return;

    const dots = [...carousel.querySelectorAll('[data-carousel-dot]')];
    const toggle = carousel.querySelector('[data-carousel-toggle]');
    const pauseIcon = carousel.querySelector('[data-carousel-pause-icon]');
    const playIcon = carousel.querySelector('[data-carousel-play-icon]');
    const interval = Number(carousel.dataset.interval || 6) * 1000;
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let current = 0;
    let timer = null;
    let paused = reduceMotion;
    let hovering = false;

    const show = (index) => {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            const active = i === current;
            slide.classList.toggle('opacity-0', !active);
            slide.classList.toggle('pointer-events-none', !active);
            slide.toggleAttribute('inert', !active);
            slide.setAttribute('aria-hidden', String(!active));
            slide.querySelector('[data-slide-image]')?.classList.toggle('scale-105', !active);
        });
        dots.forEach((dot, i) => dot.setAttribute('aria-current', String(i === current)));
    };

    const stop = () => { clearInterval(timer); timer = null; };
    const start = () => {
        stop();
        if (!paused && !hovering && !document.hidden) timer = setInterval(() => show(current + 1), interval);
    };
    const setPaused = (value) => {
        paused = value;
        toggle?.setAttribute('aria-label', paused ? 'Play slideshow' : 'Pause slideshow');
        if (pauseIcon) pauseIcon.hidden = paused;
        if (playIcon) playIcon.hidden = !paused;
        start();
    };

    carousel.querySelector('[data-carousel-next]')?.addEventListener('click', () => { show(current + 1); start(); });
    carousel.querySelector('[data-carousel-prev]')?.addEventListener('click', () => { show(current - 1); start(); });
    dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); start(); }));
    toggle?.addEventListener('click', () => setPaused(!paused));

    carousel.addEventListener('mouseenter', () => { hovering = true; stop(); });
    carousel.addEventListener('mouseleave', () => { hovering = false; start(); });
    carousel.addEventListener('focusin', () => { hovering = true; stop(); });
    carousel.addEventListener('focusout', (e) => { if (!carousel.contains(e.relatedTarget)) { hovering = false; start(); } });
    document.addEventListener('visibilitychange', start);

    // Swipe or drag to change slide (touch, mouse and pen). Vertical scrolling still works
    // because the carousel only claims horizontal movement (touch-action: pan-y).
    let startX = null;
    let startY = null;
    let dragged = false;
    carousel.style.touchAction = 'pan-y';
    carousel.querySelectorAll('img').forEach((img) => { img.draggable = false; });

    carousel.addEventListener('pointerdown', (e) => {
        if (e.button !== 0 || e.target.closest('[data-carousel-dot], [data-carousel-prev], [data-carousel-next], [data-carousel-toggle]')) return;
        startX = e.clientX;
        startY = e.clientY;
        dragged = false;
    });
    carousel.addEventListener('pointermove', (e) => {
        if (startX !== null && Math.abs(e.clientX - startX) > 10) {
            dragged = true;
            carousel.classList.add('cursor-grabbing', 'select-none');
        }
    });
    const finish = (e) => {
        if (startX === null) return;
        const dx = e.clientX - startX;
        const dy = e.clientY - startY;
        if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) { show(current + (dx < 0 ? 1 : -1)); start(); }
        startX = null;
        carousel.classList.remove('cursor-grabbing', 'select-none');
    };
    carousel.addEventListener('pointerup', finish);
    carousel.addEventListener('pointercancel', () => { startX = null; carousel.classList.remove('cursor-grabbing', 'select-none'); });
    // A drag that ends on a button or link should not also click it.
    carousel.addEventListener('click', (e) => { if (dragged) { e.preventDefault(); e.stopPropagation(); dragged = false; } }, true);

    show(0);
    setPaused(paused);
});
