<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\TenantConnection;

final class ServiceArea extends Model
{
    use TenantConnection;

    protected $fillable = ['city', 'slug', 'title', 'intro', 'focus', 'example', 'steps', 'question', 'answer', 'service_slug', 'published_at'];

    protected $casts = ['published_at' => 'datetime'];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('published_at', '<=', now());
    }

    public static function enabled(): bool
    {
        return tenant()?->hasModule('pages') || \App\Support\MoonPikStudio::active();
    }
}
