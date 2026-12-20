<?php

namespace Tests\Feature\Admin;

use App\Filament\Pages\Settings;
use App\Models\User;
use App\Support\FounderPortrait;
use App\Support\ShopSettings;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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

    public function test_founder_portrait_is_uploaded_converted_and_shown_on_the_site(): void
    {
        Storage::fake(FounderPortrait::DISK);
        $this->actingAs(User::factory()->create());

        Livewire::test(Settings::class)
            ->fillForm([
                'whatsapp_number' => '+22375090897',
                'founder_portrait' => UploadedFile::fake()->image('portrait.jpg', 1200, 1600),
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $path = app(ShopSettings::class)->get('founder_portrait');
        $portrait = app(FounderPortrait::class);

        $this->assertStringStartsWith(FounderPortrait::DIRECTORY.'/', $path);
        Storage::disk(FounderPortrait::DISK)->assertExists([
            $path,
            $portrait->variantPath($path, FounderPortrait::WIDTH),
            $portrait->variantPath($path, FounderPortrait::SMALL_WIDTH),
        ]);

        [$width, $height] = getimagesize(Storage::disk(FounderPortrait::DISK)->path($portrait->variantPath($path, FounderPortrait::WIDTH)));
        $this->assertSame([FounderPortrait::WIDTH, FounderPortrait::HEIGHT], [$width, $height]);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee(Storage::disk(FounderPortrait::DISK)->url($portrait->variantPath($path, FounderPortrait::WIDTH)), false)
            ->assertDontSee('images/maison/promoteur.webp', false);
    }

    public function test_replacing_or_removing_the_portrait_deletes_old_files_and_restores_the_default(): void
    {
        Storage::fake(FounderPortrait::DISK);
        $this->actingAs(User::factory()->create());
        $portrait = app(FounderPortrait::class);
        $settings = app(ShopSettings::class);

        // Comme dans l'interface : la nouvelle photo remplace l'ancienne dans le champ (liste à un seul fichier).
        $upload = fn (UploadedFile $file) => Livewire::test(Settings::class)
            ->fillForm(['whatsapp_number' => '+22375090897', 'founder_portrait' => [$file]])
            ->call('save')
            ->assertHasNoFormErrors();

        $upload(UploadedFile::fake()->image('premier.png', 800, 1000));
        $first = $settings->get('founder_portrait');

        $upload(UploadedFile::fake()->image('second.jpg', 900, 1200));
        $second = $settings->get('founder_portrait');

        $this->assertNotSame($first, $second);
        Storage::disk(FounderPortrait::DISK)->assertMissing([$first, $portrait->variantPath($first, FounderPortrait::WIDTH)]);

        Livewire::test(Settings::class)
            ->fillForm(['whatsapp_number' => '+22375090897', 'founder_portrait' => null])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertNull($settings->get('founder_portrait'));
        Storage::disk(FounderPortrait::DISK)->assertMissing([$second, $portrait->variantPath($second, FounderPortrait::SMALL_WIDTH)]);
        $this->get(route('about'))->assertSee('images/maison/promoteur.webp', false);
    }

    public function test_portrait_must_be_an_accepted_image(): void
    {
        Storage::fake(FounderPortrait::DISK);
        $this->actingAs(User::factory()->create());

        Livewire::test(Settings::class)
            ->fillForm([
                'whatsapp_number' => '+22375090897',
                'founder_portrait' => UploadedFile::fake()->create('portrait.pdf', 200, 'application/pdf'),
            ])
            ->call('save')
            ->assertHasFormErrors(['founder_portrait']);

        $this->assertNull(app(ShopSettings::class)->get('founder_portrait'));
    }
}
