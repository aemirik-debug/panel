<?php

namespace App\Support;

class SectorThemeCatalog
{
    public const STITCH = [
        'lumina-klinik' => [
            'label' => 'Lumina Klinik', 'renderer' => 'lumina-klinik', 'example' => 'saglik', 'project' => '8474102077156178315',
            'character' => 'Açık adaçayı yüzeyler, serif başlıklar ve iki sütunlu klinik vitrini.',
            'sectors' => ['Diş kliniği', 'Estetik', 'Özel klinik'],
            'name' => 'Lumina Diş & Estetik Kliniği', 'title' => 'Sağlıklı ve doğal gülüşler için uzman diş hekimliği',
        ],
        'arkon-mimarlik' => [
            'label' => 'Arkon Mimarlık', 'renderer' => 'arkon-mimarlik', 'example' => 'yapi', 'project' => '8595504878027448247',
            'character' => 'Koyu zemin, bronz vurgular ve geniş mimari fotoğraflar.',
            'sectors' => ['Mimarlık', 'İnşaat', 'Gayrimenkul'],
            'name' => 'Arkon Mimarlık & Yapı', 'title' => 'Zamansız mimari, güvenilir yaşam alanları',
        ],
        'teknoform-sanayi' => [
            'label' => 'TeknoForm Sanayi', 'renderer' => 'teknoform-sanayi', 'example' => 'sanayi', 'project' => '14730607611747021137',
            'character' => 'Teknik ürün vitrini, belirgin katalog araması ve kobalt rengi teklif düğmeleri.',
            'sectors' => ['Üretim', 'Sanayi', 'İhracat'],
            'name' => 'TeknoForm', 'title' => 'Endüstriyel üretimde yüksek hassasiyet ve küresel ihracat',
        ],
        'kaya-hukuk' => [
            'label' => 'Kaya Hukuk', 'renderer' => 'kaya-hukuk', 'example' => 'danismanlik', 'project' => '7555547160122859014',
            'character' => 'Lacivert, bronz ve krem palet, ciddi tipografi ve üst iletişim şeridi.',
            'sectors' => ['Hukuk', 'Mali müşavirlik', 'Danışmanlık'],
            'name' => 'Kaya & Ortakları', 'title' => 'Kurumsal ve bireysel hukukta güvenilir çözüm ortağınız',
        ],
        'ritim-akademi' => [
            'label' => 'Ritim Akademi', 'renderer' => 'ritim-akademi', 'example' => 'egitim', 'project' => '12750751567603743791',
            'character' => 'Canlı mor vurgular, yuvarlak kartlar ve geniş stüdyo fotoğrafları.',
            'sectors' => ['Dans', 'Spor', 'Kurs ve akademi'],
            'name' => 'Ritim Akademi', 'title' => 'Ritmini keşfet, sahneye adım at',
        ],
        'mavi-tas-otel' => [
            'label' => 'Mavi Taş Otel', 'renderer' => 'mavi-tas-otel', 'example' => 'turizm', 'project' => '11942273948542655440',
            'character' => 'Tam genişlikte kıyı fotoğrafı, sıcak taş tonları ve ortalanmış serif başlıklar.',
            'sectors' => ['Butik otel', 'Restoran', 'Turizm'],
            'name' => 'Mavi Taş Butik Otel & Restoran', 'title' => 'Ege’nin sakinliğinde zamansız bir konaklama',
        ],
        'atlas-lojistik' => [
            'label' => 'Atlas Lojistik', 'renderer' => 'atlas-lojistik', 'example' => 'otomotiv', 'project' => '4598991478208500815',
            'character' => 'Grafit açılış, turuncu çağrılar ve işlevsel filo kartları.',
            'sectors' => ['Lojistik', 'Otomotiv', 'Teknik servis'],
            'name' => 'Atlas Lojistik', 'title' => 'Zamanında teslimat, güvenilir filo ve kesintisiz destek',
        ],
        'anadolu-odasi' => [
            'label' => 'Anadolu Odası', 'renderer' => 'anadolu-odasi', 'example' => 'oda', 'project' => '14349619989734687845',
            'character' => 'Lacivert kurumsal kimlik, hızlı üye bağlantıları ve duyuru odaklı içerik.',
            'sectors' => ['Meslek odası', 'Dernek', 'Yerel kurum'],
            'name' => 'Anadolu Esnaf ve Meslek Odası', 'title' => 'Üyelerimiz için güçlü temsil, şeffaf ve dijital hizmet',
        ],
    ];

    public const THEMES = self::STITCH + [
        'kurumsal-klasik' => [
            'label' => 'Kurumsal Klasik', 'renderer' => 'classic', 'example' => 'oda',
            'character' => 'Güven odaklı, üst iletişim şeritli ve net dikdörtgen kartlar.',
            'sectors' => ['Hukuk', 'Oda ve dernek', 'Sanayi', 'Kurumsal klinik'],
        ],
        'editoryal-minimal' => [
            'label' => 'Editoryal Minimal', 'renderer' => 'editorial', 'example' => 'yapi',
            'character' => 'Bol boşluk, ince çizgili kartlar ve serif başlıklarla sade bir düzen.',
            'sectors' => ['Mimarlık', 'Estetik', 'Butik otel', 'Premium marka'],
        ],
        'dinamik-modern' => [
            'label' => 'Dinamik Modern', 'renderer' => 'dynamic', 'example' => 'egitim',
            'character' => 'Yuvarlatılmış kartlar, asimetrik Bento ızgara ve canlı vurgular.',
            'sectors' => ['Dans ve spor okulu', 'Güzellik salonu', 'Kurs', 'Kafe'],
        ],
        'koyu-prestij' => [
            'label' => 'Koyu Prestij', 'renderer' => 'dark', 'example' => 'otomotiv',
            'character' => 'Antrasit zemin, yüksek kontrast ve yarı saydam yüzeyler.',
            'sectors' => ['Teknoloji', 'Lüks emlak', 'Otomotiv', 'Mühendislik'],
        ],
        'vitrin-katalog' => [
            'label' => 'Vitrin Katalog', 'renderer' => 'catalog', 'example' => 'sanayi',
            'character' => 'Filtreli ürün ve proje ızgarası, teknik etiketler ve hızlı teklif.',
            'sectors' => ['B2B üreticiler', 'Mobilya', 'Yapı', 'Emlak ofisi'],
        ],
        'uzman-portfoy' => [
            'label' => 'Uzman Portföy', 'renderer' => 'story', 'example' => 'saglik',
            'character' => 'Sıcak, portre ve yorum odaklı düzen, kolay randevu akışı.',
            'sectors' => ['Doktor', 'Psikolog', 'Diyetisyen', 'Avukat', 'Eğitmen'],
        ],
    ];

    public static function options(): array
    {
        return array_map(fn (array $theme): string => $theme['label'], self::THEMES);
    }

    public static function code(?string $value): ?string
    {
        if (isset(self::THEMES[$value])) {
            return $value;
        }

        return array_search($value, array_map(fn (array $theme): string => $theme['renderer'], self::THEMES), true) ?: null;
    }

    public static function cover(string $code): string
    {
        return isset(self::STITCH[$code])
            ? 'sectors/stitch/'.$code.'.webp'
            : SectorPortfolio::PROFILES[self::THEMES[$code]['example']]['image'];
    }

    public static function forProfile(?string $profile): ?string
    {
        foreach (self::STITCH as $code => $theme) {
            if ($theme['example'] === $profile) {
                return $code;
            }
        }

        return null;
    }
}
