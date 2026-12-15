# Daou Textile — Couverture mode clair

Image affichée à l'ouverture de la page d'accueil, sur fond **Sable `#E2DCCE`**, avec un motif damassé de bazin et le logo en couleur.

## Contenu

| Dossier | Contenu | Quand l'utiliser |
|---|---|---|
| `desktop/` | Couverture avec logo, format 16:9 (1280, 1920, 2560 px) | Écrans ≥ 768 px |
| `mobile/` | Couverture avec logo, format 4:5 (720, 1080, 1440 px) | Écrans < 768 px |
| `fond/` | Le même fond **sans logo** (desktop + mobile) | Si le logo et le texte sont en HTML par-dessus |
| `integration/` | Composant Blade, CSS, configuration Tailwind | Intégration Laravel |

Chaque image existe en **WebP** (format principal, 50 à 150 Ko) et en **JPG** (secours pour les anciens navigateurs).
Le navigateur charge seulement la taille adaptée à l'écran (`srcset`) : 720 px sur un petit téléphone, 2560 px sur un écran Retina.

## Couleurs

| Nom | Hex | Usage |
|---|---|---|
| Sable | `#E2DCCE` | Fond de la couverture et des sections claires |
| Sable foncé | `#CFC6B2` | Bordures, séparateurs |
| Rouge Daou | `#EE3338` | Accents, survol des boutons |
| Noir Daou | `#111111` | Textes, boutons |

## Intégration Laravel

1. Copier `desktop/`, `mobile/` et `fond/` dans `public/images/cover/`.
2. Copier `integration/hero-cover.blade.php` dans `resources/views/components/`.
3. Importer `integration/cover.css` après `web/brand.css` (ou reprendre les classes en Tailwind).
4. Dans la page d'accueil :

```blade
{{-- Image avec logo intégré --}}
<x-hero-cover />

{{-- Fond seul + logo SVG et texte en HTML (meilleur pour le référencement) --}}
<x-hero-cover :overlay="true">
    <a href="#catalogue" class="dt-btn">Voir les tissus</a>
</x-hero-cover>
```

Pour la variante `:overlay="true"`, copier aussi `svg/vertical/daou-logo-vertical-couleur.svg` du kit logo dans `public/images/logo/`.

### Tailwind v4 (`resources/css/app.css`)

```css
@theme {
  --color-daou-red: #EE3338;
  --color-daou-red-dark: #C9252A;
  --color-daou-black: #111111;
  --color-daou-sable: #E2DCCE;
  --color-daou-sable-dark: #CFC6B2;
}
```

## Bonnes pratiques

- Ne jamais mettre `loading="lazy"` sur la couverture : elle est visible tout de suite et doit se charger en priorité (`fetchpriority="high"`, déjà dans le composant).
- Garder `background-color: #E2DCCE` sur la section : la couleur s'affiche pendant que l'image charge, sans flash blanc.
- Le texte écrit dans l'image n'est pas lu par Google ni par les lecteurs d'écran. Le composant ajoute un `<h1>` caché (variante avec logo) ou un vrai `<h1>` visible (variante `overlay`).
- Mise en cache conseillée côté serveur pour `/images/cover/` : `Cache-Control: public, max-age=31536000, immutable`. Renommer le fichier si l'image change.
