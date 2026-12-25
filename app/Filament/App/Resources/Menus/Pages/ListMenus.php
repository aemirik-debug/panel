<?php

namespace App\Filament\App\Resources\Menus\Pages;

use App\Filament\App\Resources\CustomPages\CustomPageResource;
use App\Filament\App\Resources\Menus\MenuResource;
use App\Filament\App\Resources\Settings\SettingResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class ListMenus extends ListRecords
{
    protected static string $resource = MenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('pages')->label('Sayfa editörü')->icon('heroicon-o-document-text')
                ->visible(fn (): bool => CustomPageResource::canAccess())->url(fn () => CustomPageResource::getUrl()),
            Action::make('footer')->label('Alt bilgi')->icon('heroicon-o-bars-2')
                ->visible(fn (): bool => SettingResource::canAccess())
                ->url(fn () => SettingResource::getUrl('index', ['ayar-sekmesi' => tenant()?->sectorProfile() ? 'anasayfa' : 'arama'])),
            CreateAction::make()->label('Yeni menü bağlantısı'),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            View::make('filament.app.components.menu-tree')
                ->viewData(fn (): array => [
                    'menus' => MenuResource::getEloquentQuery()->orderBy('order')->orderBy('id')->get()->groupBy('parent_id'),
                    'menuResource' => MenuResource::class,
                ]),
            ...parent::content($schema)->getComponents(),
        ]);
    }

    public function getSubheading(): ?string
    {
        return 'Bir sayfayı menüye ekleyin. Alt bağlantı oluşturmak için bir üst menü seçin.';
    }
}
