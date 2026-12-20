<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Support\Facades\DB;

/**
 * Accès aux paramètres de la boutique (table settings), mis en cache jusqu'à la prochaine modification.
 */
class ShopSettings
{
    public const string CACHE_KEY = 'shop.settings';

    /**
     * Clés gérées depuis l'administration.
     *
     * @var list<string>
     */
    public const array KEYS = [
        'phones',
        'whatsapp_number',
        'email',
        'address',
        'opening_hours',
        'social_links',
        'delivery_text',
        'delivery_zones',
        'about_text',
        'founder_name',
        'founder_title',
        'founder_portrait',
        'tiktok_videos',
        'legal_publisher',
        'legal_host',
    ];

    public function __construct(private readonly Cache $cache) {}

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        /** @var array<string, mixed> */
        return $this->cache->rememberForever(
            self::CACHE_KEY,
            fn (): array => Setting::query()->pluck('value', 'key')->all(),
        );
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->all()[$key] ?? $default;
    }

    /**
     * Enregistre les clés connues et invalide le cache.
     *
     * @param  array<string, mixed>  $values
     */
    public function update(array $values): void
    {
        DB::transaction(function () use ($values): void {
            foreach (array_intersect_key($values, array_flip(self::KEYS)) as $key => $value) {
                Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            }
        });

        $this->flush();
    }

    public function flush(): void
    {
        $this->cache->forget(self::CACHE_KEY);
    }
}
