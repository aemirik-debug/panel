<?php

namespace App\Filament\App\Resources\Menus\Pages;

use App\Filament\App\Resources\CustomPages\CustomPageResource;
use App\Filament\App\Resources\Menus\MenuResource;
use App\Filament\App\Resources\Settings\SettingResource;
use App\Support\MenuSetup;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class ListMenus extends ListRecords
{
    protected static string $resource = MenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('setup')->label('Üst menüyü hazırla')->icon('heroicon-o-bars-3-bottom-left')
                ->visible(fn () => MenuResource::canCreate())
                ->modalHeading('Sitenizin üst menüsünde neler olsun?')
                ->modalDescription('İstediğiniz başlıkları işaretleyin. Mevcut bağlantılar korunur. Yeni sayfaları sonradan Sayfa editörü üzerinden düzenleyebilirsiniz.')
                ->schema(function (): array {
                    $all = MenuSetup::options(true);
                    $ready = array_filter($all, fn ($key) => ! str_starts_with($key,'new_'), ARRAY_FILTER_USE_KEY);
                    $new = array_diff_key($all,$ready);

                    return [
                        CheckboxList::make('ready')->label('Sitenizde hazır olan bölümler')->options($ready)
                            ->columns(2)->searchable(count($ready)>8)->visible((bool) $ready)
                            ->helperText('Seçtiğiniz başlıklar doğrudan sitenizdeki ilgili bölümü açar.'),
                        CheckboxList::make('new')->label('Sayfası da hazırlansın')->options($new)
                            ->columns(2)->visible((bool) $new)->helperText('Seçilen her başlık için işletme bilgilerinizle düzenlenebilir bir sayfa hazırlanır.'),
                        TextInput::make('custom')->label('Kendi başlığım (isteğe bağlı)')->maxLength(60)
                            ->visible(MenuSetup::canBuild())->placeholder('Örneğin Yaz atölyesi')
                            ->helperText('Başlık yazarsanız sayfa ve bağlantısı birlikte oluşur.'),
                        Textarea::make('note')->label('Yeni sayfamda yazacak metin (isteğe bağlı)')->rows(3)
                            ->maxLength(2400)->visible(MenuSetup::canBuild())->helperText('Boş bırakırsanız ilgili bölümler ve iletişim bilgileri kullanılır.'),
                    ];
                })->modalSubmitActionLabel('Seçtiklerimi menüde yayınla')
                ->action(function (array $data): void {
                    $count = MenuSetup::apply(array_merge($data['ready'] ?? [], $data['new'] ?? []), $data['custom'] ?? null, $data['note'] ?? null);
                    $this->resetTable();
                    if ($count) {
                        Notification::make()->success()->title($count.' başlık menüye eklendi.')->send();
                    } else {
                        Notification::make()->warning()->title('Yeni başlık eklenmedi.')->body('Menüde olmayan bir bölüm seçin veya farklı bir başlık yazın.')->send();
                    }
                }),
            Action::make('pages')->label('Sayfa editörü')->icon('heroicon-o-document-text')
                ->visible(fn (): bool => CustomPageResource::canAccess())->url(fn () => CustomPageResource::getUrl()),
            Action::make('footer')->label('Alt bilgi')->icon('heroicon-o-bars-2')
                ->visible(fn (): bool => SettingResource::canAccess())
                ->url(fn () => SettingResource::getUrl('index', ['ayar-sekmesi' => tenant()?->sectorProfile() ? 'anasayfa' : 'arama'])),
            CreateAction::make()->label('Yeni menü bağlantısı')->color('gray'),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            View::make('filament.app.components.menu-tree')
                ->viewData(fn (): array => [
                    'menus' => MenuResource::getEloquentQuery()->orderBy('order')->orderBy('id')->get()->groupBy('parent_id'),
                    'menuResource' => MenuResource::class,
                ]),
            ...parent::content($schema)->getComponents(),
        ]);
    }

    public function getSubheading(): ?string
    {
        return 'Üst menüyü hazırla ile sayfaları seçin. Tek bir bağlantıyı adlandırmak veya alt menüye eklemek için Yeni menü bağlantısı’nı kullanın.';
    }
}
