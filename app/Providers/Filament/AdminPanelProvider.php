<?php

namespace App\Providers\Filament;

use App\Filament\Admin\Resources\TenantResource;
use App\Filament\Dashboard;
use App\Filament\PanelAvatarProvider;
use App\Filament\PanelLogin;
use App\Filament\Pages\WebsiteAssistant;
use App\Http\Middleware\SetPanelLocale;
use App\Http\Controllers\SectorSiteController;
use Filament\Enums\UserMenuPosition;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        $hosts = array_values(array_unique(array_filter([
            parse_url(config('app.url'), PHP_URL_HOST),
            config('app.admin_fallback_host'),
        ])));

        return $panel
            ->default()
            ->id('admin')
            ->domains($hosts)
            ->path('admin')
            ->login(PanelLogin::class)
            ->profile()
            ->userMenu(position: UserMenuPosition::Sidebar)
            ->defaultAvatarProvider(PanelAvatarProvider::class)
            ->brandName('MoonPik · Süper Admin')
            ->darkMode(false)
            ->unsavedChangesAlerts()
            ->brandLogo(fn () => view('filament.brand'))
            ->viteTheme('resources/css/filament/moonpik.css')
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('16rem')
            ->renderHook(PanelsRenderHook::TOPBAR_LOGO_AFTER, fn () => view('filament.panel-context'))
            ->renderHook(PanelsRenderHook::TOPBAR_END, fn () => view('filament.panel-actions'))
            ->renderHook(PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, fn () => view('filament.login-context'))
            ->colors([
                'primary' => Color::hex('#00288e'),
            ])
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\\Filament\\Admin\\Resources')
            ->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\\Filament\\Admin\\Pages')
            ->pages([
                Dashboard::class,
                WebsiteAssistant::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->middleware([SetPanelLocale::class], isPersistent: true)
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
            ])
            ->authenticatedRoutes(function (): void {
                Route::prefix('sablon-onizleme/{profile}')->name('sector-preview.')->group(function (): void {
                    Route::get('/', [SectorSiteController::class, 'demo'])->name('home');
                    Route::get('/kurumsal', [SectorSiteController::class, 'demoAbout'])->name('about');
                    Route::get('/basvuru', [SectorSiteController::class, 'demoApply'])->name('apply');
                    Route::get('/{catalog}', [SectorSiteController::class, 'demo'])->name('index');
                    Route::get('/{catalog}/{slug}', [SectorSiteController::class, 'demo'])->name('show');
                });
            })
            ->navigationItems([
                NavigationItem::make('Yeni müşteri sitesi')
                    ->group('Siteler')
                    ->icon('heroicon-o-plus-circle')
                    ->sort(10)
                    ->url(fn () => TenantResource::getUrl('create'))
                    ->visible(fn () => TenantResource::canCreate()),
            ])
            ->navigationGroups([
                'Siteler',
                'Destek',
            ]);
    }
}
