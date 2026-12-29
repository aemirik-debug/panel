<?php

namespace App\Filament\App\Resources\Events\Pages;

use App\Filament\App\Resources\Events\EventResource;
use App\Filament\App\Forms\SiteCreateRecord;

class CreateEvent extends SiteCreateRecord
{
    protected static string $resource = EventResource::class;
}
