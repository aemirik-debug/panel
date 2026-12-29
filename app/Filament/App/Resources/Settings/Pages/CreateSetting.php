<?php

namespace App\Filament\App\Resources\Settings\Pages;

use App\Filament\App\Resources\Settings\SettingResource;
use App\Models\Setting;
use App\Filament\App\Forms\SiteCreateRecord;

class CreateSetting extends SiteCreateRecord
{
    use HasHomepageEditorHeading;

    protected static bool $canCreateAnother = false;

    protected static string $resource = SettingResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (isset($data['presentation']) && (tenant()?->sectorProfile() || \App\Support\MoonPikStudio::active())) {
            $data['home_sections'][] = ['key' => \App\Support\SitePresentation::KEY, 'value' => $data['presentation']];
        }
        unset($data['presentation']);
        if (isset($data['quality'])) {
            $data['home_sections'][] = ['key' => \App\Support\SiteQuality::KEY, 'value' => $data['quality']];
        }
        unset($data['quality']);
        $data['home_sections'] = Setting::normalizeHomeSections($data['home_sections'] ?? null);

        return $data;
    }
}
