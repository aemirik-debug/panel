<?php

namespace App\Filament\App\Resources\Comments;

use App\Filament\App\Resources\Comments\Pages;
use App\Filament\Traits\HasPackageModule;
use App\Models\Comment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use App\Filament\App\Forms\PhotoUpload;
use Filament\Forms\Components\TextInput;

class CommentResource extends Resource
{
    use HasPackageModule;

    protected static ?string $packageModule = 'comments';
    protected static ?string $model = Comment::class;

    protected static ?string $modelLabel = 'Referans';
    protected static ?string $pluralModelLabel = 'Referanslar';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    public static function getNavigationLabel(): string
    {
        return \App\Support\MoonPikStudio::active() ? 'Firma logoları' : 'Referanslar';
    }

    public static function getModelLabel(): string
    {
        return \App\Support\MoonPikStudio::active() ? 'Firma logosu' : 'Referans';
    }

    public static function getPluralModelLabel(): string
    {
        return static::getNavigationLabel();
    }

    public static function getPluralLabel(): string
    {
        return \App\Support\MoonPikStudio::active() ? 'Firma logoları' : 'Referanslar';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'İçerik';
    }

    protected static ?int $navigationSort = 40;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make(\App\Support\MoonPikStudio::active() ? 'Firma bilgileri' : 'Referans bilgileri')
                    ->schema([
                        TextInput::make('name_surname')
                            ->label('Firma adı')
                            ->placeholder('Örneğin Arkon Mimarlık')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('position')
                            ->label('Proje veya hizmet başlığı')
                            ->helperText('Örneğin kurumsal web sitesi veya e-ticaret')
                            ->maxLength(255),

                        PhotoUpload::framed('image', 250, 250, fit: true)
                            ->label('Firma Logosu (250x250)')
                            ->directory('referrals')->disk('public'),

                        \Filament\Forms\Components\Textarea::make('comment')
                            ->label('Kısa açıklama')
                            ->placeholder('Birlikte yaptığınız işi bir cümleyle anlatın.')
                            ->required()
                            ->rows(5),

                        \App\Filament\App\Forms\PublicationFields::time(),
                        \Filament\Forms\Components\Toggle::make('is_active')
                            ->label('Yayın izni')
                            ->default(true),
                    ])
                    ->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Görüntü')
                    ->square()
                    ->size(56),

                TextColumn::make('name_surname')
                    ->label('Firma')
                    ->searchable(),

                TextColumn::make('position')
                    ->label('Proje')
                    ->limit(30),

                TextColumn::make('comment')
                    ->label('Açıklama')
                    ->limit(50),

                \App\Filament\App\Forms\PublicationFields::status('is_active'),

                TextColumn::make('created_at')
                    ->label('Tarih')
                    ->dateTime('d.m.Y')
                    ->sortable(),
            ])
            ->actions([
                EditAction::make()->label('Düzenle')->button(),
                DeleteAction::make()->label('Sil')->button(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListComments::route('/'),
            'create' => Pages\CreateComment::route('/create'),
            'edit' => Pages\EditComment::route('/{record}/edit'),
        ];
    }
}
