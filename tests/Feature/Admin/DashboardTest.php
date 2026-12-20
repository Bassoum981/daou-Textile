<?php

namespace Tests\Feature\Admin;

use App\Enums\ProductStatus;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Widgets\MostOrderedProducts;
use App\Filament\Widgets\MostViewedProducts;
use App\Filament\Widgets\QuickActions;
use App\Filament\Widgets\ShopOverview;
use App\Filament\Widgets\WhatsappClicksChart;
use App\Models\ContactMessage;
use App\Models\Product;
use App\Models\User;
use App\Models\WhatsappClick;
use App\Support\ShopStatistics;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_dashboard_shows_shortcuts_and_widgets(): void
    {
        $this->get('/admin')
            ->assertOk()
            ->assertSee('Tableau de bord')
            ->assertSee('Ajouter un produit')
            ->assertSee('Voir le site')
            ->assertSeeLivewire(ShopOverview::class)
            ->assertSeeLivewire(WhatsappClicksChart::class)
            ->assertSeeLivewire(MostViewedProducts::class)
            ->assertSeeLivewire(MostOrderedProducts::class);
    }

    public function test_overview_counts_products_clicks_and_unread_messages(): void
    {
        Product::factory()->count(2)->create();
        Product::factory()->soldOut()->create();
        Product::factory()->archived()->create();
        WhatsappClick::factory()->count(3)->create();
        WhatsappClick::factory()->create(['created_at' => now()->subDays(10)]);
        ContactMessage::factory()->count(2)->create();
        ContactMessage::factory()->read()->create();

        $statistics = app(ShopStatistics::class);

        $this->assertSame(3 + 4, $statistics->visibleProducts(), 'les produits créés par les clics comptent aussi');
        $this->assertSame(1, $statistics->soldOutProducts());
        $this->assertSame(3, $statistics->whatsappClicks(7));
        $this->assertSame(1, $statistics->whatsappClicks(7, offsetDays: 7));
        $this->assertSame(2, $statistics->unreadMessages());

        Livewire::test(ShopOverview::class)
            ->assertSee('Produits en ligne')
            ->assertSee('Messages non lus')
            ->assertSee('+200 % par rapport à la semaine dernière');
    }

    public function test_daily_clicks_cover_every_day_including_empty_ones(): void
    {
        WhatsappClick::factory()->count(2)->create();
        WhatsappClick::factory()->create(['created_at' => now()->subDays(2)]);
        WhatsappClick::factory()->create(['created_at' => now()->subDays(40)]);

        $daily = app(ShopStatistics::class)->dailyWhatsappClicks(30);

        $this->assertCount(30, $daily);
        $this->assertSame(2, $daily[now()->format('Y-m-d')]);
        $this->assertSame(1, $daily[now()->subDays(2)->format('Y-m-d')]);
        $this->assertSame(0, $daily[now()->subDay()->format('Y-m-d')]);
        $this->assertSame(3, array_sum($daily));
    }

    public function test_top_products_are_ranked_by_views_and_recent_clicks(): void
    {
        $popular = Product::factory()->create(['name' => 'Bazin star', 'views_count' => 50]);
        Product::factory()->create(['name' => 'Coton discret', 'views_count' => 5]);
        Product::factory()->create(['name' => 'Jamais vu', 'views_count' => 0]);
        $ordered = Product::factory()->create(['name' => 'Brodé demandé']);
        WhatsappClick::factory()->count(3)->for($ordered)->create();
        WhatsappClick::factory()->for($popular)->create();
        WhatsappClick::factory()->count(5)->for($popular)->create(['created_at' => now()->subDays(60)]);

        Livewire::test(MostViewedProducts::class)
            ->assertSeeInOrder(['Bazin star', 'Coton discret'])
            ->assertDontSee('Jamais vu');

        Livewire::test(MostOrderedProducts::class)
            ->assertSeeInOrder(['Brodé demandé', 'Bazin star']);
    }

    public function test_products_list_shows_views_and_whatsapp_clicks(): void
    {
        $product = Product::factory()->create(['views_count' => 12, 'status' => ProductStatus::Available]);
        WhatsappClick::factory()->count(2)->for($product)->create();

        $this->get(ProductResource::getUrl('index'))
            ->assertOk()
            ->assertSee('12 vues')
            ->assertSee('2 clics WhatsApp');
    }

    public function test_dashboard_tiles_lead_to_daily_tasks_and_show_unread_messages(): void
    {
        ContactMessage::factory()->count(2)->create();

        $this->get('/admin')
            ->assertOk()
            ->assertSeeLivewire(QuickActions::class);

        Livewire::test(QuickActions::class)
            ->assertSee(['Ajouter un produit', 'Mes produits', 'Infos de la boutique', 'Voir le site', 'Aide'])
            ->assertSee('2 nouveaux messages')
            ->assertSee(ProductResource::getUrl('create'), false);
    }

    public function test_help_page_explains_daily_tasks(): void
    {
        $this->get('/admin/aide')
            ->assertOk()
            ->assertSee('Ajouter un produit')
            ->assertSee('Marquer un produit épuisé')
            ->assertSee('Répondre sur WhatsApp');
    }
}
