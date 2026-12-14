<?php

namespace Tests\Feature\Site;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;
use Tests\TestCase;

class CatalogueTest extends TestCase
{
    use RefreshDatabase;

    private const string COMPONENT = 'product-catalogue';

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SettingSeeder::class);
    }

    public function test_catalogue_page_renders_products_server_side_for_seo(): void
    {
        $product = Product::factory()->create(['name' => 'Bazin riche Gold']);
        Product::factory()->archived()->create(['name' => 'Ancien bazin']);

        $this->get('/catalogue')
            ->assertOk()
            ->assertSee('<title>Collections · Daou Textile</title>', false)
            ->assertSee('Bazin riche Gold')
            ->assertSee(route('products.show', $product->slug), false)
            ->assertDontSee('Ancien bazin');
    }

    public function test_empty_collections_are_not_offered_as_tabs_but_stay_reachable(): void
    {
        $filled = Category::factory()->create(['name' => 'Bazin riche']);
        $empty = Category::factory()->create(['name' => 'Tissus brodés']);
        Product::factory()->for($filled)->create();

        $this->get('/catalogue')
            ->assertOk()
            ->assertSee(route('catalogue.category', $filled->slug), false)
            ->assertDontSee(route('catalogue.category', $empty->slug), false);

        $this->get(route('catalogue.category', $empty->slug))
            ->assertOk()
            ->assertSee('aria-current="page"', false);
    }

    public function test_search_can_be_cleared_in_one_tap(): void
    {
        Livewire::test(self::COMPONENT)
            ->assertDontSee('Effacer la recherche')
            ->set('search', 'bazin')
            ->assertSee('Effacer la recherche')
            ->set('search', '')
            ->assertDontSee('Effacer la recherche');
    }

    public function test_category_page_only_lists_its_products(): void
    {
        $bazin = Category::factory()->create(['name' => 'Bazin riche', 'slug' => 'bazin-riche']);
        $coton = Category::factory()->create(['name' => 'Tissus coton', 'slug' => 'tissus-coton']);
        Product::factory()->for($bazin)->create(['name' => 'Bazin Gold']);
        Product::factory()->for($coton)->create(['name' => 'Coton wax']);

        $this->get('/catalogue/bazin-riche')
            ->assertOk()
            ->assertSee('<title>Bazin riche · Daou Textile</title>', false)
            ->assertSee('Bazin Gold')
            ->assertDontSee('Coton wax');
    }

    public function test_unknown_or_inactive_category_returns_404(): void
    {
        Category::factory()->inactive()->create(['slug' => 'cachee']);

        $this->get('/catalogue/inconnue')->assertNotFound()->assertSee('Page introuvable');
        $this->get('/catalogue/cachee')->assertNotFound();
    }

    public function test_search_matches_name_description_and_reference(): void
    {
        $gold = Product::factory()->create(['name' => 'Bazin riche Gold', 'description' => 'Reflets ambre']);
        $wax = Product::factory()->create(['name' => 'Wax hollandais', 'description' => 'Motifs bleus']);

        Livewire::test(self::COMPONENT)
            ->set('search', 'ambre')
            ->assertSee($gold->name)
            ->assertDontSee($wax->name)
            ->set('search', $wax->reference)
            ->assertSee($wax->name)
            ->assertDontSee($gold->name)
            ->set('search', '100%')
            ->assertSee('Aucun tissu ne correspond');
    }

    public function test_price_range_excludes_price_on_request_and_bounds_are_swapped_if_inverted(): void
    {
        Product::factory()->create(['name' => 'Bazin à 5000', 'price' => 5000]);
        Product::factory()->create(['name' => 'Bazin à 15000', 'price' => 15000]);
        Product::factory()->priceOnRequest()->create(['name' => 'Brodé sur demande']);

        Livewire::test(self::COMPONENT)
            ->set('minPrice', 10000)
            ->assertSee('Bazin à 15000')
            ->assertDontSee('Bazin à 5000')
            ->assertDontSee('Brodé sur demande')
            ->set('maxPrice', 1000)
            ->assertSee('Bazin à 5000')
            ->assertDontSee('Bazin à 15000');
    }

    public function test_available_only_and_sorting(): void
    {
        Product::factory()->create(['name' => 'Bazin cher', 'price' => 20000]);
        Product::factory()->create(['name' => 'Bazin abordable', 'price' => 3000]);
        Product::factory()->priceOnRequest()->create(['name' => 'Bazin sur demande']);
        Product::factory()->soldOut()->create(['name' => 'Bazin rupture', 'price' => 1000]);

        Livewire::test(self::COMPONENT)
            ->set('sort', 'prix-croissant')
            ->assertSeeInOrder(['Bazin rupture', 'Bazin abordable', 'Bazin cher', 'Bazin sur demande'])
            ->set('sort', 'prix-decroissant')
            ->assertSeeInOrder(['Bazin cher', 'Bazin abordable', 'Bazin rupture', 'Bazin sur demande'])
            ->set('availableOnly', true)
            ->assertDontSee('Bazin rupture');
    }

    public function test_filters_are_kept_in_the_url(): void
    {
        Livewire::withQueryParams(['q' => 'gold', 'tri' => 'nom', 'dispo' => '1'])
            ->test(self::COMPONENT)
            ->assertSet('search', 'gold')
            ->assertSet('sort', 'nom')
            ->assertSet('availableOnly', true);
    }

    public function test_invalid_sort_from_the_url_falls_back_to_newest(): void
    {
        Product::factory()->create(['name' => 'Bazin unique']);

        Livewire::withQueryParams(['tri' => 'n-importe-quoi'])
            ->test(self::COMPONENT)
            ->assertOk()
            ->assertSee('Bazin unique');
    }

    public function test_category_is_locked_and_cannot_be_changed_by_the_client(): void
    {
        $category = Category::factory()->create();

        $this->expectException(CannotUpdateLockedPropertyException::class);

        Livewire::test(self::COMPONENT, ['categoryId' => $category->id])->set('categoryId', 999);
    }

    public function test_paginates_twelve_products_per_page(): void
    {
        Product::factory()->count(13)->create(['status' => ProductStatus::Available]);

        Livewire::test(self::COMPONENT)
            ->tap(fn ($component) => $this->assertCount(12, $component->instance()->products->items()))
            ->call('nextPage')
            ->tap(fn ($component) => $this->assertCount(1, $component->instance()->products->items()));
    }
}
