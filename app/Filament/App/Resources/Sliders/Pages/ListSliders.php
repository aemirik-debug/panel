<?php

namespace App\Filament\App\Resources\Sliders\Pages;

use App\Filament\App\Resources\Sliders\SliderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSliders extends ListRecords
{
    protected static string $resource = SliderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Yeni vitrin'),
        ];
    }
    public function getSubheading(): ?string
    {
        return 'Ana sayfanın slaytlarını düzenleyin veya yeni bir vitrini taslak olarak hazırlayın.';
    }
}
