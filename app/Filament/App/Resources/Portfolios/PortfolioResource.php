<?php

namespace App\Filament\App\Resources\Portfolios;

use App\Filament\Traits\HasPackageModule;
use App\Models\Portfolio;
use App\Support\MoonPikStudio;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Illuminate\Support\Str;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;

class PortfolioResource extends Resource
{
    use HasPackageModule;

    protected static ?string $packageModule = 'portfolios';
    protected static ?string $model = Portfolio::class;

    protected static ?string $modelLabel = 'Proje';
    protected static ?string $pluralModelLabel = 'Projeler';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedViewfinderCircle;

    protected static ?int $navigationSort = 50;

    public static function getNavigationLabel(): string
    {
        return MoonPikStudio::active() ? 'Referanslar' : 'Projeler';
    }

    public static function getPluralModelLabel(): string
    {
        return static::getNavigationLabel();
    }

    public static function getPluralLabel(): string
    {
        return MoonPikStudio::active() ? 'Referanslar' : 'Projeler';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'İçerik';
    }

    public static function form(Schema $schema): Schema
    {
        $studio = MoonPikStudio::active();

        return $schema
            ->components([
                Section::make('Proje Detayları')
                    ->schema([
                        TextInput::make('title')
                            ->label('Proje Adı')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set, string $operation) use ($studio) {
                                if ($studio && $operation === 'create') {
                                    $set('slug', Str::slug((string) $state));
                                }
                            }),

                        TextInput::make('slug')->label('Sayfa adresi')->visible($studio)
                            ->prefix('/projeler/')->required()->maxLength(180)
                            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                            ->unique(ignoreRecord: true)->readOnlyOn('edit')
                            ->helperText('Kayıttan sonra bağlantı sabit kalır.'),

                        Textarea::make('description')
                            ->label($studio ? 'Kartta ve proje girişinde gösterilecek özet' : 'Proje açıklaması')
                            ->maxLength($studio ? 1800 : null)
                            ->rows(4)
                            ->columnSpanFull(),

                        TextInput::make('story.industry')->label('Sektör')->visible($studio)->maxLength(100),
                        TextInput::make('story.platform')->label('Platform veya hizmet')->visible($studio)
                            ->placeholder('Web, iOS, Android')->maxLength(100),
                        \Filament\Forms\Components\Select::make('story.status')->label('Proje aşaması')->visible($studio)
                            ->options(['live' => 'Yayında', 'soon' => 'Geliştirme aşamasında · Çok yakında'])->placeholder('Durum etiketi kullanma'),
                        TextInput::make('story.website')->label('Ürün bağlantısı')->visible($studio)
                            ->url()->startsWith('https://')->maxLength(512),
                    ])->columns(2)->columnSpanFull(),

                Section::make('Proje hikâyesi')->visible($studio)->columnSpanFull()
                    ->description('Her başlık ve metin sayfada ayrı bir bölüm olur. Bölümleri taşıyabilir veya kaldırabilirsiniz.')
                    ->schema([
                        Repeater::make('story.chapters')->hiddenLabel()
                            ->default([])->maxItems(8)->reorderableWithButtons()
                            ->addActionLabel('Bölüm ekle')->collapsible()
                            ->itemLabel(fn (array $state) => $state['heading'] ?? 'Yeni bölüm')
                            ->schema([
                                TextInput::make('heading')->label('Bölüm başlığı')
                                    ->placeholder('İhtiyaç, çözüm veya sonuç')->required()->maxLength(120),
                                Textarea::make('body')->label('Bölüm metni')->rows(4)->maxLength(1300)->required(),
                            ]),
                    ]),
                Section::make('Görseller ve yayın')->columnSpanFull()
                    ->schema([
                        FileUpload::make('featured_image')
                            ->label('Ana Görsel (800x600)')
                            ->image()->disk('public')->visibility('public')->maxSize(6144)
                            ->acceptedFileTypes(['image/webp', 'image/jpeg', 'image/png'])
                            ->directory('portfolios')
                            ->imageEditor()
                            ->imageResizeMode('cover')
                            ->imageResizeTargetWidth('800')
                            ->imageResizeTargetHeight('600')
                            ->helperText('Proje kartında görünecek ana görsel.')
                            ->columnSpanFull(),

                        FileUpload::make('images')
                            ->label('Proje Galeri Görselleri')
                            ->image()->disk('public')->visibility('public')->maxSize(6144)
                            ->acceptedFileTypes(['image/webp', 'image/jpeg', 'image/png'])
                            ->multiple()
                            ->directory('portfolios/gallery')
                            ->imageEditor()
                            ->maxFiles(10)
                            ->reorderable()
                            ->helperText('En fazla 10 görsel ekleyin. Gösterim sırasını sürükleyerek değiştirin.')
                            ->columnSpanFull(),

                        TextInput::make('order')
                            ->label('Sıralama')
                            ->numeric()
                            ->default(0)
                            ->helperText('Küçük sayılar önce görünür.'),

                        \App\Filament\App\Forms\PublicationFields::time(),
                        Toggle::make('is_active')
                            ->label('Yayın izni')
                            ->helperText($studio ? 'Kapalıyken proje sayfası dahil hiçbir yerde yayımlanmaz.' : null)
                            ->default(! $studio),
                    ])
                    ->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('featured_image')
                    ->label('Görsel')
                    ->square()
                    ->size(56),

                TextColumn::make('title')
                    ->label('Proje Adı')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('description')
                    ->label('Açıklama')
                    ->limit(50),

                TextColumn::make('order')
                    ->label('Sıra')
                    ->sortable(),

                \App\Filament\App\Forms\PublicationFields::status('is_active'),

                TextColumn::make('created_at')
                    ->label('Tarih')
                    ->dateTime('d.m.Y')
                    ->sortable(),
            ])
            ->defaultSort('order', 'asc')
            ->actions([
                Action::make('visit')->label('Sayfayı aç')->icon('heroicon-o-arrow-up-right')
                    ->visible(fn (Portfolio $record) => $record->visibleNow() && MoonPikStudio::active())
                    ->url(fn (Portfolio $record) => url('/projeler/'.$record->slug))->openUrlInNewTab(),
                EditAction::make()->label('Düzenle')->button(),
                DeleteAction::make()->label('Sil')->button(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPortfolios::route('/'),
            'create' => Pages\CreatePortfolio::route('/create'),
            'edit' => Pages\EditPortfolio::route('/{record}/edit'),
        ];
    }
}
