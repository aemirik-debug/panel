<?php

namespace App\Filament\App\Resources\Categories\Pages;

use App\Filament\App\Resources\Categories\CategoryResource;
use App\Filament\App\Forms\SiteCreateRecord;

class CreateCategory extends SiteCreateRecord
{
    protected static string $resource = CategoryResource::class;
}
