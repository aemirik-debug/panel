<?php

namespace App\Filament\App\Resources\Sliders\Pages;

use App\Filament\App\Resources\Sliders\SliderResource;
use App\Models\Slider;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditSlider extends EditRecord
{
    protected static string $resource = SliderResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['slides'] = array_map(fn (array $slide): array => $slide + ['is_active' => true], $this->record->orderedSlides());

        return $data;
    }

    public function areFormActionsSticky(): bool
    {
        return true;
    }

    protected function getSaveFormAction(): \Filament\Actions\Action
    {
        return parent::getSaveFormAction()->label('Slaytları kaydet');
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if ($data['is_active'] ?? false) {
            $hasAnotherActiveSlider = Slider::query()
                ->where('is_active', true)
                ->whereKeyNot($this->record->getKey())
                ->exists();

            if ($hasAnotherActiveSlider) {
                throw ValidationException::withMessages([
                    'data.is_active' => 'Önce yayındaki diğer vitrini taslağa alın.',
                ]);
            }
        }

        return Slider::withLegacySlideFields($data);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
