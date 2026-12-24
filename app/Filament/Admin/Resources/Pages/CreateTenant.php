<?php

namespace App\Filament\Admin\Resources\Pages;

use App\Filament\Admin\Resources\TenantResource;
use App\Models\Tenant;
use App\Models\User;
use App\Support\SectorCatalog;
use App\Support\SectorExamples;
use App\Support\SectorThemeCatalog;
use App\Support\SiteContentDraft;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\CreateRecord\Concerns\HasWizard;
use Filament\Schemas\Components\Wizard\Step;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;

class CreateTenant extends CreateRecord
{
    use HasWizard;

    protected static string $resource = TenantResource::class;

    #[Locked]
    public bool $includeSectorDrafts = false;

    #[Locked]
    public ?array $initialDraft = null;

    public function getTitle(): string
    {
        return 'Yeni müşteri sitesi';
    }

    public function getSteps(): array
    {
        return array_map(
            fn (array $section): Step => Step::make($section['label'])->icon($section['icon'])->schema($section['fields']),
            TenantResource::formSections(),
        );
    }

    protected function afterFill(): void
    {
        $theme = request()->query('tema');
        $profile = request()->query('sektor');
        if (! is_string($theme) || ! is_string($profile) || ! isset(SectorCatalog::PROFILES[$profile])) {
            return;
        }
        $theme = SectorThemeCatalog::code($theme);
        if ($theme === null) {
            return;
        }

        $this->data['sector_profile'] = $profile;
        $this->data['sector_style'] = $theme;
        $this->data['modules'] = SectorCatalog::defaults($this->data['package'] ?? 'baslangic', $profile);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['module_management'] = true;
        $profile = $data['sector_profile'] ?? null;
        $this->initialDraft = null;
        if (isset(SectorCatalog::PROFILES[$profile])) {
            $data['sector_style'] = ($data['sector_style'] ?? null) ?: SectorThemeCatalog::forProfile($profile);
            $this->includeSectorDrafts = (bool) ($data['sector_drafts'] ?? false);
            $brief = $data['website_brief'] ?? [];
            $site = new Tenant(array_intersect_key($data, array_flip(['id', 'package', 'sector_profile', 'modules'])));
            if ($site->hasModule('settings') && filled($brief['activity'] ?? null)) {
                $this->initialDraft = app(SiteContentDraft::class)->prepare($site, [
                    'name' => ($data['site_label'] ?? '') ?: Str::headline($data['id']),
                    ...$brief,
                ]);
            }
        }
        unset($data['sector_drafts'], $data['website_brief']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $tenant = $this->record;
        $tenantId = (string) $tenant->id;
        $domain = $tenant->domains()->firstOrFail()->domain;
        $email = "admin@{$tenantId}.com";
        $password = Str::password(24);

        $tenant->run(function () use ($tenant, $email, $password): void {
            User::create([
                'name' => 'Site Yöneticisi',
                'email' => $email,
                'role' => User::ROLE_SITE_MANAGER,
                'password' => $password,
            ]);
            if ($this->includeSectorDrafts && $this->initialDraft === null) {
                SectorExamples::installDrafts($tenant);
            }
        });
        if ($this->initialDraft !== null) {
            app(SiteContentDraft::class)->apply($tenant, $this->initialDraft);
        }

        Notification::make()
            ->title('Müşteri paneli oluşturuldu')
            ->success()
            ->persistent()
            ->body("Panel: https://{$domain}/yonetim\nE-posta: {$email}\nİlk giriş parolası: {$password}")
            ->send();
    }
}
