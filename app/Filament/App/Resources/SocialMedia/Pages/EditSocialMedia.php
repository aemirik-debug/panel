<?php

namespace App\Filament\App\Resources\SocialMedia\Pages;

use App\Filament\App\Resources\SocialMedia\SocialMediaResource;
use Filament\Actions\DeleteAction;
use App\Filament\App\Forms\SiteEditRecord;

class EditSocialMedia extends SiteEditRecord
{
    protected static string $resource = SocialMediaResource::class;

    public function getTitle(): string
    {
        return 'Sosyal medya hesapları';
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (\App\Support\MoonPikStudio::active() && ! \App\Support\StudioPublications::usesSocial($this->record)) {
            foreach (\App\Support\StudioPublications::defaults() as $key => $url) {
                if (blank($data[$key] ?? null)) {
                    $data[$key] = $url;
                }
            }
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('Hesap bağlantılarını sil')->outlined()
                ->modalHeading('Tüm sosyal medya bağlantıları silinsin mi?')
                ->modalDescription(\App\Support\MoonPikStudio::active()
                    ? 'Kayıtlı bağlantılar silinince MoonPik’in tema bağlantıları geri gelir. Tek bir hesabı kaldırmak için o alanı boşaltıp kaydedin.'
                    : 'Tek bir hesabı kaldırmak için o alanı boşaltıp kaydedin.'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
