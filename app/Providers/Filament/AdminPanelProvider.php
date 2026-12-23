<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Navigation\NavigationItem; // Destek linki için gerekli
use Filament\Navigation\NavigationGroup; // Gruplandırma için gerekli

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->domain(parse_url(config('app.url'), PHP_URL_HOST))
            ->path('admin')
            ->login()
            ->profile()
            ->brandName('Süper Admin')
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\\Filament\\Admin\\Resources')
			->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\\Filament\\Admin\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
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
            ])
            // --- BURASI SENİN İSTEDİĞİN SİTE YÖNETİMİ VE DESTEK YAPISI ---
            ->navigationGroups([
    \Filament\Navigation\NavigationGroup::make()
         ->label('SİTE YÖNETİMİ') // Hepsi büyük harf olsun
         ->collapsible(true),
    \Filament\Navigation\NavigationGroup::make()
         ->label('Modüller')
         ->collapsible(true),
])
            ->navigationItems([
                NavigationItem::make('Destek')
                    ->url('https://google.com', shouldOpenInNewTab: true)
                    ->icon('heroicon-o-globe-alt') // Dünya ikonu (image_af2b20.png'deki gibi)
                    ->sort(100), // En altta durmasını sağlar
            ]);
    }
}
