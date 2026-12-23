<?php

namespace App\Filament;

use App\Models\Portfolio;
use App\Support\MoonPikStudio;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

final class StudioContent
{
    public static function import(string $resource): Action
    {
        $model = $resource::getModel();
        $projects = $model === Portfolio::class;
        $allowed = fn () => MoonPikStudio::active() && $resource::canAccess() && $resource::canCreate();

        return Action::make('importStudio')
            ->label($projects ? 'Referansları panele aktar' : 'Hizmetleri panele aktar')
            ->icon('heroicon-o-arrow-down-tray')
            ->visible(fn () => $allowed() && ! $model::query()->exists())
            ->requiresConfirmation()
            ->modalHeading('Sitedeki içerikleri düzenlemeye başlayın')
            ->modalDescription('Şu an yayında görünen başlangıç içerikleri bu listeye kaydedilecek. Ardından her birini ayrı ayrı düzenleyebilir veya yayından kaldırabilirsiniz.')
            ->modalSubmitActionLabel('Panele aktar')
            ->action(function () use ($model, $allowed) {
                abort_unless($allowed(), 403);
                (new $model)->getConnection()->transaction(function () use ($model) {
                    if (! $model::query()->exists()) {
                        foreach (MoonPikStudio::defaults($model) as $row) {
                            $model::create($row);
                        }
                    }
                });
                Notification::make()->title('İçerikler düzenlemeye hazır')->success()->send();
            });
    }
}
