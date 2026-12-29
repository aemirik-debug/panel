<?php

namespace App\Filament\App\Resources\Users\Pages;

use App\Filament\App\Resources\Users\UserResource;
use App\Filament\App\Forms\SiteCreateRecord;

class CreateUser extends SiteCreateRecord
{
    protected static string $resource = UserResource::class;
}
