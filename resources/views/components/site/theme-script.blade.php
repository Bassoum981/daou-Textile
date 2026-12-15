{{--
    Thème clair / sombre, en tête de <head> pour s'appliquer avant le premier affichage (pas de flash).
    - Sans choix enregistré : le site suit le système (variant dark de resources/css/app.css).
    - Choix enregistré (localStorage « theme », même clé que le back-office Filament) : html.dark ou html.light.
    - Les <source data-dark-source> (logos, couvertures) portent media="(prefers-color-scheme: dark)" :
      quand le thème est forcé, cette condition est remplacée par une condition toujours vraie ou toujours fausse.
    - Le bouton [data-theme-toggle] (components/site/theme-toggle) bascule et mémorise le choix.
    - La bascule est animée : cercle depuis le bouton (voir switchTheme plus bas).
--}}
<script>
    (() => {
        const root = document.documentElement;
        const systemDark = window.matchMedia('(prefers-color-scheme: dark)');
        const darkCondition = '(prefers-color-scheme: dark)';

        root.classList.add('js');

        // Choix de la page en cours, au cas où le stockage est indisponible (navigation privée stricte).
        let pageTheme = null;

        const storedTheme = () => {
            if (pageTheme) {
                return pageTheme;
            }

            try {
                const theme = localStorage.getItem('theme');

                return theme === 'light' || theme === 'dark' ? theme : null;
            } catch {
                return null;
            }
        };

        const isDark = () => (storedTheme() ?? (systemDark.matches ? 'dark' : 'light')) === 'dark';

        const syncSource = (source, forced) => {
            source.dataset.media ??= source.media;
            source.media = forced
                ? source.dataset.media.replace(darkCondition, forced === 'dark' ? '(min-width: 0px)' : '(max-width: 0px)')
                : source.dataset.media;
        };

        const apply = () => {
            const forced = storedTheme();
            const dark = isDark();

            root.classList.toggle('dark', forced === 'dark');
            root.classList.toggle('light', forced === 'light');
            document.querySelectorAll('source[data-dark-source]').forEach((source) => syncSource(source, forced));
            document.querySelectorAll('meta[name="theme-color"]').forEach((meta) => {
                meta.content = dark ? '#111111' : '#e2dcce';
            });
            document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
                button.setAttribute('aria-label', dark ? 'Passer en mode clair' : 'Passer en mode sombre');
            });
        };

        apply();

        // Thème forcé : on corrige les images au fil de la lecture de la page, avant leur affichage.
        if (storedTheme()) {
            const observer = new MutationObserver(() => {
                const forced = storedTheme();
                document.querySelectorAll('source[data-dark-source]:not([data-media])').forEach((source) => syncSource(source, forced));
            });
            observer.observe(root, { childList: true, subtree: true });
            document.addEventListener('DOMContentLoaded', () => observer.disconnect(), { once: true });
        }

        document.addEventListener('DOMContentLoaded', apply, { once: true });
        systemDark.addEventListener('change', apply);
        window.addEventListener('storage', (event) => {
            if (event.key === 'theme') {
                pageTheme = null;
                apply();
            }
        });

        /*
         * Passage d'un mode à l'autre : le nouveau mode s'étend en cercle depuis le bouton (View Transitions,
         * classe .theme-transition de resources/css/app.css). Les images clair/sombre visibles (couverture,
         * logos) sont attendues avant de dévoiler, pour ne jamais montrer une couverture vide.
         * Sans View Transitions : fondu des couleurs (.theme-fade). Mouvement réduit : bascule immédiate.
         */
        let switching = false;

        const visibleThemeImages = () => [...document.querySelectorAll('picture:has(source[data-dark-source]) > img')]
            .filter((image) => {
                const box = image.getBoundingClientRect();

                return box.width > 0 && box.bottom > 0 && box.top < window.innerHeight;
            });

        const imagesReady = (images) => Promise.race([
            Promise.all(images.map((image) => new Promise((resolve) => {
                image.addEventListener('load', () => image.decode().catch(() => {}).then(resolve), { once: true });
                image.addEventListener('error', resolve, { once: true });
            }))),
            new Promise((resolve) => setTimeout(resolve, 600)),
        ]);

        const commit = (theme) => {
            pageTheme = theme;

            try {
                localStorage.setItem('theme', theme);
            } catch {
                // Le choix vaut alors pour cette page seulement.
            }

            apply();
        };

        const switchTheme = (button) => {
            const next = isDark() ? 'light' : 'dark';

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                commit(next);

                return;
            }

            if (!document.startViewTransition) {
                root.classList.add('theme-fade');
                commit(next);
                setTimeout(() => root.classList.remove('theme-fade'), 500);

                return;
            }

            const box = button.getBoundingClientRect();
            const x = box.left + box.width / 2;
            const y = box.top + box.height / 2;
            const radius = Math.hypot(Math.max(x, window.innerWidth - x), Math.max(y, window.innerHeight - y));

            root.style.setProperty('--theme-x', `${x}px`);
            root.style.setProperty('--theme-y', `${y}px`);
            root.style.setProperty('--theme-r', `${radius}px`);
            root.classList.add('theme-transition');
            switching = true;

            const transition = document.startViewTransition(async () => {
                const ready = imagesReady(visibleThemeImages());
                commit(next);
                await ready;
            });

            transition.finished.finally(() => {
                root.classList.remove('theme-transition');
                switching = false;
            });
        };

        document.addEventListener('click', (event) => {
            const button = event.target.closest('[data-theme-toggle]');

            if (button && !switching) {
                switchTheme(button);
            }
        });
    })();
</script>
