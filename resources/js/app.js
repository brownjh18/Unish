import './bootstrap';
import '../css/theme-overrides.css';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const themeStorageKey = 'unish-theme';
const themeToggle = document.createElement('button');
themeToggle.type = 'button';
themeToggle.className = 'theme-toggle-floating';
themeToggle.setAttribute('aria-pressed', 'false');
themeToggle.innerHTML = `
    <svg class="theme-toggle__icon theme-toggle__icon--moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"></path>
        <path d="M16 3v2M21 8h-2"></path>
    </svg>
    <svg class="theme-toggle__icon theme-toggle__icon--sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="4"></circle>
        <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"></path>
    </svg>
`;

const applyTheme = (theme) => {
    const isDark = theme === 'dark';

    document.documentElement.classList.toggle('dark', isDark);
    document.documentElement.dataset.theme = theme;
    themeToggle.setAttribute('aria-pressed', String(isDark));

    const action = isDark ? 'light' : 'dark';
    themeToggle.setAttribute('aria-label', `Switch to ${action} mode`);
    themeToggle.setAttribute('title', `Switch to ${action} mode`);
};

window.setTheme = (theme) => {
    const nextTheme = theme === 'dark' ? 'dark' : 'light';

    applyTheme(nextTheme);

    try {
        window.localStorage.setItem(themeStorageKey, nextTheme);
        window.localStorage.setItem('theme', nextTheme);
    } catch (error) {
        // The current page still changes theme when storage is unavailable.
    }

    document.dispatchEvent(new CustomEvent('theme-changed', {
        detail: { dark: nextTheme === 'dark' },
    }));
};

window.toggleTheme = () => {
    window.setTheme(document.documentElement.classList.contains('dark') ? 'light' : 'dark');
};

applyTheme(document.documentElement.dataset.theme || 'light');
document.body.append(themeToggle);

themeToggle.addEventListener('click', () => {
    const nextTheme = document.documentElement.classList.contains('dark') ? 'light' : 'dark';

    window.setTheme(nextTheme);
});

const revealTargets = document.querySelectorAll('[data-reveal]');

if (revealTargets.length && 'IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -24px 0px' });

    revealTargets.forEach((target) => {
        target.classList.add('will-reveal');
        revealObserver.observe(target);
    });
}
