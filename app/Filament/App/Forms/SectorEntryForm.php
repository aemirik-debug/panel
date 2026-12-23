<?php

namespace App\Filament\App\Forms;

use App\Models\SectorEntry;
use App\Support\SectorCatalog;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SectorEntryForm
{
    private const RELATION_FIELDS = ['topics' => 'topic_id', 'people' => 'person_id', 'treatments' => 'service_id'];

    public static function schema(string $module): array
    {
        $definition = SectorCatalog::MODULES[$module];
        $fields = [];
        foreach ($definition['fields'] as $key => [$label, $type]) {
            $required = $definition['fields'][$key][2] ?? false;
            $name = in_array($key, ['starts_at', 'capacity'], true) ? $key : "details.{$key}";
            $field = match (true) {
                is_array($type) => Select::make($name)->options($type)->native(false),
                $type === 'date' => DateTimePicker::make($name)->seconds(false)->timezone('Europe/Istanbul'),
                $type === 'integer' => TextInput::make($name)->integer()->minValue($key === 'stock' ? 0 : 1)->maxValue(1_000_000),
                $type === 'money' => TextInput::make($name)->numeric()->minValue(0)->maxValue(10_000_000_000),
                $type === 'url' => TextInput::make($name)->url()->rule('url:http,https')->maxLength(1000),
                default => TextInput::make($name)->maxLength(160),
            };
            if ($key === 'capacity') {
                $field->minValue(fn (?SectorEntry $record) => max(1, $record?->confirmed_count ?? 0));
            }
            $fields[] = $field->label($label)->required($required);
        }

        foreach ($definition['relations'] ?? [] as $related => $label) {
            if (tenant()->hasModule($related)) {
                $fields[] = self::relation($related, $label);
            }
        }

        return array_values(array_filter([
            Section::make('İçerik')->schema([
                TextInput::make('title')->label('Başlık')->required()->maxLength(160)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?SectorEntry $record, ?string $state) => $record ? null : $set('slug', Str::limit(Str::slug($state ?? ''), 160, ''))),
                TextInput::make('slug')->label('Adres kısaltması')->required()->maxLength(160)
                    ->regex('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/')
                    ->scopedUnique(SectorEntry::class, ignoreRecord: true, modifyQueryUsing: fn (Builder $query) => $query->where('module', $module)),
                Textarea::make('summary')->label('Kısa özet')->maxLength(600)->rows(2),
                Textarea::make('body')->label('Ayrıntılar')->maxLength(30_000)->rows(9),
            ]),
            $fields ? Section::make('Sektöre özel bilgiler')->schema($fields)->columns(['md' => 2]) : null,
            Section::make('Görsel ve yayın')->schema([
                FileUpload::make('image')->label('Kapak fotoğrafı')->image()->disk('public')->directory('sector-media')
                    ->visibility('public')->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(8192),
                DateTimePicker::make('published_at')->label('Yayın zamanı (Türkiye)')
                    ->seconds(false)->timezone('Europe/Istanbul')
                    ->helperText('Boş bırakırsanız taslak kalır. Gelecek bir tarih seçerseniz saat geldiğinde yayımlanır.'),
            ]),
        ]));
    }

    private static function relation(string $module, string $label): Select
    {
        $lookup = fn () => SectorEntry::query()->where('module', $module);

        return Select::make(self::RELATION_FIELDS[$module])->label($label)->searchable()
            ->getSearchResultsUsing(fn (string $search) => $lookup()->whereLike('title', '%'.$search.'%')->orderBy('title')->limit(50)->pluck('title', 'id')->all())
            ->getOptionLabelUsing(fn ($value) => $lookup()->whereKey($value)->value('title'))
            ->rule(Rule::exists('tenant.sector_entries', 'id')->where('module', $module));
    }
}
