<?php

namespace App\Filament\App\Resources\Contacts\Pages;

use App\Filament\App\Resources\Contacts\ContactResource;
use App\Filament\App\Forms\SiteCreateRecord;

class CreateContact extends SiteCreateRecord
{
    protected static string $resource = ContactResource::class;
}
