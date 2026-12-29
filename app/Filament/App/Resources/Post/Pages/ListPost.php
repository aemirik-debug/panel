<?php

namespace App\Filament\App\Resources\Post\Pages;

use App\Filament\App\Resources\Post\PostResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPost extends ListRecords
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Yazı ekle')->icon('heroicon-m-plus'),
        ];
    }
    public function getSubheading(): ?string
    {
        return 'Bir yazı hazırlayın. Henüz hazır değilse yayına alma seçeneğini kapatarak taslak olarak kaydedin.';
    }
}
