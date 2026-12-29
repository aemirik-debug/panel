<?php

namespace App\Filament\App\Resources\Services\Pages;

use App\Filament\App\Resources\Services\ServiceResource;
use App\Filament\StudioContent;
use App\Support\MoonPikStudio;
use App\Models\Service;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListServices extends ListRecords
{
    protected static string $resource = ServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            StudioContent::import(static::$resource),
            CreateAction::make()->label('Hizmet ekle')->icon('heroicon-m-plus'),
        ];
    }

    public function getSubheading(): string
    {
        if (MoonPikStudio::active() && ! Service::query()->exists()) {
            return 'Sitedeki başlangıç içeriklerini korumak için önce panele aktarın. Doğrudan yeni kayıt eklerseniz yalnız kendi kayıtlarınız gösterilir.';
        }

        return 'Sunduğunuz hizmetleri tanıtın. Sıralama moduyla sitedeki gösterim sırasını değiştirin.';
    }
}
