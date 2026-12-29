<?php

namespace App\Filament\App\Resources\Menus\Schemas;

use App\Models\Menu;
use App\Models\Page;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Illuminate\Support\Str;

class MenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Menü Yapısı')
                    ->description('Üst menü için hazır bir başlık seçin. Alt menü istiyorsanız altında görüneceği başlığı da seçin.')
                    ->schema([
                        Select::make('suggestion')->label('Hazır başlık seçin')->placeholder('Özel başlık yazacağım')
                            ->options(fn () => \App\Support\MenuSetup::options())->searchable()->live()->dehydrated(false)
                            ->helperText('Adı ve bağlantısı otomatik gelir. İsterseniz adını değiştirebilirsiniz.')->columnSpanFull()
                            ->afterStateUpdated(function (Set $set, ?string $state): void {
                                $row = \App\Support\MenuSetup::destinations()[$state] ?? null;
                                if (! $row) {
                                    return;
                                }
                                foreach ($row as $key=>$value) {
                                    $set($key,$value);
                                }
                                $set('meta_title', Str::limit($row['title'],60,''));
                            }),
                        Select::make('parent_id')
                            ->label('Altında görüneceği başlık (isteğe bağlı)')
                            ->options(fn (?Menu $record) =>
                                Menu::whereNull('parent_id')
                                    ->when($record, fn ($query) => $query->whereKeyNot($record->getKey()))
                                    ->orderBy('order')
                                    ->pluck('title', 'id')
                            )
                            ->searchable()
                            ->nullable()
                            ->placeholder('Üst menüde göster')
                            ->helperText('Eğer bu menüyü başka bir menünün altında göstermek istiyorsanız, o menüyü seçin.'),

                        TextInput::make('title')
                            ->label('Menüde görünecek ad')
                            ->placeholder('Örn: Hakkımızda, Hizmetler, İletişim')
                            ->default(fn () => Menu::query()->exists() ? null : 'Ana sayfa')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, ?string $state) {
                                if ($state) {
                                    $set('slug', Str::slug($state));
                                    $set('meta_title', $state);
                                }
                            })
                            ->helperText('Menü başlığı sayfada görünecek metindir. Kısa ve özlü tutun.'),

                        Select::make('menu_type')
                            ->label('Nereye götürsün?')
                            ->options([
                                'home' => 'Ana Sayfa',
                                'about' => 'Hakkımızda',
                                'services' => 'Hizmetler',
                                'references' => 'Referanslar',
                                'portfolio' => 'Projeler',
                                'blog' => 'Blog',
                                'contact' => 'İletişim',
                                'custom_page' => 'Hazırladığım bir sayfa',
                                'custom_url' => 'Kendim bağlantı gireceğim',
                            ])
                            ->default(fn () => Menu::query()->exists() ? 'custom_url' : 'home')
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Set $set, ?string $state): void {
                                if ($state === 'custom_page') {
                                    $set('url', null);

                                    return;
                                }

                                if ($state === 'custom_url') {
                                    $set('page_id', null);
                                    $set('url', null);
                                    return;
                                }

                                $route = Menu::routeByMenuType((string) $state);

                                if (filled($route)) {
                                    $set('page_id', null);
                                    $set('url', $route);
                                }
                            })
                            ->helperText('Hazır bir bölüm seçerseniz adresi biz doldururuz.'),

                        TextInput::make('order')
                            ->label('Menü sırası')
                            ->numeric()
                            ->default(fn () => Menu::query()->exists() ? ((int) Menu::query()->max('order') + 1) : 0)
                            ->minValue(0)
                            ->helperText('Küçükten büyüğe sıralanır. Örn: 1, 2, 3...'),

                    ])->columns(2),

                Section::make('Bağlantı ayarları')
                    ->visible(fn (Get $get) => in_array($get('menu_type'), ['custom_url','custom_page'], true))
                    ->description('Hazır bir sayfa seçin veya bağlantıyı kendiniz girin.')
                    ->schema([
                        Select::make('page_id')
                            ->label('Sayfanızı seçin')
                            ->options(Page::where('is_active', true)->orderBy('title')->pluck('title', 'id'))
                            ->searchable()
                            ->nullable()
                            ->visible(fn (Get $get) => $get('menu_type') === 'custom_page')
                            ->dehydratedWhenHidden()
                            ->required(fn (Get $get) => $get('menu_type') === 'custom_page')
                            ->helperText('Yalnızca yayın izni açık sayfalar seçilebilir.')
                            ->live()
                            ->afterStateUpdated(function (Set $set, ?string $state): void {
                                if (filled($state)) {
                                    $page = Page::find($state);
                                    if ($page) {
                                        $set('url', '/' . ltrim($page->slug, '/'));
                                    }
                                }
                            }),

                        TextInput::make('url')
                            ->label('Bağlantı (URL)')
                            ->placeholder('Örn: /hakkimizda veya https://example.com')
                            ->default(fn () => Menu::query()->exists() ? null : '/')
                            ->required(fn (Get $get) => $get('menu_type') === 'custom_url')
                            ->visible(fn (Get $get) => $get('menu_type') === 'custom_url')->dehydratedWhenHidden()
                            ->maxLength(500)
                            ->rules([fn (Get $get) => static function ($attribute, $value, $fail) use ($get): void {
                                if ($get('menu_type') === 'custom_url' && ! \App\Support\SiteTheme::safeLink($value)) {
                                    $fail('Site içi bağlantıya / ile başlayın veya https:// ile başlayan tam bir adres girin.');
                                }
                            }])
                            ->helperText('Kendi siteniz için / ile başlayan adresi, başka bir site için tam bağlantıyı girin.'),

                    ])->columns(2),

                Section::make('Arama sonuçları ve ek bilgiler')->collapsed()
                    ->description('Arama sonuçları için kısa bir başlık ve açıklama yazabilirsiniz.')
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('Arama başlığı')
                            ->placeholder('Otomatik doldurulur')
                            ->maxLength(60)
                            ->helperText('Arama motorlarında gösterilecek başlık. 30-60 karakter idealdir.'),

                        Textarea::make('meta_description')
                            ->label('Arama açıklaması')
                            ->placeholder('Bu menü sayfasının kısa açıklaması.')
                            ->maxLength(160)
                            ->helperText('Arama motorlarında gösterilecek açıklama. 120-160 karakter idealdir.')
                            ->rows(3),

                        Textarea::make('description')
                            ->label('Menü Açıklaması')
                            ->placeholder('İsteğe bağlı.')
                            ->helperText('Bu alana bağlantıyı açıklayan kısa bir metin yazabilirsiniz.')
                            ->rows(3),

                        TextInput::make('icon')
                            ->label('Bootstrap Icon')
                            ->placeholder('Örn: arrow-right, star-fill')
                            ->helperText('Bootstrap Icons kullanabilirsiniz. Örn: "bi bi-arrow-right"'),

                    ])->columns(2),

                Section::make('Durum')
                    ->description('Menüyü pasif yaparsanız, web sitesinde görünmez. Yalnızca yönetim panelinde görülür.')
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Bu menüyü web sitesinde göster')
                            ->default(true)
                            ->inline(false),

                    ])->columns(1),
            ]);
    }
}
