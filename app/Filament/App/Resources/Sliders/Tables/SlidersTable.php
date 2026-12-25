<?php

namespace App\Filament\App\Resources\Sliders\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class SlidersTable
{
    public static function configure(Table $table): Table
    {
        return $table
			->reorderable('sort')
			->defaultSort('sort', 'asc') 
            ->columns([
                ImageColumn::make('image')
                    ->label('Görsel')
                    ->disk('public')
                    ->circular() 
                    ->width(50),
                
                TextColumn::make('title')
                    ->label('Başlık')
                    ->searchable(),

                TextColumn::make('slider_model')
                    ->label('Model')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'split_layout' => 'Bölünmüş',
                        default => 'Tam genişlik',
                    })
                    ->badge(),
                
                IconColumn::make('is_active')
                    ->label('Yayında')->boolean(),
            ])
            ->filters([
                //
            ])

            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([


        \Filament\Actions\DeleteBulkAction::make()
            ->label('Seçilenleri sil'),
    ]);
    }
}
