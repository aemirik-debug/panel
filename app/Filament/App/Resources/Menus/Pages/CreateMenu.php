<?php

namespace App\Filament\App\Resources\Menus\Pages;

use App\Filament\App\Resources\Menus\MenuResource;
use App\Models\Page;
use App\Filament\App\Forms\SiteCreateRecord;

class CreateMenu extends SiteCreateRecord
{
    protected static string $resource = MenuResource::class;

    protected function afterFill(): void
    {
        $pageId = request()->integer('sayfa');
        $page = $pageId ? Page::query()->where('is_active', true)->find($pageId) : null;

        if ($page) {
            $this->form->fill(array_replace($this->data, [
                'title' => $page->title,
                'menu_type' => 'custom_page',
                'page_id' => $page->getKey(),
                'url' => '/'.ltrim($page->slug, '/'),
            ]));
        }
    }
}
