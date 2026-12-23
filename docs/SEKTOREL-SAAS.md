# MoonPik sektörel site platformu

Süper Admin, müşteri sitesi açarken sektör ve paket seçer. Sektör, site vitrini ile varsayılan iş modüllerini belirler. Paket, mevcut kurumsal modüllerin başlangıç kümesini belirler. Müşteri kendi alan adındaki `/yonetim` ekranında yalnız etkin özellikleri yönetir.

## Uygulama sırası

| Aşama | Teslimat | Kabul ölçütü |
| --- | --- | --- |
| 1 | Sektör kataloğu, paket varsayılanları ve site bazında modül seçimi | Yeni müşteri aynı kurulum akışından ayrı veritabanıyla açılır. Mevcut sitelerin görünümü korunur. |
| 2 | Stitch düzenine bağlı sektör ekranları | Kullanıcı sektöre göre alanları doldurur. Taslak, planlı ve yayımlanmış kayıtlar ayrılır. Kapatılan modüllerin yönetim ve ziyaretçi bağlantıları erişime kapanır. |
| 3 | Sektöre özgü vitrinin ana sayfası, katalog, filtreler ve detaylar | Her sektör kendi yerleşimiyle açılır. Site adı, renk, logo, kapak ve bağlantılar panelden yönetilir. |
| 4 | Ziyaretçi başvurusu, randevu veya ders kaydı | Talep doğru sitenin paneline düşer. Ekip talebi değerlendirir. Etkinlik ve randevu kapasitesi onay sırasında uygulanır. |
| 5 | Kurulum, izolasyon ve yayın doğrulaması | Her sektör temiz kurulumla açılır. Modül kapatma ve geri açma, veri sızıntısı, taslak ve planlı yayın durumları test edilir. |

## Sektör paketleri

| Sektör | Varsayılan içerik | Ziyaretçi işlemi |
| --- | --- | --- |
| Haber ve yayın | Haberler, yayın takvimi, kategoriler, yazarlar | Konuya ve yazara göre okuma |
| Emlak | Satılık ve kiralık ilanlar, danışmanlar | Konum, işlem ve fiyat filtresi, görüşme talebi |
| Dans ve spor stüdyosu | Ders programı, eğitmenler, ders paketleri | Sınıf ve deneme dersi başvurusu |
| Oda ve dernek | Resmî duyurular, etkinlikler, belge arşivi, kurul | Üyelik ve hizmet başvurusu |
| Güzellik ve bakım | Hizmetler, uzmanlar, randevu saatleri, paketler | Hizmet veya saat seçerek randevu talebi |
| B2B tedarik | Ürünler, stok, fiyat, tedarik grupları | Ürün bazında teklif talebi |
| Akademi ve kurs | Eğitimler, başlangıç tarihleri, eğitmenler | Eğitim kaydı |
| Kurumsal | Mevcut modern veya klasik tema | Genel iletişim |

## İlk kurulum ve bakım

1. **Süper Admin → Yeni müşteri sitesi** ekranında müşteri kodunu, adı, sektörü, paketi ve alan adını girin. Son adımdan önce modül kutularını gözden geçirin.
2. Alan adını yayına bağlayın. Sitenin `/yonetim` oturumunda **Ana sayfa** alanından marka bilgilerini ve vitrinde hangi bölümlerin hangi sırada görüneceğini düzenleyin.
3. **Sektör modülleri** menüsünde ilgili kayıtları hazırlayın. Ziyaretçi tarafını **Siteyi aç** bağlantısından kontrol edin.
4. Modülleri daha sonra Süper Admin'de site detayından değiştirin. Kapalı modül kayıtları korunur ve yeniden açılınca geri görünür.

Sektör kodu mevcut tenant ayarlarında saklanır. Sektör kayıtlarına ve başvurulara iki yeni tablo eklenir. Mevcut tabloların yapısı ve aynı veritabanı oluşturma zinciri korunur. Başlangıç sitelerinde uydurma danışman, ilan, fiyat ya da haber yayımlanmaz. İnternetten ödeme, SMS ve mobil bildirim entegrasyonu ilgili projede ayrıca bağlanır.
