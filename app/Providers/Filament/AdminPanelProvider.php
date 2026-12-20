<?php

namespace App\Providers\Filament;

use App\Http\Middleware\NoIndex;
use Filament\Actions\Action;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Auth\Pages\Login;
use Filament\FontProviders\LocalFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->login()
            ->profile()
            // Double authentification obligatoire : code d'une appli (Google Authenticator…) + codes de secours.
            // Désactivée en local (APP_ENV=local) pour développer sans téléphone ; active partout ailleurs, tests compris.
            ->multiFactorAuthentication(
                app()->isLocal() ? [] : [
                    AppAuthentication::make()
                        ->recoverable()
                        ->brandName('Daou Textile'),
                ],
                isRequired: ! app()->isLocal(),
            )
            ->brandName('Daou Textile')
            ->brandLogo(fn (): string => asset('images/logo/daou-logo-header-couleur.svg'))
            ->darkModeBrandLogo(fn (): string => asset('images/logo/daou-logo-header-negatif.svg'))
            ->brandLogoHeight('2.5rem')
            ->favicon(fn (): string => asset('favicon.svg'))
            ->colors([
                // Rouge Daou (kit logo) ; le reste de l'interface en gris neutres.
                'primary' => Color::hex('#EE3338'),
                'gray' => Color::Neutral,
            ])
            // Inter et Cinzel sont auto-hébergées par Vite (directive @fonts) : aucun appel à Bunny / Google.
            ->font('Inter', provider: LocalFontProvider::class)
            ->renderHook(PanelsRenderHook::HEAD_END, fn (): string => Blade::render('@fonts'))
            ->renderHook(PanelsRenderHook::SIMPLE_LAYOUT_START, fn (): View => view('filament.login-backdrop'), scopes: Login::class)
            ->darkMode()
            ->unsavedChangesAlerts()
            // Navigation sans rechargement complet : plus rapide sur le réseau mobile du vendeur.
            ->spa()
            ->userMenuItems([
                Action::make('site')
                    ->label('Voir le site')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (): string => route('home'), shouldOpenInNewTab: true),
            ])
            ->navigationGroups(['Catalogue', 'Boutique'])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            // Tableau de bord : App\Filament\Pages\Dashboard (découvert ci-dessus).
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([])
            ->middleware([NoIndex::class], isPersistent: true)
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
