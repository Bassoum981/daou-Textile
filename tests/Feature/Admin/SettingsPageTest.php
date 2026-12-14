<?php

namespace Tests\Feature\Admin;

use App\Filament\Pages\Settings;
use App\Models\User;
use App\Support\ShopSettings;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SettingsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_settings_are_loaded_saved_normalized_and_cache_is_refreshed(): void
    {
        $this->seed(SettingSeeder::class);
        $this->actingAs(User::factory()->create());
        $settings = app(ShopSettings::class);

        $this->assertNull($settings->get('whatsapp_number'));

        Livewire::test(Settings::class)
            ->fillForm([
                'whatsapp_number' => '75 09 08 97',
                'opening_hours' => 'Lundi – Samedi : 8 h – 19 h',
                'social_links.tiktok' => 'https://www.tiktok.com/@daou_textile01',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('+22375090897', $settings->get('whatsapp_number'));
        $this->assertSame(['+223 75 09 08 97', '+223 75 20 68 60'], $settings->get('phones'));
        $this->assertSame('Lundi – Samedi : 8 h – 19 h', $settings->get('opening_hours'));
        $this->assertSame('https://www.tiktok.com/@daou_textile01', $settings->get('social_links')['tiktok']);
    }

    public function test_delivery_zones_are_saved_as_lists(): void
    {
        $this->actingAs(User::factory()->create());
        $settings = app(ShopSettings::class);

        Livewire::test(Settings::class)
            ->fillForm([
                'whatsapp_number' => '+22375090897',
                'delivery_zones' => [['zone' => 'Bamako', 'delay' => '24 h', 'price' => '1 000 F CFA']],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame([['zone' => 'Bamako', 'delay' => '24 h', 'price' => '1 000 F CFA']], $settings->get('delivery_zones'));
    }

    public function test_invalid_values_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(Settings::class)
            ->fillForm([
                'whatsapp_number' => 'pas un numéro',
                'email' => 'pas-un-email',
                'social_links.facebook' => 'javascript:alert(1)',
            ])
            ->call('save')
            ->assertHasFormErrors(['whatsapp_number', 'email', 'social_links.facebook']);
    }
}
