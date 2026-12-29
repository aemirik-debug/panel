<?php

namespace App\Filament\App\Pages;

use App\Filament\App\Resources\ProductResource;
use App\Models\DeskPost;
use App\Models\Setting;
use App\Models\SocialMedia;
use App\Support\DeskDraft;
use App\Support\DeskInbox;
use App\Support\DeskMenu;
use App\Support\DeskPrices;
use App\Support\DeskUndo;
use Carbon\CarbonImmutable;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\WithPagination;

class EasyDesk extends Page
{
    use WithPagination;

    protected static ?string $slug = 'kolay/{screen}';

    protected static ?string $title = 'Kolay yönetim';

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.app.pages.easy-desk';

    #[Locked]
    public string $screen = '';

    #[Locked]
    public string $site = '';

    #[Locked]
    public string $source = '';

    #[Locked]
    public int $rowId = 0;

    #[Locked]
    public array $versions = [];

    #[Locked]
    public array $existing = [];

    #[Locked]
    public ?string $preview = null;

    #[Locked]
    public string $message = '';

    public string $name = '';

    public string $phone = '';

    public string $email = '';

    public string $address = '';

    public string $whatsapp = '';

    public string $queryText = '';

    public string $filterStage = '';

    public string $stage = '';

    public string $note = '';

    public string $brief = '';

    public string $headline = '';

    public string $body = '';

    public string $description = '';

    public string $alt = '';

    public string $social = '';

    public string $mode = 'now';

    public string $when = '';

    public array $uploads = [];

    public string $group = '';

    public string $amount = '';

    public static function canAccess(): bool
    {
        return tenant() !== null && filament()->getId() === 'app';
    }

    public function mount(string $screen): void
    {
        $this->screen = $screen;
        $this->site = (string) tenant('id');
        $this->guard($screen);
        if ($screen === 'fiyatlar') {
            $this->group = array_key_first(DeskPrices::groups());
        }
        if ($screen === 'isletme') {
            if (tenant()->hasModule('settings')) {
                $s = Setting::first();
                $this->name = (string) $s?->site_name;
                $this->phone = (string) $s?->phone;
                $this->email = (string) $s?->email;
                $this->address = (string) $s?->address;
                $this->versions['info'] = DeskUndo::version($s);
            }
            if (tenant()->hasModule('social_media')) {
                $social = SocialMedia::first();
                $this->whatsapp = (string) $social?->whatsapp_number;
                $this->versions['social'] = DeskUndo::version($social);
            }
        }
        if ($screen === 'talepler' && request('durum') === 'new') {
            $this->filterStage = 'new';
        }
        if ($screen === 'paylas' && request()->integer('id')) {
            $post = DeskPost::findOrFail(request()->integer('id'));
            $this->rowId = $post->id;
            $this->loadPost($post);
        }
    }

    public function hydrate(): void
    {
        $this->guard($this->screen);
    }

    private function guard(string $screen): void
    {
        abort_unless(self::canAccess() && (string) tenant('id') === $this->site && $screen === $this->screen, 403);
        abort_unless(match ($screen) {
            'isletme' => tenant()->hasModule('settings') || tenant()->hasModule('social_media'),
            'paylas','liste' => DeskPost::enabled(),
            'talepler' => (bool) DeskInbox::sources(),
            'fiyatlar' => (bool) DeskPrices::groups(),
            'rehber' => true,
            default => false,
        }, 404);
    }

    public function updatedUploads(): void
    {
        $this->guard('paylas');
        $this->validate(['uploads' => 'array|max:8', 'uploads.*' => 'file|mimetypes:image/jpeg,image/png,image/webp,video/mp4,video/webm|max:12288'],
            ['uploads.*.*' => 'JPG, PNG, WebP, MP4 veya WebM seçin. Dosya sınırı 12 MB.']);
    }

    public function updatedQueryText(): void
    {
        $this->resetPage();
    }

    public function updatedFilterStage(): void
    {
        $this->resetPage();
    }

    public function undo(): void
    {
        DeskUndo::restore();
        session()->flash('desk_notice', 'Son değişiklik geri alındı. Yeni paylaşımlar taslaklarda kalır.');
        $this->redirect(DeskMenu::link($this->screen === 'paylas' ? 'liste' : $this->screen));
    }

    public function updatedGroup(): void
    {
        $this->guard('fiyatlar');
        $this->cancelPrice();
        $this->resetPage();
    }

    public function editPrice(int $id): void
    {
        $this->guard('fiyatlar');
        $row = DeskPrices::query($this->group)->findOrFail($id);
        $this->versions = ['price' => DeskUndo::version($row), 'group' => $this->group];
        $this->rowId = $row->id;
        $this->amount = DeskPrices::price($row) ?? '';
        $this->message = '';
        $this->dispatch('desk-top');
    }

    public function cancelPrice(): void
    {
        $this->guard('fiyatlar');
        $this->rowId = 0;
        $this->resetValidation();
    }

    public function savePrice(): void
    {
        $this->guard('fiyatlar');
        abort_unless($this->group === ($this->versions['group'] ?? null), 403);
        $this->validate(['amount' => ['required', 'regex:/^\d{1,8}([,.]\d{1,2})?$/D']], ['amount.*' => 'Fiyatı 1250,50 gibi, binlik ayırıcı kullanmadan yazın.']);
        $undo = DB::connection('tenant')->transaction(function () {
            $row = DeskPrices::query($this->group)->findOrFail($this->rowId);
            DeskUndo::verify($row, $this->versions['price']);
            $before = $row->getRawOriginal();
            $price = str_replace(',', '.', $this->amount);
            if ($this->group === 'products') {
                abort_unless(ProductResource::canEdit($row), 403);
                $row->price = $price;
            } else {
                $row->details = array_replace($row->details ?? [], ['price' => (float) $price]);
            }
            $row->save();

            return DeskUndo::snapshot($row, $before);
        });
        DeskUndo::remember([$undo]);
        $this->cancelPrice();
        $this->message = 'Fiyat kaydedildi.';
    }

    public function saveInfo(): void
    {
        $this->guard('isletme');
        $records = [];
        if (tenant()->hasModule('settings')) {
            $this->validate(['name' => 'required|string|max:255', 'email' => 'nullable|email|max:255',
                'phone' => 'nullable|max:30|regex:/^[+0-9(). \-]+$/', 'address' => 'nullable|max:255'],
                [], ['name' => 'İşletme adı', 'phone' => 'Telefon', 'email' => 'E-posta', 'address' => 'Adres']);
            $records[] = [Setting::class, 'info', ['site_name' => trim($this->name), 'email' => trim($this->email),
                'phone' => trim($this->phone), 'address' => trim($this->address)]];
        }
        if (tenant()->hasModule('social_media')) {
            $this->validate(['whatsapp' => 'nullable|string|max:30|regex:/^[+0-9(). \-]+$/']);
            $number = preg_replace('/\D/', '', $this->whatsapp);
            if (preg_match('/^0?[1-9]\d{9}$/D', $number)) {
                $number = '90'.ltrim($number, '0');
            }
            if ($number !== '' && ! preg_match('/^[1-9]\d{7,14}$/D', $number)) {
                throw ValidationException::withMessages(['whatsapp' => 'Başına ülke kodu ekleyerek numarayı kontrol edin.']);
            }
            $this->whatsapp = $number;
            $records[] = [SocialMedia::class, 'social', ['whatsapp_number' => $number]];
        }
        $undo = DB::connection('tenant')->transaction(function () use ($records) {
            $rows = [];
            foreach ($records as [$model,$key,$data]) {
                $row = $model::first();
                DeskUndo::verify($row, $this->versions[$key] ?? '');
                if (! $row && ! array_filter($data)) {
                    continue;
                }
                $row ??= new $model;
                $before = $row->getRawOriginal();
                $row->fill($data);
                if ($row->isDirty()) {
                    $row->save();
                    if ($row instanceof SocialMedia && \App\Support\MoonPikStudio::active()) {
                        DB::connection('tenant')->table('studio_publications')
                            ->insertOrIgnore(['area' => 'desk_whatsapp', 'record_id' => $row->id]);
                    }
                    $rows[] = DeskUndo::snapshot($row, $before);
                }
            }

            return $rows;
        });
        if ($undo) {
            DeskUndo::remember($undo);
        }
        session()->flash('desk_notice', 'İletişim bilgileriniz kaydedildi.');
        $this->redirect(DeskMenu::link('isletme'));
    }

    public function readLead(string $source, int $id): void
    {
        $this->guard('talepler');
        $row = DeskInbox::record($source, $id);
        $this->source = $source;
        $this->rowId = $row->id;
        $this->stage = DeskInbox::rows()->where(['id' => $id, 'source' => $source])->value('stage');
        $this->note = (string) $row->note;
        $this->versions = ['lead' => DeskUndo::version($row), 'stage' => $this->stage];
        $this->message = '';
        $this->dispatch('desk-top');
    }

    public function closeLead(): void
    {
        $this->guard('talepler');
        $this->rowId = 0;
        $this->source = '';
    }

    public function saveLead(): void
    {
        $this->guard('talepler');
        $this->validate(['note' => 'nullable|string|max:3000', 'stage' => 'required|in:'.implode(',', array_keys(DeskInbox::STAGES))]);
        $undo = DB::connection('tenant')->transaction(function () {
            $row = DeskInbox::record($this->source, $this->rowId);
            DeskUndo::verify($row, $this->versions['lead'] ?? '');
            $old = DeskInbox::rows()->where(['id' => $row->id, 'source' => $this->source])->value('stage');
            if ($old !== $this->versions['stage']) {
                throw ValidationException::withMessages(['change' => 'Durum değişti. Talebi yeniden açın.']);
            }
            $before = $row->getRawOriginal();
            DeskInbox::progress($this->source, $row->id, $this->stage, $this->note);

            return DeskUndo::snapshot($row, $before, $this->source, $old);
        });
        DeskUndo::remember([$undo]);
        $this->message = 'Takip durumu kaydedildi.';
        $this->closeLead();
        $this->resetPage();
    }

    private function loadPost(DeskPost $p): void
    {
        $this->versions = ['post' => DeskUndo::version($p)];
        $this->existing = $p->media;
        $this->headline = $p->title;
        $this->body = $p->body;
        $this->description = (string) $p->description;
        $this->social = (string) $p->social;
        $this->alt = $p->media[0]['alt'] ?? '';
        $this->mode = ! $p->published_at ? 'draft' : ($p->published_at->isFuture() ? 'later' : 'now');
        $this->when = $p->published_at?->timezone('Europe/Istanbul')->format('Y-m-d\TH:i') ?? '';
    }

    public function suggest(bool $ai = false): void
    {
        $this->guard('paylas');
        $this->validate(['brief' => 'required|string|min:5|max:1500'], ['brief.*' => 'Kısa notunuzu 5 ile 1500 karakter arasında yazın.']);
        $copy = DeskDraft::make($this->brief, $ai);
        $this->headline = $copy['title'];
        foreach (['body', 'description', 'social', 'alt'] as $key) {
            $this->$key = $copy[$key];
        }
        $this->preview = null;
        $this->message = 'Öneri hazır. Metinleri kontrol edip dilediğiniz gibi değiştirin.';
    }

    public function removeFile(int $i, bool $saved): void
    {
        $this->guard('paylas');
        $field = $saved ? 'existing' : 'uploads';
        unset($this->{$field}[$i]);
        $this->preview = null;
    }

    private function validatePost(): void
    {
        $this->guard('paylas');
        $this->validate([
            'headline' => 'required|string|max:160', 'body' => 'nullable|string|max:5000', 'description' => 'nullable|string|max:165',
            'social' => 'nullable|string|max:700', 'alt' => 'nullable|string|max:180', 'mode' => 'required|in:now,later,draft',
            'when' => 'exclude_unless:mode,later|required|date_format:Y-m-d\TH:i',
            'uploads' => 'array|max:8', 'uploads.*' => 'required|file|mimetypes:image/jpeg,image/png,image/webp,video/mp4,video/webm|max:12288',
        ], ['headline.required' => 'Paylaşımınıza bir başlık yazın.', 'when.*' => 'İleri bir gün ve saat seçin.',
            'uploads.*.*' => 'JPG, PNG, WebP, MP4 veya WebM seçin. Her dosya en fazla 12 MB olabilir.']);
        if ($this->mode === 'later' && ! CarbonImmutable::parse($this->when, 'Europe/Istanbul')->isFuture()) {
            throw ValidationException::withMessages(['when' => 'Türkiye saatine göre gelecekte bir zaman seçin.']);
        }
        if (count($this->uploads) + count($this->existing) > 8) {
            throw ValidationException::withMessages(['uploads' => 'Bir paylaşımda en fazla 8 dosya kullanabilirsiniz.']);
        }
    }

    private function signature(): string
    {
        return hash('sha256', serialize([$this->headline, $this->body, $this->description, $this->social, $this->alt, $this->mode, $this->when,
            $this->existing, array_map(fn ($f) => $f->getFilename(), $this->uploads)]));
    }

    public function reviewPost(): void
    {
        $this->validatePost();
        $this->preview = $this->signature();
        $this->message = '';
        $this->dispatch('desk-top');
    }

    public function revise(): void
    {
        $this->preview = null;
    }

    public function savePost(): void
    {
        $this->validatePost();
        if ($this->signature() !== $this->preview) {
            throw ValidationException::withMessages(['change' => 'Önce son halini önizleyin.']);
        }
        $media = array_values($this->existing);
        $paths = [];
        try {
            foreach ($this->uploads as $file) {
                $type = $file->getMimeType();
                $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'video/mp4' => 'mp4', 'video/webm' => 'webm'][$type];
                $path = $file->storeAs('desk/'.hash('sha256', $this->site), Str::uuid().'.'.$ext, 'local');
                if (! $path || ! Storage::disk('local')->exists($path)) {
                    throw new \RuntimeException('Upload failed');
                }
                $paths[] = $path;
                $media[] = ['type' => $type, 'path' => $path, 'alt' => $this->alt ?: $this->headline];
            }
            if ($media && filled($this->alt)) {
                $media[0]['alt'] = $this->alt;
            }
            $undo = DB::connection('tenant')->transaction(function () use ($media) {
                $post = $this->rowId ? DeskPost::findOrFail($this->rowId) : new DeskPost;
                if ($this->rowId) {
                    DeskUndo::verify($post, $this->versions['post'] ?? '');
                }
                $before = $post->getRawOriginal();
                $post->slug ??= (Str::limit(Str::slug($this->headline), 150, '') ?: 'paylasim').'-'.Str::lower(Str::random(8));
                $post->fill(['title' => trim($this->headline), 'body' => trim($this->body), 'media' => $media,
                    'social' => $this->social, 'description' => $this->description,
                    'published_at' => match ($this->mode) {
                        'draft' => null, 'later' => CarbonImmutable::parse($this->when, 'Europe/Istanbul')->utc(),
                        default => $post->published_at?->isPast() ? $post->published_at : now(),
                    }]);
                $post->save();

                return DeskUndo::snapshot($post, $before);
            });
        } catch (\Throwable $e) {
            if ($paths) {
                Storage::disk('local')->delete($paths);
            }
            throw $e;
        }
        DeskUndo::remember([$undo]);
        $this->preview = null;
        session()->flash('desk_notice', match ($this->mode) {
            'now' => 'Yayında. Ana sayfanızda son paylaşımlar arasında görebilirsiniz.',
            'draft' => 'Taslak kaydedildi. Ziyaretçiler göremez.',
            'later' => 'Yayın saati kaydedildi. Belirlediğiniz anda sitede görünür.',
        });
        $this->redirect(DeskMenu::link('liste'));
    }

    protected function getViewData(): array
    {
        $this->guard($this->screen);
        if ($this->screen === 'fiyatlar') {
            $q = DeskPrices::query($this->group);
            $column = $this->group === 'products' ? 'name' : 'title';

            return $this->rowId ? ['priceRow' => $q->findOrFail($this->rowId)] : [
                'rows' => $q->when(filled($this->queryText), fn ($list) => $list->where($column, 'like', '%'.$this->queryText.'%'))->orderBy($column)->orderBy('id')->paginate(20),
            ];
        }
        if ($this->screen === 'talepler') {
            if ($this->rowId) {
                return ['lead' => DeskInbox::record($this->source, $this->rowId)];
            }

            return ['rows' => DeskInbox::rows()
                ->when(filled($this->filterStage), fn ($q) => $q->where('stage', $this->filterStage))
                ->when(filled($this->queryText), fn ($q) => $q->where(fn ($b) => $b->where('name', 'like', '%'.$this->queryText.'%')->orWhere('phone', 'like', '%'.$this->queryText.'%')))
                ->orderByDesc('created_at')->orderBy('source')->orderByDesc('id')->paginate(15)];
        }

        return match ($this->screen) {
            'liste' => ['posts' => DeskPost::latest('updated_at')->latest('id')->paginate(12)],
            'rehber' => ['cards' => DeskMenu::cards()],
            default => [],
        };
    }
}
