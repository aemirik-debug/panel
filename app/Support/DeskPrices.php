<?php

namespace App\Support;

use App\Filament\App\Resources\ProductResource;
use App\Models\Product;
use App\Models\SectorEntry;
use Illuminate\Database\Eloquent\Builder;

final class DeskPrices
{
    public static function groups(): array
    {
        $groups = [];
        foreach (tenant()->activeModules() as $key) {
            if ((SectorCatalog::MODULES[$key]['fields']['price'][1] ?? null) === 'money') {
                $groups[$key] = SectorCatalog::moduleLabel($key, tenant()->sectorProfile());
            }
        }
        if (ProductResource::canAccess()) {
            $groups['products'] = 'Ürünler';
        }

        return $groups;
    }

    public static function query(string $group): Builder
    {
        abort_unless(isset(self::groups()[$group]), 403);

        return $group === 'products' ? ProductResource::getEloquentQuery() : SectorEntry::query()->where('module', $group);
    }

    public static function price(Product|SectorEntry $row): ?string
    {
        $value = $row instanceof Product ? $row->price : ($row->details['price'] ?? null);

        return $value === null ? null : number_format((float) $value, 2, ',', '');
    }
}
