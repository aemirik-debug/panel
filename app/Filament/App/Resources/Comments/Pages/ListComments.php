<?php

namespace App\Filament\App\Resources\Comments\Pages;

use App\Filament\App\Resources\Comments\CommentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListComments extends ListRecords
{
    protected static string $resource = CommentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label(\App\Support\MoonPikStudio::active() ? 'Firma logosu ekle' : 'Referans ekle')->icon('heroicon-m-plus'),
        ];
    }
    public function getSubheading(): ?string
    {
        if (\App\Support\MoonPikStudio::active()) {
            return 'Referanslar bölümünün altına firma logosu ve kısa açıklama ekleyin. Proje sayfası için Referanslar menüsünü kullanın.';
        }

        return 'Müşteri görüşlerini ve onlara eşlik eden görselleri düzenleyin.';
    }
}
