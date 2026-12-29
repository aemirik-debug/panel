<?php

namespace App\Filament\App\Pages;

use App\Models\Contact;
use App\Support\DanceSchool;
use App\Support\DeskInbox;
use App\Support\MoonPikStudio;
use Filament\Actions\Action;
use Filament\Forms\Components\{Select, Textarea, TextInput};
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;

class DanceInbox extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $slug = 'dans-okulu-talepleri';
    protected static ?string $title = 'Dans okulu talepleri';
    protected static string|\UnitEnum|null $navigationGroup = 'Demolar';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-inbox-stack';
    protected static ?int $navigationSort = 2;
    protected string $view = 'filament.app.pages.sector-table';

    public static function canAccess(): bool
    {
        return MoonPikStudio::active() && tenant()->hasModule('contacts');
    }

    public function getSubheading(): string
    {
        return 'Gülüm Pekcan demosundan gelen talepler. Durum ve ekip notları ziyaretçiye gönderilmez.';
    }

    public function table(Table $table): Table
    {
        $forms = collect(DanceSchool::REQUESTS)->mapWithKeys(fn ($name) => ['Dans okulu · '.$name => $name])->all();
        $records = Contact::query()->whereIn('form_name', array_keys($forms))->select('contacts.*')
            ->addSelect(['lead_stage'=>DB::connection('tenant')->table('desk_leads')->select('stage')
                ->where('source','contact')->whereColumn('record_id','contacts.id')->limit(1)]);
        $state = fn (Contact $record) => $record->lead_stage ?: ($record->is_read ? 'seen' : 'new');

        return $table->query($records)->defaultSort('created_at','desc')
            ->columns([
                TextColumn::make('created_at')->label('Geliş')->dateTime('d.m.Y H:i')->timezone('Europe/Istanbul')->sortable(),
                TextColumn::make('name')->label('Ad soyad')->searchable()->wrap(),
                TextColumn::make('subject')->label('Talep ve eğitim')->searchable()->wrap(),
                TextColumn::make('phone')->label('Telefon')->searchable(),
                TextColumn::make('lead_stage')->label('Durum')->state(fn (Contact $record) => DeskInbox::STAGES[$state($record)] ?? 'Yeni talep')
                    ->badge()->color(fn (Contact $record) => $state($record) === 'new' ? 'warning' : 'success'),
            ])->filters([
                SelectFilter::make('form_name')->label('Talep türü')->options($forms),
            ])->recordActions([
                Action::make('manage')->label('Talebi aç')->icon('heroicon-o-envelope-open')->modalHeading('Dans okulu talebi')
                    ->fillForm(fn (Contact $record) => $record->only(['name','email','phone','message','note']) + ['stage'=>$state($record)])
                    ->schema([
                        TextInput::make('name')->label('Ad soyad')->disabled(),
                        TextInput::make('phone')->label('Telefon')->disabled(),
                        TextInput::make('email')->label('E-posta')->disabled(),
                        Textarea::make('message')->label('Talep')->disabled()->rows(5),
                        Select::make('stage')->label('Takip durumu')->required()->options(DeskInbox::STAGES),
                        Textarea::make('note')->label('Ekip notu')->maxLength(2000),
                    ])->modalSubmitActionLabel('Durumu kaydet')
                    ->action(function (Contact $record, array $data) use ($forms) {
                        abort_unless(static::canAccess() && isset($forms[$record->form_name]),403);
                        DeskInbox::progress('contact', $record->id, $data['stage'], $data['note'] ?? null);
                    }),
            ]);
    }
}
