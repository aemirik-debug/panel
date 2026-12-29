<?php

namespace App\Filament\App\Forms;

use App\Models\SectorEntry;
use App\Support\SectorCatalog;
use App\Support\SiteTheme;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SectorEntryForm
{
    private const RELATION_FIELDS = [
        'topics' => 'topic_id', 'people' => 'person_id',
        'treatments' => 'service_id', 'developments' => 'service_id', 'courses' => 'service_id',
    ];

    public static function schema(string $module): array
    {
        $definition = SectorCatalog::MODULES[$module];
        $fields = [];
        foreach ($definition['fields'] as $key => [$label, $type]) {
            $required = $definition['fields'][$key][2] ?? false;
            $name = in_array($key, ['starts_at', 'capacity'], true) ? $key : "details.{$key}";
            $field = match (true) {
                is_array($type) => Select::make($name)->options($type)->native(false),
                in_array($type, ['date', 'datetime'], true) => DateTimePicker::make($name)->seconds(false)->timezone('Europe/Istanbul'),
                $type === 'integer' => TextInput::make($name)->integer()->minValue($key === 'stock' ? 0 : 1)->maxValue(1_000_000),
                $type === 'percent' => TextInput::make($name)->integer()->minValue(0)->maxValue(100),
                $type === 'position' => TextInput::make($name)->integer()->minValue(0)->maxValue(999),
                $type === 'money' => TextInput::make($name)->numeric()->minValue(0)->maxValue(10_000_000_000),
                $type === 'url' => TextInput::make($name)->url()->rule('url:http,https')->maxLength(1000),
                $type === 'link' => TextInput::make($name)->maxLength(1000)->rule(
                    fn () => function (string $attribute, mixed $value, \Closure $fail): void {
                        if (! is_string($value) || ! SiteTheme::safeLink($value)) {
                            $fail('Geçerli bir site içi yol veya http/https adresi girin.');
                        }
                    }
                ),
                $type === 'slug' => TextInput::make($name)->maxLength(160)->regex('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/'),
                $type === 'textarea' => Textarea::make($name)->rows(3)->maxLength(1000),
                $type === 'pdf' => self::privateUpload($name, ['application/pdf'], 'pdf'),
                $type === 'image' => self::privateUpload($name, ['image/jpeg', 'image/png', 'image/webp'], 'images'),
                default => TextInput::make($name)->maxLength(160),
            };
            if ($key === 'capacity') {
                $field->minValue(fn (?SectorEntry $record) => max(1, $record?->confirmed_count ?? 0));
            }
            $field->label($label)->required($required);
            if ($module === 'site_blocks' && $key === 'placement') {
                $field->live();
            }
            if ($module === 'site_blocks' && $key === 'page_slug') {
                $field->visible(fn (Get $get) => $get('details.placement') === 'page')
                    ->required(fn (Get $get) => $get('details.placement') === 'page');
            }
            $fields[] = $field;
        }

        foreach ($definition['relations'] ?? [] as $related => $label) {
            if (tenant()->hasModule($related)) {
                $fields[] = self::relation($related, $label);
            }
        }

        if ($definition['gallery'] ?? false) {
            $fields[] = FileUpload::make('details.gallery')->label('Fotoğraf galerisi')->multiple()->reorderable()->maxFiles(12)
                ->image()->imageEditor()->disk('public')->directory('sector-media/'.tenant('id'))->visibility('public')
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(8192)->preventFilePathTampering()->columnSpanFull();
        }
        if ($definition['specifications'] ?? false) {
            $fields[] = KeyValue::make('details.specifications')->label('Teknik özellik tablosu')
                ->keyLabel('Özellik')->valueLabel('Değer')->reorderable()->columnSpanFull();
        }
        if ($definition['publicationConsent'] ?? false) {
            $fields[] = Toggle::make('details.publication_consent')->label('İçeriğin yayımlanması için izin ve yayın uygunluğu doğrulandı')
                ->helperText('İzin kaydı veya yayın uygunluğu teyit edilene kadar bu içeriği taslakta tutun.')
                ->columnSpanFull();
        }

        $canTranslate = $module !== 'locales' && tenant()->hasModule('locales');

        return [
            Radio::make('publication_choice')->label('Ne zaman görünsün?')
                ->options(function (?SectorEntry $record) {
                    $options = ['now' => 'Hemen yayınla', 'later' => 'İleri bir tarihte yayınla', 'draft' => 'Taslak olarak kaydet'];

                    return $record?->published_at ? ['keep' => 'Yayın zamanını koru · '.$record->published_at->timezone('Europe/Istanbul')->format('d.m.Y H:i')] + $options : $options;
                })
                ->afterStateHydrated(fn ($component, ?SectorEntry $record) => $component->state($record?->published_at ? 'keep' : null))
                ->helperText('Yeni kayıtta seçim yapmazsanız taslak olarak saklanır.')
                ->live()->inline()->columnSpanFull(),
            DateTimePicker::make('published_at')->label('Yayın zamanı (Türkiye)')
                ->seconds(false)->timezone('Europe/Istanbul')
                ->required(fn (Get $get) => $get('publication_choice') === 'later')
                ->minDate(fn (Get $get) => $get('publication_choice') === 'later' ? now() : null)
                ->dehydratedWhenHidden()->visible(fn (Get $get) => $get('publication_choice') === 'later'),
            Tabs::make('İçerik kaydı')->columnSpanFull()->tabs(array_values(array_filter([
                Tab::make('İçerik')->icon('heroicon-o-pencil-square')->schema([
                    TextInput::make('title')->label('Başlık')->required()->maxLength(160)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Set $set, ?SectorEntry $record, ?string $state) => $record ? null : $set('slug', Str::limit(Str::slug($state ?? ''), 160, ''))),
                    TextInput::make('slug')->label('Sayfa adresi')->helperText('Başlıktan otomatik oluşturulur. Elle değiştirmeniz gerekmez.')->required()->maxLength(160)
                        ->regex('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/')
                        ->scopedUnique(SectorEntry::class, ignoreRecord: true, modifyQueryUsing: fn (Builder $query) => $query->where('module', $module)),
                    Textarea::make('summary')->label('Kısa özet')->live(onBlur: true)->maxLength(600)->rows(2),
                    Textarea::make('body')->label('Ayrıntılar')->live(onBlur: true)->maxLength(30_000)->rows(9),
                ]),
                $fields ? Tab::make('Ayrıntılar ve dosyalar')->icon('heroicon-o-adjustments-horizontal')->schema($fields)->columns(['md' => 2]) : null,
                $canTranslate ? Tab::make('İngilizce')->icon('heroicon-o-language')->schema([
                    TextInput::make('details.en.title')->label('İngilizce başlık')->maxLength(160),
                    Textarea::make('details.en.summary')->label('İngilizce özet')->maxLength(600)->rows(2),
                    Textarea::make('details.en.body')->label('İngilizce ayrıntılar')->maxLength(30_000)->rows(6),
                ]) : null,
                Tab::make('Kapak ve sıra')->icon('heroicon-o-eye')->schema([
                    FileUpload::make('image')->label('Kapak fotoğrafı')->image()->imageEditor()->disk('public')->directory('sector-media')
                        ->visibility('public')->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(8192)
                        ->preventFilePathTampering()->visible(! ($definition['publicationConsent'] ?? false)),
                    TextInput::make('details.sort_order')->label('Listedeki sıra')->integer()->minValue(1)->maxValue(9999)
                        ->helperText('Küçük sayı öne gelir. Tarihli haberler ve takvim kayıtları kendi tarihine göre sıralanır.')
                        ->visible(! isset($definition['fields']['starts_at']) && filled($definition['path']) && $module !== 'news'),
                ]),
                Tab::make('Önizleme')->icon('heroicon-o-eye')->schema([
                    View::make('filament.desk.sector-preview'),
                ]),
            ])))];
    }

    private static function privateUpload(string $name, array $types, string $directory): FileUpload
    {
        return FileUpload::make($name)->disk('local')->directory('sector-files/'.tenant('id').'/'.$directory)
            ->visibility('private')->acceptedFileTypes($types)->maxSize(10_240)
            ->preventFilePathTampering()->previewable(false)->openable(false);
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
