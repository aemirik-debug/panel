<?php

namespace App\Filament\App\Resources\Post\Pages;

use App\Filament\App\Resources\Post\PostResource;
use Filament\Actions\DeleteAction;
use App\Filament\App\Forms\SiteEditRecord;

class EditPost extends SiteEditRecord
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
