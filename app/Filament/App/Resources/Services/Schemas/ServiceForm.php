<?php

namespace App\Filament\App\Resources\Services\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use App\Filament\App\Forms\PhotoUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Illuminate\Support\Str;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        $studio = \App\Support\MoonPikStudio::active();

        return $schema
            ->components([

                // ÜST KISIM → Temel Bilgiler + Görsel
                Grid::make(2)
                    ->columnSpanFull()
                    ->schema([

                        Section::make('Temel Bilgiler')
                            ->schema([

                                TextInput::make('title')
                                    ->label('Hizmet adı')
                                    ->placeholder('Örneğin Kombi bakımı')
                                    ->maxLength(180)
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn ($state, callable $set, string $operation) =>
                                        $operation === 'create' ? $set('slug', Str::slug((string) $state, '-', 'tr')) : null
                                    ),

                                TextInput::make('slug')
                                    ->label('Sayfa adresi')
                                    ->required()
                                    ->unique(\App\Models\Service::class, 'slug', ignoreRecord: true)
                                    ->prefix('/servis/')->readOnlyOn('edit')
                                    ->helperText('Hizmet adından oluşur. Yeni kayıtta gerekirse değiştirebilirsiniz.')
                                    ->maxLength(255)->rules(fn (string $operation) => $operation === 'create' ? ['regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'] : [])
                                    ->validationMessages(['unique' => 'Bu adres kullanılıyor. Adresin sonuna kısa bir kelime ekleyin.', 'regex' => 'Küçük harf, rakam ve kısa çizgi kullanın. Örneğin kombi-bakimi.']),
                            ]),

                        Section::make('Görsel')
                            ->schema([

                                PhotoUpload::framed('image', 800, 600)
                                    ->label('Hizmet Görseli')
                                    ->maxSize(5120)
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->directory('services')
                                    ->disk('public'),
                            ]),
                    ]),

                // Açıklamalar → TAM GENİŞLİK
                Section::make('Açıklamalar')
                    ->columnSpanFull()
                    ->schema([

                        Textarea::make('short_description')
                            ->label('Kısa açıklama')->helperText('Hizmet listesinde görünen bir veya iki cümle yazın.')
                            ->rows(2),

                        RichEditor::make('description')
                            ->label('Detaylı Açıklama')
                            ->toolbarButtons([
                                'bold','italic','link','bulletList',
                                'orderedList','h2','h3',
                                'attachFiles',
                                'undo','redo'
                            ])
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('rich-editor/services')
                            ->fileAttachmentsVisibility('public')
                            ->columnSpanFull(),
                    ]),

                // İkon & Ayarlar → TAM GENİŞLİK
                Section::make('Görünüm ve yayın')
                    ->columnSpanFull()
                    ->schema([

                        Grid::make(3)->schema([

                            Select::make('icon')
                                ->label($studio ? 'Hizmet grubu' : 'Hizmet ikonu')
                                ->searchable()
                                ->preload()
                                ->native(false)
                                ->options($studio ? collect(array_keys(\App\Support\MoonPikStudio::GROUPS))->mapWithKeys(fn ($k) => [$k => $k])->all() : [
                                    'bi bi-code-slash' => 'Yazılım',
                                    'bi bi-bag' => 'Tekstil',
                                    'bi bi-building' => 'İnşaat',
                                    'bi bi-heart-pulse' => 'Sağlık',
                                    'bi bi-truck' => 'Lojistik',
                                    'bi bi-cup-hot' => 'Restoran',
                                    'bi bi-shop' => 'Mağaza',
                                    'bi bi-graph-up-arrow' => 'Danışmanlık',
                                ]),

                            TextInput::make('order')
                                ->label('Gösterim sırası')->helperText('Küçük sayı önce görünür.')
                                ->numeric()
                                ->default(0),

                            Toggle::make('is_active')
                                ->label('Yayında mı?')
                                ->default(true),
                        ]),
                    ]),

                // SEO
                Section::make('Arama sonuçları (isteğe bağlı)')
                    ->collapsed()
                    ->columnSpanFull()
                    ->schema([

                        TextInput::make('meta_title')
                            ->label('SEO Başlığı'),

                        Textarea::make('meta_description')
                            ->label('SEO Açıklaması')
                            ->rows(2),
                    ]),
            ]);
    }
}
