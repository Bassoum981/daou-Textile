<?php

namespace Tests\Feature\Site;

use App\Enums\WhatsappClickSource;
use App\Models\WhatsappClick;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FooterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SettingSeeder::class);
    }

    public function test_footer_shows_the_developer_credit_without_link_by_default(): void
    {
        config(['shop.credit' => ['name' => 'Ibrahim Bassoum', 'url' => null]]);

        $this->get('/contact')
            ->assertOk()
            ->assertSeeInOrder(['Site réalisé par', 'Ibrahim Bassoum'])
            ->assertDontSee('Liens du pied de page');
    }

    public function test_footer_credit_links_to_the_portfolio_by_default(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('href="https://ibassoum.dev"', false)
            ->assertSee('Ibrahim Bassoum');
    }

    public function test_footer_credit_links_to_the_configured_url(): void
    {
        config(['shop.credit' => ['name' => 'Ibrahim Bassoum', 'url' => 'https://example.com/portfolio']]);

        $this->get('/contact')
            ->assertOk()
            ->assertSee('href="https://example.com/portfolio"', false);
    }

    public function test_footer_whatsapp_link_is_tracked_with_its_own_source(): void
    {
        $this->get(route('whatsapp.order', ['source' => 'footer']))
            ->assertRedirect();

        $this->assertSame(WhatsappClickSource::Footer, WhatsappClick::query()->sole()->source);
    }
}
