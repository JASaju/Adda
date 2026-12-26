// Ask before deleting or unfriending (the site's security policy blocks inline scripts).
document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;
    if (message && !window.confirm(message)) event.preventDefault();
});

// Close an open "⋯" menu when clicking elsewhere.
document.addEventListener('click', (event) => {
    document.querySelectorAll('details.menu[open]').forEach((menu) => {
        if (!menu.contains(event.target)) menu.open = false;
    });
});

// Header picture slideshow.
document.querySelectorAll('[data-slides]').forEach((box) => {
    const track = box.querySelector('.slides-track');
    const count = track.children.length;
    if (count < 2) return;
    const go = (step) => {
        const now = Math.round(track.scrollLeft / track.clientWidth);
        track.scrollTo({ left: ((now + step + count) % count) * track.clientWidth, behavior: 'smooth' });
    };
    box.addEventListener('click', (event) => {
        const button = event.target.closest('[data-slide]');
        if (button) go(Number(button.dataset.slide));
    });
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    setInterval(() => {
        if (!box.matches(':hover, :focus-within') && !document.hidden) go(1);
    }, 5000);
});

const navToggle = document.querySelector('.nav-toggle');
const nav = document.querySelector('.site-nav');

navToggle?.addEventListener('click', () => {
    const open = navToggle.getAttribute('aria-expanded') === 'true';
    navToggle.setAttribute('aria-expanded', String(!open));
    nav?.classList.toggle('is-open', !open);
});

document.addEventListener('click', (event) => {
    if (nav?.classList.contains('is-open') && !nav.contains(event.target) && !navToggle?.contains(event.target)) {
        nav.classList.remove('is-open');
        navToggle?.setAttribute('aria-expanded', 'false');
    }
});
