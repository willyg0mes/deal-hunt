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

window.DealHuntImages = {
    hydrate(root = document) {
        root.querySelectorAll('.dh-img-shell img').forEach((img) => {
            const ready = () => {
                img.classList.add('is-ready');
                img.parentElement?.classList.remove('is-loading');
            };
            if (img.complete && img.naturalWidth > 0) {
                ready();
            } else {
                img.addEventListener('load', ready, { once: true });
                img.addEventListener('error', ready, { once: true });
            }
        });
    },
};

window.DealHuntHoverPreview = {
    cache: new Map(),
    panel: null,
    video: null,
    poster: null,
    titleEl: null,
    descEl: null,
    tagsEl: null,
    metaEl: null,
    activeCard: null,
    openTimer: null,
    closeTimer: null,
    enabled() {
        return window.matchMedia('(hover: hover) and (pointer: fine) and (min-width: 900px)').matches;
    },
    ensurePanel() {
        if (this.panel) return this.panel;
        const el = document.createElement('div');
        el.id = 'dh-hover-preview';
        el.className = 'dh-hover-preview';
        el.hidden = true;
        el.innerHTML = `
            <div class="dh-hover-preview__media">
                <img class="dh-hover-preview__poster" alt="" />
                <video class="dh-hover-preview__video" muted loop playsinline preload="metadata"></video>
                <div class="dh-hover-preview__loading">Carregando prévia…</div>
            </div>
            <div class="dh-hover-preview__body">
                <p class="dh-hover-preview__title"></p>
                <p class="dh-hover-preview__desc"></p>
                <div class="dh-hover-preview__tags"></div>
                <p class="dh-hover-preview__meta"></p>
            </div>
        `;
        document.body.appendChild(el);
        this.panel = el;
        this.video = el.querySelector('.dh-hover-preview__video');
        this.poster = el.querySelector('.dh-hover-preview__poster');
        this.titleEl = el.querySelector('.dh-hover-preview__title');
        this.descEl = el.querySelector('.dh-hover-preview__desc');
        this.tagsEl = el.querySelector('.dh-hover-preview__tags');
        this.metaEl = el.querySelector('.dh-hover-preview__meta');
        this.loadingEl = el.querySelector('.dh-hover-preview__loading');

        el.addEventListener('mouseenter', () => this.clearClose());
        el.addEventListener('mouseleave', () => this.scheduleClose());
        return el;
    },
    clearOpen() {
        if (this.openTimer) {
            clearTimeout(this.openTimer);
            this.openTimer = null;
        }
    },
    clearClose() {
        if (this.closeTimer) {
            clearTimeout(this.closeTimer);
            this.closeTimer = null;
        }
    },
    scheduleClose() {
        this.clearClose();
        this.closeTimer = setTimeout(() => this.hide(), 120);
    },
    stopVideo() {
        if (!this.video) return;
        this.video.pause();
        this.video.removeAttribute('src');
        this.video.querySelectorAll('source').forEach((s) => s.remove());
        this.video.load();
        this.video.classList.remove('is-playing');
    },
    hide() {
        this.clearOpen();
        this.clearClose();
        this.activeCard = null;
        if (!this.panel) return;
        this.panel.hidden = true;
        this.panel.classList.remove('is-visible');
        this.stopVideo();
    },
    position(card) {
        const panel = this.ensurePanel();
        const rect = card.getBoundingClientRect();
        const gap = 14;
        const width = Math.min(340, window.innerWidth - 24);
        panel.style.width = `${width}px`;

        let left = rect.right + gap;
        if (left + width > window.innerWidth - 12) {
            left = rect.left - width - gap;
        }
        if (left < 12) {
            left = Math.max(12, (window.innerWidth - width) / 2);
        }

        const panelHeight = panel.offsetHeight || 360;
        let top = rect.top + window.scrollY;
        const maxTop = window.scrollY + window.innerHeight - panelHeight - 12;
        top = Math.min(Math.max(top, window.scrollY + 12), maxTop);

        panel.style.left = `${left}px`;
        panel.style.top = `${top}px`;
    },
    render(data, loading = false) {
        const panel = this.ensurePanel();
        this.loadingEl.hidden = !loading;
        this.titleEl.textContent = data.title || '';
        this.descEl.textContent = data.short_description || 'Sem descrição disponível.';
        this.descEl.hidden = false;
        this.tagsEl.innerHTML = '';
        (data.genres || []).forEach((g) => {
            const tag = document.createElement('span');
            tag.textContent = g;
            this.tagsEl.appendChild(tag);
        });
        const bits = [];
        if (data.store) bits.push(data.store);
        if (data.discount > 0) bits.push(`-${data.discount}%`);
        this.metaEl.textContent = bits.join(' · ');

        this.poster.src = data.image || '';
        this.poster.hidden = !data.image;
        this.stopVideo();

        if (!loading && data.video && (data.video.webm || data.video.mp4)) {
            if (data.video.webm) {
                const s = document.createElement('source');
                s.src = data.video.webm;
                s.type = 'video/webm';
                this.video.appendChild(s);
            }
            if (data.video.mp4) {
                const s = document.createElement('source');
                s.src = data.video.mp4;
                s.type = 'video/mp4';
                this.video.appendChild(s);
            }
            if (data.video.poster) {
                this.video.poster = data.video.poster;
            }
            this.video.load();
            const play = this.video.play();
            if (play && typeof play.catch === 'function') {
                play.catch(() => {});
            }
            this.video.classList.add('is-playing');
        }

        panel.hidden = false;
        requestAnimationFrame(() => panel.classList.add('is-visible'));
    },
    async showFor(card) {
        if (!this.enabled()) return;
        const catalog = card.closest('[data-catalog-root]');
        if (catalog?.dataset?.layout === 'list') return;

        const url = card.getAttribute('data-preview-url');
        if (!url) return;

        this.activeCard = card;
        this.ensurePanel();
        this.position(card);
        this.render(
            {
                title: card.getAttribute('data-preview-title') || '',
                image: card.querySelector('img')?.currentSrc || card.querySelector('img')?.src || '',
                short_description: 'Carregando…',
                genres: [],
            },
            true
        );

        try {
            let data = this.cache.get(url);
            if (!data) {
                const res = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                });
                if (!res.ok) throw new Error('preview failed');
                data = await res.json();
                this.cache.set(url, data);
            }
            if (this.activeCard !== card) return;
            this.render(data, false);
            this.position(card);
        } catch (_) {
            if (this.activeCard !== card) return;
            this.render(
                {
                    title: card.getAttribute('data-preview-title') || '',
                    image: card.querySelector('img')?.currentSrc || '',
                    short_description: 'Prévia indisponível no momento.',
                    genres: [],
                },
                false
            );
        }
    },
    bind(root = document) {
        root.querySelectorAll('[data-hover-preview]').forEach((card) => {
            if (card.dataset.hoverBound === '1') return;
            card.dataset.hoverBound = '1';
            card.addEventListener('mouseenter', () => {
                if (!this.enabled()) return;
                this.clearClose();
                this.clearOpen();
                this.openTimer = setTimeout(() => this.showFor(card), 320);
            });
            card.addEventListener('mouseleave', () => {
                this.clearOpen();
                this.scheduleClose();
            });
        });
    },
};

document.addEventListener('DOMContentLoaded', () => {
    window.DealHuntCatalog.apply();
    window.DealHuntImages.hydrate();
    window.DealHuntHoverPreview.bind();
});

document.addEventListener('scroll', () => {
    if (window.DealHuntHoverPreview?.activeCard) {
        window.DealHuntHoverPreview.hide();
    }
}, { passive: true });

Alpine.start();


