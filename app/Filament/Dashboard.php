<?php

namespace App\Filament;

use App\Filament\Admin\Resources\SupportTicketCentralResource;
use App\Filament\Admin\Resources\TenantResource;
use App\Filament\App\Resources\Contacts\ContactResource;
use App\Filament\App\Resources\CustomPages\CustomPageResource;
use App\Filament\App\Resources\Galleries\GalleryResource;
use App\Filament\App\Resources\Menus\MenuResource;
use App\Filament\App\Resources\Post\PostResource;
use App\Filament\App\Resources\ProductResource;
use App\Filament\App\Resources\Services\ServiceResource;
use App\Filament\App\Resources\Settings\SettingResource;
use App\Filament\App\Resources\SupportTickets\SupportTicketResource;
use App\Models\SupportTicket;
use App\Support\MoonPikStudio;
use App\Filament\App\Resources\Portfolios\PortfolioResource;
use App\Support\SiteTheme;
use Filament\Facades\Filament;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationLabel = 'Genel bakış';

    protected string $view = 'filament.dashboard';

    public function getTitle(): string
    {
        return 'Genel bakış';
    }

    public function getHeading(): ?string
    {
        return null;
    }

    protected function getViewData(): array
    {
        $central = Filament::getCurrentPanel()->getId() === 'admin';
        abort_unless($central === ! tenancy()->initialized, 403);

        return ['central' => $central] + ($central ? $this->centralOverview() : $this->siteOverview());
    }

    private function centralOverview(): array
    {
        $metrics = [];
        $sites = $tickets = collect();
        $siteUrl = $supportUrl = $createUrl = null;

        if (TenantResource::canAccess()) {
            $siteUrl = TenantResource::getUrl();
            $createUrl = TenantResource::canCreate() ? TenantResource::getUrl('create') : null;
            $customers = TenantResource::getEloquentQuery();
            $metrics[] = ['Kayıtlı site', (clone $customers)->count(), 'globe-alt', $siteUrl];
            $metrics[] = ['Alan adı eksik', (clone $customers)->doesntHave('domains')->count(), 'link', $siteUrl.'?filters[domain_missing][isActive]=1'];
            $sites = $customers->with('domains')->latest()->limit(5)->get();
        }

        if (SupportTicketCentralResource::canAccess()) {
            $supportUrl = SupportTicketCentralResource::getUrl();
            $requests = SupportTicketCentralResource::getEloquentQuery();
            $metrics[] = ['Okunmamış talep', (clone $requests)->where('is_read', false)->count(), 'envelope', $supportUrl.'?filters[is_read][value]=0'];
            $tickets = $requests->whereNotIn('status', [SupportTicket::STATUS_CLOSED, 'kapandi']);
            $metrics[] = ['Açık talep', (clone $tickets)->count(), 'lifebuoy', $supportUrl.'?filters[open][isActive]=1'];
            $tickets = $tickets->orderBy('is_read')->latest('updated_at')->limit(5)->get();
        }

        return compact('metrics', 'sites', 'tickets', 'siteUrl', 'supportUrl', 'createUrl');
    }

    private function siteOverview(): array
    {
        $metrics = $steps = $actions = [];
        $recent = collect();
        $settingsUrl = $settings = null;
        $studio = MoonPikStudio::active();
        $theme = $studio ? 'MoonPik Teknoloji' : SiteTheme::options()[SiteTheme::resolve(tenant('theme'))];

        if (SettingResource::canAccess()) {
            $settings = SettingResource::getEloquentQuery()->first(['id', 'site_name', 'phone', 'email', 'logo', 'hero_title', 'meta_description']);
            if ($settings ? SettingResource::canEdit($settings) : SettingResource::canCreate()) {
                $settingsUrl = $settings ? SettingResource::getUrl('edit', ['record' => $settings]) : SettingResource::getUrl('create');
                $steps[] = $studio ? ['Açılış metnini kaydet', filled($settings?->hero_title), $settingsUrl.'?ayar-sekmesi=anasayfa'] : ['Site adı ve logo', (bool) (filled($settings?->site_name) && filled($settings?->logo)), $settingsUrl];
                $steps[] = ['Telefon veya e-posta', filled($settings?->phone) || filled($settings?->email), $settingsUrl];
                $steps[] = ['Arama sonucu açıklaması', filled($settings?->meta_description), $settingsUrl.'?ayar-sekmesi=arama'];
                $actions[] = ['Ana sayfayı düzenle', 'squares-2x2', $settingsUrl.'?ayar-sekmesi=anasayfa'];
            }
        }

        if (ContactResource::canAccess()) {
            $metrics[] = ['Okunmamış mesaj', ContactResource::getEloquentQuery()->where('is_read', false)->count(),
                'envelope', ContactResource::getUrl().'?filters[unread][isActive]=1'];
        }

        foreach ([
            [PortfolioResource::class, 'Proje', 'Yayındaki proje', 'rectangle-stack', 'is_active', 'title'],
            [CustomPageResource::class, 'Sayfa', 'Yayındaki sayfa', 'document-text', 'is_active', 'title'],
            [ServiceResource::class, 'Hizmet', 'Yayındaki hizmet', 'briefcase', 'is_active', 'title'],
            [PostResource::class, 'Blog yazısı', 'Yayındaki yazı', 'pencil-square', 'is_published', 'title'],
            [ProductResource::class, 'Ürün', 'Yayındaki ürün', 'shopping-bag', 'is_active', 'name'],
        ] as [$resource, $label, $publishedLabel, $icon, $field, $name]) {
            if (! $resource::canAccess()) {
                continue;
            }
            $query = $resource::getEloquentQuery();
            $published = (clone $query)->where($field, true)->count();
            $showcase = $studio && in_array($resource, [PortfolioResource::class, ServiceResource::class], true);
            if ($showcase) {
                $publishedLabel = $label.' kaydı';
                $published = (clone $query)->count();
                $steps[] = [$label.' içeriklerini düzenle', $published > 0, $resource::getUrl()];
            }
            if (! $studio && $resource === CustomPageResource::class) {
                $steps[] = ['İlk sayfa yayında', $published > 0, $resource::getUrl()];
            }
            if (count($metrics) < 4) {
                $metrics[] = [$publishedLabel, $published, $icon, $resource::getUrl()];
            }
            if ($showcase) {
                $actions[] = [$resource === PortfolioResource::class ? 'Referansları düzenle' : 'Hizmetleri düzenle', $icon, $resource::getUrl()];
            } elseif ($resource::canCreate()) {
                $actions[] = [$label.' ekle', $icon, $resource::getUrl('create')];
            }
            foreach ($query->orderByDesc('updated_at')->limit(5)->get() as $item) {
                if ($resource::canEdit($item)) {
                    $recent->push([
                        'title' => $item->{$name}, 'type' => $label, 'icon' => $icon,
                        'date' => $item->updated_at, 'live' => (bool) $item->{$field},
                        'url' => $resource::getUrl('edit', ['record' => $item]),
                    ]);
                }
            }
        }

        if (MenuResource::canAccess()) {
            if (! $studio) {
                $steps[] = ['Menü bağlantısı', MenuResource::getEloquentQuery()->where('is_active', true)->exists(), MenuResource::getUrl()];
            }
            $actions[] = ['Menüyü düzenle', 'bars-3', MenuResource::getUrl()];
        }
        if (GalleryResource::canAccess()) {
            $actions[] = ['Galeriyi aç', 'photo', GalleryResource::getUrl()];
        }
        $supportUrl = SupportTicketResource::canAccess() ? SupportTicketResource::getUrl() : null;
        if ($supportUrl && count($metrics) < 4) {
            $metrics[] = ['Yeni destek yanıtı', (int) SupportTicketResource::getNavigationBadge(), 'lifebuoy', $supportUrl];
        }

        $recent = $recent->sortByDesc('date')->take(5);
        $siteName = $settings?->site_name ?: ($studio ? 'MoonPik' : request()->getHost());

        return compact('studio', 'metrics', 'steps', 'actions', 'recent', 'siteName', 'theme', 'settingsUrl', 'supportUrl');
    }
}
