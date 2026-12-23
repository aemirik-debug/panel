<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Stancl\Tenancy\Database\Concerns\TenantConnection;

class SectorEntry extends Model
{
    use TenantConnection;

    protected $fillable = [
        'module', 'title', 'slug', 'summary', 'body', 'image', 'details',
        'topic_id', 'person_id', 'service_id', 'published_at', 'starts_at', 'capacity',
    ];

    protected function casts(): array
    {
        return ['details' => 'array', 'published_at' => 'datetime', 'starts_at' => 'datetime', 'capacity' => 'integer', 'confirmed_count' => 'integer'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('published_at', '<=', now());
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(self::class, 'topic_id');
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(self::class, 'person_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(self::class, 'service_id');
    }

    public function requests(): HasMany
    {
        return $this->hasMany(SectorRequest::class);
    }

    public function bookable(): bool
    {
        return ($this->starts_at === null || $this->starts_at->isFuture())
            && ($this->capacity === null || $this->confirmed_count < $this->capacity);
    }
}
