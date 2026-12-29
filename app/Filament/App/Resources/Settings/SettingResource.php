<?php

namespace App\Filament\App\Resources\Settings;

use App\Filament\App\Resources\Settings\Pages;
use App\Filament\App\Resources\Sliders\SliderResource;
use App\Filament\Traits\HasPackageModule;
use App\Models\Setting;
use App\Support\MoonPikStudio;
use App\Support\SectorCatalog;
use Filament\Forms\Components\ColorPicker;
use App\Filament\App\Forms\PhotoUpload;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class SettingResource extends Resource
{
    use HasPackageModule;

    protected static ?string $packageModule = 'settings';

    protected static ?string $model = Setting::class;

    protected static ?string $modelLabel = 'Site ayarları';
    protected static ?string $pluralModelLabel = 'Site ayarları';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?int $navigationSort = 100;

    public static function getNavigationGroup(): ?string
    {
        return 'Ayarlar';
    }

    public static function getNavigationLabel(): string
    {
        return 'Site Ayarları';
    }

    public static function canCreate(): bool
    {
        return ! Setting::exists();
    }

    public static function form(Schema $schema): Schema
    {
        $studio = MoonPikStudio::active();
        $preset = SectorCatalog::PROFILES[tenant()?->sectorProfile()] ?? null;
        $sectorSections = $preset ? SectorCatalog::homeSections(tenant()) : [];

        return $schema
            ->components([
                Tabs::make('Site Ayarları')
                    ->persistTabInQueryString('ayar-sekmesi')
                    ->tabs([
                        Tab::make('Genel')->icon('heroicon-o-building-office')
                            ->schema([
                                Section::make('Temel Bilgiler')
                                    ->description('Sitede görünecek adınızı ve size ulaşılabilecek iletişim bilgilerini girin.')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('site_name')->default($studio ? MoonPikStudio::COPY['site_name'] : null)
                                                ->label('Site adı')
                                                ->required()
                                                ->maxLength(255),

                                            TextInput::make('phone')
                                                ->label('Telefon')
                                                ->tel()
                                                ->maxLength(30),

                                            TextInput::make('email')
                                                ->label('E-Posta')
                                                ->email()
                                                ->maxLength(255),

                                            TextInput::make('address')
                                                ->label('Adres')
                                                ->maxLength(255)
                                                ->columnSpanFull(),
                                        ]),
                                    ]),

                                Section::make('Logo ve sekme simgesi')
                                    ->description('Logo sitede, küçük simge tarayıcı sekmesinde görünür.')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            PhotoUpload::framed('logo', 400, 200, fit: true)
                                                ->label('Logo')
                                                ->maxSize(2048)
                                                ->disk('public')
                                                ->directory('settings')
                                                ->visibility('public')
                                                ->preventFilePathTampering()
                                                ->fetchFileInformation(false)
                                                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp']),

                                            FileUpload::make('favicon')
                                                ->label('Sekme simgesi')
                                                ->helperText('En fazla 512 KB. Kare bir PNG veya ICO seçin.')
                                                ->image()
                                                ->imageResizeMode('contain')
                                                ->imageResizeTargetWidth('64')
                                                ->imageResizeTargetHeight('64')
                                                ->maxSize(512)
                                                ->disk('public')
                                                ->directory('settings')
                                                ->visibility('public')
                                                ->preventFilePathTampering()
                                                ->fetchFileInformation(false)
                                                ->acceptedFileTypes(['image/png', 'image/x-icon', 'image/vnd.microsoft.icon']),
                                        ]),
                                    ]),

                                Section::make('Genel iletişim formu bildirimleri')
                                    ->schema([
                                        Toggle::make('send_contact_notifications')
                                            ->label('Yeni mesajları e-posta ile bildir')
                                            ->default(false)
                                            ->live()
                                            ->inline(false),

                                        TextInput::make('contact_notification_email')
                                            ->label('Bildirim adresi')
                                            ->email()
                                            ->maxLength(255)
                                            ->placeholder('ornek@firma.com')
                                            ->visible(fn (Get $get) => (bool) $get('send_contact_notifications'))
                                            ->required(fn (Get $get) => (bool) $get('send_contact_notifications'))
                                            ->helperText('Ziyaretçi mesajlarının bir kopyası bu adrese gönderilir.'),
                                    ]),
                            ]),

                        Tab::make('Ana Sayfa')->key('anasayfa')->icon('heroicon-o-home')
                            ->schema([
                                View::make('filament.app.components.editor-banner')->viewData(fn (): array => [
                                    'label' => 'Ana sayfa düzeni',
                                    'heading' => $studio ? 'Ana Sayfa Vitrini' : 'Ana Sayfa Bölümleri',
                                    'description' => 'Açılış içeriğini ve bölümlerin ziyaretçiye gösterim sırasını yönetin.',
                                    'links' => ! $studio && SliderResource::canAccess() ? ['Slaytları düzenle' => SliderResource::editorUrl()] : [],
                                ]),
                                Section::make('Ana sayfa proje vitrini')
                                    ->description('MoonPik ana sayfasında gösterilecek projeleri seçin ve gösterim sırasına dizin. Taslak projeler sitede görünmez.')
                                    ->visible($studio)
                                    ->schema([
                                        Repeater::make('presentation.showcase_order')->label('Vitrin sırası')
                                            ->simple(Select::make('project')->label('Proje')->options(MoonPikStudio::showcaseOptions())->required()
                                                ->disableOptionsWhenSelectedInSiblingRepeaterItems())
                                            ->default(MoonPikStudio::showcaseOrder(null))
                                            ->reorderableWithDragAndDrop()->reorderableWithButtons()
                                            ->minItems(1)->maxItems(count(MoonPikStudio::showcaseOptions()))
                                            ->addActionLabel('Vitrine proje ekle'),
                                    ]),
                                Section::make('İlk görünen alan')
                                    ->description($studio ? 'MoonPik açılışını buradan düzenleyin. Kapak yüklemezseniz ay manzarası kullanılır.' : 'Açılış başlığını, kapak görselini ve ana düğmeyi düzenleyin.')
                                    ->collapsible()
                                    ->schema([
                                        TextInput::make('presentation.hero_kicker')->label('Başlığın üstündeki kısa satır')->maxLength(120)
                                            ->visible($preset !== null)->columnSpanFull(),
                                        TextInput::make('hero_title')->default($studio ? MoonPikStudio::COPY['hero_title'] : null)->placeholder($preset['title'] ?? null)->label('Ana başlık')->maxLength(255)->columnSpanFull(),
                                        Textarea::make('hero_subtitle')->default($studio ? MoonPikStudio::COPY['hero_subtitle'] : null)->placeholder($preset['intro'] ?? null)->label('Kısa tanıtım')->rows(3)->columnSpanFull(),
                                        TextInput::make('hero_button_text')->default($studio ? MoonPikStudio::COPY['hero_button_text'] : null)->label('Düğme metni')->maxLength(255),
                                        TextInput::make('hero_button_link')->default($studio ? MoonPikStudio::COPY['hero_button_link'] : null)->label('Düğme bağlantısı')->maxLength(255)
                                            ->rule(fn () => static function ($attribute, $value, $fail): void {
                                                if (! \App\Support\SiteTheme::safeLink($value)) {
                                                    $fail('Sayfa için /iletisim gibi bir adres veya https:// ile başlayan bir bağlantı girin.');
                                                }
                                            })
                                            ->helperText('Örneğin /iletisim veya https://ornek.com'),
                                        FileUpload::make('hero_background')->label('Kapak görseli')
                                            ->image()->imageEditor()->disk('public')->directory('site-hero')->visibility('public')->preventFilePathTampering()->maxSize(8192)
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->columnSpanFull(),
                                    ])->columns(['md' => 2]),
                                Section::make('Ana Sayfa Bölümleri ve Sıralama')
                                    ->description('Bölümleri sürükleyerek veya oklarla sıralayın. İçeriği olmayan bölümler temaya göre gizlenebilir.')
                                    ->schema([
                                        Repeater::make('home_sections')
                                            ->label('Ana sayfa bölümleri')
                                            ->default($studio ? MoonPikStudio::sections(null) : ($preset ? $sectorSections : Setting::getDefaultHomeSections()))
                                            ->reorderableWithDragAndDrop()
                                            ->reorderableWithButtons()
                                            ->addable(false)
                                            ->deletable(false)
                                            ->columns(2)
                                            ->live()
                                            ->schema([
                                                Hidden::make('label')
                                                    ->dehydrated(false),

                                                Select::make('key')
                                                    ->label('Bölüm')
                                                    ->options($studio ? MoonPikStudio::SECTIONS : ($preset ? array_column($sectorSections, 'label', 'key') : Setting::HOME_SECTION_DEFINITIONS))
                                                    ->native(false)
                                                    ->disabled()
                                                    ->dehydrated(true),

                                                Toggle::make('is_visible')
                                                    ->label('Sitede göster')
                                                    ->default(true)
                                                    ->inline(false),
                                                TextInput::make('heading')->label('Bölüm başlığı')->maxLength(120)
                                                    ->placeholder('Tema başlığını kullan')->visible($preset !== null),
                                                TextInput::make('description')->label('Bölüm açıklaması')->maxLength(450)
                                                    ->placeholder('Tema açıklamasını kullan')->visible($preset !== null),
                                                Select::make('layout')->label('Kart düzeni')->options(['list' => 'Tek sütun liste', 'columns' => 'İki sütun'])
                                                    ->placeholder('Tema düzeni')->visible($preset !== null),
                                                Select::make('limit')->label('En çok gösterilecek kayıt')->options([3 => '3 kayıt', 6 => '6 kayıt', 12 => '12 kayıt'])
                                                    ->placeholder('Varsayılan')->visible($preset !== null),
                                            ]),

                                        Placeholder::make('section_preview')
                                            ->label('Görünür bölümler')
                                            ->content(fn (Get $get) => view('filament.section-order', [
                                                'sections' => match (true) {
                                                    $studio => MoonPikStudio::sections($get('home_sections')),
                                                    $preset !== null => SectorCatalog::homeSections(tenant(), $get('home_sections')),
                                                    default => array_filter(Setting::normalizeHomeSections($get('home_sections')), fn (array $item) => isset(Setting::HOME_SECTION_DEFINITIONS[$item['key']])),
                                                },
                                            ]))
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Kurumsal sayfa, iletişim ve menü')->visible($preset !== null)->collapsible()->collapsed()
                                    ->schema([
                                        TextInput::make('presentation.about_heading')->label('Kurumsal sayfa başlığı')->maxLength(120),
                                        TextInput::make('presentation.contact_heading')->label('İletişim sayfası başlığı')->maxLength(120),
                                        Textarea::make('presentation.contact_intro')->label('İletişim sayfası açıklaması')->maxLength(450)->rows(3),
                                        TextInput::make('presentation.hours')->label('Çalışma saatleri')->maxLength(160),
                                        Toggle::make('presentation.custom_menu')->label('Menüler bölümünde hazırladığım bağlantıları kullan')
                                            ->helperText('Yayımlanmış özel menü bağlantıları varsa, otomatik sektör menüsünün yerini alır.'),
                                        Toggle::make('presentation.show_module_index')->label('Ana sayfada diğer bölümlere bağlantı göster')
                                            ->default(true),
                                    ])->columns(['md' => 2]),

                                Section::make('Bölüm metinleri')->collapsed()
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('services_section_title')
                                                ->label('Hizmetler bölümü başlığı')
                                                ->default($studio ? MoonPikStudio::COPY['services_section_title'] : 'Hizmetlerimiz')
                                                ->maxLength(255),

                                            Textarea::make('services_description')
                                                ->label('Hizmetler bölümü açıklaması')
                                                ->rows(3),

                                            TextInput::make('cta_title')
                                                ->label('Çağrı başlığı')
                                                ->default($studio ? MoonPikStudio::COPY['cta_title'] : 'İletişime geçin')
                                                ->maxLength(255),

                                            Textarea::make('cta_description')->default($studio ? MoonPikStudio::COPY['cta_description'] : null)
                                                ->label('Çağrı açıklaması')
                                                ->rows(3),

                                            TextInput::make('portfolio_section_title')
                                                ->label($studio ? 'Referanslar başlığı' : 'Projeler bölümü başlığı')
                                                ->default($studio ? MoonPikStudio::COPY['portfolio_section_title'] : 'Projelerimiz')
                                                ->maxLength(255),

                                            Textarea::make('portfolio_section_description')
                                                ->label($studio ? 'Referanslar açıklaması' : 'Projeler bölümü açıklaması')
                                                ->default($studio ? null : 'Projelerimiz ve çalışmalarımız')
                                                ->rows(2),

                                            TextInput::make('references_section_title')
                                                ->label($studio ? 'Çalışma süreci başlığı' : 'Referanslar bölümü başlığı')
                                                ->default($studio ? MoonPikStudio::COPY['references_section_title'] : 'Müşteri referansları')
                                                ->maxLength(255),

                                            Textarea::make('references_section_description')
                                                ->label($studio ? 'Çalışma süreci açıklaması' : 'Referanslar bölümü açıklaması')
                                                ->default($studio ? MoonPikStudio::COPY['references_section_description'] : 'Müşterilerimizin değerlendirmeleri')
                                                ->rows(3),
                                        ]),

                                        Toggle::make('show_home_gallery_button')
                                            ->label('Ana sayfada tüm galeriye bağlantı göster')
                                            ->default(true)
                                            ->inline(false),
                                    ]),
                            ]),

                        Tab::make('Arama ve alt bilgi')->key('arama')->icon('heroicon-o-magnifying-glass')
                            ->schema([
                                Section::make('Arama sonuçları')
                                    ->schema([
                                        TextInput::make('meta_title')->default($studio ? MoonPikStudio::COPY['meta_title'] : null)
                                            ->label('Arama başlığı')
                                            ->maxLength(255),

                                        Textarea::make('meta_description')->default($studio ? MoonPikStudio::COPY['meta_description'] : null)
                                            ->label('Arama açıklaması')->helperText('Sitenizi bir veya iki cümleyle tanıtın.')
                                            ->rows(2),

                                        TextInput::make('site_keywords')
                                            ->label('Anahtar Kelimeler')
                                            ->placeholder('kurumsal site, web tasarımı, ajans')
                                            ->maxLength(255),

                                        TextInput::make('quality.google_verification')->label('Google Search Console doğrulama kodu')
                                            ->helperText('Doğrulama etiketindeki content değerini girin.')->regex('/\A[A-Za-z0-9_-]{8,150}\z/'),
                                        Toggle::make('quality.noindex')->label('Arama motorlarından gizle')
                                            ->helperText('Hazırlık aşamasındaki sitelerde kullanın.')->inline(false),
                                    ]),

                                Section::make('Ziyaret ve reklam ölçümü')
                                    ->description('Etiketler ziyaretçi izin verince yüklenir. Klinik sitelerinde ziyaretçi mahremiyeti için ölçüm kapalıdır.')
                                    ->schema([
                                        TextInput::make('google_analytics')->label('Google Analytics 4 ölçüm kimliği')
                                            ->placeholder('G-XXXXXXXXXX')->formatStateUsing(fn ($state) => is_string($state) ? strtoupper(trim($state)) : null)
                                            ->regex('/\AG-[A-Z0-9]{5,20}\z/'),
                                        TextInput::make('quality.meta_pixel')->label('Meta Pixel kimliği (Facebook ve Instagram)')
                                            ->inputMode('numeric')->regex('/\A[0-9]{6,25}\z/'),
                                    ]),

                                Section::make('Form bildirimleri')
                                    ->description('Özel bir alıcı boşsa iletişim bildirim adresi kullanılır. Kayıtlar her durumda ilgili panel kutusuna düşer.')
                                    ->schema([
                                        TextInput::make('quality.quote_email')->label('Teklif talepleri için e-posta')->email()->maxLength(254),
                                        TextInput::make('quality.request_email')->label('Başvuru ve rezervasyon için e-posta')->email()->maxLength(254),
                                    ]),

                                Section::make('Alt bilgi')
                                    ->schema([
                                        Textarea::make('footer_text')->default($studio ? MoonPikStudio::COPY['footer_text'] : null)
                                            ->label('Alt bilgi metni')
                                            ->rows(3),
                                    ]),
                            ]),

                        Tab::make('E-posta sunucusu')->icon('heroicon-o-envelope')
                            ->schema([
                                Section::make('E-posta sunucusu')
                                    ->description('Varsayılan gönderim için platformda bir e-posta sağlayıcısı gerekir. Kendi SMTP hesabınız varsa burada kaydedip test edebilirsiniz.')
                                    ->schema([
                                        Toggle::make('use_custom_mail_settings')
                                            ->label('Kendi e-posta sunucumu kullan')
                                            ->helperText('Bu site için aşağıdaki ayarlar geçerli olur.')
                                            ->default(false)
                                            ->live()
                                            ->inline(false),

                                        Grid::make(2)->schema([
                                            Select::make('mail_driver')
                                                ->label('Gönderim yöntemi')
                                                ->options([
                                                    'smtp' => 'SMTP (Gmail, Outlook, cPanel)',
                                                    'log' => 'Test kaydı (e-posta göndermez)',
                                                ])
                                                ->default('smtp')
                                                ->live()
                                                ->native(false)
                                                ->required(fn (Get $get) => (bool) $get('use_custom_mail_settings'))
                                                ->visible(fn (Get $get) => (bool) $get('use_custom_mail_settings')),

                                            Select::make('mail_encryption')
                                                ->label('Şifreleme')
                                                ->options([
                                                    'tls' => 'TLS (önerilen)',
                                                    'ssl' => 'SSL',
                                                ])
                                                ->default('tls')
                                                ->native(false)
                                                ->required(fn (Get $get) => (bool) $get('use_custom_mail_settings'))
                                                ->visible(fn (Get $get) => (bool) $get('use_custom_mail_settings')),
                                        ]),

                                        Grid::make(2)->schema([
                                            TextInput::make('mail_host')
                                                ->label('SMTP Sunucu Adresi')
                                                ->placeholder('smtp.gmail.com, smtp.office365.com, mail.site.com')
                                                ->helperText('Gmail: smtp.gmail.com | Outlook: smtp.office365.com')
                                                ->required(fn (Get $get) => (bool) $get('use_custom_mail_settings'))
                                                ->visible(fn (Get $get) => (bool) $get('use_custom_mail_settings')),

                                            TextInput::make('mail_port')
                                                ->label('Port')
                                                ->numeric()
                                                ->default(587)
                                                ->helperText('TLS için 587 veya 2525, SSL için 465.')->in([465, 587, 2525])
                                                ->required(fn (Get $get) => (bool) $get('use_custom_mail_settings'))
                                                ->visible(fn (Get $get) => (bool) $get('use_custom_mail_settings')),
                                        ]),

                                        Grid::make(2)->schema([
                                            TextInput::make('mail_username')
                                                ->label('Kullanıcı adı veya e-posta')
                                                ->placeholder('info@firmaniz.com')
                                                ->maxLength(254)
                                                ->required(fn (Get $get) => (bool) $get('use_custom_mail_settings'))
                                                ->visible(fn (Get $get) => (bool) $get('use_custom_mail_settings')),

                                            TextInput::make('mail_password')
                                                ->label('Parola')
                                                ->password()
                                                ->revealable()
                                                ->helperText('Kayıtlı parolanızı değiştirmeyecekseniz boş bırakın.')
                                                ->dehydrated(fn ($state) => filled($state))
                                                ->required(fn (Get $get, ?Setting $record) => $get('use_custom_mail_settings') && blank($record?->mail_password))
                                                ->visible(fn (Get $get) => (bool) $get('use_custom_mail_settings')),
                                        ]),

                                        Grid::make(2)->schema([
                                            TextInput::make('mail_from_address')
                                                ->label('Gönderen adresi')
                                                ->email()
                                                ->placeholder('info@firmaniz.com')
                                                ->helperText('E-postaların gönderileceği adres.')
                                                ->required(fn (Get $get) => (bool) $get('use_custom_mail_settings'))
                                                ->visible(fn (Get $get) => (bool) $get('use_custom_mail_settings')),

                                            TextInput::make('mail_from_name')
                                                ->label('Gönderen adı')
                                                ->placeholder('Firma Adı')
                                                ->helperText('E-postalarda görünecek isim.')
                                                ->required(fn (Get $get) => (bool) $get('use_custom_mail_settings'))
                                                ->visible(fn (Get $get) => (bool) $get('use_custom_mail_settings')),
                                        ]),
                                    ]),
                            ]),

                        Tab::make('Renkler')->icon('heroicon-o-swatch')
                            ->schema([
                                Section::make('Site renkleri')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            ColorPicker::make('primary_color')
                                                ->label('Ana renk')
                                                ->default($studio ? '#b59aff' : ($preset ? null : '#4f46e5'))
                                                ->helperText('Boş bırakırsanız şablonun kendi rengi kullanılır.'),

                                            ColorPicker::make('secondary_color')
                                                ->label('İkincil renk')->visible(! $studio),
                                        ]),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(\Filament\Tables\Table $table): \Filament\Tables\Table
    {
        return $table;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }
}
