<?php

namespace Tests\Feature\Site;

use App\Providers\AppServiceProvider;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use Tests\TestCase;

class CanonicalUrlTest extends TestCase
{
    use RefreshDatabase;

    private const string TECHNICAL_HOST = 'http://abc123.164.68.99.129.sslip.io';

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SettingSeeder::class);
        Vite::useHotFile(storage_path('framework/testing-without-vite.hot'));
        config(['app.url' => 'https://daoutextile.com']);
    }

    protected function tearDown(): void
    {
        URL::forceRootUrl(null);
        URL::forceScheme(null);

        parent::tearDown();
    }

    public function test_production_urls_use_app_url_whatever_the_requested_domain(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');
        $this->app->getProvider(AppServiceProvider::class)->forceCanonicalUrlInProduction();

        $this->get(self::TECHNICAL_HOST.'/sitemap.xml')
            ->assertOk()
            ->assertSee('<loc>https://daoutextile.com/catalogue</loc>', false)
            ->assertDontSee('sslip.io', false);

        $this->get(self::TECHNICAL_HOST.'/contact')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://daoutextile.com/contact">', false)
            ->assertSee('<meta property="og:url" content="https://daoutextile.com/contact">', false);
    }

    public function test_urls_follow_the_request_outside_production(): void
    {
        $this->app->getProvider(AppServiceProvider::class)->forceCanonicalUrlInProduction();

        $this->get(self::TECHNICAL_HOST.'/contact')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.self::TECHNICAL_HOST.'/contact">', false);
    }
}
