import * as bootstrap from 'bootstrap';
import Alpine from 'alpinejs';
import Sortable from 'sortablejs';

window.bootstrap = bootstrap;
window.Sortable = Sortable;

// Livewire bundles and boots its own Alpine instance on dashboard/admin pages.
// Boot standalone Alpine.js only when Livewire is not active on the page.
if (!document.documentElement.hasAttribute('data-livewire') && !window.Alpine) {
    window.Alpine = Alpine;
    Alpine.start();
}

// Lightweight GPU-accelerated IntersectionObserver scroll-reveal for storefronts & central pages
const initScrollReveal = () => {
    const targets = document.querySelectorAll('[data-animate="fade-up"]');
    if (!targets.length) {
        return;
    }

    if (!('IntersectionObserver' in window)) {
        targets.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    document.documentElement.classList.add('js-animate-ready');

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                obs.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.08,
        rootMargin: '0px 0px -24px 0px',
    });

    targets.forEach((el) => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight * 0.95) {
            el.classList.add('is-visible');
        } else {
            observer.observe(el);
        }
    });
};

document.addEventListener('DOMContentLoaded', initScrollReveal);
document.addEventListener('livewire:navigated', initScrollReveal);
