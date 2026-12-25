<?php

namespace App\Filament\App\Resources\Sliders\Pages;

use App\Filament\App\Resources\Sliders\SliderResource;
use App\Models\Slider;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateSlider extends CreateRecord
{
    protected static string $resource = SliderResource::class;

    public function areFormActionsSticky(): bool
    {
        return true;
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (($data['is_active'] ?? false) && Slider::query()->where('is_active', true)->exists()) {
            throw ValidationException::withMessages([
                'data.is_active' => 'Önce yayındaki diğer vitrini taslağa alın veya bu vitrini taslak olarak kaydedin.',
            ]);
        }

        return Slider::withLegacySlideFields($data);
    }
}
