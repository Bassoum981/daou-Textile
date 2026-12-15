<?php

namespace Tests\Feature\Site;

use App\Models\Category;
use App\Models\Product;
use App\Support\ShopSettings;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SettingSeeder::class);
    }

    public function test_home_shows_brand_seo_and_contacts(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('La meilleure qualité est au rendez-vous')
            ->assertSee('images/logo/daou-monogramme-couleur.svg', false)
            ->assertSee('<meta property="og:image"', false)
            ->assertSee('"@type":"ClothingStore"', false)
            ->assertSee('tel:+22375090897', false);
    }

    public function test_home_lists_only_visible_products(): void
    {
        $featured = Product::factory()->featured()->create(['name' => 'Bazin riche Gold']);
        $latest = Product::factory()->create(['name' => 'Coton imprimé']);
        Product::factory()->archived()->create(['name' => 'Produit archivé']);
        Product::factory()->for(Category::factory()->inactive())->create(['name' => 'Catégorie masquée']);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Nos coups de cœur', $featured->name, 'Nouveautés', $latest->name])
            ->assertDontSee('Produit archivé')
            ->assertDontSee('Catégorie masquée');
    }

    public function test_cached_home_is_served_again_and_refreshed_after_a_change(): void
    {
        $product = Product::factory()->featured()->create(['name' => 'Bazin bleu']);

        $this->get('/')->assertOk()->assertSee('Bazin bleu');
        $this->get('/')->assertOk()->assertSee('Bazin bleu');

        $product->update(['name' => 'Bazin bleu nuit']);

        $this->get('/')->assertOk()->assertSee('Bazin bleu nuit');
    }

    public function test_whatsapp_buttons_are_hidden_without_any_number(): void
    {
        app(ShopSettings::class)->update(['phones' => [], 'whatsapp_number' => null]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('/commander?source=floating_button', false);
    }

    public function test_founder_portrait_uses_the_name_set_in_admin(): void
    {
        app(ShopSettings::class)->update(['founder_name' => 'Awa Daou', 'founder_title' => 'Gérante']);

        foreach (['/', '/a-propos'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('images/maison/promoteur.webp', false)
                ->assertSee('Awa Daou')
                ->assertSee('Gérante · Daou Textile');
        }
    }

    public function test_hero_uses_the_brand_cover(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('images/cover/clair/daou-cover-clair-fond-desktop-1920x1080.webp', false)
            ->assertSee('images/cover/daou-cover-fond-1920x1080.webp', false)
            ->assertSee('images/logo/daou-monogramme-couleur.svg', false)
            ->assertSee('images/logo/daou-monogramme-negatif.svg', false)
            ->assertSee('data-overlay', false)
            ->assertSeeInOrder(['Daou Textile', 'Bazin · Tissus · Brodé', 'Grand Marché · Bamako', 'Découvrir les collections']);
    }

    public function test_header_offers_a_light_dark_toggle(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-theme-toggle', false)
            ->assertSee('Changer de thème (clair ou sombre)')
            ->assertSee("localStorage.getItem('theme')", false)
            ->assertSee('data-dark-source', false);
    }

    public function test_empty_collections_are_hidden_on_home(): void
    {
        $filled = Category::factory()->create(['name' => 'Bazin riche']);
        Category::factory()->create(['name' => 'Tissus brodés']);
        Product::factory()->for($filled)->create();

        $this->get('/')
            ->assertSee('Bazin riche')
            ->assertDontSee('Tissus brodés');
    }
}
