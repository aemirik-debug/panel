<?php

namespace App\Models;

use App\Support\ProjectStory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Stancl\Tenancy\Database\Concerns\TenantConnection;

class Portfolio extends Model
{
    use HasPublicationTime;
    use TenantConnection;
    
    protected $fillable = [
        'title',
        'slug',
        'description',
        'featured_image',
        'images',
        'is_active',
        'order',
    ];
    
    protected $casts = [
        'images' => 'array',
        'is_active' => 'boolean',
    ];
    
    public function getDescriptionAttribute(?string $value): ?string
    {
        return ProjectStory::unpack($value)['description'];
    }

    public function story(): array
    {
        return ProjectStory::unpack($this->attributes['description'] ?? null);
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($portfolio) {
            if (empty($portfolio->slug)) {
                $portfolio->slug = Str::slug($portfolio->title);
            }
        });
        
        static::updating(function ($portfolio) {
            if ($portfolio->isDirty('title') && empty($portfolio->slug)) {
                $portfolio->slug = Str::slug($portfolio->title);
            }
        });
    }
}
