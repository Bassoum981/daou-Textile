<?php

namespace Tests\Feature\Admin;

use App\Enums\ProductStatus;
use App\Enums\ProductUnit;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProductResourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('local');
        $this->actingAs(User::factory()->create());
    }

    public function test_vendor_creates_a_product_with_photos_and_webp_conversions(): void
    {
        $category = Category::factory()->create();

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name' => 'Bazin riche Gold',
                'category_id' => $category->id,
                'price' => 7000,
                'unit' => ProductUnit::Meter->value,
                'status' => ProductStatus::Available->value,
                'images' => [
                    UploadedFile::fake()->image('face.jpg', 1200, 1500),
                    UploadedFile::fake()->image('detail.jpg', 1200, 1500),
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(ListProducts::getUrl());

        $product = Product::sole();
        $this->assertSame('bazin-riche-gold', $product->slug);
        $this->assertSame('DT-0001', $product->reference);
        $this->assertSame("7\u{202F}000 F CFA / mètre", $product->formattedPrice());

        $media = $product->getMedia(Product::IMAGES_COLLECTION);
        $this->assertCount(2, $media);
        $this->assertSame(['public'], $media->pluck('disk')->unique()->all(), 'Photos sur le disque public, servies via /storage.');
        Storage::disk('public')->assertExists($media->first()->getPathRelativeToRoot());
        $this->assertSame(['face', 'detail'], $media->pluck('name')->all(), 'Ordre des photos conservé.');
        $this->assertNotSame('face.jpg', $media->first()->file_name, 'Le fichier stocké est renommé.');
        $this->assertStringEndsWith('.webp', $media->first()->getPath('thumb'));
        $this->assertTrue($media->first()->hasGeneratedConversion('medium'));
    }

    public function test_photos_and_required_fields_are_validated(): void
    {
        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name' => '',
                'category_id' => null,
                'price' => -5,
                'images' => [UploadedFile::fake()->create('document.pdf', 100, 'application/pdf')],
            ])
            ->call('create')
            ->assertHasFormErrors(['name' => 'required', 'category_id' => 'required', 'price']);

        $this->assertSame(0, Product::count());
    }

    public function test_empty_price_means_price_on_request(): void
    {
        $category = Category::factory()->create();

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name' => 'Tissu brodé',
                'category_id' => $category->id,
                'price' => null,
                'images' => [UploadedFile::fake()->image('brode.jpg')],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertTrue(Product::sole()->isPriceOnRequest());
    }

    public function test_status_toggles_from_the_list(): void
    {
        $product = Product::factory()->create();

        Livewire::test(ListProducts::class)
            ->callAction(TestAction::make('toggleStatus')->table($product));

        $this->assertSame(ProductStatus::SoldOut, $product->fresh()->status);
    }

    public function test_archived_products_are_hidden_from_the_list_by_default(): void
    {
        $online = Product::factory()->create();
        $archived = Product::factory()->archived()->create();

        Livewire::test(ListProducts::class)
            ->assertCanSeeTableRecords([$online])
            ->assertCanNotSeeTableRecords([$archived]);
    }

    public function test_archive_and_unarchive_from_the_edit_page(): void
    {
        $product = Product::factory()->create();

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->callAction('archive');
        $this->assertTrue($product->fresh()->isArchived());

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->callAction('unarchive');
        $this->assertFalse($product->fresh()->isArchived());
    }

    public function test_edit_page_links_to_the_public_product_page_and_back_to_the_list(): void
    {
        $product = Product::factory()->create(['slug' => 'bazin-gold']);

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->assertActionVisible('viewOnSite')
            ->assertActionHasUrl('viewOnSite', route('products.show', 'bazin-gold'))
            ->assertActionShouldOpenUrlInNewTab('viewOnSite')
            ->assertActionHasUrl('backToList', ProductResource::getUrl('index'))
            ->assertSee('Retirer du site')
            ->assertDontSee('Adresse web (slug)');
    }

    public function test_view_on_site_is_hidden_for_products_removed_from_the_site(): void
    {
        $product = Product::factory()->archived()->create();

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->assertActionHidden('viewOnSite')
            ->assertActionVisible('unarchive');
    }

    public function test_saving_shows_a_notification_with_a_link_to_the_site(): void
    {
        $product = Product::factory()->create(['slug' => 'coton-blanc']);
        $product->addMedia(UploadedFile::fake()->image('coton.jpg', 800, 1000))->toMediaCollection(Product::IMAGES_COLLECTION);

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->fillForm(['price' => 9000])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertNotified('Modifications enregistrées');

        $this->assertSame(9000, $product->fresh()->price);
    }

    public function test_list_actions_are_visible_without_a_menu(): void
    {
        $product = Product::factory()->create();

        Livewire::test(ListProducts::class)
            ->assertActionVisible(TestAction::make('toggleStatus')->table($product))
            ->assertActionVisible(TestAction::make('viewOnSite')->table($product))
            ->assertActionVisible(TestAction::make('edit')->table($product))
            ->assertActionVisible(TestAction::make('archive')->table($product));
    }
}
