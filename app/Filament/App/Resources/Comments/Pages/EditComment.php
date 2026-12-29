<?php

namespace App\Filament\App\Resources\Comments\Pages;

use App\Filament\App\Resources\Comments\CommentResource;
use Filament\Actions\DeleteAction;
use App\Filament\App\Forms\SiteEditRecord;

class EditComment extends SiteEditRecord
{
    protected static string $resource = CommentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
