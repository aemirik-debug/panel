<?php

namespace App\Filament\App\Resources\CustomPages\Pages;

use App\Filament\App\Resources\CustomPages\CustomPageResource;
use App\Filament\App\Resources\Menus\MenuResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use App\Filament\App\Forms\SiteEditRecord;

class EditCustomPage extends SiteEditRecord
{
    protected static string $resource = CustomPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('publishedPage')->label('Sayfayı aç')->icon('heroicon-o-arrow-top-right-on-square')
                ->visible(fn (): bool => (bool) $this->record->visibleNow())
                ->url(fn (): string => url('/'.$this->record->slug))->openUrlInNewTab(),
            Action::make('addToMenu')->label('Menüye ekle')->icon('heroicon-o-bars-3')
                ->visible(fn (): bool => $this->record->visibleNow() && MenuResource::canAccess() && MenuResource::canCreate())
                ->url(fn () => MenuResource::getUrl('create', ['sayfa' => $this->record->getKey()])),
            Action::make('menus')->label('Menü oluşturucu')->color('gray')
                ->visible(fn (): bool => MenuResource::canAccess())->url(fn () => MenuResource::getUrl()),
            DeleteAction::make(),
        ];
    }
}
