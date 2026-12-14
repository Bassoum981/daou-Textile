<?php

namespace Tests\Feature\Admin;

use App\Enums\ProductStatus;
use App\Enums\ProductUnit;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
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
}
