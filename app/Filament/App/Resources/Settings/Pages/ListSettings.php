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
        $tab = request()->query('ayar-sekmesi');
        $parameters = in_array($tab, ['anasayfa', 'arama'], true) ? ['ayar-sekmesi' => $tab] : [];
        $this->redirect($setting
            ? SettingResource::getUrl('edit', ['record' => $setting] + $parameters)
            : SettingResource::getUrl('create', $parameters));
    }
}
