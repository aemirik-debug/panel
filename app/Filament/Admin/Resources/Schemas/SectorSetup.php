<?php

namespace App\Filament\Admin\Resources\Schemas;

use App\Filament\Admin\Pages\ThemeCatalog;
use App\Filament\Schemas\WebsiteBriefFields;
use App\Models\Tenant;
use App\Support\MoonPikStudio;
use App\Support\SectorCatalog;
use App\Support\SectorPortfolio;
use App\Support\SectorThemeCatalog;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class SectorSetup
{
    public static function make(): Section
    {
        return Section::make('Sektör, paket ve modüller')
            ->description('Site türü tasarımı ve iş araçlarını hazırlar. Paketin ortak araçları aşağıdaki seçimlere eklenir.')
            ->schema([
                Select::make('sector_profile')
                    ->label('Site türü')
                    ->options(SectorCatalog::profileOptions())
                    ->native(false)
                    ->default('kurumsal')
                    ->afterStateHydrated(fn (Select $component, $state) => $component->state($state ?: 'kurumsal'))
                    ->disabled(fn (?Tenant $record) => $record && MoonPikStudio::active($record))
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state): void {
                        $package = $get('package') ?: 'baslangic';
                        $set('modules', self::moveSelection($get('modules'), SectorCatalog::defaults($package, $old), SectorCatalog::defaults($package, $state)));
                    }),
                Select::make('sector_style')
                    ->label('Site teması')
                    ->placeholder(function (Get $get, ?Tenant $record): string {
                        $primary = ($record ? null : SectorThemeCatalog::forProfile($get('sector_profile'))) ?? SectorCatalog::style(null, $get('sector_profile'));
                        $label = SectorThemeCatalog::THEMES[$primary]['label'] ?? null;

                        return $label ? $label.' · Sektör varsayılanı' : 'Sektörün varsayılan teması';
                    })
                    ->options(SectorThemeCatalog::options())
                    ->afterStateHydrated(fn (Select $component, ?string $state) => $component->state(SectorThemeCatalog::code($state)))
                    ->hintAction(Action::make('temaKatalogu')->label('Tema kataloğu')
                        ->url(fn () => ThemeCatalog::getUrl(), shouldOpenInNewTab: true))
                    ->visible(fn (Get $get) => isset(SectorCatalog::PROFILES[$get('sector_profile')]))
                    ->searchable()
                    ->native(false),
                Radio::make('package')
                    ->label('Paket türü')
                    ->options(fn (?Tenant $record) => ['baslangic' => 'Başlangıç', 'kurumsal' => 'Kurumsal', 'pro' => 'Pro']
                        + ($record?->package === 'profesyonel' ? ['profesyonel' => 'Pro (eski kayıt)'] : []))
                    ->descriptions([
                        'baslangic' => 'Temel site ve içerik yönetimi.',
                        'kurumsal' => 'Ek olarak projeler, referanslar ve yayın araçları.',
                        'pro' => 'Ek olarak standart ürün kataloğu ve kategorileri.',
                    ])
                    ->default('baslangic')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state): void {
                        $profile = $get('sector_profile');
                        $set('modules', self::moveSelection(
                            $get('modules'), SectorCatalog::defaults($old ?: 'baslangic', $profile), SectorCatalog::defaults($state ?: 'baslangic', $profile),
                        ));
                    }),
                CheckboxList::make('modules')
                    ->label('Etkin modüller')
                    ->options(function (Get $get): array {
                        $options = SectorCatalog::moduleOptions();

                        return array_intersect_key($options, array_flip(SectorCatalog::profileModules($get('sector_profile')))) + $options;
                    })
                    ->default(SectorCatalog::defaults('baslangic', null))
                    ->afterStateHydrated(function (CheckboxList $component, ?Tenant $record): void {
                        if ($record) {
                            $component->state($record->activeModules());
                        }
                    })
                    ->helperText('Kapatılan modüllerin kayıtları saklanır. Modülü yeniden açtığınızda erişilebilir.')
                    ->columns(['md' => 3])
                    ->searchable(),
                Toggle::make('sector_drafts')
                    ->label('Örnek içerikleri taslak olarak ekle')
                    ->default(true)
                    ->visible(fn (Get $get, ?Tenant $record) => ! $record && isset(SectorPortfolio::PROFILES[$get('sector_profile')]))
                    ->helperText('İşletme bilgisi verdiğinizde taslaklarda kendi bilgileriniz kullanılır.'),
                Section::make('İşletme bilgileri')
                    ->description('Bilgiler varsa siteyi işletmeye özel açın. Yönetici bunları sonradan kendi panelinden de girebilir.')
                    ->schema(WebsiteBriefFields::make('website_brief.', withName: false))->columns(2)
                    ->visible(fn (Get $get, ?Tenant $record) => ! $record && isset(SectorCatalog::PROFILES[$get('sector_profile')])),
            ]);
    }

    private static function moveSelection(?array $selection, array $before, array $after): array
    {
        $selection ??= $before;

        return array_values(array_unique(array_merge(
            array_diff($after, array_diff($before, $selection)),
            array_diff($selection, $before),
        )));
    }
}
