# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Projet

Site vitrine + catalogue de **Daou Textile** (boutique de tissus, Grand Marché de Bamako) : commande par **WhatsApp** (pas de paiement en ligne ni de compte client en V1) et back-office pour que le vendeur gère seul produits et prix depuis son téléphone.

Sources de vérité métier :
- `Cahier des charges — Site web Daou Textile.pdf` : périmètre (F01–F14 site public, B01–B08 back-office, priorités MoSCoW), arborescence, modèle de données, exigences non fonctionnelles, critères de recette.
- `README.md` : fiche d'informations du vendeur (contacts, adresses, prix connus, questions ouvertes). Plusieurs données sont **à valider par le client** (numéro WhatsApp, adresse affichée, horaires) : ne pas les coder en dur, elles vont dans la table `settings`.

## Stack réelle

Laravel **13**, PHP ^8.3, **Livewire 4**, **Filament 5** (panel `admin` dans `app/Providers/Filament/AdminPanelProvider.php`), **Spatie Media Library 11**, Tailwind 4 via Vite. Le cahier des charges cite Laravel 12 / Livewire 3 / Filament 3 : les versions installées priment, utiliser leurs API.

**Laravel Boost** (dev) : serveur MCP `laravel-boost` (`.mcp.json`), skills dans `.claude/skills/`, guidelines générées en bas de ce fichier. Après l'ajout d'un paquet important, relancer `php artisan boost:install --guidelines --skills --mcp --no-interaction` : seul le bloc de guidelines Boost est régénéré. Ne jamais écrire la balise d'ouverture de ce bloc en toutes lettres au-dessus, sinon Boost tronque le contenu. Le déploiement se fait via **Coolify**, pas Laravel Cloud (ignorer le skill `deploying-to-cloud`).

## Commandes

```sh
composer setup              # install complet : deps, .env, key, migrate, npm build
composer dev                # serveur + vite + queue + logs (php artisan dev)
npm run dev / npm run build # assets Vite seuls

composer test                                   # config:clear puis php artisan test
php artisan test --filter=NomDuTest             # un test / une méthode
php artisan test tests/Feature/ExampleTest.php  # un fichier
php artisan test --testsuite=Feature

vendor/bin/pint             # formatage (Laravel Pint)
vendor/bin/pint --dirty     # uniquement les fichiers modifiés
```

Tests : PHPUnit 12 (pas Pest), SQLite `:memory:`, cache/session `array`, queue `sync` (voir `phpunit.xml`).

## Architecture cible (cahier des charges §8)

- **Monolithe Laravel**, pages publiques rendues côté serveur (SEO) en **Blade + Livewire** (filtres catalogue dynamiques sans SPA), **Tailwind 4**.
- **Back-office Filament** sous `/admin` (non indexé) : produits, catégories, messages, paramètres. Compte admin unique.
- **Repository Pattern** côté backend.
- **Images** : Spatie Media Library, conversion WebP + vignettes à l'upload, stockage hors du dossier public exécutable.
- **BDD** : MySQL 8 en dev/prod (Docker / Sail), SQLite seulement pour les tests.
- **Déploiement** : Docker sur VPS via Coolify, depuis Git.

Modèle de données V1 : `categories` (nom, slug, ordre, actif), `products` (category_id, nom, slug, description, prix XOF **nullable = « sur demande »**, unité mètre/pièce/lot, tailles, couleurs, statut disponible/épuisé, en_avant, vues), `media`, `settings` (téléphones, WhatsApp, adresse, horaires, réseaux, texte livraison), `contact_messages`, `whatsapp_clicks` (product_id, date, source), `users`.

Routes publiques (FR) : `/`, `/catalogue`, `/catalogue/{categorie}`, `/produit/{slug}`, `/videos`, `/livraison`, `/a-propos`, `/contact`, `/mentions-legales`. Bouton WhatsApp flottant sur toutes les pages ; le lien de commande contient produit, référence, quantité, couleur et URL, et chaque clic est enregistré dans `whatsapp_clicks`.

## Contraintes transverses

- **Mobile d'abord, réseau lent** : Lighthouse mobile ≥ 85, images WebP lazy-loadées, embeds TikTok chargés uniquement au clic, cache des pages publiques et des requêtes catalogue.
- **SEO** : title/meta par page et produit, Schema.org `LocalBusiness` + `Product` (prix en XOF), sitemap XML, robots.txt, Open Graph (aperçus WhatsApp/Facebook).
- **Sécurité** : rate limiting sur le login admin, session expirante, validation serveur systématique (Form Requests), ORM uniquement, upload vérifié (MIME, taille, renommage), formulaire de contact avec honeypot + rate limit, en-têtes HSTS/CSP/X-Frame-Options.
- **UI / charte** : source de vérité = `assets/Daou-Textile-Logo-Kit/README.md` (remplace l'accent or du cahier des charges). Rouge Daou `#EE3338` en accent uniquement (`#B42127` pour du texte rouge ou un bouton à texte blanc : contraste AA sur sable ; le `#C9252A` du kit n'y suffit pas), noir `#111111`, **fond sable `#E2DCCE` partout en mode clair (jamais de blanc)**, noir en mode sombre, gris neutres ; les tissus restent la seule source de couleur. Titres en **Cinzel 600**, textes en **Inter**, auto-hébergées via l'option `fonts` de `vite.config.js` et la directive `@fonts` (jamais de lien Google/Bunny Fonts). Repères Tailwind dans `resources/css/app.css` (`brand`, `brand-dark`, `ink`, `paper` = sable, `mist` = sable éclairci, `line` / `line-strong` = filets sable foncé, `muted`, `sable`, `font-display`) ; thème admin dans `resources/css/filament/admin/theme.css`. Logos SVG dans `public/images/logo/` (`couleur` sur fond clair, `negatif` sur fond sombre), favicons et `og-image-1200x630.png` à la racine de `public/`. Couverture texturée via `<x-site.cover-image>` : fond sable (`public/images/cover/clair/`, kit `cover-mode-clair`) en mode clair, noir en mode sombre. Dark mode selon le système ou le bouton de l'en-tête (`x-site.theme-toggle`, choix mémorisé dans `localStorage.theme`), textes en français simple.

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== livewire/core rules ===

# Livewire

- Livewire allows you to build dynamic, reactive interfaces in PHP without writing JavaScript.
- You can use Alpine.js for client-side interactions instead of JavaScript frameworks.
- Keep state server-side so the UI reflects it. Validate and authorize in actions as you would in HTTP requests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This project uses PHPUnit. Create tests with `php artisan make:test --phpunit {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/phpunit` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>
