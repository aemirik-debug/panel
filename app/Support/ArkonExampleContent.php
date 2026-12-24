<?php

namespace App\Support;

use App\Models\Page;
use App\Models\SectorEntry;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ArkonExampleContent
{
    private const PROJECTS = [
        ['Arkon Vadi Rezidans', 'vadi', 'İstanbul · Bebek', 'ongoing', 'residential', 2027, 14_600, 'Boğaz’a bakan teraslar ve doğal taşla şekillenen iki konut bloğu.'],
        ['Levent Obsidian Plaza', 'levent', 'İstanbul · Levent', 'completed', 'commercial', 2025, 18_250, 'Gölgeleme elemanları ve gün ışığını içeri alan avluyla tasarlanan iş merkezi.'],
        ['Yalıkavak Taş Villaları', 'yalikavak', 'Muğla · Bodrum', 'completed', 'residential', 2024, 4_800, 'Taş duvarlar, gölgeli avlular ve araziye oturan sekiz villadan oluşan proje.'],
        ['Cadde 24 Kentsel Dönüşüm', 'cadde24', 'İstanbul · Kadıköy', 'ongoing', 'transformation', 2028, 10_400, 'Sokak ölçeğini koruyan konutlar, zemin kat dükkânları ve ortak bahçe.'],
        ['Nişantaşı Penthouse İç Mekân', 'nisantasi', 'İstanbul · Şişli', 'completed', 'interior', 2025, 290, 'Ahşap işçilik, bronz detaylar ve esnek oturma alanlarıyla yenilenen dubleks.'],
        ['Etiler Aura Konutları', 'etiler', 'İstanbul · Beşiktaş', 'ongoing', 'residential', 2027, 6_250, 'Merkezi avlu etrafında konumlanan, farklı büyüklüklerde kent konutları.'],
    ];

    private const SERVICES = [
        ['Mimari Tasarım', 'Ofis, konut ve karma kullanım projeleri için konsept ve uygulama tasarımı.', 'İhtiyaç programını ve arazi verilerini birlikte değerlendiririz. Konsept, malzeme seçenekleri ve uygulama çizimleri ayrı teslim aşamalarında ilerler.', 'office'],
        ['Anahtar Teslim İnşaat', 'Bütçe, iş programı ve saha koordinasyonu tek projede ele alınır.', 'Ön keşif, uygulama bütçesi ve tedarik sıralaması netleştikten sonra saha ekiplerinin takibini yürütürüz.', 'levent'],
        ['İç Mimarlık', 'Mekân planlaması, malzeme paleti, aydınlatma ve özel imalat çözümleri.', 'Kullanım alışkanlıklarını yerleşim planına taşır, yüzeyleri ve aydınlatmayı numunelerle değerlendiririz.', 'vadi-living'],
        ['Kentsel Dönüşüm', 'Mevcut yapı değerlendirmesinden yeni tasarım ve uygulama planına kadar danışmanlık.', 'Hak sahiplerinin ihtiyaçları, imar şartları ve proje takvimi masaya yatırılır. Ön fizibilite sonrasında uygulanabilir senaryolar karşılaştırılır.', 'cadde24'],
    ];

    public static function supports(Tenant $site): bool
    {
        return $site->getKey() === 'moonpik-insaat-test'
            && $site->sectorProfile() === 'yapi'
            && $site->sector_style === 'arkon-mimarlik';
    }

    public function install(Tenant $site): void
    {
        abort_unless(self::supports($site), 403);
        $site->update(['modules' => array_values(array_unique([...$site->activeModules(), 'faq', 'photo_sets', 'project_metrics']))]);

        $site->run(function (): void {
            DB::connection('tenant')->transaction(fn () => $this->populate());
        });
    }

    private function populate(): void
    {
        $files = [];
        foreach (glob(public_path('studio/sectors/arkon/*.webp')) as $source) {
            $name = pathinfo($source, PATHINFO_FILENAME);
            $files[$name] = $this->storeFile('public', 'sector-media/'.tenant('id').'/arkon/'.basename($source), $source);
        }
        $pdf = $this->storeFile('local', 'sector-files/'.tenant('id').'/pdf/arkon-ornek-kat-plani.pdf', public_path('studio/sectors/ornek-kat-plani.pdf'));

        Setting::firstOrFail()->update([
            'site_name' => 'Arkon Mimarlık & Yapı',
            'hero_title' => 'Zamansız Mimari, Güvenilir Yaşam Alanları.',
            'hero_subtitle' => 'Doğal taş, bronz dokular ve yalın çizgilerle şekillenen konut, ticari yapı ve anahtar teslim mimari projeler.',
            'hero_background' => $files['hero'],
            'hero_button_text' => 'Projeleri Keşfet', 'hero_button_link' => '#projeler',
            'services_section_title' => 'Uzmanlık Alanlarımız',
            'services_description' => 'Konseptten uygulamaya, her aşamayı birlikte planlayın.',
            'address' => 'Nişantaşı, Şişli / İstanbul',
            'email' => 'arkon-demo@example.com',
            'meta_title' => 'Arkon Mimarlık & Yapı · MoonPik Şablon Demosu',
            'meta_description' => 'MoonPik için hazırlanan Arkon inşaat ve mimarlık şablonu. Projeleri, hizmetleri ve portföyü inceleyin.',
            'footer_text' => 'MoonPik şablon gösterimi · Örnek proje ve portföy içerikleri',
        ]);
        Slider::updateOrCreate(['title' => 'Arkon proje vitrini'], [
            'image' => $files['hero'], 'slider_model' => 'full_width', 'is_active' => true, 'order' => 0,
            'slides' => [
                ['image' => $files['hero'], 'title' => 'Arkon Vadi Rezidans'],
                ['image' => $files['levent'], 'title' => 'Levent Obsidian Plaza'],
                ['image' => $files['yalikavak'], 'title' => 'Yalıkavak Taş Villaları'],
            ],
        ]);
        foreach (self::SERVICES as $index => [$title, $intro, $body, $photo]) {
            Service::updateOrCreate(['slug' => Str::slug($title)], [
                'title' => $title, 'short_description' => $intro, 'description' => '<p>'.e($body).'</p>',
                'image' => $files[$photo], 'is_active' => true, 'order' => $index,
            ]);
        }
        foreach (self::PROJECTS as $index => [$title, $photo, $location, $stage, $kind, $year, $area, $intro]) {
            $details = ['location' => $location, 'stage' => $stage, 'project_type' => $kind, 'delivery_year' => $year, 'area' => $area,
                'specifications' => ['Toplam proje alanı' => number_format($area, 0, ',', '.').' m²', 'Teslim' => (string) $year, 'Mimari yaklaşım' => 'Doğal malzeme ve gün ışığı'],
                'approach' => 'İhtiyaç programı, konsept ve saha uygulamasını ayrı aşamalarda ele alıyoruz. Örnek dosyada plan yaklaşımını inceleyebilirsiniz.',
            ];
            if ($index === 0) {
                $details += ['plan_pdf' => $pdf, 'gallery' => [$files['vadi-cover'], $files['vadi-living'], $files['vadi-night']]];
            }
            $this->entry('developments', $title, $intro, $details, $files[$index === 0 ? 'vadi-cover' : $photo],
                $intro.' Konsept yerleşimi, ortak kullanım alanları ve cephe malzemeleri bir bütün olarak ele alındı. Bu sayfadaki teknik bilgiler şablon gösterimi için hazırlanmıştır.', $index);
        }
        $contacts = [
            ['Hakan Soylu', 'Mimar · Proje koordinasyonu', 'Konsept tasarım ve projenin disiplinler arası koordinasyonundan sorumlu örnek ekip üyesi.', 'hakan'],
            ['Defne Aksoy', 'İç mimar · Malzeme ve uygulama', 'İç mekân, aydınlatma ve özel imalat kararlarını yöneten örnek ekip üyesi.', 'defne'],
            ['Murat Çelik', 'İnşaat mühendisi · Saha planlama', 'Keşif, iş programı ve saha koordinasyonunu takip eden örnek ekip üyesi.', 'murat'],
        ];
        $consultants = [];
        foreach ($contacts as $index => [$title, $role, $intro, $photo]) {
            $consultants[] = $this->entry('people', $title, $intro, ['role' => $role, 'location' => 'İstanbul'], $files[$photo], $intro, $index);
        }
        foreach ([
            ['Bebek’te teraslı 3+1', 'vadi', 'İstanbul · Bebek', 'satilik', 31_800_000, 168, '3+1'],
            ['Yalıkavak taş villa', 'yalikavak', 'Muğla · Bodrum', 'satilik', 25_400_000, 210, '4+1'],
            ['Levent’te kat ofisi', 'levent', 'İstanbul · Levent', 'kiralik', 94_000, 182, 'Açık ofis'],
        ] as $index => [$title, $photo, $location, $deal, $price, $area, $rooms]) {
            $item = $this->entry('properties', $title, 'Konum planı ve iç mekân bilgisiyle birlikte hazırlanmış temsili portföy kaydı.',
                compact('location', 'deal', 'price', 'area', 'rooms'), $files[$photo],
                'Bu ilan, portföy filtrelerini ve danışmanla görüşme akışını göstermek için hazırlanmıştır. Fiyat ve müsaitlik bilgileri örnektir.', $index);
            $item->person()->associate($consultants[$index])->save();
        }
        foreach ([
            ['İlk görüşmede hangi bilgileri paylaşmalıyım?', 'Arsanın konumu, yapı türü, tahmini alan ve hedef takvimi paylaşmanız yeterli.'],
            ['Kentsel dönüşüm süreci nasıl başlar?', 'Yapı ve parsel bilgileri incelenir. Ardından hak sahipleriyle ihtiyaçlar konuşulup ilk fizibilite hazırlanır.'],
            ['Proje kataloğuna nereden ulaşabilirim?', 'Ana sayfadaki Mimari Galeri bölümünden örnek PDF dosyasını indirebilirsiniz.'],
            ['Portföy gezisi için ne yapmalıyım?', 'İlan sayfasındaki görüşme formunda uygun olduğunuz günleri belirtin.'],
        ] as $index => [$question, $answer]) {
            $this->entry('faq', $question, $answer, order: $index);
        }
        foreach ([['Yıllık Deneyim', '18+'], ['Tamamlanan Proje', '42'], ['Proje Alanı', '120.000 m²'], ['Konut ve Yaşam Alanı', '1.400+']] as $index => [$label, $value]) {
            $this->entry('project_metrics', $label, '', ['value' => $value], order: $index);
        }
        $this->entry('documents', 'Proje Dosyası ve Örnek Kat Planı', 'Proje detayında kullanılan örnek kat planını PDF olarak inceleyin.', ['document_pdf' => $pdf]);
        $this->entry('photo_sets', 'Işık, Taş ve Bronzun Kusursuz Dengesi', 'Mimari galeriyi keşfedin ve örnek proje dosyasındaki kat planını inceleyin.',
            ['gallery' => [$files['gallery-exterior'], $files['gallery-interior'], $files['vadi-living'], $files['vadi-night']]], $files['gallery-exterior']);
        Page::updateOrCreate(['slug' => 'hakkimizda'], [
            'title' => 'Mühendislik Disiplini ve Mimari Zarafet.', 'featured_image' => $files['office'], 'is_active' => true,
            'excerpt' => 'Arkon, konut ve ticari yapı projelerinde tasarım, mühendislik ve uygulamayı aynı ekipte buluşturan örnek bir mimarlık stüdyosu.',
            'content' => '<p>Kent dokusu, gün ışığı ve uzun ömürlü malzemeler tasarımın başlangıç noktasını oluşturur. Her projenin programı, teknik sınırları ve iş takvimi birlikte ele alınır.</p><p>Bu kurumsal sayfa ve ekip profilleri MoonPik’in inşaat şablonunu göstermek için hazırlanmıştır.</p>',
        ]);
        Page::updateOrCreate(['slug' => 'iletisim-bilgileri'], [
            'title' => 'Çalışma Saatleri', 'excerpt' => 'Konut, ticari yapı, iç mimarlık ve kentsel dönüşüm için örnek başvuru akışını inceleyin.',
            'content' => '<p>Pazartesi – Cumartesi: 09.00 – 18.30</p><p>Örnek form doğrudan bu sitenin yönetim panelindeki Sektör Başvuruları kutusuna düşer.</p>', 'is_active' => true,
        ]);
        Page::updateOrCreate(['slug' => 'form-verileri'], [
            'title' => 'Form Bilgileri', 'is_active' => true,
            'content' => '<p>Bu site bir MoonPik şablon gösterimidir. Gönderilen deneme kayıtları bu test sitesinin yönetim panelinde listelenir.</p><p>Formu denerken örnek ad ve e-posta kullanın. Gerçek müşteri verisi, kimlik bilgisi veya belge eklemeyin.</p>',
        ]);
        Page::updateOrCreate(['slug' => 'cerez-bilgileri'], [
            'title' => 'Çerez Bilgileri', 'is_active' => true,
            'content' => '<p>Bu örnekte oturum çerezi müşteri paneli girişini ve başvuru formunun güvenli gönderimini destekler.</p>',
        ]);
    }

    private function entry(string $module, string $title, string $summary, array $details = [], ?string $image = null, ?string $body = null, int $order = 0): SectorEntry
    {
        return SectorEntry::updateOrCreate(['module' => $module, 'slug' => Str::slug($title)], [
            'title' => $title, 'summary' => $summary, 'details' => $details, 'image' => $image,
            'body' => $body, 'published_at' => now()->subMinutes($order + 1),
        ]);
    }

    private function storeFile(string $disk, string $path, string $file): string
    {
        $contents = file_get_contents($file);
        if ($contents === false || ! Storage::disk($disk)->put($path, $contents)) {
            throw new RuntimeException('Arkon örnek dosyası kaydedilemedi.');
        }

        return $path;
    }
}
