<?php

namespace App\Filament\App\Resources\Users\Pages;

use App\Filament\App\Resources\Users\UserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Yönetici ekle')->icon('heroicon-m-plus'),
        ];
    }
    public function getSubheading(): ?string
    {
        return 'Bu siteyi yönetebilecek kişileri belirleyin. Her yönetici için ayrı bir hesap kullanın.';
    }
}
