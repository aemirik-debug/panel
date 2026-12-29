<?php

namespace App\Filament\App\Pages;

use App\Filament\App\Forms\SectorEntryForm;
use App\Models\SectorEntry;
use App\Support\DeskUndo;
use App\Support\SectorCatalog;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;

use function Filament\Support\original_request;

class SectorModule extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $slug = 'sektor/{module}';

    protected string $view = 'filament.app.pages.sector-table';

    #[Locked]
    public string $module = '';

    public function mount(string $module): void
    {
        $this->module = $module;
        $this->checkModule();
    }

    public function hydrate(): void
    {
        $this->checkModule();
    }

    public static function canAccess(): bool
    {
        return tenant() !== null && (bool) array_intersect(tenant()->activeModules(), array_keys(SectorCatalog::MODULES));
    }

    public static function getNavigationItems(): array
    {
        $links = [];
        $profile = tenant()->sectorProfile();
        $modules = array_unique(array_merge(SectorCatalog::profileModules($profile), array_keys(SectorCatalog::MODULES)));

        foreach ($modules as $key) {
            if (! isset(SectorCatalog::MODULES[$key]) || ! tenant()->hasModule($key)) {
                continue;
            }

            $links[] = NavigationItem::make(SectorCatalog::moduleLabel($key, $profile))
                ->key(static::class.':'.$key)->group('Sektör modülleri')->sort(count($links))
                ->icon('heroicon-o-'.SectorCatalog::MODULES[$key]['icon'])
                ->isActiveWhen(fn () => original_request()->routeIs(static::getRouteName()) && original_request()->route('module') === $key)
                ->url(static::getUrl(['module' => $key]));
        }

        return $links;
    }

    public function getTitle(): string
    {
        return SectorCatalog::moduleLabel($this->module, tenant()?->sectorProfile());
    }

    public function table(Table $table): Table
    {
        $this->checkModule();
        $definition = SectorCatalog::MODULES[$this->module];

        return $table
            ->query(SectorEntry::query()->where('module', $this->module)->withExists('requests'))
            ->modelLabel($definition['singular'])
            ->defaultSort('updated_at', 'desc')
            ->emptyStateHeading('Henüz kayıt yok')
            ->columns([
                TextColumn::make('title')->label('Başlık')->searchable()->sortable(),
                TextColumn::make('news_kind')->label('Yayın türü')->visible($this->module === 'news')
                    ->state(fn (SectorEntry $record) => SectorCatalog::MODULES['news']['fields']['priority'][1][$record->details['priority'] ?? 'normal'] ?? 'Haber')->badge(),
                TextColumn::make('publication_status')->label('Durum')->state(fn (SectorEntry $record) => match (true) {
                    $record->published_at === null => 'Taslak',
                    $record->published_at->isFuture() => 'Planlandı',
                    default => 'Yayında',
                })->badge()->color(fn ($state) => match ($state) {
                    'Yayında' => 'success', 'Planlandı' => 'info', default => 'gray',
                }),
                TextColumn::make('published_at')->label('Yayın zamanı')->dateTime('d.m.Y H:i', 'Europe/Istanbul')->sortable(),
                TextColumn::make('starts_at')->label('Başlangıç')->dateTime('d.m.Y H:i', 'Europe/Istanbul')->sortable()
                    ->visible(isset($definition['fields']['starts_at'])),
                TextColumn::make('confirmed_count')->label('Onaylı')->visible($definition['capacity'] ?? false),
            ])
            ->filters([
                SelectFilter::make('publication')->label('Durum')->options(['draft' => 'Taslak', 'scheduled' => 'Planlandı', 'published' => 'Yayında'])
                    ->query(fn (Builder $query, array $data) => match ($data['value'] ?? null) {
                        'draft' => $query->whereNull('published_at'),
                        'scheduled' => $query->where('published_at', '>', now()),
                        'published' => $query->published(),
                        default => $query,
                    }),
            ])
            ->headerActions([
                Action::make('qr')
                    ->label('QR menüyü aç')->icon('heroicon-o-qr-code')->color('gray')
                    ->url(fn () => route('sector.index', ['menu']).'#qr-menu', shouldOpenInNewTab: true)
                    ->visible($this->module === 'dining'),
                Action::make('modules')->label('Tüm içerikler')->icon('heroicon-o-squares-2x2')->color('gray')
                    ->visible(fn () => SectorWorkspace::canAccess())->url(fn () => SectorWorkspace::getUrl()),
                Action::make('publicPage')->label('Sitede aç')->icon('heroicon-o-arrow-top-right-on-square')->color('gray')
                    ->visible(filled($definition['path']))
                    ->url(fn () => route('sector.index', [$definition['path']]), shouldOpenInNewTab: true),
                CreateAction::make()->label($definition['singular'].' ekle')->schema(fn () => SectorEntryForm::schema($this->module))
                    ->mutateDataUsing(fn (array $data) => $this->prepareData($data))->createAnother(false)
                    ->after(fn (SectorEntry $record) => DeskUndo::remember([DeskUndo::snapshot($record, [])]))
                    ->modalSubmitActionLabel('Seçimimi kaydet'),
            ])
            ->recordActions([
                EditAction::make()->schema(fn () => SectorEntryForm::schema($this->module))
                    ->mutateDataUsing(fn (array $data, SectorEntry $record) => $this->prepareData($data, $record))
                    ->using(function (SectorEntry $record, array $data) {
                        $before = $record->getRawOriginal();
                        $record->update($data);
                        DeskUndo::remember([DeskUndo::snapshot($record, $before)]);

                        return $record;
                    }),
                DeleteAction::make()->visible(fn (SectorEntry $record) => ! $record->requests_exists),
            ]);
    }

    public function undoLast(): void
    {
        $this->checkModule();
        DeskUndo::restore();
        $this->resetTable();
    }

    private function prepareData(array $data, ?SectorEntry $record = null): array
    {
        $this->checkModule();
        $data['module'] = $this->module;
        $data['published_at'] = match ($data['publication_choice'] ?? null) {
            'now' => now(),
            'later' => $data['published_at'] ?? null,
            'keep' => $record?->published_at,
            // Existing integrations submit only a timestamp. An explicit draft always wins.
            null => $data['published_at'] ?? $record?->published_at,
            default => null,
        };
        unset($data['publication_choice']);
        if ((SectorCatalog::MODULES[$this->module]['publicationConsent'] ?? false)
            && filled($data['published_at'] ?? null) && empty($data['details']['publication_consent'])) {
            throw ValidationException::withMessages(['data.details.publication_consent' => 'Yayımlamadan önce izin ve yayın uygunluğunu doğrulayın.']);
        }
        foreach (SectorCatalog::MODULES[$this->module]['fields'] as $key => $definition) {
            if (isset($data['details'][$key])) {
                $data['details'][$key] = match ($definition[1]) {
                    'integer', 'percent', 'position' => (int) $data['details'][$key],
                    'money' => (float) $data['details'][$key],
                    default => $data['details'][$key],
                };
            }
        }
        if ($this->module === 'slots') {
            $data['capacity'] = 1;
        }

        return $data;
    }

    private function checkModule(): void
    {
        abort_unless(isset(SectorCatalog::MODULES[$this->module]) && tenant()?->hasModule($this->module), 404);
    }
}
