<?php

namespace App\Filament\App\Resources\ProductResource\Pages;

use App\Filament\App\Resources\ProductResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Ürün ekle')->icon('heroicon-m-plus'),
        ];
    }

    public function getSubheading(): string
    {
        return 'Katalogdaki fiyatları, stokları ve ürünlerin görünürlüğünü yönetin.';
    }
}
