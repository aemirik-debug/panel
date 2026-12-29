<?php

namespace App\Filament\App\Resources\Post\Pages;

use App\Filament\App\Resources\Post\PostResource;
use App\Filament\App\Forms\SiteCreateRecord;

class CreatePost extends SiteCreateRecord
{
    protected static string $resource = PostResource::class;
}
