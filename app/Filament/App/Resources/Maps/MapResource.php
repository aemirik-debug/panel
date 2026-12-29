<?php

namespace App\Filament\App\Resources\Maps; 

use App\Filament\App\Resources\Maps\Pages;
use App\Filament\Traits\HasPackageModule;
use App\Models\Map;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;

class MapResource extends Resource
{
    use HasPackageModule;

    protected static ?string $packageModule = 'maps';
    protected static ?string $model = Map::class;

    protected static ?string $modelLabel = 'Harita';
    protected static ?string $pluralModelLabel = 'Haritalar';

    // Menü için şık bir harita/konum ikonu
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    public static function getNavigationLabel(): string
    {
        return 'Haritalar';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Ayarlar';
    }

    protected static ?int $navigationSort = 20;

    public static function getPluralLabel(): string
    {
        return 'Haritalar';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Harita Detayları')
                    ->description('Konumu göstermek için açık adresi yazmanız yeterli.')
                    ->schema([
                        Select::make('page')
                            ->label('Nerede görünsün?')->default('iletisim')
                            ->options([
                                'iletisim' => 'İletişim Sayfası',
                                'footer' => 'Sayfanın altı',
                            ])
                            ->required()
                            ->native(false)
                            ->helperText('İletişim sayfasına en fazla 6, alt bilgiye 1 harita ekleyebilirsiniz.'),

                        TextInput::make('title')
                            ->label('Şube veya ofis adı')->placeholder('Örneğin Merkez ofis')
                            ->required()
                            ->maxLength(255),

                        Textarea::make('iframe_code')
                            ->label('Açık adres veya harita bağlantısı')
                            ->required()->rows(3)->maxLength(8000)
                            ->formatStateUsing(fn ($state) => \App\Support\MapLocation::editable($state))
                            ->rules([fn () => static function (string $attribute, $value, $fail): void {
                                if (! is_string($value) || ! \App\Support\MapLocation::embed($value)) {
                                    $fail('Açık adresi şehirle birlikte yazın veya Google Haritalar’dan tam konum bağlantısını yapıştırın.');
                                }
                            }])
                            ->dehydrateStateUsing(fn ($state) => \App\Support\MapLocation::embed($state))
                            ->placeholder('Örneğin Yavuz Selim Meydanı, Merkez, Amasya')
                            ->helperText('Google Haritalar yer bağlantısı veya yerleştirme kodu da kullanabilirsiniz. Kısa bağlantı yerine açık adres yazın.')
                            ->columnSpanFull(),

                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('No')->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),

                TextColumn::make('page')
                    ->label('Sayfa')->formatStateUsing(fn ($state) => $state === 'footer' ? 'Alt bilgi' : 'İletişim')
                    ->searchable()
                    ->placeholder('-'),

                TextColumn::make('title')
                    ->label('Harita Adı')
                    ->searchable(),

                ToggleColumn::make('is_active')
                    ->afterStateUpdated(fn ($record) => \App\Support\StudioPublications::saved($record))
                    ->label('Durum'),

                TextColumn::make('created_at')
                    ->label('Ekleme Tarihi')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                SelectFilter::make('page')
                    ->label('Sayfaya Göre Filtrele')
                    ->options(fn () => Map::pluck('page', 'page')->toArray()),
            ])
            ->actions([
                EditAction::make()->label('Düzenle')->button(),
                DeleteAction::make()->label('Sil')->button(),
            ])
            ->bulkActions([
                DeleteBulkAction::make()->label('Seçilileri Sil'),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMaps::route('/'),
            'create' => Pages\CreateMap::route('/create'),
            'edit' => Pages\EditMap::route('/{record}/edit'),
        ];
    }
}
