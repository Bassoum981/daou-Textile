<?php

namespace Tests\Feature\Site;

use App\Models\Category;
use App\Models\Product;
use App\Support\ShopSettings;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ContentPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SettingSeeder::class);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function pages(): array
    {
        return [
            'livraison' => ['/livraison', 'Livraison'],
            'la maison' => ['/a-propos', 'La Maison'],
            'contact' => ['/contact', 'Contact'],
            'vidéos' => ['/videos', 'Nos tissus en vidéo'],
            'mentions légales' => ['/mentions-legales', 'Mentions légales'],
        ];
    }

    #[DataProvider('pages')]
    public function test_page_renders_with_its_title_and_is_linked_in_the_footer(string $url, string $heading): void
    {
        $this->get($url)
            ->assertOk()
            ->assertSee($heading)
            ->assertSee('href="'.url($url).'"', false);
    }

    public function test_delivery_lists_the_zones_from_settings(): void
    {
        $this->get('/livraison')
            ->assertSeeInOrder(['Bamako', 'Régions du Mali', 'Burkina Faso', 'International']);
    }

    public function test_contact_page_loads_the_map_only_on_click(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('data-embed-src="https://maps.google.com/maps?q=', false)
            ->assertDontSee('<iframe', false);
    }

    public function test_sitemap_lists_pages_categories_and_visible_products_only(): void
    {
        $category = Category::factory()->create(['slug' => 'bazin-riche']);
        $visible = Product::factory()->for($category)->create();
        $archived = Product::factory()->for($category)->archived()->create();

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>'.route('contact').'</loc>', false)
            ->assertSee('<loc>'.route('catalogue.category', 'bazin-riche').'</loc>', false)
            ->assertSee('<loc>'.route('products.show', $visible->slug).'</loc>', false)
            ->assertDontSee($archived->slug);
    }

    public function test_sitemap_dates_catalogue_pages_with_the_latest_product_update(): void
    {
        $product = Product::factory()->create(['updated_at' => '2026-12-01 10:00:00']);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSeeInOrder([
                '<loc>'.route('catalogue.index').'</loc>',
                '<lastmod>'.$product->updated_at->toAtomString().'</lastmod>',
            ], false);
    }

    public function test_robots_txt_blocks_admin_and_points_to_the_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap: '.route('sitemap'));
    }

    public function test_texts_from_admin_get_french_non_breaking_spaces(): void
    {
        app(ShopSettings::class)->update(['about_text' => 'Notre promesse : la qualité !']);

        $this->get('/a-propos')
            ->assertSee("Notre promesse\u{00A0}: la qualité\u{202F}!", false);
    }
}
