<?php

namespace App\Filament\App\Resources\Contacts;

use App\Filament\App\Resources\Contacts\Pages;
use App\Filament\Traits\HasPackageModule;
use App\Models\Contact;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class ContactResource extends Resource
{
    use HasPackageModule;

    protected static ?string $packageModule = 'contacts';
    protected static ?string $model = Contact::class;

    protected static ?string $modelLabel = 'Ziyaretçi mesajı';
    protected static ?string $pluralModelLabel = 'Ziyaretçi mesajları';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    public static function getNavigationLabel(): string
    {
        return 'Ziyaretçi mesajları';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'İletişim ve Destek';
    }

    protected static ?int $navigationSort = 10;

    public static function getPluralLabel(): string
    {
        return 'Ziyaretçi mesajları';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Ad Soyad')
                ->disabled(),

            TextInput::make('email')
                ->label('E-posta')
                ->email()
                ->disabled(),

            TextInput::make('phone')
                ->label('Telefon')
                ->disabled(),

            TextInput::make('subject')
                ->label('Konu')
                ->disabled(),

            Textarea::make('message')
                ->label('Mesaj')
                ->disabled()
                ->rows(6),

            Textarea::make('note')
                ->label('Ekip notu')
                ->rows(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Ad Soyad')
                    ->searchable(),

                TextColumn::make('subject')
                    ->label('Konu')
                    ->searchable(),

                TextColumn::make('new_badge')
                    ->label('Durum')
                    ->badge()
                    ->color(fn (Contact $record) => $record->is_read ? 'gray' : 'info')
                    ->state(fn (Contact $record): string => $record->is_read ? 'Okundu' : 'Yeni'),

                TextColumn::make('created_at')->label('Geldiği tarih')->dateTime('d.m.Y H:i')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                \Filament\Tables\Filters\Filter::make('unread')->label('Sadece okunmamış mesajlar')
                    ->query(fn ($query) => $query->where('is_read', false)),
            ])
            ->defaultPaginationPageOption(25)
            ->actions([
                EditAction::make()
                    ->label('Mesajı aç')
                    ->button()
                    ->icon('heroicon-o-envelope-open')
                    ->modalHeading(fn ($record) => "İletişim Formu - {$record->name}")
                    ->fillForm(function (Contact $record): array {
                        if (! $record->is_read) {
                            $record->update(['is_read' => true]);
                        }

                        return $record->attributesToArray();
                    })
                    ->form([
                        TextInput::make('name')
                            ->label('Ad Soyad')
                            ->disabled(),

                        TextInput::make('email')
                            ->label('E-posta')
                            ->email()
                            ->disabled(),

                        TextInput::make('phone')
                            ->label('Telefon')
                            ->disabled(),

                        TextInput::make('subject')
                            ->label('Konu')
                            ->disabled(),

                        Textarea::make('message')
                            ->label('Mesaj')
                            ->disabled()
                            ->rows(6),

                        Textarea::make('note')
                            ->label('Ekip notu')
                            ->rows(3),
                    ]),

                DeleteAction::make()
                    ->label('Sil')
                    ->button(),
            ])
            ->bulkActions([
                DeleteBulkAction::make()->label('Seçilileri Sil'),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContacts::route('/'),
        ];
    }
}
