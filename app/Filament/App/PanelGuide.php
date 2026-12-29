<?php

namespace App\Filament\App;

use App\Support\MoonPikStudio;
use function Filament\Support\original_request;

final class PanelGuide
{
    // Each guide belongs to the screen the manager can already access.
    private const STEPS = [
        'DanceInbox' => ['Talepleri takip etme', 'Talep türüne göre filtreleyin veya isimle arayın.', 'Talebi aç ile iletişim bilgilerini ve mesajı inceleyin.', 'Takip durumunu seçin. Ekibiniz için bir not yazıp kaydedin.'],
        'DanceDemo' => ['Dans okulu demosunu yönetme', 'Ana sayfa, eğitim, galeri veya iletişim bölümünü açın.', 'Her kartta hazır görsel seçebilir ya da kendi fotoğrafınızı yükleyebilirsiniz.', 'Demoyu kaydet düğmesine dokunun. Siteyi gör ile sonucu kontrol edin.'],
        'Dashboard' => ['Panelde yolunuzu bulun', 'İçerik eklemek için sol menüden ilgili bölümü açın. Telefonda sol üstteki menü düğmesine dokunun.', 'Fotoğraflar için Görseller, iletişim bilgileri için Site Ayarları bölümüne gidin.', 'Günlük işlemler için üstteki ev simgesiyle Kolay yönetim ekranına dönebilirsiniz.'],
        'PublicationPlanner' => ['Yayınları önceden planlama', 'Önce ilgili bölümde yazınızı veya projenizi taslak olarak kaydedin.', 'Takvime eklenecek kayıtları seçip yayın sırasına alın.', 'Türkiye saatine göre gün ve saatleri belirleyin. Önizlemeyi kontrol edip onaylayın.'],
        'ServiceAreas' => ['Şehir sayfası hazırlama', 'Bölge ekle ile başlayın. Şehri yazınca sayfa adresi önerilir.', 'Bölgeye özel bir ihtiyaç, çözüm adımları ve sık sorulan bir soru yazın.', 'Tarih vermezseniz kayıt taslak kalır. Yayın için tarih ve saat seçin.'],
        'Home' => ['Ana sayfayı düzenleme', 'Ana Sayfa sekmesinde ilk görünen başlığı ve tanıtım metnini kontrol edin.', 'İstediğiniz bölümleri açın ve sıralayın. Görünmesini istemediklerinizi kapatın.', 'Değişiklikleri kaydedin. Siteyi aç düğmesiyle sonucu kontrol edin.'],
        'MenuResource' => ['Sayfayı menüye ekleme', 'Menüler ekranında Üst menüyü hazırla düğmesine dokunun. İstediğiniz başlıkları işaretleyin.', 'Sayfası da hazırlansın bölümünü seçebilir veya kendi başlığınızı yazabilirsiniz. Sayfa adresi otomatik oluşur.', 'Seçtiklerimi menüde yayınla düğmesine dokunun. Sayfa editörü ile metni değiştirebilirsiniz.'],
        'CustomPageResource' => ['Yeni bir sayfa hazırlama', 'Başlığı ve sayfa metnini yazın. Adres başlıktan oluşur.', 'Taslak için yayın iznini kapatın. Yayınlamak için izni açıp gerekirse tarih seçin.', 'Ziyaretçilerin ulaşması için yayınlanan sayfayı Menüler bölümünden ekleyin.'],
        'ServiceResource' => ['Hizmet ekleme', 'Hizmet adını yazın. Bağlantısı otomatik hazırlanır.', 'Kısa açıklamada sunduğunuz faydayı anlatın. Varsa fotoğraf seçip kadrajı kontrol edin.', 'Küçük sıra numarası önce görünür. Yayın durumunu kontrol edip kaydedin.'],
        'CommentResource' => ['Firma bilgisi ekleme', 'Firmanın adını ve birlikte yaptığınız işi yazın.', 'Varsa logoyu seçin. Yazılar kesilmesin diye görselin tamamı sığdırılır.', 'Kısa bir açıklama yazın. Yayın iznini ve zamanı kontrol edip kaydedin.'],
        'PortfolioResource' => ['Projeyi tanıtma', 'Projeye ad verin ve yaptığınız işi kısa bir özetle anlatın.', 'Bir kapak görseli seçin. Varsa diğer fotoğrafları galeriye ekleyin.', 'Sırayı ve yayın zamanını belirleyin. Taslak için yayın iznini kapatın.'],
        'PostResource' => ['Yazıyı yayınlama veya planlama', 'Başlığı ve yazıyı girin. İsterseniz kapak fotoğrafı seçin.', 'Yayın izni açıkken tarih boşsa yazı hemen görünür. İleri tarih seçerseniz o saatte açılır.', 'Taslak için yayın iznini kapatıp kaydedin. Listede yayın durumunu kontrol edin.'],
        'EventResource' => ['Etkinlik duyurma', 'Etkinlik adını ve varsa buluşma yerini yazın.', 'Başlangıcı seçin. Bitiş zamanını biliyorsanız başlangıçtan sonraki bir saat girin.', 'Açıklamayı ve yayın durumunu kontrol edip kaydedin.'],
        'SliderResource' => ['Vitrinde fotoğraf değiştirme', 'Mevcut vitrini düzenleyin veya yeni vitrin oluşturun.', 'Slayta bir fotoğraf ekleyin. Bir düğme istiyorsanız hem adını hem bağlantısını girin.', 'Slaytların sırasını kontrol edin. Aynı anda yalnızca bir vitrin yayında olabilir.'],
        'GalleryResource' => ['Albüm oluşturma', 'Albüm adını yazın. Fotoğrafların gösterileceği alanları seçin.', 'Fotoğrafları ekleyin ve sürükleyerek sıralayın. Kapak seçmezseniz ilk fotoğraf kullanılır.', 'Yayın durumunu kontrol edip kaydedin. Albümü düzenleyerek kapağı değiştirebilirsiniz.'],
        'ContactResource' => ['Gelen mesajı takip etme', 'Yeni mesajı açınca okundu olarak işaretlenir.', 'Yanıt vermek için ziyaretçinin paylaştığı telefon veya e-posta bilgisini kullanın.', 'Görüşme sonucunu ekip notuna yazıp kaydedin. Bu not ziyaretçiye gönderilmez.'],
        'SupportTicketResource' => ['Destek talebi gönderme', 'Yardım istediğiniz konuyu seçin.', 'İşlemi, karşılaştığınız sorunu ve varsa hata mesajını yazın. Parola paylaşmayın.', 'İsterseniz ekran görüntüsü ekleyin. Gönderdiğiniz talebin yanıtını buradan takip edin.'],
        'MapResource' => ['Konum ekleme', 'Haritanın gösterileceği yeri seçin. Aynı yerde bir harita varsa onu düzenleyebilirsiniz.', 'Şube adını ve açık adresi ilçe ve şehirle birlikte yazın.', 'Kaydettikten sonra sitede işaretlenen konumu kontrol edin.'],
        'SettingResource' => ['Site bilgilerini güncelleme', 'Genel sekmesinde site adı, logo, telefon, e-posta ve adresi kontrol edin.', 'Ana sayfa, arama görünümü ve renkler için ilgili sekmeye geçin.', 'Değişiklikleri kaydedin. Siteyi aç düğmesiyle sonucu kontrol edin.'],
        'UserResource' => ['Site yöneticisi ekleme', 'Siteyi yönetmesine izin verdiğiniz kişinin adını girin.', 'Giriş için kendisine ait bir e-posta adresi ve ayrı bir parola belirleyin.', 'Kaydedince kişi bu siteyi yönetebilir. Kendi hesabınızı paylaşmayın.'],
        'SocialMediaResource' => ['Sosyal hesapları bağlama', 'Kullandığınız hesapların profil bağlantılarını ekleyin. Instagram için kullanıcı adını da yazabilirsiniz.', 'WhatsApp için telefon numaranızı ve isterseniz ilk mesajı yazın.', 'Kaydettikten sonra bağlantıları telefondan açarak doğru hesaba gittiğini kontrol edin.'],
        'EditProfile' => ['Kendi hesabınızı düzenleme', 'Adınızı ve giriş e-postanızı kontrol edin.', 'Parolayı değiştirmek istemiyorsanız yeni parola alanını boş bırakın.', 'İstenirse mevcut parolanızı girip değişiklikleri kaydedin.'],
        'ProductResource' => ['Ürün ekleme', 'Ürüne ad verip kategorisini seçin.', 'Ana görseli yükleyin. Fiyat ve stok bilgilerini kontrol edin.', 'Yayın durumunu seçip kaydedin. Ürünü katalogda kontrol edin.'],
        'CategoryResource' => ['Kategori oluşturma', 'Benzer ürünleri bir araya getiren kısa bir ad yazın.', 'Sayfa adresini kontrol edip kaydedin.', 'Ürünü düzenleyerek yeni kategoriyi seçin.'],
        'AnnouncementResource' => ['Duyuru ekleme', 'Başlığı ve duyuru metnini yazın.', 'Varsa görsel veya bir düğme bağlantısı ekleyin.', 'Gösterim tarihlerini ve durumu kontrol edip kaydedin.'],
        'ModalSettingResource' => ['Açılır pencere hazırlama', 'Kısa bir başlık ve açıklama yazın.', 'Ziyaretçiyi yönlendirecekseniz düğme metni ve bağlantıyı ekleyin.', 'Durumu seçip kaydedin ve sayfayı kontrol edin.'],
    ];

    public static function forPage(array $scopes): ?array
    {
        foreach ($scopes as $scope) {
            $key = class_basename($scope);
            if ($key === 'SettingResource' && original_request()->query('ayar-sekmesi') === 'anasayfa') {
                $key = 'Home';
            }
            if (! isset(self::STEPS[$key])) {
                continue;
            }
            $steps = self::STEPS[$key];
            if ($key === 'CommentResource' && MoonPikStudio::active()) {
                $steps[0] = 'Logo ile proje arasındaki fark';
                $steps[1] = 'Burada firma adı ve logosunu ekleyin. Ayrıntılı bir proje sayfası için Referanslar bölümünü kullanın.';
            }

            if (MoonPikStudio::active()) {
                $steps[3] = match ($key) {
                    'MenuResource' => 'MoonPik ana sayfasında ek başlıkları üst menüde Diğer altında, telefonda açık menüde bulabilirsiniz.',
                    'CommentResource' => 'Yayın izni ve tarihi uygunsa logo Projeler sayfasında görünür.',
                    'EventResource' => 'Yayına açtığınız etkinlik ana sayfada görünür. Bitiş zamanı geçince listeden kalkar.',
                    'SliderResource' => 'Kaydedilen vitrin ana sayfadaki tanıtımın altında görünür. Aynı anda tek vitrin yayınlanır.',
                    'SocialMediaResource' => 'Kaydedince sayfanın altındaki hesaplar güncellenir. Kaldırmak istediğiniz alanı boş bırakın.',
                    default => $steps[3],
                };
            }

            return ['key' => $key, 'title' => array_shift($steps), 'steps' => $steps];
        }

        return null;
    }
}
