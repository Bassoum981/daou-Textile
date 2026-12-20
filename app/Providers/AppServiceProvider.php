<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Product;
use App\Repositories\Contracts\CategoryRepository;
use App\Repositories\Contracts\ProductRepository;
use App\Repositories\Eloquent\EloquentCategoryRepository;
use App\Repositories\Eloquent\EloquentProductRepository;
use App\Support\CatalogCache;
use App\Support\ShopSettings;
use App\Support\WhatsappLink;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class AppServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        ProductRepository::class => EloquentProductRepository::class,
        CategoryRepository::class => EloquentCategoryRepository::class,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(ShopSettings::class);
        $this->app->singleton(CatalogCache::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->flushCatalogCacheOnChanges();
        $this->serveBuiltAssetsThroughTunnels();
        $this->forceCanonicalUrlInProduction();

        // @fr($texte) : affiche un texte échappé avec les espaces insécables françaises.
        Blade::directive('fr', fn (string $expression): string => "<?php echo e(\\App\\Support\\Typography::fr({$expression})); ?>");

        View::composer(['components.layouts.app', 'pages.*'], function (\Illuminate\View\View $view): void {
            $view->with([
                'shop' => app(ShopSettings::class)->all(),
                'whatsappUrl' => app(WhatsappLink::class)->general(),
            ]);
        });
    }

    /**
     * En production, toutes les URL générées (sitemap, canonical, Open Graph, liens) utilisent APP_URL,
     * quel que soit le domaine par lequel la requête arrive (adresse technique Coolify, www…) :
     * sinon la première visite par un autre domaine figerait ce domaine dans les caches.
     */
    public function forceCanonicalUrlInProduction(): void
    {
        if (! $this->app->isProduction()) {
            return;
        }

        $rootUrl = rtrim((string) config('app.url'), '/');

        URL::forceRootUrl($rootUrl);

        if (str_starts_with($rootUrl, 'https://')) {
            URL::forceScheme('https');
        }
    }

    /**
     * En local, une visite par un tunnel (ngrok…) ne peut pas joindre le serveur Vite (127.0.0.1:5173) :
     * on lui sert les assets compilés (npm run build). localhost garde le rechargement à chaud.
     */
    private function serveBuiltAssetsThroughTunnels(): void
    {
        if (! $this->app->isLocal() || $this->app->runningInConsole()) {
            return;
        }

        $host = request()->getHost();

        if (! in_array($host, ['localhost', '127.0.0.1', '::1'], true) && ! str_ends_with($host, '.test')) {
            Vite::useHotFile(storage_path('framework/vite.hot.tunnel'));
        }
    }

    /**
     * Toute modification d'un produit, d'une catégorie ou d'une photo invalide le cache du catalogue public.
     */
    private function flushCatalogCacheOnChanges(): void
    {
        $flush = fn () => app(CatalogCache::class)->flush();

        foreach ([Product::class, Category::class, Media::class] as $model) {
            $model::saved($flush);
            $model::deleted($flush);
        }
    }
}
