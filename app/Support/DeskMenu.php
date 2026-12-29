<?php

namespace App\Support;

use App\Filament\App\Pages\EasyDesk;
use App\Filament\App\Pages\PublicationPlanner;
use App\Filament\App\Pages\SectorModule;
use App\Filament\App\Pages\ServiceAreas;
use App\Filament\App\Resources\AnnouncementResource;
use App\Filament\App\Resources\CustomPages\CustomPageResource;
use App\Filament\App\Resources\Events\EventResource;
use App\Filament\App\Resources\Galleries\GalleryResource;
use App\Filament\App\Resources\Maps\MapResource;
use App\Filament\App\Resources\Menus\MenuResource;
use App\Filament\App\Resources\Portfolios\PortfolioResource;
use App\Filament\App\Resources\Post\PostResource;
use App\Filament\App\Resources\ProductResource;
use App\Filament\App\Resources\Services\ServiceResource;
use App\Filament\App\Resources\Settings\SettingResource;
use App\Filament\App\Resources\Sliders\SliderResource;
use App\Filament\App\Resources\SocialMedia\SocialMediaResource;
use App\Filament\App\Resources\SupportTickets\SupportTicketResource;
use App\Filament\Pages\WebsiteAssistant;
use App\Models\DeskPost;
use App\Models\Setting;

final class DeskMenu
{
    public const PRIORITIES = [
        'saglik' => ['clinical_services', 'slots', 'people', 'visit_guides'],
        'yapi' => ['developments', 'properties', 'project_updates', 'showroom_visits'],
        'sanayi' => ['supplies', 'case_studies', 'documents', 'certificates'],
        'danismanlik' => ['expertise', 'articles', 'people', 'case_studies'],
        'egitim' => ['courses', 'classes', 'admissions', 'bulletins'],
        'turizm' => ['rooms', 'dining', 'dining_bookings', 'offers', 'tours'],
        'otomotiv' => ['repair_services', 'fleet', 'rates', 'shipment_tracking'],
        'oda' => ['bulletins', 'member_services', 'events_program', 'fee_schedules'],
        'haber' => ['news', 'articles', 'topics', 'people', 'bulletins'],
        'emlak' => ['properties', 'developments', 'people', 'showroom_visits'],
        'dans' => ['classes', 'passes', 'people', 'admissions'],
        'salon' => ['treatments', 'slots', 'passes', 'people'],
        'tedarik' => ['supplies', 'topics', 'documents'],
        'akademi' => ['courses', 'people', 'topics', 'learning_materials'],
    ];

    public static function link(string $screen, array $data = []): string
    {
        return EasyDesk::getUrl(['screen' => $screen] + $data);
    }

    public static function count(): int
    {
        return DeskInbox::sources() ? DeskInbox::rows()->where('stage', 'new')->count() : 0;
    }

    public static function measures(): bool
    {
        $settings = Setting::first();

        return tenant()->sectorProfile() !== 'saglik' && ! SiteQuality::noindex(tenant(), $settings)
            && (bool) SiteQuality::analytics($settings);
    }

    public static function cards(): array
    {
        $site = tenant();
        $profile = $site->sectorProfile();
        $cards = [];
        $add = function ($key, $label, $hint, $icon, $url, $terms = '') use (&$cards) {
            $cards[$key] = compact('label', 'hint', 'icon', 'url', 'terms');
        };
        if (DeskInbox::sources()) {
            $add('inbox', 'Gelen talepler', 'Mesajları ve teklifleri takip et', 'inbox', self::link('talepler'), 'müşteri iletişim başvuru rezervasyon arama');
        }
        $quick = DeskPost::enabled();
        $addPost = function () use ($add, $quick) {
            if ($quick) {
                $add('new', 'Yeni paylaşım', 'Fotoğraf, video veya duyuru ekle', 'camera', self::link('paylas'), 'yaptığım iş paylaş paylaşım eklemek yayınla gönderi resim örnekler kampanya');
            }
        };
        if (! in_array($profile, ['haber', 'oda', 'egitim', 'akademi'], true)) {
            $addPost();
        }
        $order = array_unique([...(self::PRIORITIES[$profile] ?? []), ...SectorCatalog::profileModules($profile), ...array_keys(SectorCatalog::MODULES)]);
        $items = [];
        foreach ($order as $key) {
            if (! isset(SectorCatalog::MODULES[$key]) || ! $site->hasModule($key)) {
                continue;
            }
            $def = SectorCatalog::MODULES[$key];
            $label = SectorCatalog::moduleLabel($key, $profile);
            $price = collect($def['fields'])->contains(fn ($field) => $field[1] === 'money');
            [$title,$hint] = match ($key) {
                'news' => ['Haberlerim', 'Haber yaz veya manşet seç'],
                'properties' => ['İlanlarım', 'İlan ekle, fiyat veya fotoğraf değiştir'],
                'dining' => ['Yemek menüsü', 'Ürünleri ve fiyatları düzenle'],
                'repair_services','treatments' => ['Hizmetlerim', $price ? 'Hizmet ve fiyat düzenle' : 'Yeni hizmet ekle veya düzenle'],
                'slots' => ['Randevu saatleri', 'Uygun saatleri ve ekibi düzenle'],
                'supplies' => ['Ürün kataloğum', 'Ürün, fiyat ve stok yönetimi'],
                'classes' => ['Ders programım', 'Saatleri ve kontenjanı düzenle'],
                default => [$label, $price ? 'Fiyat ve bilgileri düzenle' : $def['singular'].' ekle veya düzenle'],
            };
            $items[$key] = [$key, $title, $hint, $def['icon'], SectorModule::getUrl(['module' => $key]), $label.($price ? ' ücret tutar fiyatlarım güncelle' : '')];
        }
        if ($profile === 'saglik' && isset($items['photo_sets'])) {
            $add(...$items['photo_sets']);
        }
        foreach (array_slice($items, 0, 2) as $item) {
            $add(...$item);
        }
        $addPost();
        if ($site->hasModule('settings') || $site->hasModule('social_media')) {
            $add('info', 'İşletme bilgilerim', $site->hasModule('social_media') ? ($site->hasModule('settings') ? 'Telefon, adres ve WhatsApp' : 'WhatsApp numaram') : 'Telefon, adres ve e-posta', 'building-storefront', self::link('isletme'), 'telefon numaramı değiştir whatsapp eposta adres konum sosyal medya');
        }
        if (DeskPrices::groups()) {
            $add('prices', 'Fiyatlarım', 'Listeden seç ve fiyatı değiştir', 'banknotes', self::link('fiyatlar'), 'ücret tutar fiyat değiştirme güncelle');
        }
        if ($profile === 'haber' && PublicationPlanner::canAccess()) {
            $add('plan', 'Yayın takvimi', 'İleri tarih seç, sırayı düzenle', 'calendar-days', PublicationPlanner::getUrl());
        }
        if ($quick) {
            $add('feed', 'Paylaşımlarım', 'Taslakları ve yayınları düzenle', 'photo', self::link('liste'), 'düzenle işler fotoğraf video paylaşım duyuru');
        }
        if (PublicationPlanner::canAccess()) {
            $add('plan', 'Yayın takvimi', 'İleri tarih seç, sırayı düzenle', 'calendar-days', PublicationPlanner::getUrl(), 'planla zamanla saat tarih toplu planlı yayınlar');
        }
        foreach (array_slice($items, 2) as $item) {
            $add(...$item);
        }
        foreach ([
            [ServiceResource::class, 'Hizmetler', 'Sunduğum hizmetleri düzenle', 'wrench-screwdriver'],
            [PortfolioResource::class, 'Projelerim', 'Tamamlanan işleri ve galeriyi düzenle', 'rectangle-stack'],
            [PostResource::class, 'Blog yazılarım', 'Yazı ekle veya düzenle', 'pencil-square'],
            [ProductResource::class, 'Ürünlerim', 'Fiyat ve ürün bilgilerini değiştir', 'shopping-bag'],
            [GalleryResource::class, 'Fotoğraf albümleri', 'Fotoğrafları grupla', 'photo'],
            [CustomPageResource::class, 'Sayfalarım', 'Hakkımızda ve diğer sayfalar', 'document-text'],
            [MenuResource::class, 'Site menüsü', 'Site bağlantılarını düzenle', 'bars-3'],
            [SettingResource::class, 'Site görünümü', 'Logo, renkler ve ana sayfa', 'paint-brush'],
            [SocialMediaResource::class, 'Sosyal medya', 'Instagram, Facebook ve WhatsApp', 'chat-bubble-left-right'],
            [SliderResource::class, 'Ana sayfa vitrini', 'Slayt ve kapak görselleri', 'rectangle-group'],
            [ServiceAreas::class, 'Hizmet bölgelerim', 'İl ve ilçe sayfalarını yönet', 'map-pin'],
            [MapResource::class, 'Haritalar', 'Konumumu düzenle', 'map'],
            [EventResource::class, 'Etkinlik takvimi', 'Etkinlik planla', 'calendar'],
            [AnnouncementResource::class, 'Duyurular', 'Duyuru ve kampanyaları yönet', 'megaphone'],
            [WebsiteAssistant::class, 'Site asistanı', 'Bilgilerinle site taslağı hazırla', 'sparkles'],
            [SupportTicketResource::class, 'Yardım al', 'Destek talebi oluştur', 'lifebuoy'],
        ] as [$class,$label,$hint,$icon]) {
            if ($class::canAccess()) {
                $add($class,$label,$hint,$icon,$class::getUrl());
            }
        }

        return $cards;
    }
}
