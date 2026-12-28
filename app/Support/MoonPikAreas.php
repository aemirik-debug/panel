<?php

namespace App\Support;

use App\Models\ServiceArea;

final class MoonPikAreas
{
    // Only the existing studio domain gets the launch edition. Never seed other sites or on web requests.
    public static function install(): void
    {
        if (! tenant() || ! MoonPikStudio::active()) {
            return;
        }
        foreach (self::pages() as $slug => [$city, $title, $intro, $focus, $example, $steps, $question, $answer, $service]) {
            ServiceArea::firstOrCreate(['slug' => $slug], compact('city', 'title', 'intro', 'focus', 'example', 'steps', 'question', 'answer') + [
                'service_slug' => $service, 'published_at' => now(),
            ]);
        }
    }

    private static function pages(): array
    {
        return [
            'amasya' => [
                'Amasya', 'Amasya’da web tasarım ve haber portalı yazılımı',
                'Amasya’daki yayıncılar ve kurumlar için haber, duyuru ve köşe yazılarını tek takvimde buluşturan, telefonda rahat okunan web siteleri tasarlıyoruz.',
                'Bir haber merkezinin sabahını akşamdan planlamak',
                'Saat 18.00. Editör yarının köşe yazısını teslim aldı, üniversite etkinliğinin duyurusu hazır, spor haberi ise maç sonucunu bekliyor. Üç metnin aynı anda ana sayfaya çıkması gerekmiyor. Köşe yazısını 08.30’a, duyuruyu öğle arasına planlayıp maç haberini taslakta bırakabilir. Acil bir gelişmede duyuruyu bir sonraki güne taşıyabilir.',
                "Yazı, yazar ve kategori bağlantılarını kurarız. Okur bir isimden o yazarın diğer yazılarına ulaşabilir.\nEditörün önüne tarih sırasına göre bir yayın listesi koyarız. Planlanan saatte haberin bağlantısı ve site haritası birlikte açılır.\nMobilde manşetten habere, haberden ilgili dosyaya geçişi deneriz. Görsel boyutlarını ve okuma sırasında sayfa kaymalarını kontrol ederiz.",
                'Eski haber bağlantılarım yeni sitede çalışır mı?',
                'Taşınmadan önce adresleri dışarı aktarır, aynı kalabilecekleri ayırırız. Değişen adresleri ilgili yeni habere tek tek eşleyip yönlendirmeleri örnek bir arşivle sınarız. Böylece yıllar önce paylaşılan bir haberin bağlantısı da korunabilir.',
                'haber',
            ],
            'samsun' => [
                'Samsun', 'Samsun’da lojistik ve ticaret için özel yazılım',
                'Samsun’daki lojistik ve dış ticaret ekipleri için teklif toplayan web siteleri, müşteri ekranları ve sevkiyat entegrasyonları geliştiriyoruz.',
                'Bir fiyat sorusundan sevkiyat kaydına',
                'Tekkeköy’den Ankara’ya makine gönderecek bir müşteri düşünün. “Nakliye ne kadar?” diye yazdığında satış ekibinin ilk işi ölçüleri, yükleme biçimini ve teslim gününü sormak olur. Müşteri bu bilgileri telefonundan tek seferde girebilirse operasyon ekibi aynı kayıt üzerinden araç uygunluğunu kontrol edebilir.',
                "Hizmet sayfasını müşterinin ilk sorularına göre kurarız. Hangi yüklerin kabul edildiğini ve teklif için gerekli bilgileri örneklerle gösteririz.\nYük türüne göre değişen formu mevcut satış yazılımına bağlarız. Birden fazla çalışan aynı talebi tek numarayla izler.\nOnaylanan teklif için müşteriye yalnızca kendi sevkiyatını gösteren bir takip ekranı tasarlarız. Durumun son güncellenme saatini açıkça belirtiriz.",
                'Araç takip sistemi olmadan başlayabilir miyiz?',
                'Evet. İlk sürümde depo sorumlusu teslim alındı, yola çıktı ve teslim edildi adımlarını işaretleyebilir. Daha sonra takip sağlayıcısının izin verdiği verileri aynı ekrana bağlayabiliriz.',
                'entegrasyon',
            ],
            'tokat' => [
                'Tokat', 'Tokat’ta e-ticaret sitesi ve ürün SEO çalışmaları',
                'Tokat’taki üreticiler için sezonu, ambalajı ve stok durumunu doğru anlatan ürün sayfalarıyla perakende ve toptan siparişi bir araya getiriyoruz.',
                'Bağ yaprağını evine alanla koliyle alanın yolu nerede ayrılır?',
                'Bir ziyaretçi kaç kişilik sarma yapacağını düşünürken diğeri restoranının aylık ihtiyacı için teslim tarihi arar. Aynı ürünün iki ayrı kopyasını oluşturmak stok takibini zorlaştırabilir. Ürün bilgisini tek yerde tutup ziyaretçiye paket seçimi veya toptan teklif adımı gösterebiliriz.',
                "Üreticiden net ağırlık, ambalaj, saklama bilgisi ve sevkiyat koşullarını alırız. Ürün fotoğraflarını paket boyutunu karşılaştıracak şekilde sıralarız.\nPaket seçeneklerini stok kodlarına bağlarız. Stok bittiğinde adresi koruyup satışın ne zaman açılacağına dair doğrulanmış bilgiyi gösteririz.\nAramada görünen fiyat ve stok bilgisini ekrandaki ürünle karşılaştırır, hangi aramaların siparişe veya bayi talebine dönüştüğünü ölçeriz.",
                'Her paket boyutu için ayrı bir sayfa gerekir mi?',
                'Yalnızca gramaj değişiyorsa çoğu projede tek sayfadaki seçenekler yeterlidir. Kullanım amacı, içerik veya satın alma şartları belirgin biçimde ayrılıyorsa ayrı bir ürün sayfası tasarlarız.',
                'pazaryeri',
            ],
            'corum' => [
                'Çorum', 'Çorum’da sanayi için web tasarım ve ERP entegrasyonu',
                'Çorum’daki makine üreticileri için teknik katalogları, yedek parça taleplerini ve teklif takibini mevcut iş yazılımlarıyla birleştiriyoruz.',
                'Satın alma ekibine doğru parçayı buldurmak',
                'Bir değirmenin bakım sorumlusu elindeki parçanın fotoğrafını ve makinenin seri numarasını biliyor. Fabrikanın kullandığı ürün kodunu ise bilmiyor. Web sitesinde önce makine ailesini, sonra üretim yılını soran bir parça bulucu, talebi doğru teknik ekibe yönlendirebilir.',
                "Sık aranan parçalarla başlar, katalogdaki adları müşterilerin kullandığı terimlerle eşleştiririz. Ölçü ve uyumluluk bilgisini karşılaştırılabilir hale getiririz.\nTeklif talebine model, adet ve teknik çizimi ekleriz. ERP’deki stok kodunu iç kayda yazar, müşteriye takip numarası veririz.\nSatış temsilcisi uyumluluğu onayladıktan sonra teklifin hangi sürümünün gönderildiğini kaydederiz. Eksik bilgiyle gelen talepleri ayrıca izleriz.",
                'Katalog açılınca bayi fiyatlarımız herkese görünür mü?',
                'Ürün açıklaması ve teknik ölçüler herkese açık kalabilir. Bayi fiyatı ile özel iskonto için sunucuda hesap yetkisi denetlenir. Ziyaretçi oturumunda bu alanların yanıtta bulunmadığını da sınarız.',
                'erp',
            ],
            'sivas' => [
                'Sivas', 'Sivas’ta mobil uygulama ve saha servis yazılımı',
                'Sivas’ta merkez ve ilçeler arasında çalışan teknik ekipler için iş emri, parça kullanımı ve teslim tutanağını aynı mobil uygulamada tasarlıyoruz.',
                'Bağlantı kesildiğinde servis kaydını korumak',
                'Bir teknisyen sabah merkezde görev listesini alıp ilçedeki bakım işine çıkıyor. Makine dairesinde internet çekmiyor. İşin sonunda parça numarasını yeniden yazmak zorunda kalmaması için uygulamanın hangi bilgileri cihazda tutacağını daha ilk taslakta belirleriz.',
                "Günün iş emirlerini ve gerekli kontrol listesini yola çıkmadan eşitleriz. Teknisyen, çevrimdışıyken hangi kayıtlara erişebildiğini görür.\nFotoğraf, kullanılan parça ve servis notunu tek işlem altında sıraya alırız. Bağlantı geri geldiğinde çift kayıt oluşmasını önlemek için her işleme benzersiz bir numara veririz.\nMerkez ile saha aynı kaydı değiştirdiyse farkları sorumluya gösteririz. Teslim tutanağı onaylandığında müşteriye gönderilecek belgeyi oluştururuz.",
                'İlk sürümü bütün ekibe dağıtmak gerekir mi?',
                'Bir ekip ve tek bir bakım türüyle pilot yapılabilir. Kayıt tamamlama süresini, yarım kalan eşitlemeleri ve tekrar veri girişini ölçüp ikinci sürümün önceliklerini birlikte seçeriz.',
                'mobil',
            ],
            'ankara' => [
                'Ankara', 'Ankara’da yapay zekâ ve kurumsal yazılım geliştirme',
                'Ankara’daki kurum ve danışmanlık ekipleri için kaynak gösteren belge arama, insan onaylı içerik hazırlama ve başvuru takibi çözümleri geliştiriyoruz.',
                'Bir yönergenin doğru sürümünü bulmak',
                'Bir üyelik başvurusunda hangi eklerin gerekli olduğu soruluyor. Kurum arşivinde aynı adlı üç yönerge var. Asistanın önce çalışanın okuma yetkisine sahip olduğu güncel metni seçmesi, sonra yanıtın dayandığı maddeyi göstermesi gerekir. Kaynak yetersizse soru ilgili uzmana aktarılmalıdır.',
                "Örnek soruları ve uzmanların kabul ettiği yanıtları toplarız. Yürürlük tarihlerini, belge sahiplerini ve erişim rollerini tanımlarız.\nKüçük bir belge kümesinde kaynaklı yanıtları sınarız. Eski belgeye dayanan, desteksiz veya yetki dışı yanıtları ayrı ayrı inceleriz.\nTaslağı kaynak bağlantısıyla birlikte uzman ekranına taşırız. Onaylanan metnin kim tarafından, hangi belge sürümüyle hazırlandığını kaydederiz.",
                'İlk denemede gerçek başvuru dosyaları gerekli mi?',
                'İlk değerlendirmeyi yayımlanmış yönergeler ve örnek sorularla yapabiliriz. Kurum içi verilere geçmeden önce erişim sınırlarını, işlem ortamını ve saklama süresini ekiplerle birlikte belirleriz.',
                'yapay-zeka',
            ],
            'istanbul' => [
                'İstanbul', 'İstanbul’da web tasarım, yerel SEO ve mobil uygulama',
                'İstanbul’daki çok şubeli işletmeler için aramadan doğru şubeye, uygun saatten randevuya uzanan web ve mobil deneyimler tasarlıyoruz.',
                'Kadıköy’de arayıp yanlış şubeden randevu almamak',
                'Bir müşteri iş çıkışında saç kesimi için yer arıyor. Aramada Kadıköy şubesini buluyor, fakat rezervasyon ekranı açıldığında başka bir ilçenin saatleri geliyor. Bu kopukluğu gidermek için seçilen şubeyi hizmet, ekip ve uygunluk sorgusu boyunca aynı kimlikle taşırız.',
                "Gerçek şubelerin ulaşım tariflerini, çalışma saatlerini, hizmetlerini ve fotoğraflarını doğrularız. Her şubenin kendine özgü bilgilerini aramada erişilebilir hale getiririz.\nRandevu adımına geçerken şubeyi korur, çalışan ve saat seçeneklerini o konuma göre getiririz. Onaydan önce semti ve adresi yeniden gösteririz.\nŞube sayfasından başlayan ziyaretlerin kaçının uygun saat bulduğunu ve kaçının rezervasyonla sonuçlandığını izleriz. Mobilde en çok bırakılan adımı önce iyileştiririz.",
                'Web sitemizle mobil uygulama aynı takvimi kullanabilir mi?',
                'Evet. İki kanalın aynı uygunluk servisine bağlanmasını ve son onayın tek işlemde verilmesini tasarlarız. Aynı saati iki kişi seçtiğinde ikinci kişiye güncel alternatifler sunarız.',
                'randevu',
            ],
        ];
    }
}
