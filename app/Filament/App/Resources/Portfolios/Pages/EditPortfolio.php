<?php

namespace App\Filament\App\Resources\Portfolios\Pages;

use App\Filament\App\Resources\Portfolios\PortfolioResource;
use App\Support\MoonPikStudio;
use App\Support\ProjectStory;
use Filament\Actions\DeleteAction;
use App\Filament\App\Forms\SiteEditRecord;

class EditPortfolio extends SiteEditRecord
{
    protected static string $resource = PortfolioResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return MoonPikStudio::active() ? ProjectStory::prepare($data) : $data;
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (MoonPikStudio::active()) {
            $data['story'] = $this->record->story();
            unset($data['story']['description']);
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('Sil'),
        ];
    }
}
