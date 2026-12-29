<?php

namespace App\Filament\App\Resources\ProductResource\Pages;

use App\Filament\App\Resources\ProductResource;
use App\Filament\App\Forms\SiteCreateRecord;

class CreateProduct extends SiteCreateRecord
{
    protected static string $resource = ProductResource::class;
}
