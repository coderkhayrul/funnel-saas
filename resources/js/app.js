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
