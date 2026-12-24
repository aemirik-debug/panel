<?php

namespace App\Support;

use Illuminate\Support\Arr;

/**
 * Existing plain descriptions remain valid. Only MoonPik's story editor
 * writes the optional, versioned document into the existing text column.
 */
final class ProjectStory
{
    private const PREFIX = "moonpik:project:1\n";

    public static function website(string $slug, array $story): ?string
    {
        if (($story['status'] ?? '') === 'soon') {
            return null;
        }

        return SiteTheme::safeLink($story['website'] ?? null) ?? match ($slug) {
            'berbergo-beauty' => 'https://berbergo.com.tr/',
            'berbergo-store' => 'https://store.berbergo.com.tr/',
            'ortaknaber' => 'https://ortaknaber.com/',
            'promptvido' => 'https://www.promptvido.com/',
            default => null,
        };
    }

    public static function unpack(?string $text): array
    {
        if ($text !== null && str_starts_with($text, self::PREFIX)) {
            $fields = json_decode(substr($text, strlen(self::PREFIX)), true);
            if (is_array($fields) && isset($fields['description'])) {
                return $fields;
            }
        }

        return ['description' => $text];
    }

    public static function prepare(array $data): array
    {
        $fields = Arr::pull($data, 'story', []);
        if (! is_array($fields)) {
            return $data;
        }
        $fields = array_filter(Arr::only($fields, ['industry', 'platform', 'status', 'chapters', 'website']), fn ($value) => filled($value));
        if (! $fields) {
            return $data;
        }

        $fields['description'] = $data['description'] ?? '';
        $data['description'] = self::PREFIX.json_encode($fields, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return $data;
    }

    public static function examples(string $slug): array
    {
        return match ($slug) {
            'berbergo-beauty' => [
                'industry' => 'Güzellik ve bakım',
                'platform' => 'iOS ve Android',
                'chapters' => [
                    ['heading' => 'Bir randevunun iki tarafı', 'body' => 'Müşteri yakınında uygun bir salon ararken salon sahibi aynı anda ekibin takvimini, devam eden seansları ve yeni talepleri izliyor. BerberGo bu iki ihtiyacı bir araya getiriyor.'],
                    ['heading' => 'Keşiften takvime', 'body' => 'Müşteri Keşfet’te işletmeleri ve sundukları hizmetleri inceler. Randevu aldığında salon ekibi günlük planını tek takvimde görür. Hizmet paketlerinde kullanılan ve kalan seanslar birlikte takip edilir.'],
                    ['heading' => 'Salonun günlük işleyişi', 'body' => 'İşletme sahibi çalışmalarını hikâyelerde paylaşabilir, gelir ve giderlerini kaydedebilir ve profesyonel ürünleri BerberGo Store üzerinden inceleyebilir.'],
                ],
            ],
            'berbergo-store' => [
                'industry' => 'Profesyonel tedarik', 'platform' => 'E-ticaret',
                'chapters' => [
                    ['heading' => 'Salonların ürün ihtiyacı', 'body' => 'Berber ve kuaförlerin bakım, şekillendirme ve sarf ürünlerini aynı uygulamadan inceleyebilmesi için mağazayı salon yönetimiyle birleştirdik.'],
                    ['heading' => 'İşletmeye göre fiyatlandırma', 'body' => 'Standart satış fiyatı ve Premium üyeye özel fiyat birlikte gösterilir. İşletme alışverişe başlamadan hangi fiyatın kendisine uygulanacağını görebilir.'],
                ],
            ],
            'ortaknaber' => [
                'industry' => 'Ticari fırsat platformu', 'platform' => 'Web', 'status' => 'live',
                'website' => 'https://ortaknaber.com/',
                'chapters' => [
                    ['heading' => 'İş fırsatlarını keşfedin', 'body' => 'Girişimciler ve yatırımcılar ortaklık, yatırım, devir ve bayilik ilanlarını tek bir platformda inceleyebilir.'],
                    ['heading' => 'İlanları karşılaştırın', 'body' => 'Sektör, şehir ve bütçe gibi ölçütlerle aramanızı daraltabilir, ilginizi çeken fırsatların ayrıntılarını görebilirsiniz.'],
                ],
            ],
            'promptvido' => [
                'industry' => 'Teleprompter ve video üretimi', 'platform' => 'Mobil uygulama', 'status' => 'live',
                'website' => 'https://www.promptvido.com/',
                'chapters' => [
                    ['heading' => 'Metni okuyarak çekim yapın', 'body' => 'Konuşma metninizi teleprompter’a alın. Kayan metni takip ederken kameraya bakabilir ve videonuzu kaydedebilirsiniz.'],
                    ['heading' => 'Videoyu paylaşmaya hazırlayın', 'body' => 'Altyazıyı gözden geçirin, sessiz bölümleri kısaltın ve videonuzu filigransız dışa aktarın.'],
                ],
            ],
            'istanbul-erkek-berberleri-odasi' => [
                'industry' => 'Meslek odası', 'platform' => 'Web ve mobil', 'status' => 'soon',
                'chapters' => [
                    ['heading' => 'Web sitesi ve mobil uygulamalar', 'body' => 'İstanbul Erkek Berberleri Odası için web sitesi ve mobil uygulamalar üzerinde çalışıyoruz. Erişim bağlantılarını yayın başladığında burada paylaşacağız.'],
                ],
            ],
            'moonpik-panel' => [
                'industry' => 'İçerik yönetimi',
                'platform' => 'Web · SaaS',
                'chapters' => [
                    ['heading' => 'Her işletmenin kendi alanı', 'body' => 'Bir işletme yeni bir hizmet eklemek istediğinde başka sitelerin ayarlarıyla karşılaşmamalı. Teknik ekibin ise birden çok siteye gelen talepleri birlikte görebilmesi gerekiyor.'],
                    ['heading' => 'İki ayrı çalışma ekranı', 'body' => 'Site yöneticisi kendi alan adından giriş yapar. Menülerini, sayfalarını ve projelerini düzenler. Her site kendi veritabanını kullanır. MoonPik ekibi müşteri sitelerini ve destek taleplerini merkezi panelden takip eder.'],
                    ['heading' => 'Yayından sonraki değişiklikler', 'body' => 'İçerik ekibi bir proje sayfasını taslak olarak hazırlayıp istediği zaman yayımlar. Teknik destek gerektiğinde aynı panelden sorunu iletir ve yanıtları takip eder.'],
                ],
            ],
            default => [],
        };
    }
}
