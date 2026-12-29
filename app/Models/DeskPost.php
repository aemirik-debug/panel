<?php

namespace App\Models;

use App\Support\SectorCatalog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\TenantConnection;

class DeskPost extends Model
{
    use TenantConnection;

    protected $fillable = ['title', 'slug', 'body', 'description', 'social', 'media', 'published_at'];

    protected $casts = ['media' => 'array', 'published_at' => 'datetime'];

    public static function enabled(): bool
    {
        $site = tenant();
        // Medical content must keep using its own consent-aware forms.
        if (! $site || $site->sectorProfile() === 'saglik') {
            return false;
        }

        return (bool) array_intersect($site->activeModules(), [
            'pages', 'posts', 'portfolios', 'galleries', 'services', 'products',
            ...array_keys(array_filter(SectorCatalog::MODULES, fn ($m) => ! empty($m['path']) && empty($m['publicationConsent']))),
        ]);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('published_at', '<=', now())->latest('published_at')->latest('id');
    }

    public function label(): string
    {
        return ! $this->published_at ? 'Taslak' : ($this->published_at->isFuture() ? 'Planlandı' : 'Yayında');
    }
}
