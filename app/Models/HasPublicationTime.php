<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

trait HasPublicationTime
{
    public function initializeHasPublicationTime(): void
    {
        $this->mergeCasts(['published_at' => 'datetime']);
        $this->mergeFillable(['published_at']);
    }

    // Existing enabled records with no publication date are already public.
    public function scopeDue(Builder $query): Builder
    {
        return $query->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function visibleNow(): bool
    {
        return (bool) $this->{$this instanceof Post ? 'is_published' : 'is_active'}
            && ! $this->published_at?->isFuture();
    }
}
