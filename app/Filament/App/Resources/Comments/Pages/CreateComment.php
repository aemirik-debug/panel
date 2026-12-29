<?php

namespace App\Filament\App\Resources\Comments\Pages;

use App\Filament\App\Resources\Comments\CommentResource;
use App\Filament\App\Forms\SiteCreateRecord;

class CreateComment extends SiteCreateRecord
{
    protected static string $resource = CommentResource::class;
}
