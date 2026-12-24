<?php

namespace App\Filament\App\Pages;

use App\Filament\App\Resources\CustomPages\CustomPageResource;
use App\Filament\App\Resources\Menus\MenuResource;
use App\Filament\App\Resources\Settings\SettingResource;
use App\Models\SectorEntry;
use App\Support\SectorCatalog;
use Filament\Pages\Page;
use Illuminate\Support\Str;

class SectorWorkspace extends Page
{
    protected static ?string $slug = 'site-icerikleri';

    protected static ?string $title = 'Site içerikleri';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static string|\UnitEnum|null $navigationGroup = 'İçerik';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.app.pages.sector-workspace';

    public string $search = '';

    public static function canAccess(): bool
    {
        return tenant()?->sectorProfile() !== null && SectorModule::canAccess();
    }

    protected function getViewData(): array
    {
        abort_unless(static::canAccess(), 403);
        $site = tenant();
        $profile = $site->sectorProfile();
        $modules = array_intersect(
            array_unique([...SectorCatalog::profileModules($profile), ...array_keys(SectorCatalog::MODULES)]),
            $site->activeModules(),
            array_keys(SectorCatalog::MODULES),
        );
        $counts = SectorEntry::query()->whereIn('module', $modules)
            ->selectRaw('module, COUNT(*) as total')
            ->groupBy('module')->pluck('total', 'module');
        $needle = Str::lower(Str::ascii(trim(Str::limit($this->search, 100, ''))));
        $groups = [];
        foreach ($modules as $module) {
            $label = SectorCatalog::moduleLabel($module, $profile);
            $group = SectorCatalog::group($module);
            $definition = SectorCatalog::MODULES[$module];
            if ($needle !== '' && ! str_contains(Str::lower(Str::ascii($label.' '.$group)), $needle)) {
                continue;
            }
            $groups[$group][] = [
                'label' => $label,
                'icon' => $definition['icon'],
                'count' => (int) ($counts[$module] ?? 0),
                'url' => SectorModule::getUrl(['module' => $module]),
            ];
        }

        return [
            'groups' => $groups,
            'quickLinks' => array_filter([
                'Ana sayfayı düzenle' => SettingResource::canAccess() ? SettingResource::getUrl('index', ['ayar-sekmesi' => 'anasayfa']) : null,
                'Sayfaları yönet' => CustomPageResource::canAccess() ? CustomPageResource::getUrl() : null,
                'Menüyü düzenle' => MenuResource::canAccess() ? MenuResource::getUrl() : null,
                'Başvuruları aç' => SectorRequests::canAccess() ? SectorRequests::getUrl() : null,
            ]),
        ];
    }
}
