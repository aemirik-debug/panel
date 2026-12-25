<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\TenantConnection;

class Slider extends Model
{
    use TenantConnection;
    protected $fillable = [
        'title',
        'subtitle',
        'image',
        'slider_model',
        'button_text',
        'button_url',
        'left_caption',
        'right_top_image',
        'right_top_caption',
        'right_bottom_image',
        'right_bottom_caption',
        'is_active',
        'sort',
        'order',
        'slides', // JSON array of slides (max 10)
    ];

    protected $casts = [
        'slides' => 'array',
        'is_active' => 'boolean',
    ];

    public function orderedSlides(): array
    {
        if ($this->slides) {
            return array_values(array_filter($this->slides, 'is_array'));
        }

        if (! filled($this->image)) {
            return [];
        }

        return [$this->only(['image', 'title', 'subtitle', 'button_text', 'button_url'])];
    }

    public function publishedSlides(): array
    {
        return array_values(array_filter($this->orderedSlides(), fn (array $slide): bool => filled($slide['image'] ?? null)
            && (bool) ($slide['is_active'] ?? true)));
    }

    public static function withLegacySlideFields(array $data): array
    {
        $slides = array_values($data['slides']);
        $first = collect($slides)->first(fn (array $slide): bool => (bool) ($slide['is_active'] ?? true)) ?? $slides[0];

        foreach (['image', 'title', 'subtitle', 'button_text', 'button_url'] as $field) {
            $data[$field] = $first[$field] ?? null;
        }

        return $data;
    }
}
