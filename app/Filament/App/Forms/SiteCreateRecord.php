<?php

namespace App\Filament\App\Forms;

use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;

abstract class SiteCreateRecord extends CreateRecord
{
    public function areFormActionsSticky(): bool
    {
        return true;
    }

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()
            ->label($this->getResource() === \App\Filament\App\Resources\SupportTickets\SupportTicketResource::class
                ? 'Talebi gönder' : 'Kaydet')
            ->icon('heroicon-m-check');
    }

    protected function getCreateAnotherFormAction(): Action
    {
        return parent::getCreateAnotherFormAction()->label('Kaydet ve yeni ekle');
    }
}
