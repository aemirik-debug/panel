<?php

namespace App\Filament\Admin\Resources\Pages;

use App\Filament\Admin\Resources\TenantResource;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateTenant extends CreateRecord
{
    protected static string $resource = TenantResource::class;

    protected function afterCreate(): void
    {
        $tenant = $this->record;
        $tenantId = (string) $tenant->id;
        $domain = $tenant->domains()->firstOrFail()->domain;
        $email = "admin@{$tenantId}.com";
        $password = Str::password(24);

        $tenant->run(fn () => User::create([
            'name' => 'Site Yöneticisi',
            'email' => $email,
            'role' => User::ROLE_SITE_MANAGER,
            'password' => $password,
        ]));

        Notification::make()
            ->title('Müşteri paneli oluşturuldu')
            ->success()
            ->persistent()
            ->body("Panel: https://{$domain}/yonetim\nE-posta: {$email}\nİlk giriş parolası: {$password}")
            ->send();
    }
}
