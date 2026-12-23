<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\Pages\CreateTenant;
use App\Filament\Admin\Resources\Pages\EditTenant;
use App\Filament\Admin\Resources\Pages\ListTenants;
use App\Models\Tenant;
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

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $recordTitleAttribute = 'id';

    protected static ?string $navigationLabel = 'Müşteriler';

    protected static string|UnitEnum|null $navigationGroup = 'Müşteri Siteleri';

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
                            Section::make('Müşteri Kimlik Bilgileri')
                                ->schema([
                                    TextInput::make('id')
                                        ->label('Müşteri kodu')
                                        ->disabled(fn ($record) => $record !== null) // Düzenlerken ID değişmesin
                                        ->placeholder('musteri1')
                                        ->helperText('Küçük harf, rakam ve kısa çizgi kullanın. Örnek: ornek-firma')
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
                                ->description('Müşterinize sunmak istediğiniz paketi seçin. Modüller otomatik aktif olacaktır.')
                                ->schema([
                                    Radio::make('package')
                                        ->label('Paket Türü')
                                        ->options([
                                            'baslangic' => '🟢 BAŞLANGIÇ PAKETİ - Temel yönetim modülleri',
                                            'kurumsal' => '🟡 KURUMSAL PAKETİ - Başlangıç + Referans, Proje, Blog, Duyuru, Etkinlik',
                                            'pro' => '🔴 PRO PAKETİ - En üst paket (Kurumsal + Ürünler, Ürün Kategorileri)',
                                        ])
                                        ->descriptions([
                                            'baslangic' => '✓ Menü ✓ Sayfalar ✓ Hizmetler ✓ Slider ✓ Galeri ✓ Form Kayıtları ✓ Harita ✓ Sosyal Medya ✓ Site Ayarları ✓ Yöneticiler',
                                            'kurumsal' => '✓ Başlangıç + ✓ Referanslar ✓ Projeler ✓ Blog ✓ Duyuru ✓ Etkinlik Takvimi',
                                            'pro' => '✓ Kurumsal + ✓ Ürünler ✓ Ürün Kategorileri',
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
                                        ->label('Aktif Olacak Modüller')
                                        ->content(function (Get $get) {
                                            $package = $get('package') ?? 'baslangic';
                                            $modules = Tenant::getPackageModules($package);

                                            $moduleLabels = [
                                                'announcements' => '📣 Duyurular',
                                                'services' => '🛠️ Hizmetler',
                                                'contacts' => '📨 İletişim Formları',
                                                'galleries' => '🖼️ Galeriler',
                                                'sliders' => '🎬 Slider',
                                                'social_media' => '🌐 Sosyal Medya',
                                                'settings' => '⚙️ Site Ayarları',
                                                'menus' => '🧭 Menü Yönetimi',
                                                'posts' => '📝 Blog/İçerik',
                                                'categories' => '📂 Ürün Kategorileri',
                                                'comments' => '💬 Referanslar',
                                                'events' => '📅 Etkinlikler',
                                                'maps' => '🗺️ Haritalar',
                                                'products' => '🛍️ Ürünler',
                                                'users' => '👥 Kullanıcı Yönetimi',
                                                'pages' => '📄 Sayfalar',
                                                'portfolios' => '🗂️ Projeler',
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
                                        ->options([
                                            'theme_1' => '🎨 Modern Kurumsal - (Koyu mavi tonlar, profesyonel)',
                                            'theme_2' => '🎨 Minimalist Ajans - (Temiz, sade çizgiler)',
                                            'theme_3' => '🎨 Kreatif Portfolyo - (Renkli, dinamik)',
                                        ])
                                        ->default('theme_1')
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
                        'kurumsal' => 'warning',
                        'pro', 'profesyonel' => 'danger',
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
                    ->badge()
                    ->color('info'),

                TextColumn::make('theme')
                    ->label('Tema')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'theme_1' => '🎨 Modern',
                        'theme_2' => '🎨 Minimal',
                        'theme_3' => '🎨 Kreatif',
                        default => $state,
                    })
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Kayıt Tarihi')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                //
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
                    DeleteAction::make(),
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
