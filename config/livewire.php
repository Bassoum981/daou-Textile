<?php

/*
 * Surcharge partielle de la configuration Livewire (les autres clés gardent leurs valeurs par défaut).
 */
return [
    /*
     * Envois temporaires : 50 Mo et 15 minutes, pour les vidéos téléversées en 3G depuis le téléphone du vendeur.
     */
    'temporary_file_upload' => [
        'disk' => env('LIVEWIRE_TEMPORARY_FILE_UPLOAD_DISK'),
        'rules' => ['required', 'file', 'max:51200'],
        'directory' => null,
        'middleware' => null,
        'preview_mimes' => [
            'png', 'gif', 'bmp', 'svg', 'wav', 'mp4',
            'mov', 'avi', 'wmv', 'mp3', 'm4a',
            'jpg', 'jpeg', 'mpga', 'webp', 'wma',
        ],
        'max_upload_time' => 15,
        'cleanup' => true,
    ],
];
