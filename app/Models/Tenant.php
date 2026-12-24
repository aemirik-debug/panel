<?php

namespace App\Models;

use App\Support\SectorCatalog;
use App\Support\SectorThemeCatalog;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;

class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase, HasDomains;

    protected $casts = [
        'modules' => 'array',
    ];

    public static function getCustomColumns(): array
    {
        return [
            'id',
            'package',
            'theme',
            'footer_credit_text',
            'modules',
        ];
    }

    /**
     * Paket tanımları ve her pakette aktif olacak modüller
     */
    public static function getPackageModules(string $package): array
    {
        return match($package) {
            'baslangic' => [
                'menus',         // Menu Ayarlari
                'pages',         // Sayfalar
                'services',      // Hizmetler
                'sliders',       // Slider
                'galleries',     // Fotograf Galerisi
                'contacts',      // Form Kayitlari
                'maps',          // Harita
                'social_media',  // Sosyal Medya
                'settings',      // Site Ayarlari
                'users',         // Yoneticiler
            ],
            'kurumsal' => [
                'menus',
                'pages',
                'services',
                'sliders',
                'galleries',
                'contacts',
                'maps',
                'social_media',
                'settings',
                'users',
                'comments',      // Referanslar
                'portfolios',    // Projeler
                'posts',         // Blog
                'announcements', // Duyuru
                'events',        // Etkinlik Takvimi
            ],
            'pro', 'profesyonel' => [
                'menus',
                'pages',
                'services',
                'sliders',
                'galleries',
                'contacts',
                'maps',
                'social_media',
                'settings',
                'users',
                'comments',
                'portfolios',
                'posts',
                'announcements',
                'events',
                'products',      // Urunler
                'categories',    // Urun Kategorileri
            ],
            default => [],
        };
    }

    public function sectorProfile(): ?string
    {
        $profile = $this->getAttribute('sector_profile');

        return is_string($profile) && isset(SectorCatalog::PROFILES[$profile]) ? $profile : null;
    }

    public function activeModules(): array
    {
        return $this->modules ?? SectorCatalog::defaults($this->package ?? 'baslangic', $this->sectorProfile());
    }

    public function hasModule(string $module): bool
    {
        return in_array($module, $this->activeModules(), true);
    }

    public function modulePrices(): array
    {
        return (array) $this->getAttribute('module_prices');
    }

    public function addonTotal(): int
    {
        return array_sum(array_intersect_key($this->modulePrices(), array_flip($this->activeModules())));
    }

    public function publishesModule(string $module): bool
    {
        return (! $this->sectorProfile() && ! $this->getAttribute('module_management')) || $this->hasModule($module);
    }

    public function allowsPublicPath(string $url): bool
    {
        if (! str_starts_with($url, '/') || str_starts_with($url, '//')) {
            return true;
        }
        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');
        [$root, $segment] = array_pad(explode('/', $path, 3), 2, null);
        if ($root === 'portal') {
            if ($segment === 'basvuru') {
                return $this->sectorProfile() !== null && $this->hasModule('requests');
            }
            if ($segment === 'kurumsal') {
                return $this->sectorProfile() !== null
                    && ($this->hasModule('pages') || isset(SectorThemeCatalog::STITCH[SectorCatalog::style($this->sector_style, $this->sectorProfile())]));
            }
            foreach (SectorCatalog::MODULES as $key => $definition) {
                if ($definition['path'] && $definition['path'] === $segment) {
                    return $this->hasModule($key);
                }
            }

            return false;
        }
        $module = match ($root) {
            'hizmetler', 'servis' => 'services', 'blog' => 'posts',
            'foto-galeri' => 'galleries', 'urunler' => 'products', 'iletisim' => 'contacts',
            'projeler', 'portfolyo' => 'portfolios', 'referanslar' => 'comments', '' => null, default => 'pages',
        };

        return $module === null || $this->publishesModule($module);
    }

    /**
     * Paket etiketleri
     */
    public static function getPackageLabel(string $package): string
    {
        return match($package) {
            'baslangic' => '📦 BAŞLANGIÇ PAKETİ',
            'kurumsal' => '📦 KURUMSAL PAKETİ',
            'pro', 'profesyonel' => '📦 PRO PAKETİ',
            default => 'Bilinmeyen Paket',
        };
    }
    
    public function domains(): HasMany
    {
        return $this->hasMany(\Stancl\Tenancy\Database\Models\Domain::class);
    }
}
