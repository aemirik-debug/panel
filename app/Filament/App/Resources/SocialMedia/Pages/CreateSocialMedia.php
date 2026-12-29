<?php

namespace App\Filament\App\Resources\SocialMedia\Pages;

use App\Filament\App\Resources\SocialMedia\SocialMediaResource;
use App\Filament\App\Forms\SiteCreateRecord;

class CreateSocialMedia extends SiteCreateRecord
{
    protected static bool $canCreateAnother = false;

    protected static string $resource = SocialMediaResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
