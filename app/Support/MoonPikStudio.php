<?php

namespace App\Support;

use App\Models\Portfolio;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Tenant;
use Illuminate\Support\Collection;

final class MoonPikStudio
{
    public const TITLE = 'Fikirden ürüne, size özel yazılım.';
    public const INTRO = 'Web siteleri, mobil uygulamalar, oyunlar ve yapay zekâ destekli iş yazılımları geliştiriyoruz. İlk tasarımdan yayına kadar yanınızdayız.';
    public const SOCIAL = [
        'Instagram' => 'https://www.instagram.com/moonpikteknoloji/',
        'Facebook' => 'https://www.facebook.com/profile.php?id=61598234065294',
        'LinkedIn' => 'https://www.linkedin.com/company/moonpik-teknoloji-group/',
    ];
    public const CONTACT = [
        'email' => 'iletisim@moonpik.com',
        'phone' => '0545 884 05 75',
        'address' => 'Karasenir Mahallesi, Tamlar Küme Evleri No:10, 05110 Merkez/Amasya, Türkiye',
    ];
    public const ORDER = ['services', 'references', 'split_slider', 'gallery', 'posts', 'cta'];
    public const SECTIONS = [
        'services' => 'Yazılım hizmetleri', 'references' => 'Referanslar', 'split_slider' => 'Çalışma süreci',
        'gallery' => 'Galeri', 'posts' => 'Yazılar', 'cta' => 'Proje çağrısı',
    ];
    public const COPY = [
        'site_name' => 'MoonPik', 'hero_title' => self::TITLE, 'hero_subtitle' => self::INTRO,
        'hero_button_text' => 'Teklif isteyin', 'hero_button_link' => '/iletisim',
        'services_section_title' => 'İşinize uygun çözümü keşfedin.',
        'portfolio_section_title' => 'Üzerinde çalıştığımız projeler',
        'references_section_title' => 'Nasıl çalışıyoruz?',
        'references_section_description' => 'İlk görüşmeden yayına kadar her adımda çalışan ürünü birlikte değerlendiriyoruz.',
        'cta_title' => 'Aklınızda bir proje mi var?',
        'cta_description' => 'Bize işinizi ve çözmek istediğiniz sorunu anlatın. İlk adımı birlikte belirleyelim.',
        'meta_title' => 'MoonPik Teknoloji | Web, mobil uygulama ve özel yazılım',
        'meta_description' => self::INTRO,
        'footer_text' => 'Web, mobil uygulama ve özel yazılım geliştirme.',
    ] + self::CONTACT;
    public const SERVICES = [
        'kurumsal' => ['Kurumsal web ve SaaS', 'Ekibinizin yönetebildiği siteler ve üyelikle çalışan yazılım ürünleri geliştiriyoruz.',
            '<h2>İçerik kontrolü ekibinizde</h2><p>Hizmetlerinizi anlatan hızlı bir site, meslek odanız için üye portalı veya farklı müşterilere kendi alan adları üzerinden sunduğunuz bir yazılım geliştiriyoruz.</p><h2>Örnek yayın akışı</h2><p>Bir editör duyuruyu hazırlar, yönetici içeriği gözden geçirir. Üyeler kendilerine ait belgeleri görüntüler. Teknik ekip tüm sitelerin destek taleplerini merkezi ekranda izler.</p><h2>Büyüme planı</h2><p>Paketleri, ekip rollerini, müşteri verilerinin ayrılmasını ve mevcut sistemlerle entegrasyonu ilk sürümden itibaren planlıyoruz.</p>'],
        'mobil' => ['Mobil uygulama geliştirme', 'iOS ve Android için üyelik, ödeme ve bildirim akışlarıyla mobil ürünler tasarlıyoruz.',
            '<h2>İlk açılıştan günlük kullanıma</h2><p>Kullanıcının en sık yaptığı işlemi belirler, birkaç dokunuşla tamamlanan bir akış tasarlarız. Ekranları farklı telefonlarda deneyerek form, arama ve navigasyonu sadeleştiririz.</p><h2>Örneğin bir saha ekibi</h2><p>Teknisyen günlük işlerini telefonunda görür, sahada not ve fotoğraf ekler. İnternet kesildiğinde taslaklar cihazda kalır. Bağlantı yeniden kurulduğunda kayıtlar merkezle eşitlenir.</p><h2>Mağaza ve sürüm yönetimi</h2><p>App Store ve Google Play için test, başvuru ve sürüm sürecini planlarız. Yeni özellikler için kullanım verilerini ve destek taleplerini birlikte değerlendiririz.</p>'],
        'crm' => ['CRM ve satış yönetimi', 'İlk müşteri talebinden teklife ve satış sonrası desteğe kadar tüm görüşmeleri takip edin.',
            '<h2>Hiçbir talep sahipsiz kalmasın</h2><p>Web formu, telefon veya saha görüşmesinden gelen talepleri tek müşteri kaydında toplarız. Satış bölgenize, ürününüze ya da ekibinize göre temsilci atama kuralları tanımlarız.</p><h2>Bir teklifin yolculuğu</h2><p>Satış temsilcisi görüşme notu ekler, ürünleri seçer ve teklifini onaya yollar. Müşteri yanıt vermediğinde takip görevi açılır. Satış tamamlandığında teslim ekibi aynı kayıt üzerinden devam eder.</p><h2>Satış raporu</h2><p>Hangi aşamada bekleme yaşandığını, tekliflerin durumunu ve ekibin sıradaki işlerini rolüne uygun ekranlardan izleyebilirsiniz.</p>'],
        'yapay-zeka' => ['Yapay zekâ ve otomasyon', 'Belge aramayı, talep sınıflandırmayı ve yanıt taslaklarını iş akışınıza ekliyoruz.',
            '<h2>Bilginin kaynağı belli olsun</h2><p>Ekibinizin onayladığı belgelerde arama yapan, ilgili bölümü gösteren ve yeterli bilgi bulamadığında konuyu bir çalışana yönlendiren asistanlar tasarlıyoruz.</p><h2>Örnek destek akışı</h2><p>Bir iade talebi geldiğinde sistem konuyu sınıflandırır, ilgili sipariş kaydını bulur ve politikanıza dayalı bir yanıt önerir. Çalışan metni kontrol eder. Müşteriye gönderim ve iade kararı ekipte kalır.</p><h2>Kaliteyi nasıl izleriz?</h2><p>Temsili talepler üzerinde yanlış yönlendirmeleri, düzeltilmesi gereken yanıtları ve işlem süresini karşılaştırırız. Erişim yetkilerini ve hangi verilerin kullanılabileceğini baştan belirleriz.</p>'],
        'pazaryeri' => ['Pazaryeri ve e-ticaret', 'Satıcıları, ürünleri ve siparişleri tek platformda buluşturuyoruz.',
            '<h2>Tedarikçiden müşteriye</h2><p>Tek mağazadan çok satıcılı bir pazaryerine kadar iş modelinize uygun alışveriş akışını kuruyoruz. Bireysel müşteriler ve işletmeler için ayrı fiyat listeleri, üyelikler ve satış koşulları tanımlayabiliyoruz.</p><h2>Örnek sipariş akışı</h2><p>Tedarikçi ürününü ve stok bilgisini girer. İşletme kendi hesabıyla giriş yaparak kendisine özel fiyatları görür. Ödeme sonrasında sipariş doğru satıcıya iletilir. Müşteri kargo durumunu sipariş ekranından izler.</p><h2>Operasyon</h2><p>Ürün onayı, ödeme altyapısı, komisyon, iade, kargo ve muhasebe bağlantılarından ihtiyacınız olanları birlikte seçiyoruz.</p>'],
        'erp' => ['ERP ve üretim takibi', 'Satın alma, stok, iş emri ve sevkiyatı sahadaki sürecinize göre bağlıyoruz.',
            '<h2>Planlama ve malzeme ihtiyacı</h2><p>Bir sipariş geldiğinde kullanılan reçeteye göre malzeme ihtiyacı çıkarılır. Mevcut stok ile ihtiyaç karşılaştırılır ve eksik kalemler satın alma ekibinin önüne gelir.</p><h2>Üretim sahası</h2><p>Operatör iş emrini tabletinden açar, tüketimi ve tamamlanan miktarı kaydeder. Sorumlu, geciken adımı veya kalite bekleyen partiyi görür.</p><h2>Depo ve sevkiyat</h2><p>Barkod okutma, parti takibi ve sevk kayıtlarını kullandığınız muhasebe veya ERP yazılımına bağlayabiliriz.</p>'],
        'egitim' => ['Eğitim ve kurs platformları', 'Ders, eğitmen, öğrenci ve ödeme akışını okulunuza göre tasarlıyoruz.',
            '<h2>İlk dersten mezuniyete</h2><p>Bir dans okulu için yüz yüze ders takvimi, bir akademi için kurs kataloğu ve video eğitimleri hazırlayabiliyoruz. Öğrenci derslerini ve ilerlemesini kendi hesabından görür.</p><h2>Örnek ders akışı</h2><p>Öğrenci seviyesine uygun sınıfı seçer, kontenjanı görür ve kaydını tamamlar. Eğitmen yoklamayı alır, ders materyali paylaşır. Okul yönetimi telafi derslerini, kalan hakları ve tahsilatları takip eder.</p><h2>Ölçme ve takip</h2><p>Programınıza göre sınav, ödev, tamamlanma koşulu ve katılım belgesi düzenleme adımlarını ekliyoruz.</p>'],
        'oyun' => ['Mobil oyunlar', 'Oyun fikrini oynanabilir prototipe, ardından iOS ve Android sürümlerine taşıyoruz.',
            '<h2>Önce oynanabilir bir bölüm</h2><p>Bir bulmaca, beceri oyunu veya markalı mini oyun için önce oyuncunun tek turda ne yapacağını belirliyoruz. Dokunma hissini ve zorluk seviyesini gerçek telefonda deniyoruz.</p><h2>Örnek oyun döngüsü</h2><p>Oyuncu kısa bir görev öğrenir, farklı engelleri aşar ve sonraki bölümü açar. Bölüm ilerlemesi, ödüller ve tekrar oynama nedenleri birlikte tasarlanır.</p><h2>Yayın hazırlığı</h2><p>Görsel dil, sesler, cihaz performansı, mağaza materyalleri ve sonraki içerik güncellemelerini aynı plana alıyoruz.</p>'],
        'randevu' => ['Randevu ve salon yönetimi', 'Online rezervasyon, çalışan takvimi, paket ve seans takibini birleştiriyoruz.',
            '<h2>Müşterinin ekranı</h2><p>Müşteri, mobil uygulama veya web üzerinden hizmeti, çalışanı ve uygun saati seçer. İşletme, aynı saatte alınabilecek randevu sayısını ekibine ve ekipmanına göre belirler.</p><h2>Ekibin ekranı</h2><p>Örneğin bir güzellik salonunda seans tamamlandığında personel paketin kalan hakkını görür. Yönetici müsait saatleri, ödemeleri ve gelir gider kayıtlarını aynı panelden izler.</p><h2>İşletmeye özel kurallar</h2><p>Hatırlatma zamanı, iptal süresi, çalışan yetkileri ve şubeler arası geçişi işleyişinize göre tasarlıyoruz.</p>'],
        'haber' => ['Haber ve yayın portalları', 'Hızlı mobil okuma deneyimiyle editörlerin yayın masasını birlikte kuruyoruz.',
            '<h2>Editörün yayın masası</h2><p>Muhabir haberi görselleriyle birlikte taslak olarak kaydeder. Editör başlık ve kaynak kontrolünü yapar, yayını planlar ve manşet sırasını belirler.</p><h2>Okuyucunun gündemi</h2><p>Örneğin bir yerel yayın için ilçeye göre haber akışı, etkinlik takvimi, son dakika bandı ve bildirim tercihleri sunabiliriz.</p><h2>Arşiv ve bulunabilirlik</h2><p>Kategori, etiket, yazar sayfası, arama ve haber işaretlemelerini içerik düzeninize göre hazırlıyoruz.</p>'],
        'emlak' => ['Emlak ve ilan portalları', 'İlan aramasını, portföy yönetimini ve müşteri taleplerini aynı akışa bağlıyoruz.',
            '<h2>Aramadan yer göstermeye</h2><p>Ziyaretçi bütçe, bölge ve taşınmaz özelliklerine göre arama yapar. Haritada karşılaştırdığı ilanlardan birini kaydeder ve danışmanla görüşme talep eder.</p><h2>Danışmanın çalışma alanı</h2><p>Talep doğru temsilciye ulaşır. Danışman görüşme notlarını ve randevuyu ilana bağlar. Ofis yöneticisi süreci ve portföy durumunu izler.</p><h2>Güncel portföy</h2><p>Fotoğraf, video, kat planı ve ilan onay adımlarını ofis yapınıza göre düzenliyoruz.</p>'],
        'entegrasyon' => ['Entegrasyon ve veri analizi', 'Kullandığınız yazılımlar arasında veri aktarımı ve karar destek ekranları kuruyoruz.',
            '<h2>Tekrar veri girişini azaltın</h2><p>Ödeme, kargo, muhasebe, ERP ve müşteri yönetimi servislerinin hangi bilgiyi ne zaman paylaşacağını belirliyoruz. Entegrasyonun kapsamını sistemlerin sunduğu API olanaklarına göre çıkarıyoruz.</p><h2>Örnek entegrasyon</h2><p>Bir sipariş onayı stok sistemine iletilir. Kargo kodu mağazaya döner. Bir adım kesintiye uğrarsa işlem kaydı tutulur ve aynı siparişin tekrar açılmasını önleyen kontrollerle yeniden denenir.</p><h2>Yönetici ekranları</h2><p>Bekleyen işleri, işlem sürelerini ve farklı kanalların satışlarını kaynağı izlenebilir raporlarda bir araya getiriyoruz.</p>'],
    ];
    public const PROJECTS = [
        'berbergo-beauty' => ['BerberGo Beauty', 'Müşterinin salon keşfinden işletmenin takvimine, ekibine ve seans takibine uzanan mobil randevu sistemi.'],
        'berbergo-store' => ['BerberGo Store', 'Salonların profesyonel ürünlere ve üyeliklerine uygun fiyatlara ulaştığı tedarik platformu.'],
        'moonpik-panel' => ['MoonPik Web Yönetim Sistemi', 'Her işletmenin kendi sitesini, teknik ekibin ise müşteri taleplerini tek merkezden yönetebildiği altyapı.'],
        'istanbul-erkek-berberleri-odasi' => ['İstanbul Erkek Berberleri Odası', 'Oda için web sitesi ve mobil uygulamalar geliştiriyoruz.'],
    ];

    public const OWN_PRODUCTS = [
        'ortaknaber' => [
            'title' => 'OrtakNaber',
            'summary' => 'Yatırım, ortaklık, işletme devri ve bayilik ilanlarını bir araya getiren ticari fırsat platformu.',
            'image' => '/studio/products/ortaknaber.webp',
            'category' => 'BusinessApplication',
        ],
        'promptvido' => [
            'title' => 'PromptVido',
            'summary' => 'Kameraya bakarak video çekmeyi, kayan metni okumayı ve altyazıyı düzenlemeyi kolaylaştıran teleprompter uygulaması.',
            'image' => '/studio/products/promptvido.webp',
            'category' => 'MultimediaApplication',
        ],
    ];

    public const GROUPS = [
        'Web ve mobil' => ['kurumsal','mobil','oyun'],
        'İş yazılımları' => ['crm','erp','entegrasyon'],
        'Sektörel çözümler' => ['pazaryeri','egitim','randevu','haber','emlak'],
        'Yapay zekâ' => ['yapay-zeka'],
    ];

    public const VISUALS = [
        'kurumsal' => ['globe-alt', 'lunar-orbit-small'], 'mobil' => ['device-phone-mobile', 'mobil'],
        'crm' => ['user-group', 'crm'], 'yapay-zeka' => ['sparkles', null],
        'pazaryeri' => ['shopping-bag', 'pazaryeri'], 'erp' => ['cog-6-tooth', 'erp'],
        'egitim' => ['academic-cap', 'egitim'], 'oyun' => ['puzzle-piece', 'oyun'],
        'randevu' => ['calendar-days', 'salon-small'], 'haber' => ['newspaper', 'haber'],
        'emlak' => ['home-modern', 'emlak'], 'entegrasyon' => ['circle-stack', null],
    ];

    public static function group(Service $service): string
    {
        if (isset(self::GROUPS[$service->icon])) {
            return $service->icon;
        }
        foreach (self::GROUPS as $group => $slugs) {
            if (in_array($service->slug, $slugs, true)) {
                return $group;
            }
        }

        return 'İş yazılımları';
    }

    public static function active(?Tenant $site = null): bool
    {
        $site ??= tenant();

        return $site && $site->domains->contains('domain', 'moonpik.com');
    }

    public static function sections(?array $sections): array
    {
        $sections ??= array_map(fn ($key) => ['key' => $key], self::ORDER);

        return collect(Setting::normalizeHomeSections($sections))
            ->filter(fn (array $row) => isset(self::SECTIONS[$row['key']]))
            ->map(fn (array $row) => array_replace($row, ['label' => self::SECTIONS[$row['key']]]))
            ->values()->all();
    }

    public static function defaults(string $model): Collection
    {
        $rows = match ($model) {
            Service::class => self::SERVICES,
            Portfolio::class => self::PROJECTS + array_map(fn (array $product) => [$product['title'], $product['summary']], self::OWN_PRODUCTS),
        };

        return collect($rows)->map(function ($row, $key) use ($model, $rows) {
            $fields = ['title' => $row[0], 'slug' => $key, 'order' => array_search($key, array_keys($rows), true) + 1, 'is_active' => true];

            return $fields + ($model === Service::class
                ? ['short_description' => $row[1], 'description' => $row[2], 'icon' => self::group(new Service(['slug' => $key]))]
                : ProjectStory::prepare(['description' => $row[1], 'story' => ProjectStory::examples($key)]));
        })->values();
    }

    public static function projects(): Collection
    {
        return self::items(Portfolio::due()->where('is_active', true)->orderBy('order')->orderBy('id')->get(), Portfolio::class);
    }

    public static function showcaseOptions(): array
    {
        return array_map(fn (array $project): string => $project[0], self::PROJECTS)
            + array_map(fn (array $product): string => $product['title'], self::OWN_PRODUCTS);
    }

    public static function showcaseOrder(?array $sections): array
    {
        return SitePresentation::settings($sections)['showcase_order'] ?? array_keys(self::PROJECTS + self::OWN_PRODUCTS);
    }

    public static function hasVisibleItems(string $model): bool
    {
        return $model::query()->when($model === Portfolio::class, fn ($q) => $q->due())->where('is_active', true)->exists() || ! $model::query()->exists();
    }

    /** Built-in content only on a completely empty collection. Never bring a hidden row back. */
    public static function items(Collection $published, string $model): Collection
    {
        return $published->isEmpty() && ! $model::query()->exists()
            ? self::defaults($model)->map(fn ($fields) => new $model($fields))
            : $published;
    }
}
