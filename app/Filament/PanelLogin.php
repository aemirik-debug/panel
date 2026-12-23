<?php

namespace App\Filament;

use Filament\Auth\Pages\Login;

class PanelLogin extends Login
{
    public function getHeading(): string
    {
        return 'Yönetim Paneli Girişi';
    }
}
