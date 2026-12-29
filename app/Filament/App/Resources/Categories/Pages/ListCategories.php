<?php

namespace App\Filament\App\Resources\Categories\Pages;

use App\Filament\App\Resources\Categories\CategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCategories extends ListRecords
{
    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Kategori ekle')->icon('heroicon-m-plus'),
        ];
    }
    public function getSubheading(): ?string
    {
        return 'Katalogda birlikte gösterilecek ürünleri aynı kategoriye ekleyin.';
    }
}
