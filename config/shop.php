<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Compte administrateur initial
    |--------------------------------------------------------------------------
    |
    | Utilisé uniquement par AdminUserSeeder. Ne jamais mettre ces valeurs
    | dans le code : les définir dans le .env (local) ou dans Coolify (prod).
    |
    */

    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrateur'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Crédit du site (pied de page)
    |--------------------------------------------------------------------------
    |
    | Signature discrète du créateur du site, liée à son portfolio.
    | SITE_CREDIT_URL vide dans le .env : le nom s'affiche sans lien.
    |
    */

    'credit' => [
        'name' => env('SITE_CREDIT_NAME', 'Ibrahim Bassoum'),
        'url' => env('SITE_CREDIT_URL', 'https://ibassoum.dev'),
    ],

];
