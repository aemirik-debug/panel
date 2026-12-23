<?php

namespace App\Filament;

use Filament\AvatarProviders\Contracts\AvatarProvider;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;

class PanelAvatarProvider implements AvatarProvider
{
    public function get(Model $record): string
    {
        $letters = htmlspecialchars(PanelIdentity::initials(Filament::getNameForDefaultAvatar($record)), ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $avatar = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48"><rect width="48" height="48" fill="#006a63"/><text x="24" y="25" dy=".32em" text-anchor="middle" fill="#fff" font-family="sans-serif" font-size="19" font-weight="600">'.$letters.'</text></svg>';

        return 'data:image/svg+xml,'.rawurlencode($avatar);
    }
}
