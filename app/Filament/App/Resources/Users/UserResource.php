<?php

namespace App\Filament\App\Resources\Users; // Klasörüne uygun namespace

use App\Filament\App\Resources\Users\Pages; // Klasörüne uygun namespace
use App\Filament\Traits\HasPackageModule;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    use HasPackageModule;

    protected static ?string $packageModule = 'users';
    protected static ?string $model = User::class;

    protected static ?string $modelLabel = 'Yönetici';
    protected static ?string $pluralModelLabel = 'Yöneticiler';

    // HATAYI ÇÖZEN KISIM: Tip tanımını tam olarak Filament'in istediği formata getirdik
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?int $navigationSort = 110;

    public static function getNavigationGroup(): ?string
    {
        return 'Ayarlar';
    }

    public static function getNavigationLabel(): string
    {
        return 'Yöneticiler';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Yönetici bilgileri')
                    ->description('Bu kişi, site yönetimindeki içerik ve ayarları değiştirebilir. Yalnızca yetki vermek istediğiniz kişileri ekleyin.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Ad soyad')
                            ->required(),
                        TextInput::make('email')
                            ->label('E-posta adresi')->helperText('Yönetici bu e-posta adresiyle giriş yapar.')
                            ->email()
                            ->unique(ignoreRecord: true)
                            ->required(),
                        TextInput::make('password')
                            ->label('Parola')
                            ->helperText(fn (string $operation) => $operation === 'edit' ? 'Mevcut parolayı korumak için boş bırakın.' : null)
                            ->password()->revealable()->autocomplete('new-password')
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $operation): bool => $operation === 'create'),
                    ])->columns(1)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('No')->toggleable(isToggledHiddenByDefault: true)->sortable(),
                TextColumn::make('name')->label('Ad soyad')->searchable(),
                TextColumn::make('email')->label('E-posta adresi')->searchable(),
            ])
            ->actions([
                EditAction::make()->label('Düzenle')->button(),
                DeleteAction::make()->label('Sil')->button(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
