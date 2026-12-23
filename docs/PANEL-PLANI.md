# MoonPik yönetim paneli

## Amaç ve sınır

Site yöneticisi ilk girişte kendi alan adını görür. Bir sayfa hazırlayabilir, menüye bağlayabilir, ana sayfayı düzenleyebilir ve mesajları okuyabilir. MoonPik ekibi ayrı bir ekrandan tüm müşteri sitelerini, alan adlarını ve destek taleplerini izler. Menü ve kısayollar mevcut paket ve erişim kurallarını izler.

Bu çalışma veri tabanı şemasını, site oluşturmayı, paket haklarını, alan adı yönlendirmesini ve müşterilerin kayıtlı temalarını korur. Kayıtlı alan adı, sitenin o anda çevrimiçi olduğunu kanıtlamaz.

## İnceleme ve uygulama sırası

| Öncelik | Bulgu | Düzenleme | Kabul ölçütü |
| --- | --- | --- | --- |
| 1 | İki başlangıç ekranı da yalnızca oturum kartı içeriyor. | Süper Admin için müşteri ve destek özeti, site yöneticisi için kurulum adımları, kısayollar ve son düzenlenen içerikler. | Boş site de yön gösterir. Sayılar gerçek kayıtlardan gelir. Başka sitenin içeriği görünmez. |
| 2 | Listelerde aynı açıklama, teknik terimler ve İngilizce kayıt adları var. | İçerik, görseller, ürünler, iletişim ve ayarları işlere göre ayır. Her listede sonraki adımı belirt. | Kullanıcı menüden doğru işe gider. Pakete kapalı modül için bağlantı çıkmaz. |
| 3 | Site ayarlarında bölüm sırası metin yığını biçiminde. Uzun formlarda görsel, metin ve teknik ayarlar karışıyor. | Ana sayfa düzenini canlı sıralama özetiyle göster. Formları sekmelere ve açılır bölümlere ayır. Kaydetmeden çıkarken uyar. | Küçük ekranda da sıralama, görünürlük ve kayıt çalışır. |
| 4 | Blog formu yeni site şemasında bulunmayan alanlara yazıyor. Bazı eski ve yeni sitelerde duyuru tablosu yok. | Mevcut yayın ve görsel alanlarını kullan. Kullanılamayan modül için yanlış bağlantı verme. | Taslak yazı sitede görünmez. Yayına alınan yazı görünür. Yeni tablo oluşturulmaz. |
| 5 | Destek yazışmaları, tema tarafından yüklenmeyen Bootstrap sınıflarına bağlı. | Gönderen, tarih ve yanıtları iki ayrı görünümde düzenle. Okunmamış mesajlara erişimi kolaylaştır. | Müşteri sadece kendi konuşmalarını, merkez tüm talepleri görür. |
| 6 | Genel testler paneldeki düzenleme adımlarını kapsamıyor. | İzole örneklerle iki oturum türünü, liste ve formları, yayınlamayı ve telefon görünümünü kontrol et. | Eski ve yeni site davranışları korunur. Yayın öncesinde korunan dosyaların farkı boştur. |

## Kısa kullanım rehberi

- **Site yönetimi** — Kendi alan adınızda `/yonetim` yolunu açın. Site ayarlarında adınızı, logonuzu ve iletişim bilgilerinizi kaydedin. Ana Sayfa sekmesinde tanıtımı ve bölüm sırasını düzenleyin. Bölümün görünmesi için içeriğinin de yayında olması gerekir.
- **Sayfalar ve menüler** — Önce sayfayı oluşturun. Menülerde sayfayı seçin. Üst menü seçerseniz yeni bağlantı onun altında yer alır. Yayındaki siteyi ayrı sekmede kontrol edin.
- **Mesajlar ve destek** — Ziyaretçi mesajları iletişim formundan gelir. Teknik konularda destek talebi açın, etkilenen sayfanın adresini ve sorunu yazın. Parola eklemeyin.
- **Süper Admin** — `kurumsal.moonpik.com/admin` adresinde müşteri kodunu ya da alan adını arayın. Paket ve temayı burada yönetin. Bir sitenin yönetim bağlantısı o sitenin ayrı oturum açma ekranına gider.
- **Yeni site** — Müşteri kodu, paket, tema ve alan adını girin. Alan adı tanımı sonrasında DNS ve HTTPS erişimini ayrıca kontrol edin. Alan adı tek başına sitenin erişilebilir olduğunu göstermez.

## MoonPik için yayın ve içerik rehberi

İlk hedef, ziyaretçinin işine uygun çözümü bulup teklife geçmesi. Önce hizmetin gerçek kullanımını, ardından referansları ve çalışma biçimini gösteriyoruz. Firma için özel görünüm yalnızca moonpik.com alan adına sahip siteye uygulanır. Diğer siteler kendi tema ve paketleriyle devam eder.

### İncelenen örnekler ve tasarım kararları

| İnceleme | Sitedeki yaklaşım | MoonPik kararı |
|---|---|---|
| [Work & Co](https://www.work.co/) | Ürün örneklerine ve çalışma yöntemine doğrudan geçiş sunuyor. | Açılışta hizmetlere ve teklif formuna iki kısa yol var. |
| [Netguru](https://www.netguru.com/clients) | Örnek çalışmalarını kısa görev ve sonuç açıklamalarıyla sunuyor. | Hizmetleri iş ihtiyacına göre filtreliyoruz. Ziyaretçi ayrıntıya girmeden ne geliştirdiğimizi görebiliyor. |
| [EPAM](https://www.epam.com/services/client-work/enterprise-genai-upskilling-for-digital-experts) | Proje özetinde sektör ve hizmetleri birlikte gösteriyor. | Referans sayfasında sektör, platform ve varsa geliştirme aşaması ilk ekranda. |
| [Thoughtworks](https://www.thoughtworks.com/clients/transforming-unstructured-operational-knowledge-into-ai-driven-e) | Sorunu ve geliştirilen çözümü ayrı bölümlerde anlatıyor. | Panelde proje hikâyesi sıralanabilir bölümlerden oluşuyor. Ölçülmemiş başarı oranı veya sayısal iddia eklenmiyor. |
| [Globant](https://www.globant.com/) | Sektör deneyimi ile yapay zekâ kullanımını birlikte anlatıyor. | Destek, satış ve belge araması üzerinden örnekler veriliyor. Bunlar kullanım senaryoları, sitede çalışan bir yapay zekâ servisi yok. |

### Siteyi ilk kez düzenleme

1. **Site ayarları → Ana Sayfa** altında açılış metnini, çağrı düğmesini ve bölüm sırasını belirleyin. Genel sekmesinde iletişim bilgilerini tanımlayın. Yeni tekliflerin yönetim paneline düşmesi için posta sunucusu gerekmez. E-posta bildirimi için geçerli alıcı ve teslimat ayarlarını ayrıca doğrulayın.
2. **Hizmetler → Hizmetleri panele aktar** ile sitedeki başlangıç metinlerini bir kez kaydedin. Katalogda başlık, özet, görsel, filtre grubu, sıra, detay ve arama bilgilerini düzenleyin. Kartlar ve hizmet sayfaları aynı kaydı kullanır.
3. **Referanslar → Referansları panele aktar** ile hazır dört projeyi düzenlemeye açın. Yeni kayıt oluştururken başlık, kalıcı adres, özet ve görselleri belirleyin. Hikâye bölümlerini ekleyin ve sıralayın. Yayın anahtarı kapalı kayıtlar siteden ve doğrudan bağlantıdan gizlenir. Yakında çıkacak projelerde aşama etiketini seçin. Gerçek yayından sonra etiketi kaldırıp HTTPS bağlantısı girin.
4. **Firma logoları** altında izniniz olan firma görseli ve kısa iş açıklamasını girin. Kapsamlı çalışmalar için Referanslar bölümünü kullanın.
5. **Teklifler** iletişim formu kayıtlarına gelir. CRM, mobil oyun, pazaryeri ve yapay zekâ hizmetlerinde kısa sorular değişir. Gönderilen konu ziyaretçinin seçimini yansıtır.

Liste tamamen boşken hazır hizmetler ve referanslar veritabanına yazılmadan gösterilir. Kaydettiğiniz içerik bu başlangıç listesinin yerini alır. Hazır içeriklerin kaybolmaması için yeni kayıt oluşturmadan önce aktarma düğmesini kullanın. Tüm kayıtları silmek yerine gizlemek istediklerinizi yayından kaldırın. Bir ana sayfa bölümünü gizlemek, o bölümdeki tekil sayfaları erişime kapatmaz.

### Teknik sınırlar

Veritabanı şeması, yeni müşteri sitesi oluşturma işlemi ve müşteri veritabanı ayrımı korunur. Ayrıntılı proje alanları sürümlü bir belge olarak mevcut açıklama alanında saklanır. Düz metin kayıtlar okunmaya devam eder. Eski koda geri dönerken yeni formatta kaydedilen açıklamaların metin olarak açılması gerekebilir. Önce yedek alın ve yeni biçimi okuyabilen bir sürüme dönün.

Kapak fotoğrafı, hizmet illüstrasyonları ve örnek ekranlar temsili çalışmalardır. Müşteri veya kullanıcı verisi içermez. Sonraki aşamada doğrulanmış ekran görüntüleri panelden yüklenebilir. Sektör sayfaları hizmet tanıtımıdır. Ayrı ayrı kurulacak haber, emlak ve okul şablonları bu sürümde devreye alınmaz.

## Sonraki aşama

Emlak ilanı, dans dersi takvimi ve haber masası gibi özel modüller ayrı iş akışları gerektirir. Her biri için kullanıcı görevleri ve yetkiler belirlendikten sonra yalnız ilgili sitelere açılmalı. Canlı erişim takibi için alan adı, TLS ve HTTP ölçümleri ayrıca tasarlanmalı. Bu işlerin hiçbiri panel düzenlemesinin parçası olarak etkinleştirilmez.
