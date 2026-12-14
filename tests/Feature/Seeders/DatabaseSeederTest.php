<?php

namespace Tests\Feature\Seeders;

use App\Models\Category;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeds_the_four_categories_in_order_and_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);
        Category::where('slug', 'bazin-riche')->update(['name' => 'Bazin riche (modifié)']);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(
            ['bazin-riche', 'tissus-coton', 'tissus-brodes', 'pret-a-porter'],
            Category::ordered()->pluck('slug')->all(),
        );
        $this->assertSame('Bazin riche (modifié)', Category::where('slug', 'bazin-riche')->value('name'));
    }

    public function test_seeded_settings_are_not_overwritten(): void
    {
        $this->seed(DatabaseSeeder::class);
        Setting::where('key', 'whatsapp_number')->update(['value' => json_encode('+22375090897')]);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame('+22375090897', Setting::where('key', 'whatsapp_number')->first()->value);
        $this->assertSame(['+223 75 09 08 97', '+223 75 20 68 60'], Setting::where('key', 'phones')->first()->value);
    }

    public function test_admin_is_created_from_config_with_hashed_password(): void
    {
        config([
            'shop.admin.email' => 'admin@example.test',
            'shop.admin.password' => 'un-mot-de-passe-solide',
        ]);

        $this->seed(AdminUserSeeder::class);

        $admin = User::sole();
        $this->assertSame('admin@example.test', $admin->email);
        $this->assertTrue(Hash::check('un-mot-de-passe-solide', $admin->password));
        $this->assertNotNull($admin->email_verified_at);
    }

    public function test_admin_is_not_created_without_credentials_or_with_a_short_password(): void
    {
        config(['shop.admin.email' => null, 'shop.admin.password' => null]);
        $this->seed(AdminUserSeeder::class);

        config(['shop.admin.email' => 'admin@example.test', 'shop.admin.password' => 'court']);
        $this->seed(AdminUserSeeder::class);

        $this->assertSame(0, User::count());
    }
}
