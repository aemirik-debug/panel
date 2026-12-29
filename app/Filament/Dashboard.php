<?php

namespace App\Filament;

use App\Filament\Admin\Resources\SupportTicketCentralResource;
use App\Filament\Admin\Resources\TenantResource;
use App\Filament\App\Pages\SectorModule;
use App\Filament\App\Pages\SectorRequests;
use App\Filament\App\Pages\SectorWorkspace;
use App\Filament\App\Resources\Contacts\ContactResource;
use App\Filament\App\Resources\CustomPages\CustomPageResource;
use App\Filament\App\Resources\Galleries\GalleryResource;
use App\Filament\App\Resources\Menus\MenuResource;
use App\Filament\App\Resources\Portfolios\PortfolioResource;
use App\Filament\App\Resources\Post\PostResource;
use App\Filament\App\Resources\ProductResource;
use App\Filament\App\Resources\Services\ServiceResource;
use App\Filament\App\Resources\Settings\SettingResource;
use App\Filament\App\Resources\Sliders\SliderResource;
use App\Filament\App\Resources\SupportTickets\SupportTicketResource;
use App\Models\SectorEntry;
use App\Models\SectorRequest;
use App\Models\SupportTicket;
use App\Support\MoonPikStudio;
use App\Support\SectorCatalog;
use Filament\Facades\Filament;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationLabel = 'Genel bakış';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';

    protected string $view = 'filament.dashboard';

    public static function getNavigationUrl(): string
    {
        return Filament::getCurrentPanel()?->getId() === 'app'
            ? static::getUrl(['gorunum' => 'gelismis'])
            : parent::getNavigationUrl();
    }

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
        $siteUrl = $supportUrl = null;

        if (TenantResource::canAccess()) {
            $siteUrl = TenantResource::getUrl();
            $customers = TenantResource::getEloquentQuery();
            $metrics[] = ['Kayıtlı site sayısı', (clone $customers)->count(), 'globe-alt', $siteUrl, 'Müşteri sitelerini aç'];
            $metrics[] = ['Alan adı eksik siteler', (clone $customers)->doesntHave('domains')->count(), 'link', $siteUrl.'?filters[domain_missing][isActive]=1', 'Kurulumu bekleyen siteler'];
            $sites = $customers->with('domains')->latest()->limit(5)->get();
        }

        if (SupportTicketCentralResource::canAccess()) {
            $supportUrl = SupportTicketCentralResource::getUrl();
            $requests = SupportTicketCentralResource::getEloquentQuery();
            $tickets = $requests->whereNotIn('status', [SupportTicket::STATUS_CLOSED, 'kapandi']);
            $metrics[] = ['Açık talepler', (clone $tickets)->count(), 'lifebuoy', $supportUrl.'?filters[open][isActive]=1', 'Taleplere git'];
            $metrics[] = ['Okunmamış talepler', SupportTicketCentralResource::getEloquentQuery()->where('is_read', false)->count(), 'envelope', $supportUrl.'?filters[is_read][value]=0', 'Okunmamışları incele', true];
            $tickets = $tickets->orderBy('is_read')->latest('updated_at')->limit(5)->get();
        }

        return compact('metrics', 'sites', 'tickets', 'siteUrl', 'supportUrl');
    }

    private function siteOverview(): array
    {
        $metrics = $steps = $actions = [];
        $recent = collect();
        $settingsUrl = $settings = null;
        $hasContentModules = false;
        $totalContent = 0;
        $studio = MoonPikStudio::active();

        if (! $studio && SliderResource::canAccess()) {
            $actions[] = ['Slayt ve vitrini düzenle', 'photo', SliderResource::editorUrl()];
        }

        if (SettingResource::canAccess()) {
            $settings = SettingResource::getEloquentQuery()->first(['id', 'site_name', 'phone', 'email', 'logo', 'hero_title', 'meta_description']);
            if ($settings ? SettingResource::canEdit($settings) : SettingResource::canCreate()) {
                $settingsUrl = $settings ? SettingResource::getUrl('edit', ['record' => $settings]) : SettingResource::getUrl('create');
                $steps[] = ['Site adı ve logo', filled($settings?->site_name) && filled($settings?->logo), $settingsUrl];
                $steps[] = ['Telefon veya e-posta', filled($settings?->phone) || filled($settings?->email), $settingsUrl];
                $steps[] = ['Açılış alanı', filled($settings?->hero_title), $settingsUrl.'?ayar-sekmesi=anasayfa'];
                $steps[] = ['Arama sonucu açıklaması', filled($settings?->meta_description), $settingsUrl.'?ayar-sekmesi=arama'];
                $actions[] = [$studio ? 'Ana sayfa vitrinini düzenle' : 'Ana sayfayı düzenle', 'squares-2x2', $settingsUrl.'?ayar-sekmesi=anasayfa'];
            }
        }

        if (ContactResource::canAccess()) {
            $metrics[] = ['Okunmamış mesajlar', ContactResource::getEloquentQuery()->where('is_read', false)->count(),
                'envelope', ContactResource::getUrl().'?filters[unread][isActive]=1', 'Gelen kutusuna git', true];
        }

        $supportUrl = SupportTicketResource::canAccess() ? SupportTicketResource::getUrl() : null;
        if ($supportUrl) {
            $metrics[] = ['Yeni destek yanıtları', (int) SupportTicketResource::getNavigationBadge(), 'lifebuoy', $supportUrl, 'Yanıtları aç', true];
        }

        foreach ([
            [CustomPageResource::class, 'Sayfa', 'document-text', 'is_active', 'title'],
            [ServiceResource::class, 'Hizmet', 'briefcase', 'is_active', 'title'],
            [PortfolioResource::class, 'Proje', 'rectangle-stack', 'is_active', 'title'],
            [PostResource::class, 'Blog yazısı', 'pencil-square', 'is_published', 'title'],
            [ProductResource::class, 'Ürün', 'shopping-bag', 'is_active', 'name'],
        ] as [$resource, $label, $icon, $field, $name]) {
            if (! $resource::canAccess()) {
                continue;
            }
            $query = $resource::getEloquentQuery();
            $resourceUrl = $resource::getUrl();
            $showcase = $studio && in_array($resource, [PortfolioResource::class, ServiceResource::class], true);
            $count = (clone $query)->count();
            $totalContent += $count;
            $hasContentModules = true;

            if ($showcase) {
                $steps[] = [$label.' içeriklerini düzenle', $count > 0, $resourceUrl];
            }
            if ($resource === CustomPageResource::class) {
                $published = (clone $query)->where($field, true)->count();
                $drafts = $count - $published;
                $metrics[] = ['Yayındaki sayfalar', $published, $icon, $resourceUrl, $drafts ? $drafts.' taslak' : 'Sayfaları yönet'];
                $steps[] = ['İlk sayfa yayında', $published > 0, $resourceUrl];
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
        if ($hasContentModules) {
            $metrics[] = ['Toplam içerik', $totalContent, 'rectangle-stack', '#son-duzenlenenler', 'İçeriklere git'];
        }

        $sectorProfile = tenant()->sectorProfile();
        $sectorModules = array_intersect(array_keys(SectorCatalog::MODULES), tenant()->activeModules());
        if ($sectorModules) {
            $entries = SectorEntry::query()->whereIn('module', $sectorModules);
            $workspace = SectorWorkspace::getUrl();
            array_unshift($actions, ['Site içeriklerini aç', 'squares-2x2', $workspace]);
            $metrics = [
                ['Yayındaki sektör kayıtları', (clone $entries)->published()->count(), 'rectangle-stack', $workspace, 'İçerikleri yönet'],
                ['Planlı yayınlar', (clone $entries)->where('published_at', '>', now())->count(), 'calendar-days', $workspace, 'Yayınları incele'],
                ['Taslak sektör kayıtları', (clone $entries)->whereNull('published_at')->count(), 'document-text', '#son-duzenlenenler', 'İçeriklere git'],
                ...array_slice($metrics, 0, 1),
            ];
            if (SectorRequests::canAccess()) {
                $metrics[3] = ['Yeni başvurular', SectorRequest::query()->where('status', 'new')->count(), 'inbox-stack', SectorRequests::getUrl(), 'Başvuruları incele'];
            }
            foreach ($entries->latest('updated_at')->limit(5)->get() as $entry) {
                $recent->push([
                    'title' => $entry->title, 'type' => SectorCatalog::moduleLabel($entry->module, $sectorProfile), 'date' => $entry->updated_at,
                    'live' => $entry->published_at?->isPast() ?? false,
                    'status' => $entry->published_at?->isFuture() ? 'Planlandı' : null,
                    'url' => SectorModule::getUrl(['module' => $entry->module, 'tableSearch' => $entry->title]),
                ]);
            }
        }

        $recent = $recent->sortByDesc('date')->take(5);
        return compact('studio', 'metrics', 'steps', 'actions', 'recent');
    }
}
