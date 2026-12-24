<?php

namespace App\Filament\App\Resources\Settings\Pages;

use App\Filament\App\Resources\Settings\SettingResource;
use App\Models\Setting;
use App\Support\MoonPikStudio;
use App\Support\SectorCatalog;
use App\Support\SitePresentation;
use Filament\Resources\Pages\EditRecord;

class EditSetting extends EditRecord
{
    use HasHomepageEditorHeading;

    protected static string $resource = SettingResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        unset($data['mail_password']);
        $data['presentation'] = SitePresentation::settings($data['home_sections'] ?? null);
        if (MoonPikStudio::active()) {
            foreach (MoonPikStudio::COPY as $key => $value) {
                if (blank($data[$key] ?? null)) {
                    $data[$key] = $value;
                }
            }
            $data['home_sections'] = MoonPikStudio::sections($data['home_sections'] ?? null);

            return $data;
        }
        $data['home_sections'] = tenant()?->sectorProfile()
            ? SectorCatalog::homeSections(tenant(), $data['home_sections'] ?? null)
            : array_values(array_filter(Setting::normalizeHomeSections($data['home_sections'] ?? null), fn (array $item) => isset(Setting::HOME_SECTION_DEFINITIONS[$item['key']])));

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $selected = collect($data['home_sections'] ?? [])->keyBy('key');
        if (isset($data['presentation']) && tenant()?->sectorProfile()) {
            $selected->put(SitePresentation::KEY, ['key' => SitePresentation::KEY, 'value' => $data['presentation']]);
        }
        unset($data['presentation']);
        $stored = collect($this->record->home_sections ?? [])->keyBy('key');
        $data['home_sections'] = Setting::normalizeHomeSections($selected->union($stored)->values()->all());

        return $data;
    }
}
