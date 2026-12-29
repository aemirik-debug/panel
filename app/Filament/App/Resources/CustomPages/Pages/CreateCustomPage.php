<?php

namespace App\Filament\App\Resources\CustomPages\Pages;

use App\Filament\App\Resources\CustomPages\CustomPageResource;
use App\Filament\App\Forms\SiteCreateRecord;

class CreateCustomPage extends SiteCreateRecord
{
    protected static string $resource = CustomPageResource::class;
}
