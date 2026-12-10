import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

window.DealHuntCatalog = {
    key: 'dhCatalogLayout',
    modes: ['cozy', 'grid', 'list'],
    get() {
        const value = localStorage.getItem(this.key);
        return this.modes.includes(value) ? value : 'grid';
    },
    set(mode) {
        if (!this.modes.includes(mode)) {
            return;
        }
        localStorage.setItem(this.key, mode);
        this.apply();
    },
    apply() {
        const mode = this.get();
        document.querySelectorAll('[data-catalog-root]').forEach((el) => {
            el.dataset.layout = mode;
            el.classList.add('dh-catalog');
            el.classList.remove('dh-catalog--cozy', 'dh-catalog--grid', 'dh-catalog--list');
            el.classList.add(`dh-catalog--${mode}`);
        });
        document.querySelectorAll('[data-catalog-mode]').forEach((btn) => {
            const active = btn.getAttribute('data-catalog-mode') === mode;
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            btn.classList.toggle('is-active', active);
        });
    },
};

document.addEventListener('DOMContentLoaded', () => {
    window.DealHuntCatalog.apply();
});

Alpine.start();

