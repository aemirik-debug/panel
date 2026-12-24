<?php

namespace App\Support;

class SectorPortfolio
{
    public const PROFILES = [
        'saglik' => [
            'label' => 'Sağlık ve klinik', 'name' => 'Ada Ağız ve Diş Sağlığı', 'title' => 'Diş sağlığınız için bir ekip.',
            'intro' => 'Tedavi seçeneklerini inceleyin, hekim kadromuzu tanıyın ve görüşme talebinizi iletin.',
            'style' => 'uzman-portfoy', 'image' => 'sectors/clinic.webp', 'accent' => '#20665c',
            'modules' => ['clinical_services', 'people', 'results', 'patient_reviews', 'articles', 'slots', 'photo_sets', 'faq', 'locales', 'requests'],
            'request' => 'Randevu talebi', 'types' => 'Diş klinikleri · Estetik ve saç ekimi merkezleri · Psikologlar · Diyetisyenler · Poliklinikler',
        ],
        'yapi' => [
            'label' => 'İnşaat, mimarlık ve gayrimenkul', 'name' => 'Kıyı Mimarlık', 'title' => 'Yaşam alanlarını yeniden düşünürüz.',
            'intro' => 'Güncel projelerimizi, tamamlanan yapıları ve portföyümüzdeki taşınmazları inceleyin.',
            'style' => 'editoryal-minimal', 'image' => 'sectors/build.webp', 'accent' => '#6e4b32',
            'modules' => ['developments', 'properties', 'people', 'documents', 'faq', 'photo_sets', 'project_metrics', 'requests'],
            'request' => 'Proje veya portföy görüşmesi', 'types' => 'Müteahhitler · Mimarlık ofisleri · Emlak danışmanları · Yapı malzemesi firmaları',
        ],
        'sanayi' => [
            'label' => 'Üretim, sanayi ve ihracat', 'name' => 'Anka Endüstri', 'title' => 'Üretim hattınıza uygun çözümü bulun.',
            'intro' => 'Teknik katalogları ve kalite belgelerini inceleyin, projenize özel teklif alın.',
            'style' => 'vitrin-katalog', 'image' => 'sectors/industry.webp', 'accent' => '#155787',
            'modules' => ['supplies', 'topics', 'certificates', 'documents', 'events_program', 'expertise', 'people', 'faq', 'locales', 'requests'],
            'request' => 'Teklif iste', 'types' => 'Makine · Tekstil · Mobilya · Ambalaj · Gıda · Yedek parça',
        ],
        'danismanlik' => [
            'label' => 'Profesyonel hizmetler ve danışmanlık', 'name' => 'Eksen Danışmanlık', 'title' => 'Kararlarınıza uzman desteği.',
            'intro' => 'Uzmanlık alanlarımız, ekibimiz ve güncel yayınlarımızla tanışın. İlk görüşmenizi planlayın.',
            'style' => 'kurumsal-klasik', 'image' => 'sectors/advice.webp', 'accent' => '#233e65',
            'modules' => ['expertise', 'people', 'articles', 'faq', 'requests'],
            'request' => 'Ön görüşme talebi', 'types' => 'Hukuk · Mali müşavirlik · Sigorta · Mühendislik · Kurumsal danışmanlık',
        ],
        'egitim' => [
            'label' => 'Eğitim, kurs ve kültür-sanat', 'name' => 'Ritim Akademi', 'title' => 'Öğrenmenin ritmini yakalayın.',
            'intro' => 'Programınızı seçin, eğitmenleri tanıyın ve size uygun sınıf için ön kayıt bırakın.',
            'style' => 'dinamik-modern', 'image' => 'sectors/education.webp', 'accent' => '#603db4',
            'modules' => ['courses', 'classes', 'passes', 'people', 'events_program', 'bulletins', 'photo_sets', 'topics', 'faq', 'requests'],
            'request' => 'Ön kayıt', 'types' => 'Özel okullar · Anaokulları · Dil ve sürücü kursları · Dans, müzik ve spor okulları',
        ],
        'turizm' => [
            'label' => 'Turizm, konaklama ve yeme-içme', 'name' => 'Mavi Avlu', 'title' => 'Ege’de yavaş bir mola.',
            'intro' => 'Odaları, kıyı deneyimlerini ve mutfağımızı keşfedin. Ziyaretiniz için bize tarih iletin.',
            'style' => 'editoryal-minimal', 'image' => 'sectors/hospitality.webp', 'accent' => '#7a483b',
            'modules' => ['rooms', 'tours', 'dining', 'offers', 'photo_sets', 'branches', 'topics', 'people', 'faq', 'locales', 'requests'],
            'request' => 'Rezervasyon talebi', 'types' => 'Butik oteller · Villalar · Acenteler · Restoranlar · Kafeler · Düğün salonları',
        ],
        'otomotiv' => [
            'label' => 'Otomotiv, lojistik ve teknik servis', 'name' => 'Rota Mobilite', 'title' => 'Yolunuz açık olsun.',
            'intro' => 'Filomuzu, servis bölgelerimizi ve hizmet paketlerimizi inceleyin. İhtiyacınıza göre hızlı teklif alın.',
            'style' => 'koyu-prestij', 'image' => 'sectors/mobility.webp', 'accent' => '#f5b94f',
            'modules' => ['fleet', 'service_areas', 'rates', 'branches', 'people', 'bulletins', 'faq', 'requests'],
            'request' => 'Hızlı çağrı veya teklif talebi', 'types' => 'Araç kiralama · Galeriler · Nakliye · Teknik servis · Beyaz eşya ve kombi servisi',
        ],
        'oda' => [
            'label' => 'Sivil toplum, odalar ve yerel kurumlar', 'name' => 'Ufuk Meslek Odası', 'title' => 'Üyelerimiz için buradayız.',
            'intro' => 'Mevzuata, kurul bilgilerine, ihale takvimine ve üyelik duyurularına tek yerden ulaşın.',
            'style' => 'kurumsal-klasik', 'image' => 'sectors/community.webp', 'accent' => '#1d5a49',
            'modules' => ['bulletins', 'documents', 'events_program', 'people', 'tenders', 'member_updates', 'press', 'faq', 'requests'],
            'request' => 'Üyelik veya hizmet başvurusu', 'types' => 'Meslek odaları · Dernekler · Vakıflar · Kooperatifler · Spor kulüpleri',
        ],
    ];

    public const MODULES = [
        'clinical_services' => ['label' => 'Tedaviler ve hizmetler', 'singular' => 'Tedavi veya hizmet', 'path' => 'tedaviler', 'icon' => 'heart', 'request' => 'Randevu talebi', 'relations' => ['people' => 'Hekim veya uzman'], 'fields' => [
            'specialty' => ['Uzmanlık', 'text'], 'duration' => ['Seans süresi (dakika)', 'integer'],
        ]],
        'results' => ['label' => 'Öncesi ve sonrası', 'singular' => 'Görsel kaydı', 'path' => 'oncesi-sonrasi', 'icon' => 'photo', 'publicationConsent' => true, 'fields' => [
            'before_image' => ['Öncesi görseli', 'image', true], 'after_image' => ['Sonrası görseli', 'image', true],
        ]],
        'patient_reviews' => ['label' => 'Hasta yorumları', 'singular' => 'Yorum', 'path' => 'hasta-yorumlari', 'icon' => 'chat-bubble-left-right', 'publicationConsent' => true, 'fields' => []],
        'articles' => ['label' => 'Makaleler ve yayınlar', 'singular' => 'Makale', 'path' => 'makaleler', 'icon' => 'pencil-square', 'relations' => ['people' => 'Yazar', 'topics' => 'Kategori'], 'fields' => [
            'reference' => ['Kaynak veya mevzuat', 'url'],
        ]],
        'developments' => ['label' => 'İnşaat ve mimarlık projeleri', 'singular' => 'Proje', 'path' => 'yapi-projeleri', 'icon' => 'building-office-2', 'gallery' => true, 'specifications' => true, 'request' => 'Proje görüşmesi', 'fields' => [
            'stage' => ['Proje durumu', ['ongoing' => 'Devam ediyor', 'completed' => 'Tamamlandı'], true],
            'location' => ['Konum', 'text'], 'area' => ['Alan (m²)', 'integer'],
            'project_type' => ['Proje türü', ['residential' => 'Konut', 'commercial' => 'Ticari', 'interior' => 'İç mimarlık', 'transformation' => 'Kentsel dönüşüm']],
            'delivery_year' => ['Teslim yılı', 'integer'],
            'approach' => ['Süreç ve avantajlar', 'textarea'],
            'plan_pdf' => ['Kat planı (PDF)', 'pdf'], 'catalog_pdf' => ['Proje broşürü (PDF)', 'pdf'],
        ]],
        'project_metrics' => ['label' => 'Proje göstergeleri', 'singular' => 'Gösterge', 'path' => null, 'icon' => 'chart-bar', 'fields' => [
            'value' => ['Gösterilecek değer', 'text', true],
        ]],
        'certificates' => ['label' => 'Kalite ve sertifikalar', 'singular' => 'Sertifika', 'path' => 'sertifikalar', 'icon' => 'shield-check', 'fields' => [
            'reference' => ['Belge numarası', 'text'], 'issuer' => ['Veren kurum', 'text'], 'certificate_pdf' => ['Sertifika (PDF)', 'pdf'],
        ]],
        'expertise' => ['label' => 'Uzmanlık alanları', 'singular' => 'Uzmanlık', 'path' => 'uzmanliklar', 'icon' => 'briefcase', 'relations' => ['people' => 'Sorumlu uzman'], 'request' => 'Ön görüşme talebi', 'fields' => [
            'brochure_pdf' => ['Hizmet broşürü (PDF)', 'pdf'],
        ]],
        'faq' => ['label' => 'Sık sorulan sorular', 'singular' => 'Soru', 'path' => 'sik-sorulanlar', 'icon' => 'question-mark-circle', 'fields' => []],
        'photo_sets' => ['label' => 'Fotoğraf albümleri', 'singular' => 'Albüm', 'path' => 'albumler', 'icon' => 'photo', 'gallery' => true, 'fields' => []],
        'rooms' => ['label' => 'Odalar ve villalar', 'singular' => 'Konaklama', 'path' => 'konaklama', 'icon' => 'home-modern', 'gallery' => true, 'request' => 'Konaklama talebi', 'reservation' => true, 'fields' => [
            'guests' => ['Kişi kapasitesi', 'integer'], 'area' => ['Alan (m²)', 'integer'], 'price' => ['Başlangıç fiyatı (TL)', 'money'],
        ]],
        'tours' => ['label' => 'Turlar ve deneyimler', 'singular' => 'Tur veya deneyim', 'path' => 'turlar', 'icon' => 'map', 'gallery' => true, 'request' => 'Tur rezervasyonu', 'fields' => [
            'location' => ['Buluşma noktası', 'text'], 'duration' => ['Süre (dakika)', 'integer'], 'price' => ['Fiyat (TL)', 'money'],
        ]],
        'dining' => ['label' => 'Menü ve QR', 'singular' => 'Menü kalemi', 'path' => 'menu', 'icon' => 'qr-code', 'relations' => ['topics' => 'Menü kategorisi'], 'fields' => [
            'price' => ['Fiyat (TL)', 'money'], 'ingredients' => ['İçerik ve alerjen bilgisi', 'text'],
        ]],
        'offers' => ['label' => 'Dönemsel kampanyalar', 'singular' => 'Kampanya', 'path' => 'kampanyalar', 'icon' => 'tag', 'request' => 'Kampanya bilgi talebi', 'fields' => [
            'season' => ['Dönem veya geçerlilik', 'text'],
        ]],
        'branches' => ['label' => 'Şubeler ve harita', 'singular' => 'Şube', 'path' => 'subeler', 'icon' => 'map-pin', 'fields' => [
            'location' => ['Adres', 'text', true], 'phone' => ['Şube telefonu', 'text'], 'hours' => ['Çalışma saatleri', 'text'], 'map_url' => ['Harita bağlantısı', 'url'],
        ]],
        'fleet' => ['label' => 'Araç filosu', 'singular' => 'Araç', 'path' => 'filo', 'icon' => 'truck', 'gallery' => true, 'request' => 'Araç teklif talebi', 'fields' => [
            'segment' => ['Araç sınıfı', ['passenger' => 'Binek', 'commercial' => 'Ticari', 'heavy' => 'Ağır vasıta'], true],
            'seats' => ['Koltuk sayısı', 'integer'], 'price' => ['Başlangıç fiyatı (TL)', 'money'],
        ]],
        'service_areas' => ['label' => 'Hizmet bölgeleri', 'singular' => 'Bölge', 'path' => 'hizmet-bolgeleri', 'icon' => 'globe-alt', 'request' => 'Servis veya nakliye talebi', 'fields' => [
            'location' => ['İl ve ilçeler', 'text', true], 'hours' => ['Çalışma saatleri', 'text'],
        ]],
        'rates' => ['label' => 'Fiyat ve hizmet paketleri', 'singular' => 'Paket', 'path' => 'hizmet-paketleri', 'icon' => 'clipboard-document-list', 'request' => 'Paket teklif talebi', 'fields' => [
            'price' => ['Başlangıç fiyatı (TL)', 'money'], 'unit' => ['Birim (gün / sefer / işlem)', 'text'],
        ]],
        'tenders' => ['label' => 'İhaleler', 'singular' => 'İhale', 'path' => 'ihaleler', 'icon' => 'clipboard-document-list', 'fields' => [
            'starts_at' => ['İhale tarihi', 'date', true], 'reference' => ['İhale numarası', 'text'], 'tender_pdf' => ['İhale dosyası (PDF)', 'pdf'],
        ]],
        'member_updates' => ['label' => 'Üye bilgilendirmeleri', 'singular' => 'Bilgilendirme', 'path' => 'uye-bilgilendirmeleri', 'icon' => 'bell-alert', 'fields' => []],
        'press' => ['label' => 'Basın bültenleri', 'singular' => 'Basın bülteni', 'path' => 'basin', 'icon' => 'newspaper', 'fields' => [
            'press_pdf' => ['Basın dosyası (PDF)', 'pdf'],
        ]],
    ];

}
