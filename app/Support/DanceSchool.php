<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

final class DanceSchool
{
    public const SECTIONS = [
        'baslangic'=>'Ana Sayfa', 'okulumuz'=>'Okulumuz', 'egitimler'=>'Eğitimler', 'galeri'=>'Galeri',
        'haberler'=>'Haberler', 'iletisim'=>'İletişim', 'atolyeler'=>'Dans ve pilates', 'sorular'=>'Sık sorulanlar',
        'talepler'=>'Ön kayıt ve ücret',
    ];

    public static function navigation(array $school): array
    {
        $hidden = [
            'haberler'=>empty($school['notices']), 'galeri'=>empty($school['gallery']),
            'sorular'=>empty($school['faq']), 'atolyeler'=>! self::activities($school),
        ];
        $links = [];
        foreach ($school['navigation'] ?? [] as $item) {
            $key = $item['target'];
            if (isset(self::SECTIONS[$key]) && empty($hidden[$key])) {
                $links[$key] = trim($item['label'] ?? '') ?: self::SECTIONS[$key];
            }
        }

        return $links ?: ['egitimler'=>'Eğitimler', 'iletisim'=>'İletişim'];
    }

    public const PATH = '/demo/gulum-pekcan';
    public const REQUESTS = [
        'info'=>'Bilgi talebi', 'call'=>'Geri arama', 'quote'=>'Ücret teklifi', 'visit'=>'Ön kayıt', 'message'=>'İletişim',
    ];

    public const GROUPS = ['mini'=>'Okul öncesi', 'school'=>'Okul çağı', 'adult'=>'Yetişkin', 'advanced'=>'İleri seviye'];
    public const PHOTOS = ['mini'=>'Mini bale provası', 'barre'=>'Barda çalışma', 'adult'=>'Yetişkin bale', 'shoes'=>'Bale pabuçları', 'stage'=>'Sahne ışıkları'];

    private static function path(): string
    {
        abort_unless(MoonPikStudio::active(), 404);

        return Storage::disk('local')->path('showcases/gulum-pekcan.json');
    }

    public static function read(): array
    {
        $path = self::path();

        return is_file($path) ? json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR)
            : ['revision' => 0, 'content' => self::initial()];
    }

    public static function save(array $content, int $revision): int
    {
        $path = self::path();
        File::ensureDirectoryExists(dirname($path));
        $lock = fopen($path.'.lock', 'c');
        if (! $lock || ! flock($lock, LOCK_EX)) {
            throw ValidationException::withMessages(['data.name'=>'Kayıt şu an meşgul. Biraz sonra tekrar deneyin.']);
        }
        try {
            if (self::read()['revision'] !== $revision) {
                throw ValidationException::withMessages(['data.name'=>'Başka bir yönetici demoyu değiştirdi. Yazdıklarınızı kopyalayıp sayfayı yenileyin.']);
            }
            foreach (['programs', 'gallery', 'faq', 'notices', 'navigation'] as $list) {
                $content[$list] = array_values($content[$list] ?? []);
            }
            File::replace($path, json_encode(['revision'=>$revision+1, 'content'=>$content], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
            return $revision + 1;
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    public static function ownsImage(string $file): bool
    {
        if (! self::image($file)) {
            return false;
        }
        $data = self::read()['content'];

        return in_array($file, [
            $data['hero'] ?? null, $data['aboutImage'] ?? null,
            ...array_column($data['programs'], 'image'), ...array_column($data['gallery'], 'image'),
        ], true);
    }

    public static function image(?string $path): ?string
    {
        return $path && preg_match('~^pekcan/[a-zA-Z0-9_-]+\.(?:png|webp|jpg|jpeg)$~iD', $path)
            ? self::PATH.'/gorsel/'.basename($path) : null;
    }

    public static function activities(array $school): array
    {
        return array_values(array_filter(array_map('trim', explode("\n", (string) ($school['activities'] ?? '')))));
    }

    private static function initial(): array
    {
        return [
            'enabled'=>true, 'name'=>'Gülüm Pekcan', 'school'=>'Bale ve Dans Okulu',
            'navigation'=>array_map(fn ($target) => ['target'=>$target,'label'=>null], array_slice(array_keys(self::SECTIONS),0,6)),
            'season'=>'2026 – 2027', 'place'=>'Çankaya, Ankara',
            'heading'=>'Sahneye', 'emphasis'=>'ilk adım.',
            'intro'=>'Çankaya’da çocuklar ve yetişkinler için mini baleden sahne çalışmalarına uzanan bir eğitim.',
            'hero'=>null, 'aboutImage'=>null,
            'historyTitle'=>'Ankara’da bir dans hikâyesi',
            'history'=>'Gülüm Pekcan, 1991’de kurduğu dans tiyatrosunda bale ile tiyatroyu aynı sahnede buluşturdu. 2002’de Ankara’da açılan Okyanus ve Gülüm Pekcan Bale ve Dans Kursu, bu deneyimi çocuklara ve yetişkinlere taşıdı. Millî Eğitim Bakanlığına bağlı okul, Royal Academy of Dance üyesi.',
            'approach'=>'Küçükler müziği oyunla keşfediyor. İlerleyen sınıflarda öğrenciler önce barda, ardından stüdyonun ortasında çalışıyor. Yıl sonu gösterilerinde her sınıf kendi çalışmasını seyirciyle paylaşıyor.',
            'bioTitle'=>'Gülüm Pekcan Şimşir',
            'bio'=>"Bale eğitimini 1988’de Özel Ulusoy Bale Okulu’nda tamamladı. 1991’de Ankara Üniversitesi Dil ve Tarih-Coğrafya Fakültesi’nde tiyatro eğitiminin ardından kendi dans tiyatrosunu kurdu. Polonya’daki Grotowski çalışmalarına 1995’te katıldı. 1998’de Royal Academy of Dance öğretmenlik diplomasını aldı.\n\nTiyatro yapımları için koreografiler hazırladı, üniversitelerde ders verdi ve 1999’da ilk dans kısa filmini çekti. 2002’de Didem Dinçer ile birlikte Okyanus ve Gülüm Pekcan Bale ve Dans Stüdyosu’nu açtı.\n\n2004’te kurduğu Devinimler Yaşama Sevinci Dans Grubu, engelli ve engelsiz dansçıları aynı sahnede buluşturdu. Yurt içi ve yurt dışındaki festivallerde sahne alan sanatçı, 2005’te Uluslararası Dans Konseyi’ne (CID) katıldı.",
            'awards'=>"2011 · Bilkent Rotary Kulübü meslek ödülü\n2007 · İ.M.E.D. tarafından sanata saygı ödülü\n2005 · Gazete Ankara tarafından yılın sanatçısı seçimi\n1998 · Akdeniz ülkeleri turistik film festivalinde kültür ve birincilik ödülleri\n1997 · Boğaziçi Mezunlar Derneği ve NTV’den genç girişimci ödülü\n1997 · Hürriyet ve Junior Chamber Türkiye’den kültür alanında başarı ödülü",
            'training'=>"Okul öncesinde hareket, müzik ve oyun bir arada. 3,5 yaşından ilkokula kadar süren bu dönemde çocuklar haftada bir saat ritim ve temel bale çalışmaları yapıyor.\n\nMEB müfredatını izleyen temel eğitim, birinci sınıftan sekizinci sınıfa kadar seviyelere ayrılıyor. Çalışmalar seviyeye göre haftada bir gün iki saatten, iki güne yayılan üç veya dört saate kadar uzanıyor. Temel programın ardından ileri seviye dört yıl sürüyor. Programı tamamlayan öğrenciler MEB bale diploması alabiliyor.\n\nRoyal Academy of Dance (RAD) sınavları, uluslararası değerlendirmeye hazırlanmak isteyen öğrenciler için ayrı bir yol sunuyor. Okulun RAD eğitmeni Gülüm Pekcan Şimşir. Öğrenciler yıl sonu gösterilerinde çalışmalarını sahnede paylaşıyor.",
            'notices'=>[
                ['title'=>'2026–2027 sezonu', 'text'=>'Eylül ayında başlayan sezonda çocuklar ve yetişkinler için altı eğitim seçeneği var. Mini mini bale, mini bale, klasik bale, yetişkin bale, ileri seviye ve RAD sınav hazırlığı grupları için kayıt bilgisi alabilirsiniz. Haftalık ders saatleri ve kontenjanlar gruba göre değişir.'],
                ['title'=>'Çocuğunuz için ilk bale dersi', 'text'=>'Mini mini bale okul öncesi dönemde başlıyor. Mini bale ise ilkokula geçişi destekliyor. İlk görüşmede öğrencinin yaş grubu ve varsa önceki dans deneyimi üzerinden uygun sınıf belirleniyor.'],
                ['title'=>'Dans ve pilates atölyeleri', 'text'=>'Geçmiş dönemlerde modern dans, jazz dans, çocuklarla dans, pilates ve reformer pilates de okulun programında yer aldı. Bu atölyelerin yeni dönem açılışları için bilgi talebi bırakabilirsiniz.'],
                ['title'=>'Kayıt ve bilgilendirme', 'text'=>'Ders seçimi için sınıf rehberini kullanabilir, eğitim ücretleri ve uygun saatler için talep oluşturabilirsiniz. Ön kayıt, kesin kayıt veya kontenjan garantisi vermez.'],
            ],
            'activities'=>"Modern dans\nJazz dans\nÇocuklarla dans\nPilates\nReformer pilates",
            'programs'=>[
                ['title'=>'Mini Mini Bale', 'group'=>'mini', 'badge'=>'3,5 yaşından itibaren', 'photo'=>'mini',
                    'summary'=>'Okul öncesinde ritim ve hareket oyunları.', 'active'=>true,
                    'details'=>'Minik öğrenciler müziği dinleyip hareketlerle karşılık veriyor, bir arkadaşının hareketini izleyip kendi adımlarını deniyor. Okul öncesi çalışma haftada bir gün bir saat sürüyor.'],
                ['title'=>'Klasik Bale', 'group'=>'school', 'badge'=>'1–8. sınıflar', 'photo'=>'barre',
                    'summary'=>'Temel pozisyonlardan sahne çalışmalarına.', 'active'=>true,
                    'details'=>'MEB programında dersler ilkokul birinci sınıftan başlayarak sekiz seviyede ilerliyor. İlk yıllarda temel duruşlara ve koordinasyona odaklanılıyor. Öğrenci ilerledikçe haftalık çalışma süresi artıyor.'],
                ['title'=>'Yetişkin Bale', 'group'=>'adult', 'badge'=>'Yetişkinler', 'photo'=>'adult',
                    'summary'=>'Kendi ritminizde teknik ve müzikalite.', 'active'=>true,
                    'details'=>'Baleye ilk kez başlıyorsanız ya da ara verdikten sonra dönüyorsanız deneyiminizi okul ile paylaşın. Size uygun grubun seviyesini, ders günlerini ve ilk derste neler getireceğinizi birlikte netleştirebilirsiniz.'],
                ['title'=>'Mini Bale', 'group'=>'mini', 'badge'=>'İlkokula hazırlık', 'photo'=>'shoes',
                    'summary'=>'Oyunlar, müzik ve ilk bale adımları.', 'active'=>true,
                    'details'=>'Haftada bir gün, bir saat süren derste çocuklar ritmi dinliyor, müzikle yön değiştiriyor ve birlikte hareket etmeyi öğreniyor. Mini mini bale ve mini bale grupları ilkokula kadar devam ediyor.'],
                ['title'=>'İleri Seviye Bale', 'group'=>'advanced', 'badge'=>'Temel eğitim sonrası', 'photo'=>'stage',
                    'summary'=>'Profesyonel sahneye hazırlık.', 'active'=>true,
                    'details'=>'Sekiz yıllık temel eğitimin ardından gelen dört yıllık programda teknik çalışmalar yoğunlaşıyor. Öğrenciler sahne deneyimi kazanırken profesyonel eğitim ve kariyer seçeneklerini de değerlendiriyor.'],
                ['title'=>'RAD Sınavları', 'group'=>'school', 'badge'=>'Sınav hazırlığı', 'photo'=>'shoes',
                    'summary'=>'Uluslararası bale sınavlarına hazırlık.', 'active'=>true,
                    'details'=>'Royal Academy of Dance sınavlarına hazırlık sürecinde öğrenci, seviyesine uygun çalışmaları eğitmeniyle planlıyor. Sınav seviyesi ve takvimi için önce okul ile görüşün.'],
            ],
            'gallery'=>[
                ['photo'=>'shoes','caption'=>'Prova öncesi'], ['photo'=>'barre','caption'=>'Birlikte çalışma'],
                ['photo'=>'adult','caption'=>'Yetişkin bale'], ['photo'=>'mini','caption'=>'İlk adımlar'],
                ['photo'=>'stage','caption'=>'Sahne ışıkları'],
            ],
            'faq'=>[
                ['question'=>'Çocuğum baleye kaç yaşında başlayabilir?', 'answer'=>'Mini bale grupları 3,5 yaşından itibaren öğrenci kabul ediyor. Çocuğunuzun yaşına ve okul durumuna uygun grubu öğrenmek için okula danışabilirsiniz.'],
                ['question'=>'Dersler haftada kaç gün sürüyor?', 'answer'=>'Okul öncesi mini bale haftada bir gün, bir saat sürüyor. Klasik bale derslerinin sayısı ve süresi seviyeye göre değişiyor. Güncel saatler için okuldan bilgi alabilirsiniz.'],
                ['question'=>'Yetişkinler için de sınıf var mı?', 'answer'=>'Evet. Yetişkin bale sınıfları var. Daha önceki dans deneyiminizi belirterek uygun grup hakkında bilgi alabilirsiniz.'],
                ['question'=>'MEB programı ile RAD sınavları arasındaki fark nedir?', 'answer'=>'MEB programı okul çağından itibaren seviyeli bale eğitimi sunuyor. RAD hazırlığı ise Royal Academy of Dance sınavlarına yönelik bir çalışma. Öğrenci için hangisinin uygun olduğunu eğitmeniyle görüşebilirsiniz.'],
            ],
            'phone'=>'0312 466 60 30', 'secondPhone'=>'0312 466 60 31', 'mobile'=>'0532 426 23 89', 'email'=>'gulumpekcan@yahoo.com',
            'address'=>'Yıldızevler Mahallesi, Simon Bolivar Caddesi No. 34/B, 06550 Çankaya, Ankara',
            'instagram'=>'gulumpekcanbaledans', 'facebook'=>'gulumpekcanbalevedansokulu',
        ];
    }
}
