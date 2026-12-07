'use strict';

const siteHeader = document.querySelector('.site-header');
if (siteHeader) {
    const fadeDistance = 112;
    let previousProgress = -1;

    const updateHeader = () => {
        const distance = Math.max(0, window.scrollY);
        const progress = Math.min(distance / fadeDistance, 1);
        if (progress === previousProgress) return;
        previousProgress = progress;

        // Ease both ends of the scroll range so the colors blend in and out gently.
        const opacity = progress * progress * (3 - 2 * progress);
        siteHeader.style.setProperty('--header-scroll-opacity', opacity.toFixed(3));
        siteHeader.classList.toggle('is-scrolled', distance > 4);
    };

    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });
    window.addEventListener('pageshow', updateHeader);
}

const navButton = document.querySelector('.nav-toggle');
const navigation = document.getElementById('navigasi');
if (navButton && navigation) {
    const setMenu = (open) => {
        navButton.setAttribute('aria-expanded', String(open));
        navigation.hidden = !open;
    };

    navButton.hidden = false;
    setMenu(false);
    navButton.addEventListener('click', () => setMenu(navButton.getAttribute('aria-expanded') !== 'true'));
    navigation.addEventListener('click', (event) => {
        const link = event.target.closest('a');
        if (!link) return;

        const target = new URL(link.href);
        if (target.pathname === location.pathname && target.search === location.search) setMenu(false);
    });
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) setMenu(false);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && navButton.getAttribute('aria-expanded') === 'true') {
            setMenu(false);
            navButton.focus();
        }
    });
}

const pageContent = document.getElementById('konten');
if (navigation && pageContent && typeof pageContent.animate === 'function') {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const transitionKey = 'paguyangan-section-transition';
    const duration = 250;
    let moving = false;
    let animations = [];

    try {
        const pending = JSON.parse(sessionStorage.getItem(transitionKey));
        sessionStorage.removeItem(transitionKey);
        if (pending?.url === location.href && Date.now() - pending.time < 4000 && !reducedMotion.matches) {
            pageContent.animate([{ opacity: 0.45, transform: 'translateY(6px)' }, { opacity: 1, transform: 'none' }], {
                duration: 230,
                easing: 'ease-out',
            });
        }
    } catch {
        // Navigation also works when session storage is unavailable.
    }

    navigation.addEventListener('click', (event) => {
        const link = event.target.closest('a[data-section-link]');
        if (!link || reducedMotion.matches || event.defaultPrevented || event.button !== 0 ||
            event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;

        const target = new URL(link.href);
        if (target.origin !== location.origin ||
            (target.pathname === location.pathname && target.search === location.search)) return;

        event.preventDefault();
        if (moving) return;
        moving = true;
        navigation.classList.add('is-transitioning');

        const indicator = navigation.querySelector('.nav-indicator');
        if (indicator) {
            const start = indicator.getBoundingClientRect();
            const end = link.getBoundingClientRect();
            if (start.width && start.height && end.width && end.height) {
                animations.push(indicator.animate([
                    { transform: 'none', width: `${start.width}px`, height: `${start.height}px` },
                    { transform: `translate(${end.left - start.left}px, ${end.top - start.top}px)`, width: `${end.width}px`, height: `${end.height}px` },
                ], { duration, easing: 'cubic-bezier(.2, .75, .25, 1)', fill: 'forwards' }));
            }
        }

        animations.push(pageContent.animate([{ opacity: 1 }, { opacity: 0.55 }], {
            duration,
            easing: 'ease-in-out',
            fill: 'forwards',
        }));

        window.setTimeout(() => {
            try {
                sessionStorage.setItem(transitionKey, JSON.stringify({ url: target.href, time: Date.now() }));
            } catch {
                // The outgoing animation does not require session storage.
            }
            location.assign(target.href);
        }, duration + 20);
    });

    window.addEventListener('pageshow', (event) => {
        if (!event.persisted) return;
        animations.forEach((animation) => animation.cancel());
        animations = [];
        moving = false;
        navigation.classList.remove('is-transitioning');
    });
}

const share = document.querySelector('[data-share]');
if (share) {
    const message = document.querySelector('[data-share-message]');
    share.hidden = false;
    share.addEventListener('click', async () => {
        try {
            if (navigator.share) {
                await navigator.share({ title: document.title, url: location.href });
                return;
            }
            if (navigator.clipboard) {
                await navigator.clipboard.writeText(location.href);
                message.textContent = 'Tautan wisata disalin.';
                return;
            }
        } catch (error) {
            if (error.name === 'AbortError') return;
        }
        message.textContent = 'Salin tautan dari bilah alamat atau dari teks ini: ' + location.href;
    });
}

const photoInput = document.getElementById('photo');
if (photoInput) {
    const preview = document.querySelector('[data-photo-preview]');
    const errorMessage = document.querySelector('[data-photo-error]');
    const previewImage = preview.querySelector('img');
    let objectUrl;

    photoInput.addEventListener('change', () => {
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        previewImage.removeAttribute('src');
        preview.hidden = true;
        errorMessage.hidden = true;
        photoInput.setCustomValidity('');
        const photo = photoInput.files[0];
        if (!photo) return;

        if (!['image/jpeg', 'image/png', 'image/webp'].includes(photo.type) || photo.size > 2 * 1024 * 1024) {
            const error = 'Gunakan foto JPEG, PNG, atau WebP berukuran maksimal 2 MB.';
            photoInput.setCustomValidity(error);
            errorMessage.textContent = error;
            errorMessage.hidden = false;
            return;
        }
        objectUrl = URL.createObjectURL(photo);
        previewImage.src = objectUrl;
        preview.hidden = false;
    });
}

document.querySelectorAll('[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});

// Keep fragment navigation, focus and browser history native.
if (typeof window.Lenis === 'function') {
    new window.Lenis({
        autoRaf: true,
        anchors: false,
        syncTouch: false,
        allowNestedScroll: true,
        stopInertiaOnNavigate: true,
    });
}

if (pageContent && typeof window.IntersectionObserver === 'function' &&
    typeof window.Motion?.inView === 'function' && typeof window.Motion?.animateMini === 'function') {
    const motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');
    const cards = pageContent.querySelectorAll('.destination-card, .services-grid > a, .stats-grid > div, .public-reports .report-row');
    const activeReveals = new Set();
    let stopObserving;

    const updateCardMotion = () => {
        if (motionPreference.matches) {
            stopObserving?.();
            stopObserving = undefined;
            activeReveals.forEach((animation) => animation.complete());
            return;
        }

        const remainingCards = Array.from(cards).filter((card) => !card.hasAttribute('data-motion-revealed'));
        if (!remainingCards.length || stopObserving) return;
        stopObserving = window.Motion.inView(remainingCards, (card) => {
            card.setAttribute('data-motion-revealed', '');
            if (card.matches(':target, :focus-within')) return;

            const animation = window.Motion.animateMini(card, {
                opacity: [0.85, 1],
                transform: ['translateY(10px)', 'none'],
            }, {
                duration: 0.38,
                ease: [0.2, 0.75, 0.25, 1],
            });
            activeReveals.add(animation);
            animation.then(() => activeReveals.delete(animation));
        });
    };

    updateCardMotion();
    motionPreference.addEventListener('change', updateCardMotion);
}

document.querySelectorAll('[data-gallery]').forEach((gallery) => {
    const slides = Array.from(gallery.querySelectorAll('.gallery-slide, .hero-slide'));
    if (slides.length < 2) return;

    const dots = Array.from(gallery.querySelectorAll('[data-gallery-dot]'));
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const interval = Number(gallery.dataset.galleryInterval || 6000);
    let index = 0;
    let timer;
    let visible = true;

    const render = () => {
        slides.forEach((slide, position) => {
            const active = position === index;
            slide.classList.toggle('is-active', active);
            if (active) slide.removeAttribute('aria-hidden');
            else slide.setAttribute('aria-hidden', 'true');
        });
        dots.forEach((dot, position) => {
            const active = position === index;
            dot.classList.toggle('is-active', active);
            if (active) dot.setAttribute('aria-current', 'true');
            else dot.removeAttribute('aria-current');
        });
    };

    const go = (target) => {
        index = (target + slides.length) % slides.length;
        render();
    };

    const stop = () => {
        if (timer) {
            window.clearInterval(timer);
            timer = undefined;
        }
    };

    const start = () => {
        stop();
        if (reduceMotion.matches || !visible || document.hidden) return;
        timer = window.setInterval(() => go(index + 1), interval);
    };

    gallery.querySelector('[data-gallery-prev]')?.addEventListener('click', () => {
        go(index - 1);
        start();
    });
    gallery.querySelector('[data-gallery-next]')?.addEventListener('click', () => {
        go(index + 1);
        start();
    });
    dots.forEach((dot) => dot.addEventListener('click', () => {
        go(Number(dot.dataset.galleryDot));
        start();
    }));

    gallery.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            go(index - 1);
            start();
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            go(index + 1);
            start();
        }
    });

    let startX = null;
    let startY = null;
    gallery.addEventListener('pointerdown', (event) => {
        if (event.pointerType === 'mouse' && event.button !== 0) return;
        startX = event.clientX;
        startY = event.clientY;
    });
    gallery.addEventListener('pointerup', (event) => {
        if (startX === null) return;
        const deltaX = event.clientX - startX;
        const deltaY = event.clientY - startY;
        startX = null;
        startY = null;
        if (Math.abs(deltaX) > 40 && Math.abs(deltaX) > Math.abs(deltaY)) {
            go(deltaX < 0 ? index + 1 : index - 1);
            start();
        }
    });
    gallery.addEventListener('pointercancel', () => {
        startX = null;
        startY = null;
    });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) stop();
        else start();
    });
    reduceMotion.addEventListener('change', start);

    if ('IntersectionObserver' in window) {
        new IntersectionObserver((entries) => {
            visible = entries[0].isIntersecting;
            start();
        }, { threshold: 0.25 }).observe(gallery);
    } else {
        start();
    }

    render();
    start();
});

document.querySelectorAll('[data-population-chart]').forEach((chart) => {
    const donut = chart.querySelector('[data-population-donut]');
    const slices = Array.from(chart.querySelectorAll('[data-population-count]'));
    const total = slices.reduce((sum, slice) => sum + Number(slice.dataset.populationCount), 0);
    if (!donut || total <= 0) return;

    let cumulative = 0;
    const stops = slices.map((slice) => {
        const color = window.getComputedStyle(slice).getPropertyValue('--slice-color').trim();
        const start = cumulative / total * 100;
        cumulative += Number(slice.dataset.populationCount);
        const end = cumulative / total * 100;
        return `${color} ${start}% ${end}%`;
    });

    donut.style.setProperty('--population-chart-fill', `conic-gradient(${stops.join(', ')})`);
    donut.hidden = false;
});
