# MoonPik sektörel site platformu

Süper Admin, müşteri sitesi açarken sektör, paket ve tasarım dili seçer. Sektör varsayılan iş modüllerini, paket ortak içerik araçlarını belirler. Tasarım dili bağımsız değiştirilebilir. Müşteri kendi alan adındaki `/yonetim` ekranında etkin özellikleri yönetir.

## Uygulama sırası

| Aşama | Teslimat | Kabul ölçütü |
| --- | --- | --- |
| 1 | Sektör kataloğu, paket varsayılanları ve site bazında modül seçimi | Yeni müşteri mevcut kurulum akışından ayrı veritabanıyla açılır. |
| 2 | Stitch düzenine bağlı sektör ekranları | Kullanıcı sektöre göre alanları doldurur. Taslak, planlı ve yayımlanmış kayıtlar ayrılır. Kapatılan modüllerin yönetim ve ziyaretçi bağlantıları erişime kapanır. |
| 3 | Sektöre özgü vitrinin ana sayfası, katalog, filtreler ve detaylar | Her sektör kendi yerleşimiyle açılır. Site adı, renk, logo, kapak ve bağlantılar panelden yönetilir. |
| 4 | Ziyaretçi başvurusu, randevu veya ders kaydı | Talep doğru sitenin paneline düşer. Ekip talebi değerlendirir. Etkinlik ve randevu kapasitesi onay sırasında uygulanır. |
| 5 | Kurulum, izolasyon ve yayın doğrulaması | Her sektör temiz kurulumla açılır. Modül kapatma ve geri açma, veri sızıntısı, taslak ve planlı yayın durumları test edilir. |

## Sektör paketleri

| Sektör | Varsayılan içerik | Ziyaretçi işlemi |
| --- | --- | --- |
| Sağlık ve klinik | Tedaviler, kadro, izinli öncesi–sonrası görselleri ve yorumlar, makaleler, saatler, TR/EN | Randevu talebi, panelde tanımlı WhatsApp numarası |
| İnşaat, mimarlık ve gayrimenkul | Proje durumu ve galerisi, kat planı, PDF broşür, ilan, danışman | Durum, konum, işlem ve fiyat filtreleri, görüşme talebi |
| Üretim, sanayi ve ihracat | Sepetsiz katalog, ürün kodu, özellik tablosu, PDF şartname, sertifika, fuar, TR/EN | Ürün ve adet bazında teklif |
| Profesyonel hizmetler | Uzmanlık, ekip, mevzuat ve makaleler, SSS | Ön görüşme talebi |
| Eğitim, kurs ve kültür-sanat | Program, eğitmen, ders saati, etkinlik, duyuru, albüm | Ön kayıt ve sınıf başvurusu |
| Turizm, konaklama ve yeme-içme | Odalar, turlar, kategorili QR menü, kampanya, galeri, şube haritaları | Giriş ve çıkış tarihli konaklama isteği, tur rezervasyonu talebi |
| Otomotiv, lojistik ve teknik servis | Filo, hizmet bölgeleri, fiyat paketleri, şubeler | Hızlı çağrı ve teklif |
| Sivil toplum, odalar ve yerel kurumlar | Kurul, tüzük, belge, duyuru, ihaleler, etkinlik, üye bilgilendirmesi ve basın | Üyelik ve hizmet başvurusu |

Haber, emlak, dans, güzellik, B2B tedarik ve akademi için önceki sektörel seçimler de kurulum ekranında bulunur.

## İlk kurulum ve bakım

1. **Süper Admin → Siteler → Tema Kataloğu** ekranında Kurumsal Klasik, Editoryal Minimal, Dinamik Modern, Koyu Prestij, Vitrin Katalog ve Uzman Portföy temalarını karşılaştırın. Canlı örneği açın veya **Site kur** ile tema ve sektör seçili olarak kurulum sihirbazına geçin.
2. **Yeni müşteri sitesi** ekranında müşteri kodunu, adı, sektörü, paketi, temayı ve alan adını girin. İsterseniz örnek içerikleri düzenlenebilir taslak olarak alın.
3. Alan adını yayına bağlayın. Sitenin `/yonetim` oturumunda **Ana sayfa** alanından marka bilgilerini ve vitrinde hangi bölümlerin hangi sırada görüneceğini düzenleyin.
4. **Sektör modülleri** menüsünde ilgili kayıtları hazırlayın. Ziyaretçi tarafını **Siteyi aç** bağlantısından kontrol edin.
5. **Müşteri Siteleri → Düzenle → Modül ve fiyat ayarla** ekranında modülü seçin ve etkin durumunu belirleyin. Ek bedeli TL olarak girin. Etkin modüllerin bedelleri site bazında teklif için toplanır. Kapalı modül kayıtları korunur ve yeniden açılınca geri görünür.
6. İngilizce sürüm için **İngilizce site ve çeviriler** modülünde açılış metnini yayımlayın. Her içeriğin İngilizce alanlarını kendi formunda doldurun. Türkçe metin, çevirisi eksik alanlarda kullanılmaya devam eder.

Tema seçimi boş bırakıldığında sektörün varsayılan teması uygulanır. Elle seçilen tema sektör değiştiğinde korunur. **Müşteri Siteleri → Filtreler → Tema** alanı sitede kullanılan tasarıma göre sonuç verir.

Sektör, görünüm ve modül bedelleri mevcut tenant ayarlarında saklanır. İçerikler mevcut `sector_entries`, talepler `sector_requests` tablosunu kullanır. Örnek siteler MoonPik sektör sayfasında gezilebilir. Örnek form ekranları gerçek talep toplamaz.

## Görsel kaynakları

Kapaklar ImageGen ile hazırlandı ve `public/studio/sectors/` içinde WebP olarak saklanıyor. Türkçe sektör siteleri için yatay, markasız fotoğraflar kullanıldı. Konular aydınlık klinik, Ege taş mimarisi, CNC üretim hattı, danışman portresi, dans provası, kıyı oteli, araç filosu ve kurum toplantı salonu.
