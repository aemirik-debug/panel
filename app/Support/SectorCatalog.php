<?php

namespace App\Support;

use App\Models\Tenant;

class SectorCatalog
{
    public const PROFILES = [
        ...SectorPortfolio::PROFILES,
        'haber' => ['label' => 'Haber ve yayın', 'title' => 'Gündemi takip edin', 'intro' => 'Günün haberleri, dosyalar ve yazarlarımızın yazıları.', 'image' => 'haber.webp', 'modules' => ['news', 'topics', 'people']],
        'emlak' => ['label' => 'Emlak ofisi', 'title' => 'Aradığınız yer burada', 'intro' => 'Satılık ve kiralık portföyü keşfedin, danışmanlarımızla görüşün.', 'image' => 'emlak.webp', 'modules' => ['properties', 'people', 'requests']],
        'dans' => ['label' => 'Dans ve spor stüdyosu', 'title' => 'Harekete yer açın', 'intro' => 'Ders programını keşfedin, seviyenize uygun bir sınıfa katılın.', 'image' => null, 'modules' => ['classes', 'people', 'passes', 'requests']],
        'salon' => ['label' => 'Güzellik ve bakım', 'title' => 'Bakım için zaman ayırın', 'intro' => 'Hizmetleri inceleyin, uzmanınızı tanıyın ve uygun bir saat seçin.', 'image' => 'salon.webp', 'modules' => ['treatments', 'slots', 'people', 'passes', 'requests']],
        'tedarik' => ['label' => 'B2B tedarik', 'title' => 'İşletmeniz için ürün kataloğu', 'intro' => 'Ürünleri ve stok durumunu inceleyin, alımınız için teklif isteyin.', 'image' => 'pazaryeri.webp', 'modules' => ['supplies', 'topics', 'requests']],
        'akademi' => ['label' => 'Akademi ve kurs', 'title' => 'Bir sonraki adımınızı seçin', 'intro' => 'Eğitimleri, başlangıç tarihlerini ve eğitmenleri keşfedin.', 'image' => 'egitim.webp', 'modules' => ['courses', 'people', 'topics', 'requests']],
    ];

    public const MODULES = [
        ...SectorPortfolio::MODULES,
        ...SectorExtensions::MODULES,
        'locales' => ['label' => 'İngilizce site ve çeviriler', 'singular' => 'İngilizce site metni', 'path' => null, 'icon' => 'language', 'fields' => [
            'hero_title' => ['İngilizce açılış başlığı', 'text', true],
            'hero_intro' => ['İngilizce açılış metni', 'textarea', true],
            'hero_button' => ['İngilizce açılış düğmesi', 'text'],
            'meta_description' => ['İngilizce SEO açıklaması', 'textarea'],
        ]],
        'news' => ['label' => 'Haberler', 'singular' => 'Haber', 'path' => 'haberler', 'icon' => 'newspaper', 'relations' => ['topics' => 'Kategori', 'people' => 'Yazar'], 'fields' => [
            'priority' => ['Yayın türü', ['normal' => 'Haber', 'kose' => 'Köşe yazısı', 'manset' => 'Manşet', 'son-dakika' => 'Son dakika']],
        ]],
        'topics' => ['label' => 'Kategoriler', 'singular' => 'Kategori', 'path' => null, 'icon' => 'tag', 'fields' => []],
        'properties' => ['label' => 'Emlak ilanları', 'singular' => 'İlan', 'path' => 'ilanlar', 'icon' => 'building-office-2', 'relations' => ['people' => 'Danışman'], 'gallery' => true, 'request' => 'Görüşme talebi', 'fields' => [
            'deal' => ['İşlem', ['satilik' => 'Satılık', 'kiralik' => 'Kiralık'], true], 'location' => ['Konum', 'text', true], 'price' => ['Fiyat (TL)', 'money'], 'area' => ['Alan (m²)', 'integer'], 'rooms' => ['Oda sayısı', 'text'],
            'plan_pdf' => ['Kat planı (PDF)', 'pdf'], 'catalog_pdf' => ['İlan broşürü (PDF)', 'pdf'],
        ]],
        'classes' => ['label' => 'Ders programı', 'singular' => 'Ders', 'path' => 'dersler', 'icon' => 'calendar-days', 'relations' => ['people' => 'Eğitmen'], 'request' => 'Ders başvurusu', 'capacity' => true, 'fields' => [
            'starts_at' => ['Başlangıç', 'date', true], 'duration' => ['Süre (dakika)', 'integer'], 'level' => ['Seviye', ['baslangic' => 'Başlangıç', 'orta' => 'Orta', 'ileri' => 'İleri', 'herkes' => 'Tüm seviyeler']], 'location' => ['Stüdyo', 'text'], 'capacity' => ['Kontenjan', 'integer', true],
        ]],
        'passes' => ['label' => 'Paketler', 'singular' => 'Paket', 'path' => 'paketler', 'icon' => 'ticket', 'request' => 'Paket bilgi talebi', 'fields' => [
            'sessions' => ['Seans sayısı', 'integer', true], 'price' => ['Fiyat (TL)', 'money'], 'duration_days' => ['Geçerlilik (gün)', 'integer'],
        ]],
        'people' => ['label' => 'Ekip ve profiller', 'singular' => 'Profil', 'path' => 'ekip', 'icon' => 'users', 'fields' => [
            'role' => ['Görev / uzmanlık', 'text', true], 'location' => ['Bölge / birim', 'text'],
        ]],
        'bulletins' => ['label' => 'Resmî duyurular', 'singular' => 'Duyuru', 'path' => 'duyurular', 'icon' => 'megaphone', 'fields' => [
            'reference' => ['Belge veya karar numarası', 'text'],
        ]],
        'documents' => ['label' => 'Belge arşivi', 'singular' => 'Belge', 'path' => 'belgeler', 'icon' => 'document-text', 'fields' => [
            'reference' => ['Belge numarası', 'text'], 'document_url' => ['Yayımlanan belge bağlantısı', 'url'], 'document_pdf' => ['Belge (PDF)', 'pdf'],
        ]],
        'events_program' => ['label' => 'Etkinlikler', 'singular' => 'Etkinlik', 'path' => 'etkinlikler', 'icon' => 'calendar-days', 'request' => 'Etkinlik başvurusu', 'capacity' => true, 'fields' => [
            'starts_at' => ['Başlangıç', 'date', true], 'location' => ['Yer', 'text'], 'capacity' => ['Kontenjan', 'integer'],
        ]],
        'treatments' => ['label' => 'Bakım hizmetleri', 'singular' => 'Bakım hizmeti', 'path' => 'bakim-hizmetleri', 'icon' => 'sparkles', 'request' => 'Hizmet talebi', 'fields' => [
            'duration' => ['Süre (dakika)', 'integer'], 'price' => ['Fiyat (TL)', 'money'],
        ]],
        'slots' => ['label' => 'Randevu saatleri', 'singular' => 'Randevu saati', 'path' => 'randevu', 'icon' => 'clock', 'relations' => ['treatments' => 'Hizmet', 'people' => 'Uzman'], 'request' => 'Randevu talebi', 'capacity' => true, 'fields' => [
            'starts_at' => ['Randevu saati', 'date', true], 'duration' => ['Süre (dakika)', 'integer', true],
        ]],
        'supplies' => ['label' => 'Tedarik kataloğu', 'singular' => 'Katalog ürünü', 'path' => 'katalog', 'icon' => 'cube', 'relations' => ['topics' => 'Ürün grubu'], 'request' => 'Ürün teklif talebi', 'gallery' => true, 'specifications' => true, 'fields' => [
            'sku' => ['Ürün kodu', 'text', true], 'price' => ['Birim fiyat (TL)', 'money'], 'stock' => ['Stok adedi', 'integer'], 'minimum' => ['Asgari alım adedi', 'integer'],
            'spec_pdf' => ['Teknik şartname (PDF)', 'pdf'],
        ]],
        'courses' => ['label' => 'Eğitimler', 'singular' => 'Eğitim', 'path' => 'egitimler', 'icon' => 'academic-cap', 'relations' => ['topics' => 'Kategori', 'people' => 'Eğitmen'], 'request' => 'Eğitim başvurusu', 'capacity' => true, 'fields' => [
            'starts_at' => ['Başlangıç', 'date'], 'format' => ['Katılım biçimi', ['yerinde' => 'Yüz yüze', 'online' => 'Çevrimiçi', 'hibrit' => 'Hibrit']], 'location' => ['Eğitim yeri', 'text'], 'capacity' => ['Kontenjan', 'integer'], 'price' => ['Fiyat (TL)', 'money'],
        ]],
    ];

    public static function profileOptions(): array
    {
        return ['kurumsal' => 'Kurumsal / genel'] + array_map(fn (array $profile) => $profile['label'], self::PROFILES);
    }

    public static function moduleOptions(): array
    {
        return [
            'pages' => 'Sayfalar', 'menus' => 'Menüler', 'services' => 'Kurumsal hizmetler', 'sliders' => 'Görsel vitrin',
            'galleries' => 'Galeriler', 'contacts' => 'Genel iletişim kutusu', 'maps' => 'Haritalar',
            'social_media' => 'Sosyal medya', 'settings' => 'Site ayarları', 'users' => 'Yöneticiler',
            'comments' => 'Referans logoları', 'portfolios' => 'Projeler', 'posts' => 'Kurumsal blog',
            'announcements' => 'Klasik duyurular', 'events' => 'Klasik etkinlik takvimi', 'products' => 'Standart ürünler',
            'categories' => 'Standart ürün kategorileri', 'requests' => 'Sektör başvuruları ve talepler',
        ] + array_map(fn (array $module) => $module['label'], self::MODULES);
    }

    public static function defaults(string $package, ?string $profile): array
    {
        return array_values(array_unique(array_merge(
            Tenant::getPackageModules($package),
            self::profileModules($profile),
        )));
    }

    public static function profileModules(?string $profile): array
    {
        return isset(self::PROFILES[$profile])
            ? array_values(array_unique([...self::PROFILES[$profile]['modules'], ...SectorExtensions::SHARED, ...(SectorExtensions::BY_PROFILE[$profile] ?? [])]))
            : [];
    }

    public static function group(string $module): string
    {
        return match ($module) {
            'site_blocks', 'site_notices', 'partners', 'testimonials', 'patient_reviews', 'faq', 'photo_sets', 'results', 'project_metrics', 'locales' => 'Site içeriği ve görünüm',
            'people', 'committees', 'branches', 'service_areas', 'insurance_networks', 'credentials' => 'Ekip ve lokasyonlar',
            'articles', 'news', 'bulletins', 'press', 'documents', 'public_decisions', 'media_kit', 'certificates', 'learning_materials', 'topics' => 'Yayınlar, belgeler ve kategoriler',
            'classes', 'events_program', 'slots', 'admissions', 'showroom_visits', 'dining_bookings', 'tenders' => 'Takvim ve başvurular',
            default => 'Hizmetler, ürünler ve projeler',
        };
    }

    public static function moduleLabel(string $module, ?string $profile = null): string
    {
        if ($module === 'people') {
            return match ($profile) {
                'haber' => 'Yazarlar', 'emlak', 'yapi' => 'Danışmanlar', 'dans', 'akademi', 'egitim' => 'Eğitmenler',
                'oda' => 'Yönetim kurulu', 'salon', 'danismanlik' => 'Uzmanlar', 'saglik' => 'Hekim ve uzman kadrosu', default => self::MODULES['people']['label'],
            };
        }
        if ($module === 'events_program' && $profile === 'sanayi') {
            return 'Fuar ve etkinlikler';
        }
        if ($module === 'project_metrics' && ! in_array($profile, ['yapi', 'emlak'], true)) {
            return 'Kurum göstergeleri';
        }

        return self::MODULES[$module]['label'];
    }

    public static function style(?string $stored, ?string $profile): ?string
    {
        if (! isset(self::PROFILES[$profile])) {
            return null;
        }

        return SectorThemeCatalog::code($stored) ?? (self::PROFILES[$profile]['style'] ?? null);
    }

    public static function publicModules(Tenant $site): array
    {
        $profile = $site->sectorProfile();
        $moduleKeys = array_unique(array_merge(self::profileModules($profile), array_keys(self::MODULES)));
        $result = [];
        foreach ($moduleKeys as $module) {
            if (filled(self::MODULES[$module]['path'] ?? null) && $site->hasModule($module)) {
                $result[$module] = self::moduleLabel($module, $profile);
            }
        }

        return $result;
    }

    public static function homeSections(Tenant $site, ?array $stored = null): array
    {
        $defaults = [];
        foreach (self::publicModules($site) as $module => $label) {
            $defaults['sector_'.$module] = ['key' => 'sector_'.$module, 'label' => $label, 'is_visible' => true];
        }
        $ordered = [];
        foreach ($stored ?? [] as $row) {
            $key = is_array($row) ? ($row['key'] ?? null) : null;
            if (is_string($key) && isset($defaults[$key]) && ! isset($ordered[$key])) {
                $ordered[$key] = array_replace($defaults[$key], self::homeSectionData($row));
            }
        }

        return array_values($ordered + $defaults);
    }

    public static function homeSectionData(array $row): array
    {
        $data = ['is_visible' => (bool) ($row['is_visible'] ?? true)];
        foreach (['heading' => 120, 'description' => 450] as $key => $limit) {
            if (is_string($row[$key] ?? null) && ($value = trim($row[$key])) !== '') {
                $data[$key] = \Illuminate\Support\Str::limit($value, $limit, '');
            }
        }
        if (in_array($row['layout'] ?? null, ['list', 'columns'], true)) {
            $data['layout'] = $row['layout'];
        }
        if (in_array((int) ($row['limit'] ?? 0), [3, 6, 12], true)) {
            $data['limit'] = (int) $row['limit'];
        }

        return $data;
    }
}
