/**
 * Visionneuse photo : un clic sur [data-zoom-index] ouvre <dialog id="zoom"> sur cette photo ;
 * on glisse ensuite entre les photos. Fond, bouton ✕ ou Échap pour fermer.
 */
const zoomDialog = document.getElementById('zoom');

if (zoomDialog) {
    const track = zoomDialog.querySelector('[data-zoom-track]');
    const counter = zoomDialog.querySelector('[data-zoom-counter]');

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-zoom-index]');

        if (!trigger) {
            return;
        }

        zoomDialog.showModal();
        track.scrollTo({ left: Number(trigger.dataset.zoomIndex) * track.clientWidth, behavior: 'instant' });
    });

    track.addEventListener('scroll', () => {
        counter.textContent = String(Math.round(track.scrollLeft / track.clientWidth) + 1);
    }, { passive: true });

    zoomDialog.addEventListener('click', (event) => {
        if (event.target.tagName === 'FIGURE') {
            zoomDialog.close();
        }
    });
}

/**
 * Contenus externes chargés au clic (composant <x-click-to-load>) : remplace le bouton par l'iframe.
 */
const loadEmbed = (trigger) => {
    const iframe = document.createElement('iframe');
    iframe.src = trigger.dataset.embedSrc;
    iframe.title = trigger.dataset.embedTitle ?? '';
    iframe.className = 'absolute inset-0 size-full border-0';
    iframe.loading = 'lazy';
    iframe.referrerPolicy = 'strict-origin-when-cross-origin';

    if (trigger.dataset.embedAllow) {
        iframe.allow = trigger.dataset.embedAllow;
        iframe.allowFullscreen = true;
    }

    trigger.replaceWith(iframe);

    return iframe;
};

document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-embed-src]');

    if (trigger) {
        loadEmbed(trigger);
    }
});

/**
 * Vidéos hébergées [data-autoplay-video] : lues sans le son et en boucle quand elles sont à l'écran,
 * en pause sinon (preload="none" : rien n'est téléchargé avant). Le son se remet avec les contrôles.
 * En mode économie de données, la lecture attend le toucher du visiteur.
 */
const autoplayVideos = document.querySelectorAll('[data-autoplay-video]');

if (autoplayVideos.length > 0 && 'IntersectionObserver' in window && !navigator.connection?.saveData) {
    const videoObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.play().catch(() => {});
            } else {
                entry.target.pause();
            }
        });
    }, { threshold: 0.5 });

    autoplayVideos.forEach((video) => videoObserver.observe(video));
}

/**
 * Apparition lente des blocs [data-reveal] quand ils entrent à l'écran.
 * Les éléments de composants Livewire n'en portent pas (le re-rendu retirerait la classe).
 */
const revealTargets = document.querySelectorAll('[data-reveal]');

if ('IntersectionObserver' in window && revealTargets.length > 0) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

    revealTargets.forEach((element) => observer.observe(element));
} else {
    revealTargets.forEach((element) => element.classList.add('is-visible'));
}

/**
 * Galerie produit : compteur « 1 / 3 » mis à jour pendant le défilement au doigt.
 */
document.querySelectorAll('[data-gallery]').forEach((gallery) => {
    const counter = document.querySelector(gallery.dataset.gallery);

    if (!counter) {
        return;
    }

    gallery.addEventListener('scroll', () => {
        const index = Math.round(gallery.scrollLeft / gallery.clientWidth) + 1;
        counter.textContent = String(index);
    }, { passive: true });
});

/**
 * En-tête superposé : devient opaque dès que la page défile.
 */
const overlayHeader = document.querySelector('.site-header[data-overlay]');

if (overlayHeader) {
    const update = () => overlayHeader.classList.toggle('is-scrolled', window.scrollY > 24);
    update();
    window.addEventListener('scroll', update, { passive: true });
}

/**
 * Fiche produit (mobile) : la barre de commande fixe apparaît quand le bouton principal
 * n'est pas à l'écran ; le bouton WhatsApp flottant s'efface pendant ce temps.
 */
const orderBar = document.querySelector('[data-order-bar]');
const orderButton = document.querySelector('[data-order-button]');

if (orderBar && orderButton && 'IntersectionObserver' in window) {
    orderBar.classList.remove('hidden');

    new IntersectionObserver(([entry]) => {
        const showBar = !entry.isIntersecting;
        orderBar.classList.toggle('translate-y-full', !showBar);
        document.body.classList.toggle('order-bar-visible', showBar);
    }).observe(orderButton);
}

/**
 * Barre de progression sous l'en-tête : part du défilement de la page, de 0 à 1.
 */
const scrollProgress = document.querySelector('[data-scroll-progress]');

if (scrollProgress) {
    let frameRequested = false;

    const updateProgress = () => {
        const scrollable = document.documentElement.scrollHeight - window.innerHeight;
        const progress = scrollable > 0 ? Math.min(window.scrollY / scrollable, 1) : 0;
        scrollProgress.style.transform = `scaleX(${progress})`;
        frameRequested = false;
    };

    const requestUpdate = () => {
        if (!frameRequested) {
            frameRequested = true;
            requestAnimationFrame(updateProgress);
        }
    };

    updateProgress();
    window.addEventListener('scroll', requestUpdate, { passive: true });
    window.addEventListener('resize', requestUpdate, { passive: true });
}
