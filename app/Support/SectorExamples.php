<?php

namespace App\Support;

use App\Models\SectorEntry;
use App\Models\Tenant;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SectorExamples
{
    private const CONTENT = [
        'saglik' => [
            'clinical_services' => [
                ['Genel diş muayenesi', 'İlk görüşmede ihtiyaçlarınız değerlendirilir ve sonraki adımlar planlanır.', ['specialty' => 'Ağız ve diş sağlığı'], ['General dental consultation', 'Discuss your needs and plan the next steps with the clinic team.']],
                ['Ortodonti görüşmesi', 'Diş dizilimi ve ortodontik tedavi seçenekleri hakkında bilgi alın.', ['specialty' => 'Ortodonti'], ['Orthodontic consultation', 'Learn about orthodontic options and the initial assessment.']],
            ],
            'people' => [['Diş hekimi ekibi', 'İlk ziyaretinizde muayene ve tedavi planı için görüşebileceğiniz ekip.', ['role' => 'Diş hekimliği'], ['Dental care team', 'Meet the team responsible for your assessment and follow-up.']]],
            'results' => [['Galeri yerleşimi', 'Yayın izni alınan öncesi ve sonrası görselleri bu alana yan yana eklenebilir.']],
            'patient_reviews' => [['Yorum alanı', 'Onaylı yorumlar burada görünür. Bu örnek sitede gerçek hasta yorumu yayımlanmıyor.']],
            'articles' => [['İlk görüşmede neler konuşulur?', 'Randevu sürecini ve görüşmeye hazırlık adımlarını tanıyın.', [], ['What happens at the first visit?', 'Learn about the appointment and how to prepare for your visit.']]],
            'slots' => [['Diş muayenesi görüşmesi', 'Uygun saat için iletişim talebi bırakın.', ['duration' => 30], ['Dental appointment', 'Send a request about availability.']]],
        ],
        'yapi' => [
            'developments' => [
                ['Avlu Evleri', 'Taş cephe, gölgeli iç avlular ve açık hava yaşamı etrafında gelişen konut projesi.', ['stage' => 'ongoing', 'location' => 'İzmir', 'area' => 2400]],
                ['Kordon Dairesi', 'Kıyıya açılan bir dairenin malzeme ve yerleşim yenilemesi.', ['stage' => 'completed', 'location' => 'İzmir', 'area' => 145]],
            ],
            'properties' => [
                ['Urla’da avlulu 3+1', 'Özel avlulu, iki katlı konut portföyü.', ['deal' => 'satilik', 'price' => 8750000, 'location' => 'İzmir · Urla', 'rooms' => '3+1', 'area' => 165]],
                ['Alsancak’ta çalışma stüdyosu', 'Toplu taşımaya yakın, gün ışığı alan ofis.', ['deal' => 'kiralik', 'price' => 42500, 'location' => 'İzmir · Alsancak', 'area' => 92]],
            ],
            'people' => [['Proje ve portföy ekibi', 'Proje dosyaları ve gösterim randevuları için ulaşacağınız ekip.', ['role' => 'Proje danışmanlığı']]],
            'documents' => [['Portföy broşürü', 'Avlu Evleri kat planı ve proje bilgileri.', ['document_url' => '/studio/sectors/ornek-kat-plani.pdf']]],
        ],
        'sanayi' => [
            'supplies' => [
                ['AX-40 CNC işleme hücresi', 'Seri üretim için modüler işleme, besleme ve kontrol çözümü.', ['sku' => 'AX-40', 'minimum' => 1, 'specifications' => ['Çalışma alanı' => '400 × 500 mm', 'Şebeke' => '400 V', 'Gövde' => 'Dökme demir']], ['AX-40 CNC machining cell', 'A modular machining, feeding and control solution for production lines.']],
                ['TR-200 taşıma modülü', 'Üretim hattı istasyonları arasında kontrollü parça taşıma.', ['sku' => 'TR-200', 'minimum' => 1, 'specifications' => ['Bant genişliği' => '200 mm', 'Tahrik' => 'Servo']], ['TR-200 conveyor module', 'Controlled parts transfer between production stations.']],
            ],
            'certificates' => [['Kalite dokümantasyonu', 'Onaylı sertifikaların ve teknik belgelerin yayımlandığı alan.', ['issuer' => 'Kalite ekibi'], ['Quality documentation', 'A place to publish verified certificates and technical documents.']]],
            'documents' => [['Teknik katalog', 'Ürün gruplarını ve teknik çizimleri içeren katalog arşivi.', ['document_url' => '/studio/sectors/ax-40-teknik-foy.pdf'], ['Technical catalogue', 'Browse product families and supporting technical documents.']]],
            'events_program' => [['Üretim Teknolojileri Buluşması', 'Teknik ekiple tanışmak ve uygulama örneklerini incelemek için fuar duyurusu.', ['location' => 'İstanbul'], ['Production Technology Open Day', 'Meet the engineering team and discuss application examples.']]],
        ],
        'danismanlik' => [
            'expertise' => [['Kurumsal risk ve uyum', 'İş süreçlerini, sorumlulukları ve raporlama ihtiyaçlarını birlikte değerlendirin.'], ['Finansal süreç danışmanlığı', 'Bütçe ve raporlama süreçleri için çalışma kapsamı oluşturun.']],
            'people' => [['Danışmanlık ekibi', 'Farklı uzmanlık alanlarını aynı proje planında birleştiren ekip.', ['role' => 'Kurumsal danışmanlık']]],
            'articles' => [['Bir ön görüşmeye nasıl hazırlanmalı?', 'İhtiyacı, çalışma kapsamını ve proje hedeflerini netleştirmek için başlangıç rehberi.']],
            'faq' => [['İlk görüşme nasıl ilerliyor?', 'İhtiyacınızı dinler, mevcut durumu netleştirir ve proje kapsamı üzerinde konuşuruz.'], ['Görüşme uzaktan yapılabilir mi?', 'Ön görüşme için çevrimiçi veya ofiste görüşme talep edebilirsiniz.']],
        ],
        'egitim' => [
            'courses' => [['Modern dansa giriş', 'Başlangıç seviyesinde ritim, koordinasyon ve temel hareketler.', ['format' => 'yerinde', 'location' => 'Stüdyo A', 'capacity' => 12]], ['Sahne atölyesi', 'Birlikte prova, hareket çalışmaları ve küçük grup gösterimi.', ['format' => 'yerinde', 'capacity' => 10]]],
            'classes' => [['Başlangıç sınıfı', 'Temel adımları küçük bir grupla öğrenin.', ['level' => 'baslangic', 'location' => 'Stüdyo A', 'duration' => 60, 'capacity' => 12]]],
            'people' => [['Dans eğitmenleri', 'Başlangıç ve ileri seviye programlarında çalışan eğitmen ekibi.', ['role' => 'Modern dans']]],
            'events_program' => [['Açık stüdyo günü', 'Sınıfları gözlemleyin ve eğitmenlerle tanışın.', ['location' => 'Ana stüdyo']]],
            'bulletins' => [['Yeni dönem ön kayıtları', 'İlginizi çeken programa ön kayıt bırakın. Sınıf saatleri ders programında yayımlanır.']],
            'photo_sets' => [['Stüdyodan kareler', 'Provaların ve çalışma alanlarının fotoğraf albümü.']],
        ],
        'turizm' => [
            'rooms' => [['Avlu odası', 'Taş avluya açılan iki kişilik oda.', ['guests' => 2, 'area' => 25]], ['Teras süiti', 'Kıyıya bakan özel terasıyla daha geniş konaklama.', ['guests' => 4, 'area' => 48]]],
            'tours' => [['Kıyı rotası', 'Küçük koylar ve sahil yürüyüşü için yarım günlük gezi.', ['location' => 'Mavi Avlu', 'duration' => 180]]],
            'dining' => [['Ege kahvaltısı', 'Yerel zeytin, peynir, mevsimlik reçel ve ev ekmeği.', ['price' => 390, 'ingredients' => 'Süt ürünleri ve gluten içerir.']], ['Taze otlu meze tabağı', 'Mevsim otları ve zeytinyağıyla hazırlanan başlangıç.', ['price' => 240]]],
            'offers' => [['Hafta içi kaçamağı', 'Hafta içi konaklaması için güncel müsaitliği sorun.', ['season' => 'Güz dönemi']]],
            'photo_sets' => [['Avlu ve teras', 'Konaklama alanları ve açık hava mekânları.']],
            'branches' => [['Mavi Avlu · Ege', 'Konaklama ve restoranın buluştuğu ana lokasyon.', ['location' => 'Urla, İzmir', 'map_url' => 'https://www.openstreetmap.org/search?query=Urla%2C%20Izmir']]],
        ],
        'otomotiv' => [
            'fleet' => [['Şehir içi panelvan', 'Kompakt yükleme alanı ve şehir içi teslimatlara uygun boyutlar.', ['segment' => 'commercial', 'seats' => 3]], ['Binek araç kategorisi', 'Günlük kiralamaya uygun, şehir içi ve uzun yol araçları.', ['segment' => 'passenger', 'seats' => 5]]],
            'service_areas' => [['Anadolu Yakası servis bölgesi', 'Yerinde servis ve teslim alma seçenekleri.', ['location' => 'İstanbul · Kadıköy, Ataşehir, Ümraniye']]],
            'rates' => [['Şehir içi taşıma paketi', 'Araç ve rota ihtiyacınıza göre teklif alın.', ['unit' => 'Sefer']]],
            'branches' => [['Merkez servis', 'Teslim alma ve teknik servis noktası.', ['location' => 'Ataşehir, İstanbul']]],
        ],
        'oda' => [
            'bulletins' => [['Üye hizmetleri çalışma takvimi', 'Belge ve üyelik işlemleri için güncel çalışma saatlerini takip edin.']],
            'documents' => [['Tüzük ve yönetmelik örneği', 'Kurum belgelerinin nasıl yayımlanacağını gösteren örnek tüzük.', ['document_url' => '/studio/sectors/ornek-oda-tuzugu.pdf']]],
            'events_program' => [['Üye bilgilendirme toplantısı', 'Gündem ve katılım ayrıntıları için takvimi inceleyin.', ['location' => 'Toplantı salonu']]],
            'people' => [['Yönetim kurulu', 'Kurul başkanlığı, üyeler ve görev dağılımı.', ['role' => 'Yönetim']]],
            'tenders' => [['Hizmet alımı ilanı', 'İhale dosyasının ve takviminin yayımlandığı örnek kayıt.', ['reference' => 'ÖRNEK-01']]],
            'member_updates' => [['Üye bilgi güncellemesi', 'İletişim bilgilerinizi güncellemek için üye hizmetlerine ulaşın.']],
            'press' => [['Faaliyet dönemi bilgilendirmesi', 'Kamuoyuna iletilen duyurular ve faaliyet notları.']],
        ],
    ];

    public static function records(string $profile, string $module): Collection
    {
        $preset = SectorCatalog::PROFILES[$profile];
        $rows = self::CONTENT[$profile][$module] ?? (isset(SectorExtensions::EXAMPLES[$module]) ? [SectorExtensions::EXAMPLES[$module]] : []);

        return collect($rows)->map(function (array $row, int $index) use ($preset, $module): SectorEntry {
            [$title, $summary] = $row;
            $details = $row[2] ?? [];
            $definition = SectorCatalog::MODULES[$module];
            if (isset($row[3])) {
                $details['en'] = array_combine(['title', 'summary'], $row[3]);
            }
            $visual = in_array($module, ['clinical_services', 'developments', 'properties', 'supplies', 'courses', 'photo_sets', 'rooms', 'fleet'], true);

            $record = (new SectorEntry)->setDateFormat('Y-m-d H:i:s');

            return $record->fill([
                'module' => $module, 'title' => $title, 'slug' => Str::slug($title), 'summary' => $summary,
                'published_at' => now()->subDay(), 'details' => $details,
                'image' => $visual && $index === 0 && filled($preset['image'] ?? null) ? 'studio/'.$preset['image'] : null,
                'starts_at' => isset($definition['fields']['starts_at']) ? now()->addDays(7 + $index)->setTime(14, 0) : null,
                'capacity' => $details['capacity'] ?? null,
            ]);
        });
    }

    public static function installDrafts(Tenant $site): void
    {
        $profile = $site->sectorProfile();
        if (! isset(SectorPortfolio::PROFILES[$profile])) {
            return;
        }

        $theme = SectorCatalog::style($site->sector_style, $profile);
        $originalKit = StitchSectorKit::available($theme);
        foreach (array_intersect(array_keys(SectorCatalog::MODULES), $site->activeModules()) as $module) {
            if (SectorCatalog::MODULES[$module]['publicationConsent'] ?? false) {
                continue;
            }
            $samples = $originalKit ? StitchSectorKit::records($theme, $profile, $module) : self::records($profile, $module);
            foreach ($samples as $sample) {
                if (SectorEntry::query()->where('module', $module)->where('slug', $sample->slug)->exists()) {
                    continue;
                }
                $attributes = $sample->getAttributes();
                $attributes['details'] = $sample->details;
                unset($attributes['details']['document_url']);
                $attributes['published_at'] = null;
                $attributes['image'] = $originalKit ? self::copyKitImage($sample->image, $site) : null;
                if ($originalKit && isset($attributes['details']['gallery'])) {
                    $attributes['details']['gallery'] = array_values(array_filter(array_map(
                        fn (string $path) => self::copyKitImage($path, $site),
                        $attributes['details']['gallery'],
                    )));
                }
                SectorEntry::firstOrCreate(['module' => $module, 'slug' => $sample->slug], $attributes);
            }
        }
    }

    private static function copyKitImage(?string $path, Tenant $site): ?string
    {
        if (! $path || ! str_starts_with($path, 'studio/sectors/kits/') || ! is_file(public_path($path))) {
            return null;
        }

        $target = 'sector-media/'.$site->getKey().'/'.basename($path);

        return Storage::disk('public')->put($target, file_get_contents(public_path($path))) ? $target : null;
    }
}
