<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\Pages\CreateTenant;
use App\Filament\Admin\Resources\Pages\EditTenant;
use App\Filament\Admin\Resources\Pages\ListTenants;
use App\Models\Tenant;
use App\Support\MoonPikStudio;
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
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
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
        return $schema
            ->components([
                Tabs::make('Müşteri sitesi')
                    ->columnSpanFull()
                    ->tabs([
                    Tab::make('Müşteri')
                        ->schema([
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
                                ])
                                ->columns(1),
                        ]),

                    Tab::make('Paket ve Görünüm')
                        ->schema([
                            Section::make('Paket ve modüller')
                                ->description('Paket seçiminiz müşterinin panelde göreceği araçları belirler.')
                                ->schema([
                                    Radio::make('package')
                                        ->label('Paket Türü')
                                        ->options([
                                            'baslangic' => 'Başlangıç',
                                            'kurumsal' => 'Kurumsal',
                                            'pro' => 'Pro',
                                        ])
                                        ->descriptions([
                                            'baslangic' => 'Sayfalar, hizmetler, görseller, iletişim ve temel site yönetimi.',
                                            'kurumsal' => 'Başlangıç paketine ek olarak referanslar, projeler, blog, duyurular ve etkinlikler.',
                                            'pro' => 'Kurumsal pakete ek olarak ürün kataloğu ve kategoriler.',
                                        ])
                                        ->default('baslangic')
                                        ->required()
                                        ->reactive()
                                        ->afterStateUpdated(function (Set $set, $state) {
                                            // Paket seçildiğinde modülleri otomatik doldur
                                            $modules = Tenant::getPackageModules($state);
                                            $set('modules', $modules);
                                        }),

                                    Placeholder::make('module_info')
                                        ->label('Pakete dahil modüller')
                                        ->content(function (Get $get) {
                                            $package = $get('package') ?? 'baslangic';
                                            $modules = Tenant::getPackageModules($package);

                                            $moduleLabels = [
                                                'announcements' => 'Duyurular',
                                                'services' => 'Hizmetler',
                                                'contacts' => 'İletişim Formları',
                                                'galleries' => 'Galeriler',
                                                'sliders' => 'Görsel vitrin',
                                                'social_media' => 'Sosyal Medya',
                                                'settings' => 'Site Ayarları',
                                                'menus' => 'Menü Yönetimi',
                                                'posts' => 'Blog/İçerik',
                                                'categories' => 'Ürün Kategorileri',
                                                'comments' => 'Referanslar',
                                                'events' => 'Etkinlikler',
                                                'maps' => 'Haritalar',
                                                'products' => 'Ürünler',
                                                'users' => 'Kullanıcı Yönetimi',
                                                'pages' => 'Sayfalar',
                                                'portfolios' => 'Projeler',
                                            ];

                                            $list = collect($modules)
                                                ->map(fn($m) => $moduleLabels[$m] ?? $m)
                                                ->implode(' • ');

                                            return $list ?: 'Modül seçilmedi';
                                        }),

                                    // Hidden field to store modules array
                                    Hidden::make('modules'),
                                ])
                                ->columns(1),

                            Section::make('Tema ve görünüm')
                                ->schema([
                                    Select::make('theme')
                                        ->label('Web Sitesi Teması')
                                        ->options(fn (?Tenant $record) => $record && MoonPikStudio::active($record)
                                            ? [$record->theme => 'MoonPik Teknoloji']
                                            : SiteTheme::options($record?->theme))
                                        ->disabled(fn (?Tenant $record) => $record && MoonPikStudio::active($record))
                                        ->default(SiteTheme::CORPORATE)
                                        ->required(),

                                    Textarea::make('footer_credit_text')
                                        ->label('Alt bilgi imzası')
                                        ->placeholder('Örnek: MoonPik')
                                        ->helperText('Alt bilgi imzasını Süper Admin düzenler.')
                                        ->rows(2),
                                ])
                                ->columns(1),
                        ]),

                    Tab::make('Alan Adı')
                        ->schema([
                            Section::make('Web sitesinin alan adı')
                                ->schema([
                                    Repeater::make('domains')
                                        ->relationship('domains')
                                        ->schema([
                                            TextInput::make('domain')
                                                ->label('Alan adı')
                                                ->placeholder('ornekfirma.com')
                                                ->helperText('Alan adını girin ve DNS kaydını bu servise yönlendirin.')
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
                        ]),
                    ]),
            ]);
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
                    ->formatStateUsing(fn (string $state, Tenant $record): string => MoonPikStudio::active($record) ? 'MoonPik Teknoloji' : match ($state) {
                        SiteTheme::CORPORATE => 'Modern Kurumsal',
                        SiteTheme::CLASSIC => 'Klasik Kurumsal',
                        default => 'Mevcut tema',
                    })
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
                \Filament\Tables\Filters\SelectFilter::make('theme')->label('Tema')->options(['moonpik' => 'MoonPik Teknoloji'] + SiteTheme::options())
                    ->query(function (Builder $query, array $data): Builder {
                        $theme = $data['value'] ?? null;
                        if (blank($theme)) {
                            return $query;
                        }
                        $studio = fn (Builder $domains) => $domains->where('domain', 'moonpik.com');

                        return $theme === 'moonpik' ? $query->whereHas('domains', $studio)
                            : $query->whereDoesntHave('domains', $studio)->where('theme', $theme);
                    }),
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

    private static function websiteUrl(Tenant $tenant, string $path = ''): ?string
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
