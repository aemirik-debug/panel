<?php

namespace App\Filament\App\Resources\Portfolios\Pages;

use App\Filament\App\Resources\Portfolios\PortfolioResource;
use App\Filament\StudioContent;
use App\Support\MoonPikStudio;
use App\Models\Portfolio;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPortfolios extends ListRecords
{
    protected static string $resource = PortfolioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            StudioContent::import(static::$resource),
            CreateAction::make()->label('Yeni Proje'),
        ];
    }
    public function getSubheading(): ?string
    {
        if (MoonPikStudio::active() && ! Portfolio::query()->exists()) {
            return 'Sitedeki başlangıç içeriklerini korumak için önce panele aktarın. Doğrudan yeni kayıt eklerseniz yalnız kendi kayıtlarınız gösterilir.';
        }

        return 'Çalışmalarınızı proje adı, tanıtım metni ve görsellerle sergileyin.';
    }
}
