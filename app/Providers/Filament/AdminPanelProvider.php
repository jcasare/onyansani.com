<?php

namespace App\Providers\Filament;

use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->passwordReset()
            ->profile(isSimple: false)
            ->multiFactorAuthentication(
                AppAuthentication::make()->recoverable()->brandName('Onyansani'),
                isRequired: true,
            )
            ->brandName('Onyansani')
            ->brandLogo(asset('images/brand/logo-on-light.png'))
            ->darkModeBrandLogo(asset('images/brand/logo-on-dark.png'))
            ->brandLogoHeight('2.25rem')
            ->favicon(asset('favicon.ico'))
            ->font('Inter')
            ->colors([
                'primary' => Color::hex('#A8925A'),
                'gray' => Color::Stone,
            ])
            ->navigationGroups(['Catalogue', 'Content', 'Inbox', 'Settings'])
            ->sidebarCollapsibleOnDesktop()
            // Media library cards: let the content shrink to the card and float the checkbox over the image.
            ->renderHook(PanelsRenderHook::STYLES_AFTER, fn (): string => '<style>
                .media-grid .fi-ta-record { position: relative; }
                .media-grid .fi-ta-record-content-ctn { min-width: 0; padding-inline: .75rem; }
                .media-grid .fi-ta-record-content .fi-ta-col { width: 100%; }
                .media-grid .fi-ta-record-checkbox { position: absolute; top: 1.6rem; right: 1.6rem; z-index: 2; margin: 0; }
            </style>')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
