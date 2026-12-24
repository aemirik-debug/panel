<?php

namespace App\Filament\Admin\Resources\Pages;

use App\Filament\Admin\Resources\TenantResource;
use App\Filament\Pages\WebsiteAssistant;
use App\Models\Tenant;
use App\Support\ArkonExampleContent;
use App\Support\MoonPikStudio;
use App\Support\SectorCatalog;
use App\Support\SectorExtensions;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Resources\Pages\EditRecord;

class EditTenant extends EditRecord
{
    protected static string $resource = TenantResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (isset($data['modules']) && array_diff($this->record->activeModules(), $data['modules'])) {
            $data['module_management'] = true;
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('sectorExtensions')->label('Yeni sektör modülleri')->icon('heroicon-o-rectangle-stack')
                ->visible(fn (): bool => TenantResource::canEdit($this->record) && $this->missingExtensions() !== [])
                ->schema([
                    \Filament\Forms\Components\CheckboxList::make('extensions')->label('Eklenecek modüller')
                        ->options(fn (): array => $this->missingExtensions())->columns(2)->required(),
                ])
                ->action(function (array $data): void {
                    abort_unless(TenantResource::canEdit($this->record), 403);
                    $this->record->getConnection()->transaction(function () use ($data): void {
                        $site = Tenant::query()->lockForUpdate()->findOrFail($this->record->getKey());
                        $allowed = [...SectorExtensions::SHARED, ...(SectorExtensions::BY_PROFILE[$site->sectorProfile()] ?? [])];
                        abort_unless($site->sectorProfile() !== null && ! MoonPikStudio::active($site), 403);
                        $extensions = array_intersect($data['extensions'], $allowed, array_keys(SectorExtensions::MODULES));
                        $site->update(['modules' => array_values(array_unique([...$site->activeModules(), ...$extensions])), 'module_management' => true]);
                    });
                    $this->refreshFormData(['modules']);
                    Notification::make()->success()->title('Seçilen sektör modülleri etkinleştirildi')->send();
                }),
            Action::make('arkonExample')->label('Arkon örneklerini yayımla')->icon('heroicon-o-squares-plus')
                ->visible(fn (): bool => TenantResource::canEdit($this->record) && ArkonExampleContent::supports($this->record))
                ->requiresConfirmation()
                ->modalDescription('Bu test sitesine Arkon’un proje, hizmet, portföy, ekip, SSS, galeri ve PDF örneklerini ekler.')
                ->action(function (): void {
                    abort_unless(TenantResource::canEdit($this->record), 403);
                    app(ArkonExampleContent::class)->install($this->record);
                    $this->refreshFormData(['modules']);
                    Notification::make()->success()->title('Arkon örnekleri yayımlandı')->send();
                }),
            Action::make('websiteAssistant')->label('Site asistanı')->icon('heroicon-o-sparkles')
                ->visible(fn (): bool => TenantResource::canEdit($this->record) && $this->record->sectorProfile() !== null && $this->record->hasModule('settings'))
                ->url(fn (): string => WebsiteAssistant::getUrl(['site' => $this->record->getKey()], panel: 'admin')),
            Action::make('module')
                ->label('Modül ve fiyat ayarla')
                ->icon('heroicon-o-puzzle-piece')
                ->visible(fn (): bool => TenantResource::canEdit($this->record) && ! MoonPikStudio::active($this->record))
                ->modalDescription(fn (): string => 'Etkin modüllerin toplam ek bedeli '.number_format($this->record->addonTotal() / 100, 2, ',', '.').' TL.')
                ->schema([
                    Select::make('key')->label('Modül')->options(SectorCatalog::moduleOptions())->searchable()->required()->live()
                        ->afterStateUpdated(function (Set $set, ?string $state): void {
                            $set('enabled', $this->record->hasModule((string) $state));
                            $set('price', ($this->record->modulePrices()[$state] ?? 0) / 100);
                        }),
                    Toggle::make('enabled')->label('Sitede ve müşteri panelinde etkinleştir')->default(true),
                    TextInput::make('price')->label('Ek bedel (TL)')->numeric()->rules(['decimal:0,2'])
                        ->minValue(0)->maxValue(10_000_000)->default(0)->required(),
                ])
                ->modalSubmitActionLabel('Uygula')
                ->action(function (array $data): void {
                    abort_unless(TenantResource::canEdit($this->record) && ! MoonPikStudio::active($this->record), 403);
                    $key = $data['key'];
                    abort_unless(array_key_exists($key, SectorCatalog::moduleOptions()), 422);
                    $this->record->getConnection()->transaction(function () use ($data, $key): void {
                        $site = Tenant::query()->lockForUpdate()->findOrFail($this->record->getKey());
                        $modules = array_values(array_diff($site->activeModules(), [$key]));
                        $prices = $site->modulePrices();
                        $prices[$key] = (int) round((float) $data['price'] * 100);
                        $site->update([
                            'modules' => $data['enabled'] ? [...$modules, $key] : $modules,
                            'module_prices' => $prices,
                            'module_management' => true,
                        ]);
                    });
                    $this->refreshFormData(['modules']);
                    Notification::make()->success()->title('Modül ayarı güncellendi')->send();
                }),
            DeleteAction::make(),
        ];
    }

    private function missingExtensions(): array
    {
        $profile = $this->record->sectorProfile();
        if ($profile === null || MoonPikStudio::active($this->record)) {
            return [];
        }
        $keys = array_diff([...SectorExtensions::SHARED, ...(SectorExtensions::BY_PROFILE[$profile] ?? [])], $this->record->activeModules());

        return array_intersect_key(SectorCatalog::moduleOptions(), SectorExtensions::MODULES, array_flip($keys));
    }
}
