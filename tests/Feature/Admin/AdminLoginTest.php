<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel('admin');
    }

    public function test_admin_logs_in_with_valid_credentials(): void
    {
        $user = User::factory()->create(['password' => 'un-mot-de-passe-solide']);

        Livewire::test(Login::class)
            ->fillForm(['email' => $user->email, 'password' => 'un-mot-de-passe-solide'])
            ->call('authenticate')
            ->assertHasNoFormErrors()
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create(['password' => 'un-mot-de-passe-solide']);

        Livewire::test(Login::class)
            ->fillForm(['email' => $user->email, 'password' => 'mauvais'])
            ->call('authenticate')
            ->assertHasFormErrors(['email']);

        $this->assertGuest();
    }
}
