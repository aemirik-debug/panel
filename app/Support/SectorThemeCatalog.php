<?php

namespace App\Support;

class SectorThemeCatalog
{
    public const THEMES = [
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
}
