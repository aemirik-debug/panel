<?php

namespace App\Filament\App\Forms;

use Filament\Forms\Components\DateTimePicker;
use Filament\Tables\Columns\TextColumn;

final class PublicationFields
{
    public static function time(bool $blankIsDraft = false): DateTimePicker
    {
        return DateTimePicker::make('published_at')->label('Yayın zamanı · Türkiye')
            ->timezone('Europe/Istanbul')->seconds(false)
            ->helperText($blankIsDraft
                ? 'Boşsa taslak kalır. Şimdi yayımlamak için bugünün saatini seçin.'
                : 'Yayın izni açıksa boş bırakılan içerik hemen, tarih verilen içerik seçilen saatte görünür. Toplu planlama için izni kapalı kaydedin.');
    }

    public static function status(?string $flag = null): TextColumn
    {
        return TextColumn::make('publication_status')->label('Yayın durumu')->badge()
            ->state(function ($record) use ($flag): string {
                if ($flag ? ! $record->{$flag} : ! $record->published_at) {
                    return 'Taslak';
                }

                return $record->published_at?->isFuture()
                    ? 'Planlı · '.$record->published_at->copy()->timezone('Europe/Istanbul')->format('d.m.Y H:i')
                    : 'Yayında';
            })->color(fn (string $state) => match ($state) {
                'Taslak' => 'gray', 'Yayında' => 'success', default => 'info',
            });
    }
}
