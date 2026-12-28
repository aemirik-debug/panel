<?php

namespace App\Filament\App\Resources\CustomPages\Schemas;

use App\Filament\App\Resources\Menus\MenuResource;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CustomPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            View::make('filament.app.components.editor-banner')
                ->viewData([
                    'label' => 'İçerik ve gezinme',
                    'heading' => 'Sayfa Editörü',
                    'description' => 'Sayfanın metnini, yayın durumunu ve arama görünümünü düzenleyin.',
                    'links' => MenuResource::canAccess() ? ['Menü oluşturucu' => MenuResource::getUrl()] : [],
                ])
                ->columnSpanFull(),

            Grid::make(['lg' => 3])
                ->schema([
                    Section::make('Sayfa içeriği')
                        ->schema([
                            TextInput::make('title')->label('Sayfa başlığı')->required()->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(function (Set $set, ?string $state, string $operation): void {
                                    if ($operation === 'create' && filled($state)) {
                                        $set('slug', Str::slug($state));
                                        $set('meta_title', Str::limit($state, 60, ''));
                                    }
                                }),
                            TextInput::make('slug')->label('Sayfa adresi')->required()->maxLength(255)
                                ->unique(ignoreRecord: true)->live(onBlur: true)
                                ->helperText('Yayındaki adresi değiştirirseniz mevcut bağlantılar etkilenebilir.'),
                            Textarea::make('excerpt')->label('Kısa özet')->rows(3)->maxLength(500)->live(onBlur: true),
                            RichEditor::make('content')->label('Sayfa içeriği')
                                ->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'orderedList', 'h2', 'h3', 'attachFiles', 'undo', 'redo'])
                                ->fileAttachmentsDisk('public')->fileAttachmentsDirectory('rich-editor/pages')
                                ->fileAttachmentsVisibility('public')->required(),
                        ])
                        ->columnSpan(['lg' => 2]),

                    Group::make([
                        Section::make('Yayın ve görünüm')
                            ->schema([
                                \App\Filament\App\Forms\PublicationFields::time(),
                                Toggle::make('is_active')->label('Yayın izni')->default(true)->inline(false),
                                FileUpload::make('featured_image')->label('Kapak görseli')
                                    ->image()->imageResizeMode('cover')->imageCropAspectRatio('16:9')
                                    ->imageResizeTargetWidth('1200')->imageResizeTargetHeight('675')
                                    ->maxSize(5120)->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->directory('pages')->disk('public')->preventFilePathTampering(),
                            ]),
                        Section::make('Arama sonucu görünümü')
                            ->schema([
                                View::make('filament.app.components.search-preview')
                                    ->viewData(fn (Get $get): array => [
                                        'heading' => $get('meta_title') ?: $get('title'),
                                        'description' => $get('meta_description') ?: $get('excerpt'),
                                        'address' => request()->getHost().'/'.ltrim((string) $get('slug'), '/'),
                                    ]),
                                TextInput::make('meta_title')->label('Arama başlığı')->maxLength(60)->live(debounce: 350),
                                Textarea::make('meta_description')->label('Arama açıklaması')->rows(3)->maxLength(160)->live(debounce: 350),
                            ]),
                    ])
                        ->columnSpan(['lg' => 1]),
                ])
                ->columnSpanFull(),
        ]);
    }
}
