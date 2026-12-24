<?php

namespace App\Support;

class SectorExtensions
{
    public const SHARED = ['site_blocks', 'site_notices', 'partners', 'project_metrics'];

    public const BY_PROFILE = [
        'saglik' => ['visit_guides', 'insurance_networks', 'branches', 'documents'],
        'yapi' => ['project_updates', 'showroom_visits', 'case_studies'],
        'sanayi' => ['case_studies', 'industry_sectors', 'branches'],
        'danismanlik' => ['case_studies', 'credentials', 'branches'],
        'egitim' => ['admissions', 'learning_materials', 'branches'],
        'turizm' => ['amenities', 'dining_bookings', 'events_program'],
        'otomotiv' => ['repair_services', 'shipment_tracking', 'certificates'],
        'oda' => ['member_services', 'committees', 'public_decisions', 'fee_schedules'],
        'haber' => ['media_kit', 'bulletins', 'articles', 'faq', 'requests'],
        'emlak' => ['developments', 'showroom_visits', 'project_updates', 'documents', 'faq'],
        'dans' => ['courses', 'admissions', 'events_program', 'photo_sets', 'faq'],
        'salon' => ['offers', 'photo_sets', 'testimonials', 'branches', 'faq'],
        'tedarik' => ['industry_sectors', 'certificates', 'documents', 'branches', 'faq'],
        'akademi' => ['classes', 'admissions', 'learning_materials', 'events_program', 'faq'],
    ];

    public const EXAMPLES = [
        'site_blocks' => ['Ziyaretinizi planlayın', 'Burada işletmenize ait ulaşım ve ziyaret bilgilerini paylaşabilirsiniz.', ['placement' => 'home_bottom', 'variant' => 'center', 'position' => 10]],
        'site_notices' => ['Çalışma saatleri duyurusu', 'Geçici saat değişiklikleri ve güncel duyurular bu şeritte gösterilebilir.'],
        'partners' => ['Yerel iş birliği örneği', 'İş ortaklarınızı ve birlikte yürüttüğünüz çalışmaları tanıtın.'],
        'visit_guides' => ['İlk ziyaret için ulaşım bilgisi', 'Giriş, otopark ve toplu taşıma seçeneklerini ziyaretçilerle paylaşın.', ['accessibility' => 'Erişilebilir giriş ve varsa asansör bilgileri burada yayımlanır.']],
        'insurance_networks' => ['Kurum anlaşması bilgi kartı', 'Geçerli anlaşmalar ve kapsam bilgisi bu sayfada yayımlanabilir.'],
        'project_updates' => ['Örnek şantiye ilerleme notu', 'Son saha çalışmaları, fotoğraflar ve sonraki teslim adımları.', ['milestone' => 'Temel ve altyapı', 'progress' => 35]],
        'showroom_visits' => ['Örnek daire ziyareti', 'Projeyi ve örnek daireyi yerinde incelemek için görüşme talebi bırakın.', ['location' => 'Satış ve tanıtım ofisi']],
        'case_studies' => ['Örnek uygulama dosyası', 'İhtiyaç, çalışma kapsamı ve teslim edilen çıktılar için vaka sayfası.'],
        'industry_sectors' => ['Makine ve ekipman üretimi', 'Makine üretimine yönelik teknik gereksinimler ve teklif seçenekleri.', ['application' => 'Seri üretim ve özel bileşen tedariki']],
        'credentials' => ['Mesleki yetkinlik bilgisi', 'Yayımlanması uygun mesleki belge ve belgelendiren kurum bilgileri.'],
        'admissions' => ['Yeni dönem ön başvurusu', 'Programı inceleyip katılım koşullarını öğrenin.', ['period' => 'Yeni eğitim dönemi']],
        'learning_materials' => ['Program tanıtım kaynağı', 'Kamuya açık ders akışı, hazırlık bilgileri ve indirilebilir kaynaklar.'],
        'amenities' => ['Avlu ve dinlenme alanı', 'Tesisin ortak açık alanlarını ve erişim bilgilerini inceleyin.'],
        'dining_bookings' => ['Akşam yemeği için masa talebi', 'Tercih ettiğiniz tarih, saat ve misafir sayısıyla talep bırakın.', ['guests' => 8]],
        'repair_services' => ['Periyodik bakım görüşmesi', 'Ürün veya aracınız için servis ekibiyle görüşme planlayın.'],
        'shipment_tracking' => ['Gönderi takibi', 'Taşıma sağlayıcısının takip adresi tanımlandığında burada görünür.'],
        'member_services' => ['Üye kayıt belgesi talebi', 'İlgili birime iletilecek üye belge başvurusu.', ['requirements' => 'Gerekli belgeler ve başvuru aşamaları burada yayımlanır.']],
        'committees' => ['Eğitim ve gelişim komitesi', 'Üye eğitimlerinin ve bilgilendirme toplantılarının çalışma grubu.'],
        'public_decisions' => ['Örnek faaliyet raporu', 'Kamuya açık faaliyet özeti ve rapor eki için örnek kayıt.'],
        'fee_schedules' => ['Belge ve aidat tarifesi', 'Güncel tutarları ve yürürlük bilgisini bu kayıttan paylaşın.', ['period' => 'Güncel faaliyet dönemi']],
        'media_kit' => ['Yayın tanıtım dosyası', 'Basın iletişim bilgileri, yayın alanları ve kamuya açık görseller.'],
    ];

    public const MODULES = [
        'site_blocks' => ['label' => 'Özel içerik blokları', 'singular' => 'İçerik bloğu', 'path' => null, 'icon' => 'squares-2x2', 'fields' => [
            'placement' => ['Görüneceği alan', ['home_top' => 'Ana sayfa · açılışın altı', 'home_bottom' => 'Ana sayfa · en alt', 'about' => 'Kurumsal', 'contact' => 'İletişim', 'footer' => 'Tüm sayfalar · alt alan', 'page' => 'Belirli bir özel sayfa'], true],
            'page_slug' => ['Özel sayfanın adres kısaltması', 'slug'],
            'variant' => ['Düzen', ['split' => 'Görsel ve metin', 'center' => 'Ortalanmış çağrı', 'wide' => 'Tam genişlikte görsel'], true],
            'action_label' => ['Düğme metni', 'text'], 'action_url' => ['Düğme bağlantısı', 'link'],
            'position' => ['Sıra (küçük sayı öne gelir)', 'position'],
        ]],
        'site_notices' => ['label' => 'Site bildirim şeridi', 'singular' => 'Bildirim', 'path' => null, 'icon' => 'bell-alert', 'fields' => [
            'expires_at' => ['Bitiş zamanı', 'datetime'], 'action_label' => ['Bağlantı metni', 'text'], 'action_url' => ['Bağlantı', 'link'],
        ]],
        'partners' => ['label' => 'İş ortakları ve referanslar', 'singular' => 'İş ortağı', 'path' => 'is-ortaklari', 'icon' => 'building-office', 'fields' => [
            'relationship' => ['İş birliğinin kapsamı', 'text'], 'website' => ['Kurum sitesi', 'url'],
        ]],
        'testimonials' => ['label' => 'Onaylı müşteri görüşleri', 'singular' => 'Müşteri görüşü', 'path' => 'musteri-gorusleri', 'icon' => 'chat-bubble-left-right', 'publicationConsent' => true, 'fields' => []],
        'visit_guides' => ['label' => 'Ziyaret ve erişim rehberi', 'singular' => 'Rehber', 'path' => 'ziyaret-rehberi', 'icon' => 'map-pin', 'fields' => [
            'accessibility' => ['Erişilebilirlik bilgisi', 'textarea'], 'guide_pdf' => ['Ziyaret rehberi (PDF)', 'pdf'],
        ]],
        'insurance_networks' => ['label' => 'Anlaşmalı kurumlar', 'singular' => 'Anlaşmalı kurum', 'path' => 'anlasmali-kurumlar', 'icon' => 'shield-check', 'fields' => [
            'coverage' => ['Bilgilendirme kapsamı', 'text'], 'reference' => ['Kurum bilgisi bağlantısı', 'url'],
        ]],
        'project_updates' => ['label' => 'Proje ilerleme kayıtları', 'singular' => 'İlerleme kaydı', 'path' => 'proje-ilerleme', 'icon' => 'chart-bar', 'relations' => ['developments' => 'Bağlı proje'], 'gallery' => true, 'fields' => [
            'milestone' => ['Tamamlanan veya planlanan aşama', 'text', true], 'progress' => ['İlerleme yüzdesi', 'percent'],
            'report_pdf' => ['Durum raporu (PDF)', 'pdf'],
        ]],
        'showroom_visits' => ['label' => 'Örnek daire ve yerinde ziyaret', 'singular' => 'Ziyaret seçeneği', 'path' => 'yerinde-ziyaret', 'icon' => 'key', 'request' => 'Yerinde ziyaret talebi', 'relations' => ['developments' => 'Bağlı proje'], 'fields' => [
            'location' => ['Buluşma noktası', 'text', true], 'starts_at' => ['Ziyaret zamanı', 'date'],
            'capacity' => ['Kontenjan', 'integer'],
        ], 'capacity' => true],
        'case_studies' => ['label' => 'Uygulama örnekleri', 'singular' => 'Uygulama örneği', 'path' => 'uygulama-ornekleri', 'icon' => 'rectangle-stack', 'gallery' => true, 'fields' => [
            'scope' => ['Çalışma kapsamı', 'text'], 'outcome' => ['Doğrulanmış çıktı', 'textarea'],
        ]],
        'industry_sectors' => ['label' => 'Hizmet verilen sektörler', 'singular' => 'Sektör', 'path' => 'hizmet-verilen-sektorler', 'icon' => 'building-office-2', 'gallery' => true, 'request' => 'Sektör çözümü talebi', 'fields' => [
            'application' => ['Kullanım alanı', 'text'], 'catalog_pdf' => ['Sektör kataloğu (PDF)', 'pdf'],
        ]],
        'credentials' => ['label' => 'Yetkinlikler ve mesleki belgeler', 'singular' => 'Yetkinlik', 'path' => 'yetkinlikler', 'icon' => 'academic-cap', 'relations' => ['people' => 'İlgili uzman'], 'fields' => [
            'issuer' => ['Veren kurum', 'text'], 'reference' => ['Doğrulama bağlantısı', 'url'],
        ]],
        'admissions' => ['label' => 'Kabul koşulları ve dönem başvuruları', 'singular' => 'Başvuru dönemi', 'path' => 'kayit-kosullari', 'icon' => 'clipboard-document-list', 'request' => 'Dönem başvurusu', 'relations' => ['courses' => 'Bağlı program'], 'fields' => [
            'period' => ['Dönem', 'text', true], 'audience' => ['Yaş veya seviye', 'text'], 'requirements_pdf' => ['Başvuru koşulları (PDF)', 'pdf'],
        ]],
        'learning_materials' => ['label' => 'Kamuya açık eğitim kaynakları', 'singular' => 'Eğitim kaynağı', 'path' => 'egitim-kaynaklari', 'icon' => 'book-open', 'relations' => ['courses' => 'Bağlı program'], 'fields' => [
            'resource_pdf' => ['Kaynak dosyası (PDF)', 'pdf'], 'resource_url' => ['Kaynak bağlantısı', 'url'],
        ]],
        'amenities' => ['label' => 'Tesis olanakları ve erişilebilirlik', 'singular' => 'Tesis olanağı', 'path' => 'tesis-olanaklari', 'icon' => 'home-modern', 'gallery' => true, 'fields' => [
            'hours' => ['Kullanım saatleri', 'text'], 'accessibility' => ['Erişilebilirlik ve kullanım koşulları', 'textarea'],
        ]],
        'dining_bookings' => ['label' => 'Restoran ve etkinlik rezervasyonu', 'singular' => 'Rezervasyon seçeneği', 'path' => 'restoran-rezervasyonu', 'icon' => 'calendar-days', 'request' => 'Masa veya etkinlik rezervasyonu', 'appointment' => true, 'fields' => [
            'location' => ['Şube veya etkinlik alanı', 'text'], 'guests' => ['En yüksek misafir sayısı', 'integer'],
        ]],
        'repair_services' => ['label' => 'Bakım ve teknik servis', 'singular' => 'Servis hizmeti', 'path' => 'teknik-servis', 'icon' => 'wrench-screwdriver', 'request' => 'Teknik servis randevusu', 'appointment' => true, 'fields' => [
            'duration' => ['Tahmini süre (dakika)', 'integer'], 'coverage' => ['Hizmet kapsamı', 'text'],
        ]],
        'shipment_tracking' => ['label' => 'Gönderi takip bağlantıları', 'singular' => 'Takip sağlayıcısı', 'path' => 'gonderi-takibi', 'icon' => 'map', 'fields' => [
            'tracking_url' => ['Sağlayıcının takip sayfası', 'url', true],
        ]],
        'member_services' => ['label' => 'Üye işlemleri ve belge talepleri', 'singular' => 'Üye işlemi', 'path' => 'uye-islemleri', 'icon' => 'identification', 'request' => 'Üye hizmeti başvurusu', 'fields' => [
            'requirements' => ['Gerekli belgeler', 'textarea'], 'application_pdf' => ['Başvuru formu (PDF)', 'pdf'],
        ]],
        'committees' => ['label' => 'Komiteler ve çalışma grupları', 'singular' => 'Komite', 'path' => 'komiteler', 'icon' => 'user-group', 'relations' => ['people' => 'Sorumlu kişi'], 'fields' => [
            'scope' => ['Çalışma alanı', 'text'], 'charter_pdf' => ['Görev veya çalışma belgesi (PDF)', 'pdf'],
        ]],
        'public_decisions' => ['label' => 'Kararlar ve faaliyet raporları', 'singular' => 'Karar veya rapor', 'path' => 'kararlar-ve-raporlar', 'icon' => 'document-chart-bar', 'fields' => [
            'reference' => ['Karar veya rapor numarası', 'text'], 'report_pdf' => ['Kamuya açık dosya (PDF)', 'pdf'],
        ]],
        'fee_schedules' => ['label' => 'Aidat ve belge tarifeleri', 'singular' => 'Tarife', 'path' => 'tarifeler', 'icon' => 'receipt-percent', 'fields' => [
            'period' => ['Geçerlilik dönemi', 'text', true], 'price' => ['Tutar (TL)', 'money'], 'tariff_pdf' => ['Tarife (PDF)', 'pdf'],
        ]],
        'media_kit' => ['label' => 'Basın ve yayın kiti', 'singular' => 'Yayın belgesi', 'path' => 'yayin-kiti', 'icon' => 'newspaper', 'fields' => [
            'press_pdf' => ['Basın dosyası (PDF)', 'pdf'], 'resource_url' => ['Ek bilgi bağlantısı', 'url'],
        ]],
    ];
}
