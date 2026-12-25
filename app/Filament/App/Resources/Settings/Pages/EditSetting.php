<?php

namespace App\Filament\App\Resources\Settings\Pages;

use App\Filament\App\Resources\Settings\SettingResource;
use App\Filament\App\Resources\Sliders\SliderResource;
use App\Models\Setting;
use App\Support\MoonPikStudio;
use App\Support\SectorCatalog;
use App\Support\SitePresentation;
use App\Support\SiteQuality;
use App\Support\SiteFormNotifications;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Filament\Resources\Pages\EditRecord;

class EditSetting extends EditRecord
{
    use HasHomepageEditorHeading;

    protected static string $resource = SettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('slider')->label('Slaytları düzenle')->icon('heroicon-o-photo')
                ->visible(fn (): bool => ! MoonPikStudio::active() && SliderResource::canAccess())->url(fn () => SliderResource::editorUrl()),
            Action::make('sitemap')->label('Site haritası')->icon('heroicon-o-globe-alt')->url(fn () => url('/sitemap.xml'))->openUrlInNewTab()
                ->visible(fn () => ! SiteQuality::noindex(tenant(), $this->record)),
            Action::make('testEmail')->label('Test e-postası gönder')->icon('heroicon-o-envelope')->requiresConfirmation()
                ->modalDescription('Kayıtlı gönderim ayarları ve kayıtlı iletişim alıcısı kullanılır. Önce değişiklikleri kaydedin.')
                ->action(function (SiteFormNotifications $mail): void {
                    $recipient = $mail->recipient($this->record);
                    $status = $recipient ? RateLimiter::attempt('site-mail-test:'.tenant('id'), 3, fn () => $mail->send($this->record, $recipient, kind: 'test'), 300) : 'no_recipient';
                    $message = match ($status) {
                        'accepted' => 'Gönderim sağlayıcısı test mesajını kabul etti. Gelen kutunuzu kontrol edin.',
                        'no_recipient' => 'İletişim alıcısının e-posta adresini kaydedin.',
                        'not_configured' => 'Gönderim sağlayıcısı veya SMTP ayarları eksik.',
                        'test_only' => 'Test kaydı seçili. Gerçek bir gönderim yöntemi seçin.',
                        false => 'Yeniden denemek için birkaç dakika bekleyin.',
                        default => 'Sunucu e-postayı kabul etmedi. Gönderen adresini ve sunucu ayarlarını kontrol edin.',
                    };
                    Notification::make()->title($message)->status($status === 'accepted' ? 'success' : 'warning')->send();
                }),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        unset($data['mail_password']);
        $data['quality'] = SiteQuality::settings($this->record);
        if (filled($data['google_analytics'] ?? null) && ! SiteQuality::analytics($this->record)) {
            unset($data['google_analytics']);
        }
        $data['presentation'] = SitePresentation::settings($data['home_sections'] ?? null);
        if (MoonPikStudio::active()) {
            $data['presentation']['showcase_order'] = MoonPikStudio::showcaseOrder($data['home_sections'] ?? null);
            foreach (MoonPikStudio::COPY as $key => $value) {
                if (blank($data[$key] ?? null)) {
                    $data[$key] = $value;
                }
            }
            $data['home_sections'] = MoonPikStudio::sections($data['home_sections'] ?? null);

            return $data;
        }
        $data['home_sections'] = tenant()?->sectorProfile()
            ? SectorCatalog::homeSections(tenant(), $data['home_sections'] ?? null)
            : array_values(array_filter(Setting::normalizeHomeSections($data['home_sections'] ?? null), fn (array $item) => isset(Setting::HOME_SECTION_DEFINITIONS[$item['key']])));

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $selected = collect($data['home_sections'] ?? [])->keyBy('key');
        if (isset($data['presentation']) && (tenant()?->sectorProfile() || MoonPikStudio::active())) {
            $value = array_replace(SitePresentation::settings($this->record->home_sections), $data['presentation']);
            $selected->put(SitePresentation::KEY, ['key' => SitePresentation::KEY, 'value' => $value]);
        }
        unset($data['presentation']);
        if (isset($data['quality'])) {
            $selected->put(SiteQuality::KEY, ['key' => SiteQuality::KEY, 'value' => $data['quality']]);
        }
        unset($data['quality']);
        $stored = collect($this->record->home_sections ?? [])->keyBy('key');
        $data['home_sections'] = Setting::normalizeHomeSections($selected->union($stored)->values()->all());

        return $data;
    }
}
