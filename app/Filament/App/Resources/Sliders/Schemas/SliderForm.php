<?php

namespace App\Filament\App\Resources\Sliders\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema; 

class SliderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Vitrin düzeni')
                    ->description('Görsellerin ana sayfada nasıl yerleşeceğini seçin.')
                    ->schema([
                        Radio::make('slider_model')
                            ->label('Görünüm')
                            ->options([
                                'full_width' => 'Tam genişlik',
                                'split_layout' => 'Bölünmüş',
                            ])
                            ->descriptions([
                                'full_width' => 'Tam genişlikte büyük görseller. Başlık, alt metin ve buton alanları ile kullanılır.',
                                'split_layout' => 'Solda büyük kayan görsel, sağda iki sabit görsel ve açıklama alanları ile kullanılır.',
                            ])
                            ->columns(2)
                            ->live()
                            ->required(),
                    ])
                    ->columnSpanFull(),
                
                // ==========================================
                // MODEL 1: TAM GENISLIK SLIDER
                // ==========================================
                Section::make('Vitrin görselleri ve metinleri')
                    ->description('Tam genişlik vitrin için görsellerinizi ve içeriklerinizi ekleyin. + butonuna basarak yeni görsel ekleyebilirsiniz.')
                    ->visible(fn (Get $get) => $get('slider_model') === 'full_width')
                    ->schema([
                        Repeater::make('slides')
                            ->label('')
                            ->schema([
                                FileUpload::make('image')
                                    ->label('Vitrin görseli')
                                    ->helperText('Görsel otomatik olarak 1920x900 boyutuna optimize edilecektir.')
                                    ->image()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(5120)
                                    ->imageResizeMode('cover')
                                    ->imageCropAspectRatio('16:9')
                                    ->imageResizeTargetWidth('1920')
                                    ->imageResizeTargetHeight('900')
                                    ->fetchFileInformation(false)
                                    ->directory('sliders')
                                    ->disk('public')
                                    ->visibility('public')
                                    ->required()
                                    ->columnSpanFull(),

                                TextInput::make('title')
                                    ->label('Ana Başlık')
                                    ->helperText('Boş bırakılırsa görsel üstünde başlık gösterilmez.')
                                    ->columnSpanFull(),

                                TextInput::make('subtitle')
                                    ->label('Alt Metin / İçerik')
                                    ->helperText('Boş bırakılırsa alt metin gösterilmez.')
                                    ->columnSpanFull(),

                                TextInput::make('button_text')
                                    ->label('Buton Yazısı')
                                    ->placeholder('Örn: Başlayın, İncele, Detaylar'),

                                TextInput::make('button_url')
                                    ->label('Buton Linki')
                                    ->url()
                                    ->placeholder('Örn: https://example.com'),
                            ])
                            ->defaultItems(1)
                            ->minItems(1)
                            ->maxItems(10)
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (?array $state): string => 
                                !empty($state['title'] ?? null) ? $state['title'] : 'Slide')
                            ->addActionLabel('+ Yeni Slide Ekle')
                            ->columns(2),
                    ])
                    ->columnSpanFull()
                    ->collapsible(),
                
                // ==========================================
                // MODEL 2: SPLIT LAYOUT (Sol Kayar + Sag Sabit)
                // ==========================================
                Section::make('Soldaki kayan görseller')
                    ->description('Solda görünecek kayan görsel görsellerinizi ekleyin. + butonuna basarak yeni görsel ekleyebilirsiniz.')
                    ->visible(fn (Get $get) => $get('slider_model') === 'split_layout')
                    ->schema([
                        Repeater::make('slides')
                            ->label('')
                            ->schema([
                                FileUpload::make('image')
                                    ->label('Sol Büyük Görsel')
                                    ->helperText('Görsel otomatik olarak 1920x900 boyutuna optimize edilecektir.')
                                    ->image()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(5120)
                                    ->imageResizeMode('cover')
                                    ->imageCropAspectRatio('16:9')
                                    ->imageResizeTargetWidth('1920')
                                    ->imageResizeTargetHeight('900')
                                    ->fetchFileInformation(false)
                                    ->directory('sliders')
                                    ->disk('public')
                                    ->visibility('public')
                                    ->required()
                                    ->columnSpanFull(),

                                TextInput::make('title')
                                    ->label('Ana Başlık')
                                    ->helperText('Boş bırakılırsa başlık gösterilmez.')
                                    ->columnSpanFull(),

                                TextInput::make('subtitle')
                                    ->label('Alt Metin / İçerik')
                                    ->helperText('Boş bırakılırsa alt metin gösterilmez.')
                                    ->columnSpanFull(),
                            ])
                            ->defaultItems(1)
                            ->minItems(1)
                            ->maxItems(10)
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (?array $state): string => 
                                !empty($state['title'] ?? null) ? $state['title'] : 'Slide')
                            ->addActionLabel('+ Yeni Slide Ekle')
                            ->columns(1),
                    ])
                    ->columnSpanFull()
                    ->collapsible(),

                Section::make('Sağ Taraf - Sabit Görseller')
                    ->description('Sağ tarafta sabit olarak görünecek üst ve alt görselleri yükleyin.')
                    ->visible(fn (Get $get) => $get('slider_model') === 'split_layout')
                    ->schema([
                        FileUpload::make('right_top_image')
                            ->label('Sağ Üst Sabit Görsel')
                            ->helperText('Görsel otomatik olarak 900x450 boyutuna optimize edilecektir.')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(5120)
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('2:1')
                            ->imageResizeTargetWidth('900')
                            ->imageResizeTargetHeight('450')
                            ->fetchFileInformation(false)
                            ->directory('sliders')
                            ->disk('public')
                            ->visibility('public')
                            ->columnSpanFull(),

                        TextInput::make('right_top_caption')
                            ->label('Sağ Üst Görsel Altı Slogan')
                            ->helperText('Boş ise slogan gösterilmez.')
                            ->columnSpanFull(),

                        FileUpload::make('right_bottom_image')
                            ->label('Sağ Alt Sabit Görsel')
                            ->helperText('Görsel otomatik olarak 900x450 boyutuna optimize edilecektir.')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(5120)
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('2:1')
                            ->imageResizeTargetWidth('900')
                            ->imageResizeTargetHeight('450')
                            ->fetchFileInformation(false)
                            ->directory('sliders')
                            ->disk('public')
                            ->visibility('public')
                            ->columnSpanFull(),

                        TextInput::make('right_bottom_caption')
                            ->label('Sağ Alt Görsel Altı Slogan')
                            ->helperText('Boş ise slogan gösterilmez.')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull()
                    ->collapsible(),

                Section::make('Yayın Ayarları')
                    ->description('Vitrini yayından kaldırdığınızda görselleriniz korunur.')
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Vitrin yayında')
                            ->helperText('Aktif edilirse anasayfada görünür.')
                            ->default(true),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
