<?php

namespace App\Filament\App\Resources\Portfolios\Pages;

use App\Filament\App\Resources\Portfolios\PortfolioResource;
use App\Support\MoonPikStudio;
use App\Support\ProjectStory;
use App\Filament\App\Forms\SiteCreateRecord;

class CreatePortfolio extends SiteCreateRecord
{
    protected static string $resource = PortfolioResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return MoonPikStudio::active() ? ProjectStory::prepare($data) : $data;
    }
}
