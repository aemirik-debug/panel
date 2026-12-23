<?php

namespace App\Filament\App\Resources\Contacts\Pages;

use App\Filament\App\Resources\Contacts\ContactResource;
use Filament\Resources\Pages\ListRecords;
use pxlrbt\FilamentExcel\Actions\Pages\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class ListContacts extends ListRecords
{
    protected static string $resource = ContactResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportAction::make()
                ->label('Excel\'e Aktar')
                ->color('primary')
                ->icon('heroicon-o-document-arrow-down')
                ->exports([
                    ExcelExport::make()
                        ->fromTable()
                        ->withFilename('form_kayitlari_' . date('Y_m_d'))
                ]),
        ];
    }
    public function getSubheading(): ?string
    {
        return 'Mesajı açtığınızda okundu olarak işaretlenir. Ekibiniz için bir not bırakabilirsiniz.';
    }
}
