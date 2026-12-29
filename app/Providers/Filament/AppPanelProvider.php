<?php

namespace App\Providers\Filament;

use App\Filament\App\Resources\Settings\SettingResource;
use App\Filament\Dashboard;
use App\Filament\PanelAvatarProvider;
use App\Filament\PanelLogin;
use App\Filament\Pages\WebsiteAssistant;
use App\Http\Middleware\RedirectStaleFilamentEditRequests;
use App\Http\Middleware\SetPanelLocale;
use Filament\Enums\UserMenuPosition;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AppPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('app')
            ->path('yonetim')
            ->login(PanelLogin::class)
            ->profile()
            ->userMenu(position: UserMenuPosition::Sidebar)
            ->defaultAvatarProvider(PanelAvatarProvider::class)
            ->brandName('Site Yönetimi')
            ->darkMode(false)
            ->unsavedChangesAlerts()
            ->brandLogo(fn () => view('filament.brand'))
            ->viteTheme('resources/css/filament/moonpik.css')
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('16rem')
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => view('filament.desk.assets'))
            ->renderHook(PanelsRenderHook::PAGE_HEADER_WIDGETS_BEFORE, fn (array $scopes) => view('filament.panel-guide', [
                'guide' => \App\Filament\App\PanelGuide::forPage($scopes),
            ]))
            ->renderHook(PanelsRenderHook::TOPBAR_LOGO_AFTER, fn () => view('filament.panel-context'))
            ->renderHook(PanelsRenderHook::TOPBAR_END, fn () => view('filament.panel-actions'))
            ->renderHook(PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, fn () => view('filament.login-context'))
            ->colors([
                'primary' => Color::hex('#00288e'),
            ])
            ->discoverResources(in: app_path('Filament/App/Resources'), for: 'App\\Filament\\App\\Resources')
            ->discoverPages(in: app_path('Filament/App/Pages'), for: 'App\Filament\App\Pages')
            ->pages([
                Dashboard::class,
                WebsiteAssistant::class,
            ])
            ->discoverWidgets(in: app_path('Filament/App/Widgets'), for: 'App\Filament\App\Widgets')
            ->navigationItems([
                NavigationItem::make('Ana sayfa')
                    ->group('İçerik')
                    ->icon('heroicon-o-home')
                    ->sort(5)
                    ->url(fn () => SettingResource::getUrl('index', ['ayar-sekmesi' => 'anasayfa']))
                    ->isActiveWhen(fn () => request()->routeIs('filament.app.resources.settings.*') && request()->query('ayar-sekmesi') === 'anasayfa')
                    ->visible(fn () => SettingResource::canAccess()),
            ])
            ->navigationGroups([
                NavigationGroup::make('İçerik')->extraSidebarAttributes(['data-mp-area' => 'content']),
                NavigationGroup::make('Sektör modülleri')->extraSidebarAttributes(['data-mp-area' => 'sector'])->collapsed(),
                NavigationGroup::make('Görseller')->extraSidebarAttributes(['data-mp-area' => 'media']),
                NavigationGroup::make('Ürünler')->extraSidebarAttributes(['data-mp-area' => 'catalog']),
                NavigationGroup::make('İletişim ve Destek')->extraSidebarAttributes(['data-mp-area' => 'inbox']),
                NavigationGroup::make('Ayarlar')->extraSidebarAttributes(['data-mp-area' => 'settings']),
            ])
            ->middleware([SetPanelLocale::class], isPersistent: true)
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                \Stancl\Tenancy\Middleware\InitializeTenancyByDomain::class,
                \Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains::class,
                RedirectStaleFilamentEditRequests::class,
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
