<?php

namespace App\Filament\App\Pages;

use App\Filament\App\Forms\PhotoUpload;
use App\Support\DanceSchool;
use App\Support\MoonPikStudio;
use Filament\Actions\Action;
use Filament\Forms\Components\{FileUpload, Repeater, Select, Textarea, TextInput, Toggle};
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Livewire\Attributes\Locked;

class DanceDemo extends Page
{
    protected static ?string $slug = 'dans-okulu';
    protected static ?string $title = 'Dans okulu demosu';
    protected static string|\UnitEnum|null $navigationGroup = 'Demolar';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-musical-note';
    protected string $view = 'filament.app.pages.dance-demo';

    public ?array $data = [];

    #[Locked]
    public int $revision = 0;

    public static function canAccess(): bool
    {
        return MoonPikStudio::active() && tenant()->hasModule('settings');
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);
        $current = DanceSchool::read();
        $this->revision = $current['revision'];
        $this->form->fill($current['content']);
    }

    public function getSubheading(): string
    {
        return 'Bu bölüm yalnızca Gülüm Pekcan demosunu değiştirir. Düzenlemek istediğiniz bölümü açın, sonra kaydedin.';
    }

    protected function getHeaderActions(): array
    {
        return [Action::make('preview')->label('Demoyu aç')->icon('heroicon-o-arrow-top-right-on-square')
            ->url(DanceSchool::PATH, true),
            Action::make('messages')->label('Talepler')->color('gray')->icon('heroicon-o-envelope')
                ->url(fn () => DanceInbox::getUrl())->visible(fn () => DanceInbox::canAccess())];
    }

    private static function upload(string $key, string $label, int $width, int $height): FileUpload
    {
        return PhotoUpload::framed($key, $width, $height)->label($label)->directory('pekcan')
            ->disk('public')->visibility('public')->maxSize(8192)
            ->getUploadedFileUsing(static function (FileUpload $component, string $file, string|array|null $storedFileNames): ?array {
                if (! DanceSchool::ownsImage($file) || ! ($fileData = $component->getUploadedFile($file, $storedFileNames))) {
                    return null;
                }

                return array_replace($fileData, ['url' => DanceSchool::image($file)]);
            })
            ->preventFilePathTampering(allowFilePathUsing: fn (string $file) => DanceSchool::ownsImage($file));
    }

    private static function photo(): Select
    {
        return Select::make('photo')->label('Hazır görsel')->options(DanceSchool::PHOTOS)->default('barre')->required()
            ->helperText('Kendi fotoğrafınızı yüklerseniz hazır görselin yerini alır.');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Section::make('Üst menü')->collapsed()
                ->description('Bölümü seçin, gerekirse görünen adı değiştirin. Sıralamak için sürükleyin. Boş bölümler gizlenir.')
                ->schema([
                    Repeater::make('navigation')->hiddenLabel()->minItems(1)->maxItems(9)->required()
                        ->itemLabel(fn (array $state) => ($state['label'] ?? null) ?: (DanceSchool::SECTIONS[$state['target'] ?? ''] ?? 'Yeni başlık'))
                        ->schema([
                            Select::make('target')->label('Hazır bölüm')->options(DanceSchool::SECTIONS)
                                ->required()->distinct()->disableOptionsWhenSelectedInSiblingRepeaterItems(),
                            TextInput::make('label')->label('Özel başlık (isteğe bağlı)')->placeholder('Bölümün adı kullanılır')->maxLength(28),
                        ])->columns(2)->addActionLabel('Başlık ekle')->reorderableWithButtons(),
                ]),
            Section::make('Ana sayfa')->columns(2)->collapsible()->schema([
                Toggle::make('enabled')->label('Demo bağlantısı açık')->helperText('Kapatırsanız bağlantı ziyaretçiye açılmaz.')->columnSpanFull(),
                TextInput::make('name')->label('Okul adı')->required()->maxLength(60),
                TextInput::make('school')->label('Okul türü')->required()->maxLength(60),
                TextInput::make('season')->label('Eğitim dönemi')->required()->maxLength(28),
                TextInput::make('place')->label('İlçe ve şehir')->required()->maxLength(65),
                TextInput::make('heading')->label('İlk satır')->required()->maxLength(32),
                TextInput::make('emphasis')->label('Vurgulu ikinci satır')->required()->maxLength(32),
                Textarea::make('intro')->label('Kısa tanıtım')->required()->maxLength(180)->columnSpanFull(),
                self::upload('hero','Kapak fotoğrafı · Sağ tarafında kişi olan yatay bir fotoğraf seçin',1840,860)->columnSpanFull(),
            ]),
            Section::make('Eğitimler')->description('Kartları taşıyarak sıralayın. Yayından kaldırmak için kartın görünürlüğünü kapatın.')
                ->collapsed()->schema([
                    Repeater::make('programs')->hiddenLabel()->minItems(1)->maxItems(24)->collapsible()->collapsed()
                        ->itemLabel(fn (array $state) => ($state['title'] ?? 'Yeni eğitim').(empty($state['active']) ? ' · Gizli' : ''))
                        ->addActionLabel('Eğitim ekle')->reorderableWithButtons()->deleteAction(fn (Action $action) => $action->requiresConfirmation())
                        ->columns(2)->schema([
                            TextInput::make('title')->label('Eğitim adı')->required()->maxLength(65),
                            Select::make('group')->label('Yaş veya seviye grubu')->required()->options(DanceSchool::GROUPS),
                            TextInput::make('badge')->label('Yaş veya katılım koşulu')->required()->maxLength(60),
                            Toggle::make('active')->label('Sitede görünsün')->default(true),
                            TextInput::make('summary')->label('Karttaki kısa açıklama')->required()->maxLength(110)->columnSpanFull(),
                            Textarea::make('details')->label('Eğitim ayrıntıları')->rows(4)->maxLength(1200)->required()->columnSpanFull(),
                            self::photo(), self::upload('image','Kendi fotoğrafınız',1080,720),
                        ]),
                ]),
            Section::make('Okulumuz')->collapsed()->schema([
                TextInput::make('historyTitle')->label('Bölüm başlığı')->required()->maxLength(85),
                Textarea::make('history')->label('Okulun öyküsü')->required()->maxLength(1200)->rows(4),
                Textarea::make('approach')->label('Eğitim yaklaşımı')->required()->maxLength(1200)->rows(4),
                self::upload('aboutImage','Okul fotoğrafı',1080,720),
            ]),
            Section::make('Gülüm Pekcan ve bale eğitimi')->collapsed()->schema([
                TextInput::make('bioTitle')->label('Sanat yönetmeni')->required()->maxLength(90),
                Textarea::make('bio')->label('Sanatçının öyküsü')->required()->rows(8)->maxLength(5000),
                Textarea::make('awards')->label('Ödüller · Her satıra bir ödül')->rows(5)->maxLength(3000),
                Textarea::make('training')->label('Bale eğitimi, MEB ve RAD programları')->rows(7)->required()->maxLength(4800),
                Textarea::make('activities')->label('Diğer atölyeler · Her satıra bir başlık')->rows(5)->maxLength(650),
            ]),
            Section::make('Bizden haberler')->collapsed()->schema([
                Repeater::make('notices')->hiddenLabel()->maxItems(18)->itemLabel(fn (array $state) => $state['title'] ?? 'Yeni haber')
                    ->addActionLabel('Haber ekle')->collapsible()->collapsed()->reorderableWithButtons()
                    ->deleteAction(fn (Action $action) => $action->requiresConfirmation())->schema([
                        TextInput::make('title')->label('Haber başlığı')->required()->maxLength(110),
                        Textarea::make('text')->label('Haber metni')->rows(5)->required()->maxLength(4000),
                    ]),
            ]),
            Section::make('Galeri')->collapsed()->schema([
                Repeater::make('gallery')->hiddenLabel()->maxItems(20)->itemLabel(fn (array $state) => $state['caption'] ?? 'Yeni fotoğraf')
                    ->addActionLabel('Fotoğraf ekle')->collapsible()->collapsed()->reorderableWithButtons()
                    ->deleteAction(fn (Action $action) => $action->requiresConfirmation())->schema([
                        TextInput::make('caption')->label('Fotoğrafın açıklaması')->required()->maxLength(100),
                        self::photo(), self::upload('image','Kendi fotoğrafınız',1080,720),
                    ]),
            ]),
            Section::make('Sık sorulan sorular')->collapsed()->schema([
                Repeater::make('faq')->hiddenLabel()->maxItems(24)->itemLabel(fn (array $state) => $state['question'] ?? 'Yeni soru')
                    ->addActionLabel('Soru ekle')->collapsible()->collapsed()->reorderableWithButtons()
                    ->deleteAction(fn (Action $action) => $action->requiresConfirmation())->schema([
                        TextInput::make('question')->label('Soru')->required()->maxLength(160),
                        Textarea::make('answer')->label('Yanıt')->required()->maxLength(900)->rows(4),
                    ]),
            ]),
            Section::make('İletişim')->columns(2)->collapsed()->schema([
                TextInput::make('phone')->label('Telefon')->tel()->required()->maxLength(24)->regex('/^\+?[0-9() -]{7,24}$/D'),
                TextInput::make('secondPhone')->label('İkinci telefon')->tel()->maxLength(24)->regex('/^\+?[0-9() -]{7,24}$/D'),
                TextInput::make('facebook')->label('Facebook sayfa adı')->maxLength(70)->regex('/^[a-zA-Z0-9_.-]{1,70}$/D'),
                TextInput::make('mobile')->label('Cep telefonu')->tel()->required()->maxLength(24)->regex('/^\+?[0-9() -]{7,24}$/D'),
                TextInput::make('email')->label('E-posta')->email()->required()->maxLength(160),
                TextInput::make('instagram')->label('Instagram kullanıcı adı')->prefix('@')->maxLength(30)->regex('/^[a-zA-Z0-9_.]{1,30}$/D'),
                Textarea::make('address')->label('Açık adres')->required()->maxLength(300)->columnSpanFull(),
            ]),
        ]);
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);
        $fields = $this->form->getState();
        if (! collect($fields['programs'])->contains(fn ($item) => $item['active'] ?? false)) {
            Notification::make()->warning()->title('En az bir eğitimi görünür bırakın.')->send();
            return;
        }
        $this->revision = DanceSchool::save($fields, $this->revision);
        $this->form->fill($fields);
        Notification::make()->success()->title('Dans okulu demosu güncellendi.')->send();
    }
}
