<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Support\ShopSettings;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Valeurs initiales issues du README (à valider par le client).
     * firstOrCreate : un nouveau seed n'écrase jamais ce que le vendeur a modifié dans l'admin.
     */
    public function run(): void
    {
        $defaults = [
            'phones' => ['+223 75 09 08 97', '+223 75 20 68 60'],
            'whatsapp_number' => null,
            'email' => null,
            'address' => 'Grand Marché de Bamako, rue du Juin, immeuble Yattasaye, boutiques n° 73 et 74',
            'opening_hours' => null,
            'social_links' => [
                'tiktok' => 'https://www.tiktok.com/@daou_textile01',
                'facebook' => 'https://www.facebook.com/p/Daou-Textile-100093354189699/',
                'instagram' => 'https://www.instagram.com/daoutextile/',
            ],
            'delivery_text' => 'Livraison et expédition possibles (moto, camion, avion). Frais à la charge du client.',
            'delivery_zones' => [
                ['zone' => 'Bamako', 'delay' => 'Le jour même ou le lendemain', 'price' => 'Selon le quartier'],
                ['zone' => 'Régions du Mali', 'delay' => '2 à 5 jours', 'price' => 'Sur devis'],
                ['zone' => 'Burkina Faso', 'delay' => '3 à 7 jours', 'price' => 'Sur devis'],
                ['zone' => 'International', 'delay' => 'Selon la destination', 'price' => 'Sur devis'],
            ],
            'about_text' => "Daou Textile vend du bazin riche, des tissus 100 % coton, des tissus brodés et du prêt-à-porter au Grand Marché de Bamako.\n\nNotre promesse : la meilleure qualité est au rendez-vous, et la confiance dans l'exécution de vos commandes est notre priorité.",
            'founder_name' => 'Hamidou Amadou Daou',
            'founder_title' => 'Fondateur',
            'tiktok_videos' => [],
            'legal_publisher' => null,
            'legal_host' => null,
        ];

        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        app(ShopSettings::class)->flush();
    }
}
