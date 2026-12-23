<?php

namespace App\Filament\App\Pages;

use App\Models\SectorRequest;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SectorRequests extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $slug = 'sektor-basvurulari';

    protected static ?string $title = 'Sektör başvuruları';

    protected static string|\UnitEnum|null $navigationGroup = 'İletişim ve Destek';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-inbox-stack';

    protected string $view = 'filament.app.pages.sector-table';

    public static function canAccess(): bool
    {
        return tenant()?->hasModule('requests') ?? false;
    }

    public function table(Table $table): Table
    {
        abort_unless(static::canAccess(), 403);

        return $table
            ->query(SectorRequest::query()->with('entry'))
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Henüz başvuru yok')
            ->columns([
                TextColumn::make('name')->label('Başvuran')->searchable()->description(fn (SectorRequest $record) => $record->email),
                TextColumn::make('kind')->label('Talep türü')->description(fn (SectorRequest $record) => $record->entry?->title),
                TextColumn::make('status')->label('Durum')->badge()->formatStateUsing(fn ($state) => SectorRequest::STATUSES[$state])
                    ->color(fn ($state) => match ($state) { 'new' => 'info', 'approved' => 'success', 'declined' => 'danger', default => 'gray' }),
                TextColumn::make('created_at')->label('Geliş zamanı')->dateTime('d.m.Y H:i', 'Europe/Istanbul')->sortable(),
            ])
            ->filters([SelectFilter::make('status')->label('Durum')->options(SectorRequest::STATUSES)])
            ->recordActions([
                EditAction::make()->label('İncele')->modalHeading('Başvuruyu incele')->modalSubmitActionLabel('Kaydet')
                    ->schema([
                        Section::make('Başvuru bilgileri')->schema([
                            TextEntry::make('name')->label('Ad'),
                            TextEntry::make('email')->label('E-posta')->copyable(),
                            TextEntry::make('phone')->label('Telefon')->placeholder('Belirtilmedi')->copyable(),
                            TextEntry::make('entry.title')->label('İlgili kayıt')->placeholder('Genel başvuru'),
                            TextEntry::make('quantity')->label('Talep edilen adet')->placeholder('Belirtilmedi'),
                            TextEntry::make('message')->label('Mesaj')->placeholder('Mesaj yazılmadı')->columnSpanFull(),
                        ])->columns(['md' => 2]),
                        Select::make('status')->label('Durum')->options(SectorRequest::STATUSES)->required(),
                        Textarea::make('note')->label('Ekip notu')->maxLength(3000)->rows(3),
                    ])
                    ->using(function (SectorRequest $record, array $data): SectorRequest {
                        abort_unless(static::canAccess(), 403);
                        $record->review($data['status'], $data['note'] ?? null);

                        return $record;
                    }),
            ]);
    }
}
