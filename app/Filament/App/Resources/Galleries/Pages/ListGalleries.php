<?php

namespace App\Filament\App\Resources\Galleries\Pages;

use App\Filament\App\Resources\Galleries\GalleryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGalleries extends ListRecords
{
    protected static string $resource = GalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Albüm ekle')->icon('heroicon-m-plus'),
        ];
    }
    public function getSubheading(): ?string
    {
        return 'Fotoğrafları albümlerde toplayın ve hangi sayfalarda görüneceklerini seçin.';
    }
}
