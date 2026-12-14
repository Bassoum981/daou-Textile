<?php

namespace Tests\Feature\Admin;

use App\Http\Middleware\NoIndex;
use App\Models\User;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Session\Middleware\StartSession;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string}>
     */
    public static function adminPages(): array
    {
        return [
            'tableau de bord' => ['/admin'],
            'produits' => ['/admin/produits'],
            'création produit' => ['/admin/produits/create'],
            'catégories' => ['/admin/categories'],
            'messages' => ['/admin/messages'],
            'paramètres' => ['/admin/parametres'],
        ];
    }

    #[DataProvider('adminPages')]
    public function test_guests_are_redirected_to_login(string $url): void
    {
        $this->get($url)->assertRedirect('/admin/login');
    }

    #[DataProvider('adminPages')]
    public function test_verified_admin_can_open_every_page(string $url): void
    {
        $this->actingAs(User::factory()->create())
            ->get($url)
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_unverified_user_is_refused(): void
    {
        $this->actingAs(User::factory()->unverified()->create())
            ->get('/admin')
            ->assertForbidden();
    }

    /**
     * Livewire rejoue les middleware persistants sur chaque requête AJAX : y mettre la session ou
     * le chiffrement des cookies la rend anonyme (renvoi vers le login pendant un upload de photo).
     */
    public function test_only_stateless_middleware_is_persistent_for_livewire_requests(): void
    {
        $persistent = Livewire::getPersistentMiddleware();

        $this->assertContains(NoIndex::class, $persistent);
        $this->assertNotContains(StartSession::class, $persistent);
        $this->assertNotContains(EncryptCookies::class, $persistent);
    }

    public function test_login_page_is_not_indexed(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }
}
