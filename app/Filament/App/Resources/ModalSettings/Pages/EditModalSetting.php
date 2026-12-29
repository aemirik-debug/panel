<?php

namespace App\Filament\App\Resources\ModalSettings\Pages;

use App\Filament\App\Resources\ModalSettings\ModalSettingResource;
use Filament\Actions\DeleteAction;
use App\Filament\App\Forms\SiteEditRecord;

class EditModalSetting extends SiteEditRecord
{
    protected static string $resource = ModalSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
