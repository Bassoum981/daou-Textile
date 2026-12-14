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
 * Galerie produit : compteur « 1 / 3 », flèches et vignettes synchronisés avec le défilement.
 */
document.querySelectorAll('[data-gallery]').forEach((gallery) => {
    const root = gallery.closest('[data-gallery-root]') ?? document;
    const counter = document.querySelector(gallery.dataset.gallery);
    const thumbs = [...root.querySelectorAll('[data-gallery-thumb]')];
    const previous = root.querySelector('[data-gallery-prev]');
    const next = root.querySelector('[data-gallery-next]');
    const count = gallery.children.length;
    const currentIndex = () => Math.round(gallery.scrollLeft / gallery.clientWidth);
    const goTo = (index) => gallery.scrollTo({ left: Math.max(0, Math.min(index, count - 1)) * gallery.clientWidth, behavior: 'smooth' });

    const sync = () => {
        const index = currentIndex();

        if (counter) {
            counter.textContent = String(index + 1);
        }

        thumbs.forEach((thumb, thumbIndex) => thumb.toggleAttribute('aria-current', thumbIndex === index));

        if (previous && next) {
            previous.disabled = index === 0;
            next.disabled = index === count - 1;
        }
    };

    gallery.addEventListener('scroll', sync, { passive: true });
    thumbs.forEach((thumb) => thumb.addEventListener('click', () => goTo(Number(thumb.dataset.galleryThumb))));
    previous?.addEventListener('click', () => goTo(currentIndex() - 1));
    next?.addEventListener('click', () => goTo(currentIndex() + 1));
});

/**
 * Boutons − / + d'un champ numérique (quantité) : respectent min et max du champ.
 */
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-step]');
    const input = button ? document.getElementById(button.dataset.stepTarget) : null;

    if (!input) {
        return;
    }

    Number(button.dataset.step) > 0 ? input.stepUp() : input.stepDown();
    input.dispatchEvent(new Event('change', { bubbles: true }));
});

/**
 * En-tête superposé : devient opaque dès que la page défile.
 */
const overlayHeader = document.querySelector('.site-header[data-overlay]');

if (overlayHeader) {
    const update = () => {
        const scrolled = window.scrollY > 24;
        overlayHeader.classList.toggle('is-scrolled', scrolled);
        // Efface l'invitation « Défiler » de la couverture.
        document.documentElement.classList.toggle('has-scrolled', scrolled);
    };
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

/**
 * Onglets du catalogue : sur mobile, ramène l'onglet de la collection ouverte dans la zone visible.
 */
const tabs = document.querySelector('[data-tabs]');
const activeTab = tabs?.querySelector('[aria-current]');

if (tabs && activeTab && tabs.scrollWidth > tabs.clientWidth) {
    tabs.scrollLeft = activeTab.offsetLeft - (tabs.clientWidth - activeTab.offsetWidth) / 2;
}

/**
 * Transition de photo entre pages (View Transitions, navigateurs compatibles) : la photo de la carte
 * cliquée devient la première photo de la fiche produit, et inversement au retour.
 * Le nom « produit-photo » doit être unique sur la page : il n'est posé qu'au moment de la navigation.
 */
const PHOTO_TRANSITION = 'produit-photo';
let clickedCard = null;

const clearPhotoNames = () => {
    document.querySelectorAll('[data-vt-card-photo], [data-vt-product-photo]').forEach((photo) => {
        photo.style.viewTransitionName = '';
    });
};

const cardPhotoFor = (url) => {
    const path = new URL(url, window.location.href).pathname;

    return [...document.querySelectorAll('[data-product-card]')]
        .find((card) => card.querySelector('a[href]') && new URL(card.querySelector('a[href]').href).pathname === path)
        ?.querySelector('[data-vt-card-photo]');
};

document.addEventListener('click', (event) => {
    clickedCard = event.target.closest('[data-product-card]');
});

// Page quittée : nomme la photo de départ (carte cliquée, ou photo principale de la fiche).
window.addEventListener('pageswap', (event) => {
    if (!event.viewTransition || !event.activation?.entry?.url) {
        return;
    }

    clearPhotoNames();
    const target = new URL(event.activation.entry.url).pathname;
    const cardLink = clickedCard?.querySelector('a[href]');
    const cardPhoto = cardLink && new URL(cardLink.href).pathname === target ? clickedCard.querySelector('[data-vt-card-photo]') : null;
    const productPhoto = document.querySelector('[data-vt-product-photo]');

    if (cardPhoto) {
        cardPhoto.style.viewTransitionName = PHOTO_TRANSITION;
    } else if (productPhoto && event.activation.navigationType === 'traverse') {
        // Retour arrière depuis une fiche : la photo regagne sa carte.
        productPhoto.style.viewTransitionName = PHOTO_TRANSITION;
    }
});

// Page d'arrivée : nomme la photo correspondante le temps de la transition.
window.addEventListener('pagereveal', (event) => {
    if (!event.viewTransition || !window.navigation?.activation?.from?.url) {
        return;
    }

    const productPhoto = document.querySelector('[data-vt-product-photo]');
    const arrivalPhoto = productPhoto ?? cardPhotoFor(window.navigation.activation.from.url);

    if (arrivalPhoto) {
        arrivalPhoto.style.viewTransitionName = PHOTO_TRANSITION;
        event.viewTransition.finished.finally(clearPhotoNames);
    }
});

// Retour depuis le cache du navigateur : aucun nom ne doit rester posé.
window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        clearPhotoNames();
    }
});
