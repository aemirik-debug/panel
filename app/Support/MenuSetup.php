<?php

namespace App\Support;

use App\Filament\App\Resources\CustomPages\CustomPageResource;
use App\Filament\App\Resources\Menus\MenuResource;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Derive destinations from this tenant at display and at save time. Never trust posted URLs here. */
final class MenuSetup
{
    public static function canBuild(): bool
    {
        return tenant()->hasModule('pages') && CustomPageResource::canCreate();
    }

    public static function destinations(): array
    {
        $site = tenant();
        $items = [];
        $add = static function (string $key, string $title, string $url, string $menu_type = 'custom_url', ?int $page_id = null) use (&$items, $site) {
            if (! $site->allowsPublicPath($url) || ! SiteTheme::safeLink($url) || in_array($url, array_column($items,'url'), true)) {
                return;
            }
            $items[$key] = compact('title','url','menu_type','page_id');
        };
        $add('home','Ana sayfa','/','home');
        if (MoonPikStudio::active()) {
            $add('about','Hakkımızda','/hakkimizda','about');
            $add('sectors','Sektörler','/sektorler');
        } elseif ($profile = $site->sectorProfile()) {
            $add('profile','Kurumsal','/portal/kurumsal');
            foreach (SectorCatalog::publicModules($site) as $key=>$label) {
                $add('module_'.$key, $label, '/portal/'.SectorCatalog::MODULES[$key]['path']);
            }
            $add('requests',match ($profile) {
                'dans','egitim','akademi'=>'Ön kayıt', 'salon','saglik'=>'Randevu talebi',
                'haber'=>'Haber gönder', 'oda'=>'Başvuru', default=>'Bilgi ve teklif',
            },'/portal/basvuru');
        }
        foreach ([
            'services'=>['services','Hizmetler'], 'portfolios'=>['portfolio','Projeler'],
            'comments'=>['references','Referanslar'], 'posts'=>['blog','Blog'], 'contacts'=>['contact','İletişim'],
        ] as $module=>[$type,$title]) {
            if ($site->hasModule($module)) {
                $add($type,$title,Menu::routeByMenuType($type),$type);
            }
        }
        if ($site->hasModule('products')) {
            $add('products','Ürünler','/urunler');
        }
        if ($site->hasModule('galleries')) {
            $add('gallery','Fotoğraf galerisi','/foto-galeri');
        }
        if ($site->hasModule('pages')) {
            foreach (Page::query()->due()->where('is_active',true)->orderBy('title')->get(['id','slug','title']) as $page) {
                if (! preg_match('~^(?:admin|panel|storage|projeler|referanslar|hizmetler|servis|blog|iletisim|urunler|foto-galeri|yonetim|portal|robots\.txt|sitemap\.xml)|[/#?]~i',$page->slug)) {
                    $add('page_'.$page->id,$page->title,'/'.$page->slug,'custom_page',$page->id);
                }
            }
        }

        return $items;
    }

    public static function options(bool $availableOnly = false): array
    {
        $items = self::destinations();
        if (! $availableOnly) {
            return array_map(fn ($row) => $row['title'], $items);
        }
        $labels = [];
        $used = Menu::whereNull('parent_id')->with('page')->get()->map(fn ($menu) => SiteTheme::menuLink($menu) ?: $menu->url)->all();
        foreach ($items as $key=>$row) {
            if (! in_array($row['url'],$used,true)) {
                $labels[$key] = $row['title'];
            }
        }
        if (self::canBuild()) {
            $templates = [
                'about'=>'Hakkımızda', 'faq'=>'Sık sorulan sorular', 'planning'=>'Nasıl ilerliyoruz?',
                'visit'=>'Ziyaret ve ulaşım',
            ];
            if (isset($items['requests']) || isset($items['contact'])) {
                $templates['ask'] = 'Nasıl bilgi alabilirim?';
            }
            $names = array_map(fn ($row) => Str::slug($row['title']), $items);
            foreach ($templates as $id=>$title) {
                if (($id === 'about' && isset($items['profile'])) || in_array(Str::slug($title),$names,true)
                    || Page::where('slug', self::slug($title))->orWhere('title',$title)->exists()) {
                    continue;
                }
                $labels['new_'.$id] = $title;
            }
        }

        return $labels;
    }

    private static function slug(string $name): string
    {
        return $name === 'Hakkımızda' ? 'hakkimizda' : 'bilgi-'.Str::slug($name);
    }

    private static function build(string $title, string $kind, array $items, string $note): array
    {
        abort_unless(self::canBuild(), 403);
        $settings = Setting::first();
        $brand = $settings?->site_name ?: request()->getHost();
        $profile = tenant()->sectorProfile();
        $subject = match ($profile) {
            'egitim','akademi','dans'=>'ilgilendiğiniz programı, seviyenizi ve size uygun ders günlerini',
            'emlak','yapi'=>'ilgilendiğiniz bölgeyi ve aradığınız projenin özelliklerini',
            'salon','turizm'=>'ilgilendiğiniz hizmeti ve size uygun günleri',
            'haber'=>'konuyu, olayın yerini ve tarihini',
            'sanayi','tedarik'=>'ürün adını, miktarı ve teslimat bölgesini',
            'otomotiv'=>'araç modelini ve ihtiyaç duyduğunuz hizmeti',
            default=>'hangi konuda bilgi almak istediğinizi ve size uygun zamanı',
        };
        $help = 'Bize ulaşırken '.$subject.' belirtmeniz yeterli.';
        $contact = $items['requests'] ?? $items['contact'] ?? null;
        $actual = collect($items)->reject(fn ($row,$key) => in_array($key,['home','contact','requests','profile','about']) || str_starts_with($key,'page_'))->take(5);
        $titleSafe = e($title);
        $brandSafe = e($brand);
        $start = match ($kind) {
            'about'=> filled($settings?->hero_subtitle) ? strip_tags($settings->hero_subtitle) : $brand.' ile ilgili bilgi ve iletişim kanallarını bu sayfada bulabilirsiniz.',
            'faq'=>'İlk görüşme öncesinde merak edilenleri bir araya getirdik.',
            'planning'=>'İhtiyacınızı netleştirmek için önce ilgilendiğiniz bölümü seçin.',
            'visit'=>'Yola çıkmadan önce adres ve uygun saatleri teyit edebilirsiniz.',
            'ask'=>'Sorunuza daha hızlı yanıt alabilmek için görüşme öncesinde şu bilgileri hazırlayabilirsiniz.',
            default=> $note ?: $title.' hakkında bilgi almak için '.$brand.' ile iletişime geçebilirsiniz.',
        };
        $html = '<p>'.nl2br(e($start)).'</p>';
        if ($kind === 'faq') {
            $html .= '<h2>İlk görüşmede hangi bilgiler gerekli?</h2><p>'.e($help).'</p>'
                .'<h2>Bir talep gönderdiğimde işlem kesinleşir mi?</h2><p>Gönderimin ardından ayrıntıları ve uygunluğu ekibimizle teyit edin.</p>';
        } elseif ($kind === 'planning') {
            $html .= '<ol><li>İlgilendiğiniz seçenekleri inceleyin.</li><li>'.e($help).'</li><li>Görüşmede kapsamı, takvimi ve koşulları netleştirin.</li></ol>';
        } elseif ($kind === 'ask' || ($kind === 'custom' && blank($note))) {
            $html .= '<p>'.e($help).'</p>';
        }
        if ($actual->isNotEmpty()) {
            $html .= '<h2>İlgili bölümler</h2><ul>';
            foreach ($actual as $row) {
                $html .= '<li><a href="'.e($row['url']).'">'.e($row['title']).'</a></li>';
            }
            $html .= '</ul>';
        }
        $html .= '<h2>'.$brandSafe.'</h2>';
        foreach ([$settings?->address, $settings?->phone, $settings?->email] as $line) {
            if (filled($line)) {
                $html .= '<p>'.e($line).'</p>';
            }
        }
        $html .= $contact ? '<p><a href="'.e($contact['url']).'">'.$titleSafe.' hakkında bize ulaşın</a></p>' : '<p><a href="/">Ana sayfaya dön</a></p>';
        $slug = self::slug($title);
        if (Page::where('slug',$slug)->orWhere('title',$title)->exists()) {
            throw ValidationException::withMessages(['custom'=>'Bu başlıkta bir sayfa var. Mevcut sayfayı seçin veya farklı bir ad girin.']);
        }
        $page = Page::create(['title'=>$title,'slug'=>$slug,'content'=>$html,'is_active'=>true,
            'meta_description'=>Str::limit($start,150)]);

        return ['title'=>$title,'url'=>'/'.$slug,'page_id'=>$page->id,'menu_type'=>'custom_page'];
    }

    public static function apply(array $keys, ?string $custom = null, ?string $note = null): int
    {
        abort_unless(MenuResource::canCreate(),403);
        return DB::connection('tenant')->transaction(function () use ($keys,$custom,$note) {
            $items = self::destinations();
            $available = self::options(true);
            $queue = array_intersect_key($available,array_flip(array_filter($keys,'is_string')));
            if (filled($custom) && self::canBuild()) {
                $queue['custom'] = trim($custom);
            }
            $order = (int) Menu::max('order');
            $saved = 0;
            foreach ($queue as $key=>$title) {
                if (! isset($items[$key]) && (Menu::whereNull('parent_id')->where('title',$title)->exists() ||
                    in_array(Str::slug($title), array_map(fn ($row) => Str::slug($row['title']), $items),true))) {
                    continue;
                }
                $row = $items[$key] ?? self::build($title,Str::after($key,'new_'),$items,trim((string) $note));
                if (! Menu::whereNull('parent_id')->where('url',$row['url'])->exists()) {
                    $record = Menu::create($row + ['order'=>++$order,'is_active'=>true]);
                    StudioPublications::saved($record);
                    $saved++;
                }
            }

            return $saved;
        });
    }
}
