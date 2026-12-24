<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\Pages\CreateTenant;
use App\Filament\Admin\Resources\Pages\EditTenant;
use App\Filament\Admin\Resources\Pages\ListTenants;
use App\Filament\Admin\Resources\Schemas\SectorSetup;
use App\Models\Tenant;
use App\Support\MoonPikStudio;
use App\Support\SectorCatalog;
use App\Support\SectorThemeCatalog;
use App\Support\SiteTheme;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\TextInput; // Form komponentleri hala Forms namespace'inde
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section; // V4'te Schemas namespace'inde
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Builder;
use BackedEnum;
use UnitEnum;

class TenantResource extends Resource
{
    protected static ?string $model = Tenant::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-globe-alt';

    protected static ?string $recordTitleAttribute = 'id';

    protected static ?string $navigationLabel = 'Müşteri siteleri';

    protected static string|UnitEnum|null $navigationGroup = 'Siteler';

    protected static ?string $modelLabel = 'Müşteri Sitesi';

    protected static ?string $pluralModelLabel = 'Müşteri Siteleri';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Müşteri sitesi')->columnSpanFull()->tabs(array_map(
                fn (array $section): Tab => Tab::make($section['label'])->icon($section['icon'])->schema($section['fields']),
                self::formSections(),
            )),
        ]);
    }

    public static function formSections(): array
    {
        return [
            ['label' => 'Site Kimliği', 'icon' => 'heroicon-o-building-office', 'fields' => [
                Section::make('Site kimliği')
                    ->schema([
                        TextInput::make('id')
                            ->label('Müşteri kodu')
                            ->disabled(fn ($record) => $record !== null) // Düzenlerken ID değişmesin
                            ->placeholder('ornek-firma')
                            ->helperText('Küçük harf, rakam ve kısa çizgi kullanın. Bu kod kayıttan sonra değiştirilemez.')
                            ->required()
                            ->maxLength(60)
                            ->regex('/\A[a-z0-9][a-z0-9-]*\z/')
                            ->unique(ignoreRecord: true)
                            ->dehydrated(fn ($record) => $record === null), // Sadece yeni kayıtta gönder
                        TextInput::make('site_label')
                            ->label('Site veya işletme adı')
                            ->helperText('Yeni sektör sitesinin başlangıç adı.')
                            ->maxLength(160),
                    ])
                    ->columns(1),
            ]],
            ['label' => 'Paket ve Görünüm', 'icon' => 'heroicon-o-squares-2x2', 'fields' => [
                SectorSetup::make(),

                Section::make('Tema ve görünüm')
                    ->schema([
                        Select::make('theme')
                            ->label('Web Sitesi Teması')
                            ->options(fn (?Tenant $record) => $record && MoonPikStudio::active($record)
                                ? [$record->theme => 'MoonPik Teknoloji']
                                : SiteTheme::options($record?->theme))
                            ->disabled(fn (?Tenant $record) => $record && MoonPikStudio::active($record))
                            ->visible(fn (Get $get) => ! isset(SectorCatalog::PROFILES[$get('sector_profile')]))
                            ->dehydratedWhenHidden()
                            ->default(SiteTheme::CORPORATE)
                            ->required(),

                        Textarea::make('footer_credit_text')
                            ->label('Alt bilgi imzası')
                            ->placeholder('Örnek: MoonPik')
                            ->helperText('Alt bilgi imzasını Süper Admin düzenler.')
                            ->rows(2),
                    ])
                    ->columns(1),
            ]],
            ['label' => 'Alan Adı', 'icon' => 'heroicon-o-globe-alt', 'fields' => [
                Section::make('Web sitesinin alan adı')
                    ->schema([
                        Repeater::make('domains')
                            ->relationship('domains')
                            ->schema([
                                TextInput::make('domain')
                                    ->label('Alan adı')
                                    ->placeholder('ornekfirma.com')
                                    ->helperText('Alan adı bu siteye atanır. Dışarıdan erişim için Railway özel alan adı ve DNS kaydı da tamamlanmalıdır.')
                                    ->required()
                                    ->maxLength(253)
                                    ->regex('/\A(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z](?:[a-z0-9-]{0,61}[a-z0-9])?\z/')
                                    ->rule(Rule::notIn(config('tenancy.central_domains')))
                                    ->unique(table: 'domains', ignoreRecord: true),
                            ])
                            ->minItems(1)
                            ->maxItems(1)
                            ->addable(false)
                            ->deletable(false),
                    ])
                    ->columns(1),
            ]],
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('domains'))
            ->columns([
                TextColumn::make('id')
                    ->label('Müşteri Kodu')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('sector_profile')
                    ->label('Sektör')
                    ->state(fn (Tenant $record) => SectorCatalog::profileOptions()[$record->sectorProfile() ?? 'kurumsal'])
                    ->badge(),
                TextColumn::make('package')
                    ->label('Paket')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'baslangic' => 'success',
                        'kurumsal' => 'info',
                        'pro', 'profesyonel' => 'primary',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'baslangic' => 'BAŞLANGIÇ',
                        'kurumsal' => 'KURUMSAL',
                        'pro', 'profesyonel' => 'PRO',
                        default => strtoupper($state),
                    }),
                
                TextColumn::make('domains.domain')
                    ->label('Alan adı')
                    ->searchable()
                    ->placeholder('Tanımlanmadı')
                    ->badge()
                    ->color('info'),

                TextColumn::make('theme')
                    ->label('Tema')
                    ->formatStateUsing(fn (string $state, Tenant $record): string => MoonPikStudio::active($record) ? 'MoonPik Teknoloji' : (SectorThemeCatalog::THEMES[SectorCatalog::style($record->sector_style, $record->sectorProfile())]['label'] ?? match ($state) {
                        SiteTheme::CORPORATE => 'Modern Kurumsal',
                        SiteTheme::CLASSIC => 'Klasik Kurumsal',
                        default => 'Mevcut tema',
                    }))
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Kayıt tarihi')->toggleable(isToggledHiddenByDefault: true)
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->searchPlaceholder('Müşteri kodu veya alan adı')
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('package')->label('Paket')
                    ->options(['baslangic' => 'Başlangıç', 'kurumsal' => 'Kurumsal', 'pro' => 'Pro', 'profesyonel' => 'Pro (eski)']),
                \Filament\Tables\Filters\SelectFilter::make('theme')->label('Tema')
                    ->options(['moonpik' => 'MoonPik Teknoloji'] + SectorThemeCatalog::options() + SiteTheme::options())
                    ->query(fn (Builder $query, array $data): Builder => self::filterByTheme($query, $data['value'] ?? null)),
                \Filament\Tables\Filters\Filter::make('domain_missing')->label('Alan adı eksik')
                    ->query(fn (Builder $query) => $query->doesntHave('domains')),
            ])
            ->actions([
                Action::make('website')
                    ->label('Siteyi aç')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Tenant $record) => self::websiteUrl($record), shouldOpenInNewTab: true)
                    ->visible(fn (Tenant $record) => self::websiteUrl($record) !== null),
                ActionGroup::make([
                    Action::make('management')
                        ->label('Yönetimi aç')
                        ->icon('heroicon-o-computer-desktop')
                        ->url(fn (Tenant $record) => self::websiteUrl($record, '/yonetim'), shouldOpenInNewTab: true)
                        ->visible(fn (Tenant $record) => self::websiteUrl($record) !== null),
                    EditAction::make(),
                    DeleteAction::make()->requiresConfirmation()->modalDescription('Siteyi silmek kayıtlı içerikleri de etkileyebilir. Devam etmeden önce yedeğinizi kontrol edin.'),
                ]),
            ]);
    }

    private static function filterByTheme(Builder $query, ?string $theme): Builder
    {
        if (blank($theme)) {
            return $query;
        }

        $studio = fn (Builder $domains) => $domains->where('domain', 'moonpik.com');
        if ($theme === 'moonpik') {
            return $query->whereHas('domains', $studio);
        }
        $query->whereDoesntHave('domains', $studio);

        $profiles = SectorCatalog::PROFILES;
        $catalog = SectorThemeCatalog::THEMES;
        $profileColumn = 'data->sector_profile';
        $styleColumn = 'data->sector_style';
        $knownCodes = [...array_keys($catalog), ...array_column($catalog, 'renderer')];
        $usesDefault = fn (Builder $sites) => $sites->whereNull($styleColumn)->orWhereNotIn($styleColumn, $knownCodes);

        if (isset($catalog[$theme])) {
            $defaultProfiles = array_keys(array_filter($profiles, fn (array $profile) => ($profile['style'] ?? null) === $theme));

            return $query->whereIn($profileColumn, array_keys($profiles))
                ->where(fn (Builder $sites) => $sites->whereIn($styleColumn, [$theme, $catalog[$theme]['renderer']])
                    ->orWhere(fn (Builder $defaults) => $defaults->whereIn($profileColumn, $defaultProfiles)->where($usesDefault)));
        }

        $profilesWithoutDefault = array_keys(array_filter($profiles, fn (array $profile) => ! isset($profile['style'])));

        return $query->where('theme', $theme)
            ->where(fn (Builder $sites) => $sites->whereNull($profileColumn)->orWhereNotIn($profileColumn, array_keys($profiles))
                ->orWhere(fn (Builder $defaults) => $defaults->whereIn($profileColumn, $profilesWithoutDefault)->where($usesDefault)));
    }

    public static function websiteUrl(Tenant $tenant, string $path = ''): ?string
    {
        $domain = $tenant->domains->first()?->domain;

        return filled($domain) ? "https://{$domain}{$path}" : null;
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTenants::route('/'),
            'create' => CreateTenant::route('/create'),
            'edit' => EditTenant::route('/{record}/edit'),
        ];
    }
}
