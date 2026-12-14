<?php

namespace App\Support;

use Closure;
use Illuminate\Contracts\Cache\Repository as Cache;

/**
 * Cache des requêtes catalogue du site public.
 *
 * Les clés sont préfixées par un numéro de version : toute modification d'un produit, d'une catégorie
 * ou d'une photo incrémente la version, ce qui invalide d'un coup toutes les entrées (le store
 * « database » ne gère pas les tags).
 */
class CatalogCache
{
    private const string VERSION_KEY = 'catalog.version';

    private const int TTL_SECONDS = 3600;

    public function __construct(private readonly Cache $cache) {}

    /**
     * @template TValue
     *
     * @param  Closure(): TValue  $callback
     * @return TValue
     */
    public function remember(string $key, Closure $callback): mixed
    {
        return $this->cache->remember(
            "catalog.v{$this->version()}.{$key}",
            self::TTL_SECONDS,
            $callback,
        );
    }

    public function flush(): void
    {
        $this->cache->forever(self::VERSION_KEY, $this->version() + 1);
    }

    private function version(): int
    {
        return (int) $this->cache->get(self::VERSION_KEY, 1);
    }
}
