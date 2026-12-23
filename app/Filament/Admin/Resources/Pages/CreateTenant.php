<?php

namespace App\Filament\Admin\Resources\Pages;

use App\Filament\Admin\Resources\TenantResource;
use App\Models\User;
use App\Support\SectorCatalog;
use App\Support\SectorExamples;
use App\Support\SectorThemeCatalog;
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
        $this->includeSectorDrafts = (bool) ($data['sector_drafts'] ?? false);
        unset($data['sector_drafts']);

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
            if ($this->includeSectorDrafts) {
                SectorExamples::installDrafts($tenant);
            }
        });

        Notification::make()
            ->title('Müşteri paneli oluşturuldu')
            ->success()
            ->persistent()
            ->body("Panel: https://{$domain}/yonetim\nE-posta: {$email}\nİlk giriş parolası: {$password}")
            ->send();
    }
}
