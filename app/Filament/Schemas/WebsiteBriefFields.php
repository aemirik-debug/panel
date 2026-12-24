<?php

namespace App\Filament\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

class WebsiteBriefFields
{
    public static function make(string $prefix = '', bool $withName = true): array
    {
        $fields = [
            Textarea::make($prefix.'activity')->label('İşletme ne yapıyor?')->required($withName)->maxLength(1800)->rows(4)->columnSpanFull(),
            TextInput::make($prefix.'region')->label('Şehir veya hizmet bölgesi')->maxLength(160),
            Textarea::make($prefix.'offerings')->label('Hizmet, ürün veya programlar')->rows(4)->maxLength(1800)->columnSpanFull()
                ->helperText('Her satıra bir başlık yazın. Açıklama eklemek için başlıktan sonra | işaretini kullanın.'),
            Textarea::make($prefix.'needs')->label('Sitede hangi işlemler olmalı?')->rows(3)->maxLength(900)->columnSpanFull()
                ->placeholder('Örneğin teklif, randevu, katalog veya ön kayıt.'),
            TextInput::make($prefix.'phone')->label('Sitede yayınlanacak telefon')->tel()->maxLength(40),
            TextInput::make($prefix.'email')->label('Sitede yayınlanacak e-posta')->email()->maxLength(160),
        ];

        return $withName ? [TextInput::make('name')->label('İşletme adı')->required()->maxLength(160), ...$fields] : $fields;
    }
}
