<?php

namespace App\Filament\App\Resources\Galleries\Pages;

use App\Filament\App\Resources\Galleries\GalleryResource;
use App\Filament\App\Forms\SiteCreateRecord;

class CreateGallery extends SiteCreateRecord
{
    protected static string $resource = GalleryResource::class;
}
