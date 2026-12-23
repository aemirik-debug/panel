<?php

namespace App\Filament\Admin\Pages;

use App\Filament\Admin\Resources\TenantResource;
use Filament\Pages\Page;

class ThemeCatalog extends Page
{
    protected static ?string $slug = 'tema-katalogu';

    protected static ?string $title = 'Tema Kataloğu';

    protected static string|\UnitEnum|null $navigationGroup = 'Siteler';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-swatch';

    protected static ?int $navigationSort = 20;

    protected string $view = 'filament.admin.theme-catalog';

    public static function canAccess(): bool
    {
        return TenantResource::canAccess();
    }

    public function getSubheading(): string
    {
        return 'Altı temayı canlı örneklerinde inceleyin veya seçtiğiniz temayla yeni bir site kurun.';
    }
}
