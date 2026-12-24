<?php

namespace App\Filament\App\Resources\Settings\Pages;

use App\Filament\App\Resources\Settings\SettingResource;
use App\Models\Setting;
use Filament\Resources\Pages\CreateRecord;

class CreateSetting extends CreateRecord
{
    use HasHomepageEditorHeading;

    protected static string $resource = SettingResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (isset($data['presentation']) && tenant()?->sectorProfile()) {
            $data['home_sections'][] = ['key' => \App\Support\SitePresentation::KEY, 'value' => $data['presentation']];
        }
        unset($data['presentation']);
        $data['home_sections'] = Setting::normalizeHomeSections($data['home_sections'] ?? null);

        return $data;
    }
}
