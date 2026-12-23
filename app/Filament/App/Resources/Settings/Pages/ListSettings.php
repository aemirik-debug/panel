<?php

namespace App\Filament\App\Resources\Settings\Pages;

use App\Filament\App\Resources\Settings\SettingResource;
use Filament\Resources\Pages\ListRecords;
use App\Models\Setting;


class ListSettings extends ListRecords
{
    protected static string $resource = SettingResource::class;

    public function mount(): void
    {
        parent::mount();

        $setting = Setting::first();
        $this->redirect($setting
            ? SettingResource::getUrl('edit', ['record' => $setting])
            : SettingResource::getUrl('create'));
    }
}
