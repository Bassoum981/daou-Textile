<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    private const string PASSWORD = 'un-mot-de-passe-solide';

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel('admin');
    }

    public function test_valid_credentials_lead_to_the_two_factor_challenge(): void
    {
        $user = User::factory()->create(['password' => self::PASSWORD]);

        $this->submitCredentials($user)
            ->assertHasNoFormErrors()
            ->assertNoRedirect()
            ->assertSet('userUndertakingMultiFactorAuthentication', fn (?string $value): bool => filled($value));

        $this->assertGuest();
    }

    public function test_admin_logs_in_with_password_and_app_code(): void
    {
        $user = User::factory()->create(['password' => self::PASSWORD]);
        $code = AppAuthentication::make()->getCurrentCode($user);

        $this->submitCredentials($user)
            ->set('data.multiFactor.app.code', $code)
            ->call('authenticate')
            ->assertHasNoErrors()
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_app_code_is_rejected(): void
    {
        $user = User::factory()->create(['password' => self::PASSWORD]);

        $this->submitCredentials($user)
            ->set('data.multiFactor.app.code', '000000')
            ->call('authenticate')
            ->assertHasErrors(['data.multiFactor.app.code']);

        $this->assertGuest();
    }

    public function test_recovery_code_works_only_once(): void
    {
        $user = User::factory()->create(['password' => self::PASSWORD]);
        $user->saveAppAuthenticationRecoveryCodes(array_map(bcrypt(...), ['code-de-secours-1', 'code-de-secours-2']));

        $this->submitCredentials($user)
            ->set('data.multiFactor.app.useRecoveryCode', true)
            ->set('data.multiFactor.app.recoveryCode', 'code-de-secours-1')
            ->call('authenticate')
            ->assertHasNoErrors()
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
        $this->assertCount(1, $user->fresh()->getAppAuthenticationRecoveryCodes());
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create(['password' => self::PASSWORD]);

        Livewire::test(Login::class)
            ->fillForm(['email' => $user->email, 'password' => 'mauvais'])
            ->call('authenticate')
            ->assertHasFormErrors(['email']);

        $this->assertGuest();
    }

    public function test_admin_without_two_factor_must_set_it_up_first(): void
    {
        $this->actingAs(User::factory()->withoutAppAuthentication()->create())
            ->get('/admin')
            ->assertRedirect('/admin/multi-factor-authentication/set-up');
    }

    public function test_two_factor_secrets_are_encrypted_and_never_serialized(): void
    {
        $user = User::factory()->create();
        $user->saveAppAuthenticationRecoveryCodes(['secours']);

        $stored = DB::table('users')->where('id', $user->id)->first();

        $this->assertNotSame($user->getAppAuthenticationSecret(), $stored->app_authentication_secret);
        $this->assertStringNotContainsString('secours', $stored->app_authentication_recovery_codes);
        $this->assertArrayNotHasKey('app_authentication_secret', $user->toArray());
        $this->assertArrayNotHasKey('app_authentication_recovery_codes', $user->toArray());
    }

    private function submitCredentials(User $user): Testable
    {
        return Livewire::test(Login::class)
            ->fillForm(['email' => $user->email, 'password' => self::PASSWORD])
            ->call('authenticate');
    }
}
