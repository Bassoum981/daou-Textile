@php
    $guides = [
        [
            'icon' => 'heroicon-o-plus-circle',
            'title' => 'Ajouter un produit',
            'steps' => [
                'Touchez « Ajouter un produit » sur l\'accueil.',
                'Ajoutez 2 à 8 photos prises à la lumière du jour. La première est la photo principale.',
                'Écrivez le nom, choisissez la catégorie, indiquez le prix (chiffres seulement, ex. 7000).',
                'Touchez « Enregistrer le produit ». Il est aussitôt en ligne : touchez « Voir sur le site » pour vérifier.',
            ],
        ],
        [
            'icon' => 'heroicon-o-banknotes',
            'title' => 'Changer un prix',
            'steps' => [
                'Ouvrez « Produits », cherchez le produit par son nom et touchez-le.',
                'Modifiez le prix. Laissez la case vide pour afficher « Prix sur demande ».',
                'Touchez « Enregistrer les modifications », puis « Voir sur le site » pour vérifier.',
            ],
        ],
        [
            'icon' => 'heroicon-o-no-symbol',
            'title' => 'Marquer un produit épuisé',
            'steps' => [
                'Dans « Produits », touchez « Marquer épuisé » sous le produit.',
                'Le produit reste visible avec la mention « Épuisé ». Touchez « Marquer disponible » au retour du stock.',
                'Pour le cacher complètement, touchez « Retirer du site » : rien n\'est effacé, vous pourrez le remettre en ligne.',
            ],
        ],
        [
            'icon' => 'heroicon-o-photo',
            'title' => 'Changer les photos',
            'steps' => [
                'Ouvrez le produit. Touchez la croix sur une photo pour l\'enlever, ou ajoutez-en une nouvelle.',
                'Maintenez une photo et faites-la glisser pour changer l\'ordre : la première est la photo principale.',
                'Le portrait du promoteur se change dans « Infos de la boutique », onglet « La Maison ».',
            ],
        ],
        [
            'icon' => 'heroicon-o-inbox-arrow-down',
            'title' => 'Lire et répondre aux messages',
            'steps' => [
                'Le chiffre rouge à côté de « Messages » indique les messages non lus.',
                'Touchez « Lire », puis « Répondre sur WhatsApp » pour écrire directement au client.',
                'Touchez « Marquer comme lu » une fois la réponse faite.',
            ],
        ],
        [
            'icon' => 'heroicon-o-building-storefront',
            'title' => 'Téléphones, horaires, livraison',
            'steps' => [
                'Ouvrez « Infos de la boutique » et choisissez l\'onglet : Contact, Livraison, La Maison ou Mentions légales.',
                'Modifiez puis touchez « Enregistrer les modifications » en bas de la page.',
                'Le lien « Voir la page… » en haut de chaque onglet ouvre la page du site correspondante.',
            ],
        ],
        [
            'icon' => 'heroicon-o-lock-closed',
            'title' => 'Connexion et sécurité',
            'steps' => [
                'À chaque connexion, le site demande le code à 6 chiffres de l\'application Google Authenticator.',
                'Téléphone perdu ? Utilisez un des codes de secours notés à la première connexion.',
                'Pour changer de mot de passe, touchez votre nom en haut à droite, puis « Profil ».',
            ],
        ],
    ];
@endphp

<x-filament-panels::page>
    <p class="text-sm text-gray-600 dark:text-gray-400">
        Chaque fiche explique un geste du quotidien, étape par étape. En cas de doute, rien n'est définitif :
        un produit retiré du site peut toujours être remis en ligne.
    </p>

    <div class="grid gap-4 md:grid-cols-2">
        @foreach ($guides as $guide)
            <x-filament::section :icon="$guide['icon']" :heading="$guide['title']">
                <ol class="list-decimal space-y-2 ps-5 text-sm leading-relaxed text-gray-700 dark:text-gray-300">
                    @foreach ($guide['steps'] as $step)
                        <li>{{ $step }}</li>
                    @endforeach
                </ol>
            </x-filament::section>
        @endforeach
    </div>
</x-filament-panels::page>
