<?php

namespace App\Filament\Pages;

use App\Filament\Admin\Resources\TenantResource;
use App\Filament\Schemas\WebsiteBriefFields;
use App\Models\Setting;
use App\Models\Tenant;
use App\Support\SectorCatalog;
use App\Support\SiteContentDraft;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Throwable;

/** @property Schema $form */
class WebsiteAssistant extends Page
{
    protected static ?string $slug = 'site-asistani';
    protected static ?string $title = 'Site asistanı';
    protected static string|\UnitEnum|null $navigationGroup = 'Ayarlar';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-sparkles';
    protected string $view = 'filament.pages.website-assistant';

    #[Locked]
    public ?string $siteId = null;

    #[Locked]
    public ?array $draft = null;

    public array $data = [];
    public array $edits = [];
    public array $selectedModules = [];

    public static function canAccess(): bool
    {
        if (Filament::getCurrentPanel()?->getId() === 'admin') {
            return TenantResource::canAccess();
        }

        return tenant()?->sectorProfile() !== null && tenant()->hasModule('settings');
    }

    public static function shouldRegisterNavigation(): bool
    {
        return Filament::getCurrentPanel()?->getId() === 'app' && static::canAccess();
    }

    public function mount(): void
    {
        if ($this->isSuperAdminPanel()) {
            $key = request()->query('site');
            abort_unless(is_string($key) && $key !== '', 404);
            $this->siteId = $key;
        }

        $site = $this->site();
        $setting = $site->run(fn () => Setting::first());
        $this->form->fill([
            'name' => $setting?->site_name ?: ($site->site_label ?: Str::headline($site->id)),
            'activity' => $setting?->hero_subtitle,
            'phone' => $setting?->phone,
            'email' => $setting?->email,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Section::make('İşletme bilgileri')->description('Sitenizde kullanılabilecek bilgileri yazın. Taslağı uygulamadan önce düzenleyebilirsiniz.')
                ->schema(WebsiteBriefFields::make())->columns(2),
        ]);
    }

    public function prepare(bool $withAi = false): void
    {
        $site = $this->site();
        $brief = $this->form->getState();
        $this->draft = null;
        $this->edits = [];
        $this->selectedModules = [];

        try {
            $this->draft = app(SiteContentDraft::class)->prepare($site, $brief, $withAi);
        } catch (Throwable $exception) {
            Log::warning('Site draft failed', ['tenant' => $site->getKey(), 'exception' => $exception::class]);
            Notification::make()->danger()->title('Taslak hazırlanamadı')
                ->body('Bilgileri kontrol edip tekrar deneyin. Şablondan taslak oluşturma seçeneği de kullanılabilir.')->send();

            return;
        }

        $this->edits = array_intersect_key($this->draft['content'], array_flip(['hero_title', 'hero_subtitle', 'meta_description', 'about']));
    }

    public function apply(): void
    {
        $site = $this->site();
        abort_unless($this->draft !== null, 422);
        $validated = $this->validate([
            'edits.hero_title' => 'required|string|max:150',
            'edits.hero_subtitle' => 'required|string|max:440',
            'edits.meta_description' => 'required|string|max:155',
            'edits.about' => 'required|string|max:2400',
        ]);
        $draft = $this->draft;
        $draft['content'] = array_replace($draft['content'], $validated['edits']);
        $saved = app(SiteContentDraft::class)->apply($site, $draft);

        Notification::make()->success()->title('Ana sayfa güncellendi')
            ->body("{$saved} yeni içerik ilgili yönetim bölümüne taslak olarak eklendi.")->send();
    }

    public function enableSuggestedModules(): void
    {
        abort_unless($this->isSuperAdminPanel(), 403);
        $site = $this->site();
        $allowed = array_intersect($this->draft['content']['suggested_modules'] ?? [], array_keys(SectorCatalog::moduleOptions()));
        $selected = array_values(array_intersect($allowed, array_filter($this->selectedModules, 'is_string')));
        abort_if($selected === [], 422);

        $site->getConnection()->transaction(function () use ($site, $selected): void {
            $current = Tenant::query()->lockForUpdate()->findOrFail($site->getKey());
            $current->update(['modules' => array_values(array_unique([...$current->activeModules(), ...$selected])), 'module_management' => true]);
        });
        $this->selectedModules = [];
        Notification::make()->success()->title('Seçilen modüller etkinleştirildi')->send();
    }

    public function isSuperAdminPanel(): bool
    {
        return Filament::getCurrentPanel()?->getId() === 'admin';
    }

    protected function getViewData(): array
    {
        $site = $this->site();

        return ['site' => $site, 'moduleOptions' => SectorCatalog::moduleOptions(), 'aiAvailable' => SiteContentDraft::aiAvailable()];
    }

    private function site(): Tenant
    {
        abort_unless(static::canAccess(), 403);
        $site = $this->isSuperAdminPanel() ? Tenant::findOrFail($this->siteId) : tenant();
        if ($this->isSuperAdminPanel()) {
            abort_unless(TenantResource::canEdit($site), 403);
        }
        abort_unless($site->sectorProfile() && $site->hasModule('settings'), 404);

        return $site;
    }
}
