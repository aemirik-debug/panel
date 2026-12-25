<?php

namespace App\Filament\App\Resources\Sliders\Schemas;

use App\Filament\App\Resources\CustomPages\CustomPageResource;
use App\Filament\App\Resources\Settings\SettingResource;
use App\Models\Slider;
use App\Support\SiteTheme;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class SliderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            View::make('filament.app.components.editor-banner')
                ->viewData([
                    'label' => 'Vitrin ve slaytlar',
                    'heading' => 'Ana Sayfa ve Slayt Düzenleyici',
                    'description' => 'Slaytlarınızı ekleyin, yayın sırasını belirleyin ve değişiklikleri önizleyin.',
                    'links' => array_filter([
                        'Ana sayfa bölümleri' => SettingResource::canAccess()
                            ? SettingResource::getUrl('index', ['ayar-sekmesi' => 'anasayfa']) : null,
                        'Sayfalar ve menüler' => CustomPageResource::canAccess() ? CustomPageResource::getUrl() : null,
                    ]),
                ])
                ->columnSpanFull(),

            Section::make('Vitrin düzeni ve yayını')
                ->schema([
                    Radio::make('slider_model')
                        ->label('Vitrin biçimi')
                        ->options(['full_width' => 'Tam genişlik', 'split_layout' => 'Bölünmüş'])
                        ->columns(2)
                        ->default('full_width')
                        ->live()
                        ->required(),
                    Toggle::make('is_active')
                        ->label('Vitrin yayında')
                        ->helperText('Vitrin kapalıysa bütün slaytları saklanır ve ziyaretçilerden gizlenir.')
                        ->default(true),
                ])
                ->columns(['md' => 2])
                ->collapsible()
                ->collapsed()
                ->persistCollapsed()
                ->columnSpanFull(),

            Repeater::make('slides')
                ->label('Slaytlar')
                ->hiddenLabel()
                ->view('filament.app.components.slider-editor')
                ->schema([
                    TextInput::make('eyebrow')->label('Üst rozet / etiket')->maxLength(90),
                    TextInput::make('nav_label')->label('Kart menüsündeki kısa ad')->maxLength(36),
                    self::image('image', 'Arka plan görseli', '16:9', 1920, 1080)->required()->columnSpanFull(),
                    TextInput::make('title')->label('Ana başlık')->maxLength(255)->columnSpanFull(),
                    Textarea::make('subtitle')->label('Kısa açıklama')->maxLength(255)->rows(2)->columnSpanFull(),
                    TextInput::make('button_text')->label('Birincil buton metni')->maxLength(100),
                    self::link('button_url', 'Birincil buton bağlantısı'),
                    TextInput::make('secondary_button_text')->label('İkincil buton metni')->maxLength(100),
                    self::link('secondary_button_url', 'İkincil buton bağlantısı'),
                    Toggle::make('is_active')->label('Slayt yayında')->default(true),
                ])
                ->columns(['md' => 2])
                ->defaultItems(1)
                ->minItems(1)
                ->maxItems(10)
                ->reorderableWithButtons()
                ->addActionLabel('Yeni slayt ekle')
                ->addAction(fn (Action $action): Action => $action->icon('heroicon-o-plus')->color('primary')
                    ->after(function (Repeater $component): void {
                        $component->getLivewire()->dispatch('moonpik-slide-added', key: (string) array_key_last($component->getRawState()));
                    }))
                ->deleteAction(fn (Action $action): Action => $action->label('Slaytı kaldır')->requiresConfirmation())
                ->columnSpanFull(),

            Section::make('Sağ taraftaki sabit görseller')
                ->description('Bölünmüş vitrinde kayan slaytların yanında görünür.')
                ->visible(fn (Get $get): bool => $get('slider_model') === 'split_layout')
                ->schema([
                    self::image('right_top_image', 'Sağ üst görsel', '2:1', 900, 450),
                    self::image('right_bottom_image', 'Sağ alt görsel', '2:1', 900, 450),
                    TextInput::make('right_top_caption')->label('Sağ üst görsel metni')->maxLength(255),
                    TextInput::make('right_bottom_caption')->label('Sağ alt görsel metni')->maxLength(255),
                ])
                ->columns(['md' => 2])
                ->columnSpanFull()
                ->collapsible(),
        ]);
    }

    private static function link(string $name, string $label): TextInput
    {
        return TextInput::make($name)->label($label)->placeholder('/iletisim')->maxLength(255)
            ->rule(fn (): Closure => function (string $attribute, mixed $value, Closure $fail): void {
                if (! is_string($value) || ! SiteTheme::safeLink($value)) {
                    $fail('Geçerli bir site içi yol veya HTTP(S) adresi girin.');
                }
            });
    }

    private static function image(string $name, string $label, string $ratio, int $width, int $height): FileUpload
    {
        return FileUpload::make($name)->label($label)->image()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(5120)
            ->imageResizeMode('cover')->imageCropAspectRatio($ratio)
            ->imageResizeTargetWidth((string) $width)->imageResizeTargetHeight((string) $height)
            ->fetchFileInformation(false)->directory('sliders')->disk('public')->visibility('public')
            ->preventFilePathTampering(allowFilePathUsing: $name === 'image'
                ? fn (?Slider $record, string $file): bool => $record !== null && in_array($file, array_column($record->orderedSlides(), 'image'), true)
                : null)
            ->live();
    }
}
