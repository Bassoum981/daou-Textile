# Daou Textile — Kit logo web

## Couleurs
| Nom | Hex | Usage |
|---|---|---|
| Rouge Daou | `#EE3338` | D du monogramme, accents, filets |
| Noir Daou | `#111111` | T du monogramme, textes |
| Blanc | `#FFFFFF` | Fonds |

Typographies : **Cinzel 600** pour le nom de marque et les titres, **Inter** pour les textes (Google Fonts).
Les textes des SVG/PNG sont vectorisés : aucune police n'est nécessaire pour afficher le logo.

## Quel fichier utiliser ?
| Besoin | Fichier |
|---|---|
| En-tête du site (navbar) | `svg/header/daou-logo-header-couleur.svg` |
| En-tête sur fond sombre | `svg/header/daou-logo-header-negatif.svg` |
| Pied de page, page « À propos » | `svg/horizontal/…` (avec « Bazin · Tissus · Brodé ») |
| Page d'accueil (hero), page de chargement | `svg/vertical/…` |
| Avatar, icône seule, filigrane | `svg/monogramme/…` |
| Onglet navigateur, écran d'accueil mobile | dossier `favicon/` |
| Partage WhatsApp / Facebook | `social/og-image-1200x630.png` |

Variantes : `couleur` (fond clair), `negatif` (fond sombre), `noir` / `blanc` (une seule couleur : tampon, broderie, impression économique).

**SVG en priorité** sur le web (net à toutes les tailles, très léger). Les PNG servent aux e-mails, réseaux sociaux et outils qui ne lisent pas le SVG.

## Intégration (Laravel)
1. Copier le contenu de `favicon/` dans `public/`.
2. Copier `social/og-image-1200x630.png` dans `public/`.
3. Copier `svg/header/` et `svg/horizontal/` dans `public/images/logo/`.
4. Coller `web/head-snippet.html` dans le layout Blade (`<head>`) et remplacer `VOTRE-DOMAINE`.
5. Importer `web/brand.css` (ou reprendre les variables dans `tailwind.config.js`).

## Règles d'usage
- Ne pas déformer, recolorer, ajouter d'ombre ou de contour.
- Zone de protection : laisser autour du logo un espace au moins égal à la largeur du pied du T.
- Taille minimale : 32 px de haut pour le logo header, 16 px pour le monogramme seul.
- Sur photo chargée : utiliser la version `blanc` ou `negatif`.
- Le numéro de téléphone ne fait pas partie du logo web. Il va dans l'en-tête ou le pied de page en texte cliquable (`<a href="tel:+22375090897">`).
