/**
 * Transition AJAX garde (/) ↔ /homesite + History API.
 * Retour vers la garde uniquement via [data-homesite-back] (top nav / logo).
 */
import '../css/homesite.css';

const PARTIAL_HEADER = { 'X-Brightshell-Partial': '1', Accept: 'text/html' };
const WHEEL_THRESHOLD = 48;
const TOUCH_THRESHOLD = 72;
const TRANSITION_MS = 520;

function homesiteUrl(hash = '') {
    const base = document.body?.dataset?.brightshellHomesiteUrl || '/homesite';
    if (!hash) {
        return base;
    }
    return `${base}#${hash.replace(/^#/, '')}`;
}

function homeUrl() {
    return document.body?.dataset?.brightshellHomeUrl || '/';
}

function contactUrl() {
    return document.body?.dataset?.brightshellContactUrl || '/contact';
}

function cvUrl() {
    return document.body?.dataset?.brightshellCvUrl || '/cv';
}

function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function scrollToHash(hash) {
    if (!hash) {
        return;
    }
    const id = hash.replace(/^#/, '');
    const el = document.getElementById(id);
    if (el) {
        el.scrollIntoView({ behavior: prefersReducedMotion() ? 'auto' : 'smooth', block: 'start' });
    }
}

function isHomesitePath() {
    return location.pathname.includes('homesite');
}

/** Rester sur /homesite : un #apps ne doit pas être pris pour un retour vers /. */
function stayOnHomesiteHistory() {
    if (!isHomesitePath()) {
        return false;
    }
    if (location.hash) {
        scrollToHash(location.hash);
    }
    return true;
}

async function fetchHomesitePartial() {
    const res = await fetch(`${homesiteUrl()}?partial=1`, {
        headers: PARTIAL_HEADER,
        credentials: 'same-origin',
    });
    if (!res.ok) {
        throw new Error(`homesite partial ${res.status}`);
    }
    return res.text();
}

function ensureStage() {
    let stage = document.querySelector('[data-home-gate-stage]');
    if (stage) {
        return stage;
    }

    const main = document.querySelector('main');
    if (!main) {
        return null;
    }

    stage = document.createElement('div');
    stage.className = 'home-gate-stage';
    stage.dataset.homeGateStage = '';
    while (main.firstChild) {
        stage.appendChild(main.firstChild);
    }
    main.appendChild(stage);
    return stage;
}

function bindHomesiteInteractions(root) {
    root.querySelectorAll('[data-homesite-back]').forEach((el) => {
        el.addEventListener('click', (event) => {
            event.preventDefault();
            window.location.assign(homeUrl());
        });
    });

    bindHomesiteFx(root);
    bindHomesiteHashLinks(root);
}

function bindHomesiteHashLinks(root) {
    root.querySelectorAll('a[href^="#"]').forEach((el) => {
        if (el.dataset.homesiteHashBound === '1') {
            return;
        }
        el.dataset.homesiteHashBound = '1';
        el.addEventListener('click', (event) => {
            const hash = el.getAttribute('href') || '';
            const id = hash.replace(/^#/, '');
            if (!id || !document.getElementById(id)) {
                return;
            }
            event.preventDefault();
            if (window.matchMedia('(max-width: 768px)').matches) {
                document.querySelector('.nav-menu[open]')?.removeAttribute('open');
            }
            if (location.hash !== `#${id}`) {
                history.pushState({ homesite: true }, '', homesiteUrl(id));
            }
            scrollToHash(hash);
        });
    });
}

/** Chaque zone décorative ne tourne que lorsqu’elle est visible : couche composite isolée. */
function bindHomesiteFx(root) {
    const zones = root.querySelectorAll('.homesite-apps-stage, .homesite-reveal, .homesite-partner__card');
    if (!zones.length || typeof IntersectionObserver === 'undefined' || prefersReducedMotion()) {
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            entry.target.classList.toggle('homesite-fx-off', !entry.isIntersecting);
        });
    }, { rootMargin: '160px 0px' });

    zones.forEach((zone) => observer.observe(zone));
}

function swapTopNavForHomesite() {
    const links = document.querySelector('[data-site-top-nav-links]');
    const logoLink = document.querySelector('[data-site-top-nav] .nav-logo a');

    if (logoLink) {
        logoLink.setAttribute('data-homesite-back', '');
        logoLink.setAttribute('href', homeUrl());
    }

    if (!links) {
        return;
    }

    const authNodes = [...links.querySelectorAll('[data-nav-auth]')];
    links.innerHTML = `
        <li><a href="${homeUrl()}" data-homesite-back>Accueil</a></li>
        <li><a href="#apps">Apps</a></li>
        <li><a href="#realisations">Réalisations</a></li>
        <li><a href="${cvUrl()}">CV</a></li>
        <li><a href="${contactUrl()}" class="nav-link-btn nav-link-btn--primary">Contact</a></li>
    `;
    authNodes.forEach((node) => links.appendChild(node));

    bindHomesiteInteractions(document.querySelector('[data-site-top-nav]') || document);
}

async function enterHomesite({ hash = '', push = true } = {}) {
    if (document.body.classList.contains('home-gate-busy')) {
        return;
    }

    const stage = ensureStage();
    if (!stage) {
        window.location.assign(homesiteUrl(hash));
        return;
    }

    document.body.classList.add('home-gate-busy');

    try {
        const html = await fetchHomesitePartial();
        const incoming = document.createElement('div');
        incoming.className = 'homesite-panel';
        incoming.dataset.homesitePanel = '';
        incoming.innerHTML = html;

        const gatePanel = stage.querySelector('[data-home-gate-panel]');
        stage.appendChild(incoming);
        void incoming.offsetHeight;

        document.body.classList.add('home-gate-transitioning');
        if (gatePanel) {
            gatePanel.classList.add('home-gate-exit');
        }
        incoming.classList.add('homesite-enter');

        const finish = () => {
            if (gatePanel) {
                gatePanel.remove();
            }
            incoming.classList.remove('homesite-enter');
            incoming.classList.add('homesite-panel--settled');
            stage.classList.add('home-gate-stage--settled');
            document.body.classList.remove('home-vitrine', 'home-vitrine--immersive', 'home-gate-transitioning');
            document.body.classList.add('homesite-page', 'vitrine-top-chrome');
            document.querySelectorAll('.context-menu').forEach((node) => node.remove());
            if (window.matchMedia('(max-width: 768px)').matches) {
                document.querySelector('.nav-menu[open]')?.removeAttribute('open');
            }
            swapTopNavForHomesite();
            bindHomesiteInteractions(incoming);
            document.body.classList.remove('home-gate-busy');

            if (push) {
                history.pushState({ homesite: true }, '', homesiteUrl(hash));
            }

            if (hash) {
                requestAnimationFrame(() => scrollToHash(hash));
            }
        };

        if (prefersReducedMotion()) {
            finish();
            return;
        }

        window.setTimeout(finish, TRANSITION_MS);
    } catch {
        document.body.classList.remove('home-gate-busy', 'home-gate-transitioning');
        window.location.assign(homesiteUrl(hash));
    }
}

function initGateFromHome() {
    if (!document.body.classList.contains('home-vitrine')) {
        return;
    }

    let locked = false;
    let touchStartY = null;

    const trigger = (hash = '') => {
        if (locked) {
            return;
        }
        locked = true;
        enterHomesite({ hash }).finally(() => {
            locked = false;
        });
    };

    document.querySelectorAll('[data-home-gate-trigger]').forEach((el) => {
        el.addEventListener('click', (event) => {
            if (el.tagName === 'A' || el.tagName === 'BUTTON') {
                event.preventDefault();
            }
            const hash = el.getAttribute('data-home-gate-hash') || '';
            trigger(hash);
        });
    });

    window.addEventListener(
        'wheel',
        (event) => {
            if (document.body.classList.contains('homesite-page') || document.body.classList.contains('home-gate-busy')) {
                return;
            }
            if (event.deltaY > WHEEL_THRESHOLD) {
                event.preventDefault();
                trigger('');
            }
        },
        { passive: false },
    );

    window.addEventListener(
        'touchstart',
        (event) => {
            if (event.touches.length === 1) {
                touchStartY = event.touches[0].clientY;
            }
        },
        { passive: true },
    );

    window.addEventListener(
        'touchend',
        (event) => {
            if (touchStartY === null || document.body.classList.contains('homesite-page')) {
                return;
            }
            const endY = event.changedTouches[0]?.clientY ?? touchStartY;
            const delta = touchStartY - endY;
            touchStartY = null;
            if (delta > TOUCH_THRESHOLD) {
                trigger('');
            }
        },
        { passive: true },
    );

    window.addEventListener('popstate', () => {
        if (stayOnHomesiteHistory()) {
            return;
        }
        if (document.body.classList.contains('homesite-page')) {
            window.location.assign(homeUrl());
        }
    });
}

function initHomesitePage() {
    if (!document.body.classList.contains('homesite-page')) {
        return;
    }

    bindHomesiteInteractions(document);
    if (location.hash) {
        requestAnimationFrame(() => scrollToHash(location.hash));
    }

    window.addEventListener('popstate', () => {
        if (stayOnHomesiteHistory()) {
            return;
        }
        window.location.assign(homeUrl());
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initGateFromHome();
    initHomesitePage();
});
