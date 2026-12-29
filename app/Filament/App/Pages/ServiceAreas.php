<?php

namespace App\Filament\App\Pages;

use App\Filament\App\Forms\PublicationFields;
use App\Models\Service;
use App\Models\ServiceArea;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

class ServiceAreas extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $slug = 'hizmet-bolgeleri';
    protected static ?string $title = 'Hizmet bölgeleri';
    protected static string|\UnitEnum|null $navigationGroup = 'İçerik';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-map-pin';
    protected string $view = 'filament.app.pages.sector-table';

    public static function canAccess(): bool
    {
        return ServiceArea::enabled();
    }

    public function table(Table $table): Table
    {
        $schema = fn () => [
            TextInput::make('city')->label('Şehir veya bölge')->required()->maxLength(70)
                ->live(onBlur: true)->afterStateUpdated(function ($state, $get, $set, $record) {
                    if (! $record && blank($get('slug'))) {
                        $set('slug', \Illuminate\Support\Str::slug((string) $state, '-', 'tr'));
                    }
                }),
            TextInput::make('slug')->label('Sayfa adresi')->helperText('Bölge adından alınır. Başka bir adres gerekiyorsa değiştirebilirsiniz.')->prefix('/hizmet-bolgeleri/')
                ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->maxLength(100)->required()->unique(table: ServiceArea::class, ignoreRecord: true),
            TextInput::make('title')->label('Sayfa başlığı')->required()->maxLength(100),
            Textarea::make('intro')->label('Kısa tanıtım ve arama açıklaması')->required()->minLength(45)->maxLength(200)->helperText('45 ile 200 karakter arasında yazın.'),
            TextInput::make('focus')->label('Örneğin başlığı')->required()->maxLength(180),
            Textarea::make('example')->label('Bu bölgeye özgü ihtiyaç ve örnek senaryo')->required()->minLength(80)->rows(4)->helperText('En az 80 karakter yazın. Bölgeye ve işe özgü bir örnek kullanın.'),
            Textarea::make('steps')->label('Çözüm adımları · Her satıra bir adım yazın')->required()->rows(5),
            Textarea::make('question')->label('Sık sorulan soru')->required(),
            Textarea::make('answer')->label('Cevap')->required(),
            Select::make('service_slug')->label('İlgili hizmet')->options(fn () => Service::where('is_active', true)->pluck('title', 'slug'))->visible(tenant()->publishesModule('services')),
            PublicationFields::time(true),
        ];

        return $table->query(ServiceArea::query())->defaultSort('city')
            ->columns([
                TextColumn::make('city')->label('Bölge')->searchable()->sortable(),
                TextColumn::make('title')->label('Başlık')->wrap(),
                PublicationFields::status(),
            ])->headerActions([
                Action::make('index')->label('Sitede aç')->url('/hizmet-bolgeleri', true)->visible(fn () => ServiceArea::published()->exists()),
                CreateAction::make()->label('Bölge ekle')->schema($schema)->createAnother(false),
            ])->recordActions([
                Action::make('view')->label('Görüntüle')->url(fn ($record) => '/hizmet-bolgeleri/'.$record->slug, true)
                    ->visible(fn ($record) => $record->published_at?->isPast()),
                EditAction::make()->schema($schema),
            ]);
    }
}
