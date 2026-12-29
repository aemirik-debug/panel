<?php

namespace App\Filament\App\Forms;

use Filament\Resources\Pages\EditRecord;

abstract class SiteEditRecord extends EditRecord
{
    public function areFormActionsSticky(): bool
    {
        return true;
    }
}
