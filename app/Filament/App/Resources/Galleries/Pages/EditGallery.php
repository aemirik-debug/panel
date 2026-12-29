<?php

namespace App\Filament\App\Resources\Galleries\Pages;

use App\Filament\App\Resources\Galleries\GalleryResource;
use Filament\Actions\DeleteAction;
use App\Filament\App\Forms\SiteEditRecord;

class EditGallery extends SiteEditRecord
{
    protected static string $resource = GalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
