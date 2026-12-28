<?php

namespace App\Filament\App\Pages;

use App\Support\PublicationCalendar as Calendar;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Livewire\Attributes\Locked;
use Livewire\WithPagination;

class PublicationPlanner extends Page
{
    use WithPagination;

    protected static ?string $slug = 'yayin-takvimi';
    protected static ?string $title = 'Yayın takvimi';
    protected static string|\UnitEnum|null $navigationGroup = 'İçerik';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?int $navigationSort = -2;
    protected string $view = 'filament.app.pages.publication-planner';

    public string $startDate;
    public string $times = '09:00';
    public string $searchTerm = '';
    public string $kind = '';
    public string $state = 'draft';
    public string $moveTo = '';

    #[Locked]
    public array $queue = [];
    #[Locked]
    public array $plan = [];
    #[Locked]
    public array $editing = [];

    public static function canAccess(): bool
    {
        return Calendar::types() !== [];
    }

    public function mount(): void
    {
        $this->startDate = now(Calendar::ZONE)->toDateString();
    }

    public function updated(string $field): void
    {
        $this->resetValidation();
        if (in_array($field, ['times', 'startDate'], true)) {
            $this->plan = [];
        }
        if (in_array($field, ['searchTerm', 'kind', 'state'], true)) {
            $this->resetPage();
            $this->editing = [];
        }
    }

    public function selectItem(string $key): void
    {
        $this->resetValidation();
        $this->plan = [];
        if (isset($this->queue[$key])) {
            unset($this->queue[$key]);
        } else {
            $this->queue[$key] = Calendar::rows([$key], 'draft')->first()->heading;
        }
    }

    public function shiftItem(string $key, int $by): void
    {
        $keys = array_keys($this->queue);
        $i = array_search($key, $keys, true);
        if ($i !== false && abs($by) === 1 && isset($keys[$i + $by])) {
            [$keys[$i], $keys[$i + $by]] = [$keys[$i + $by], $key];
            $this->queue = array_replace(array_flip($keys), $this->queue);
            $this->plan = [];
        }
    }

    public function clearQueue(): void
    {
        $this->queue = $this->plan = [];
        $this->resetValidation();
    }

    public function previewPlan(): void
    {
        $this->resetValidation();
        $this->plan = [];
        $this->plan = Calendar::preview(array_keys($this->queue), $this->startDate, $this->times);
    }

    public function savePlan(): void
    {
        Calendar::schedule(array_keys($this->queue), $this->startDate, $this->times, $this->plan);
        $count = count($this->plan);
        $this->clearQueue();
        $this->state = 'scheduled';
        $this->kind = $this->searchTerm = '';
        $this->resetPage();
        Notification::make()->title("$count içerik planlandı")->success()->send();
    }

    public function editTime(string $key): void
    {
        $entry = Calendar::rows([$key], 'scheduled')->first();
        $this->editing = [$key, $entry->published_at];
        $this->moveTo = \Carbon\CarbonImmutable::parse($entry->published_at, 'UTC')->timezone(Calendar::ZONE)->format('Y-m-d\TH:i');
    }

    public function changeTime(bool $cancel = false): void
    {
        if ($this->editing) {
            Calendar::change($this->editing[0], $this->editing[1], $cancel ? null : $this->moveTo);
            $this->editing = $this->plan = [];
            $this->resetValidation();
            $this->resetPage();
            Notification::make()->title($cancel ? 'İçerik taslağa döndü' : 'Saat güncellendi')->success()->send();
        }
    }

    protected function getViewData(): array
    {
        abort_unless(in_array($this->state, ['draft', 'scheduled', 'live'], true), 422);
        $records = Calendar::entries($this->state)
            ->when($this->kind !== '', fn ($q) => $q->where('kind', $this->kind))
            ->when($this->searchTerm !== '', fn ($q) => $q->where('heading', 'like', '%'.$this->searchTerm.'%'))
            ->orderBy($this->state === 'draft' ? 'updated_at' : 'published_at', $this->state === 'scheduled' ? 'asc' : 'desc')
            ->orderBy('kind')->orderBy('id')->paginate(20);

        return ['records' => $records, 'types' => Calendar::types()];
    }
}
