<?php

namespace App\Filament\App\Resources\Settings\Pages;

use Illuminate\Contracts\Support\Htmlable;
use function Filament\Support\original_request;

trait HasHomepageEditorHeading
{
    public function getHeading(): string|Htmlable|null
    {
        return original_request()->query('ayar-sekmesi') === 'anasayfa'
            ? 'Ana Sayfa Düzenleyici'
            : parent::getHeading();
    }

    public function getSubheading(): string|Htmlable|null
    {
        return original_request()->query('ayar-sekmesi') === 'anasayfa'
            ? 'Açılış alanını düzenleyin ve ana sayfada görünecek bölümleri sıralayın.'
            : parent::getSubheading();
    }
}
