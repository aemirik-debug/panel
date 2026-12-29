<?php

namespace App\Filament\App\Resources\Menus\Pages;

use App\Filament\App\Resources\Menus\MenuResource;
use Filament\Actions\DeleteAction;
use App\Filament\App\Forms\SiteEditRecord;

class EditMenu extends SiteEditRecord
{
    protected static string $resource = MenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
