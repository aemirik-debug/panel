<?php

namespace App\Support;

use App\Models\Comment;
use App\Models\Page;
use App\Models\Portfolio;
use App\Models\Post;
use App\Models\SectorEntry;
use App\Models\ServiceArea;
use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class PublicationCalendar
{
    public const ZONE = 'Europe/Istanbul';

    // Every key is resolved server-side in the active tenant, including on Livewire updates.
    public static function types(): array
    {
        $site = tenant();
        if (! $site) {
            return [];
        }
        $types = array_filter([
            'posts' => [Post::class, 'is_published', 'Blog yazısı', 'title'],
            'pages' => [Page::class, 'is_active', 'Sayfa', 'title'],
            'portfolios' => [Portfolio::class, 'is_active', 'Proje', 'title'],
            'comments' => [Comment::class, 'is_active', 'Referans', 'name_surname'],
        ], fn ($key) => $site->hasModule($key), ARRAY_FILTER_USE_KEY);

        if (\App\Models\DeskPost::enabled()) {
            $types['desk_posts'] = [\App\Models\DeskPost::class, null, 'Paylaşım', 'title'];
        }
        if (ServiceArea::enabled()) {
            $types['areas'] = [ServiceArea::class, null, 'Hizmet bölgesi', 'title'];
        }
        foreach (array_intersect_key(SectorCatalog::MODULES, array_flip($site->activeModules())) as $key => $definition) {
            if (in_array($key, ['news', 'news_brief', 'articles', 'bulletins', 'press', 'documents', 'public_decisions', 'media_kit', 'learning_materials', 'photo_sets', 'project_updates', 'case_studies', 'member_updates', 'site_blocks', 'testimonials', 'partners'], true)) {
                $types[$key] = [SectorEntry::class, null, $key === 'news' ? 'Haber ve köşe yazısı' : $definition['label'], 'title'];
            }
        }

        return $types;
    }

    // A single tenant-local union keeps pagination and sorting independent of the size of the archive.
    public static function entries(string $state): Builder
    {
        $union = null;
        foreach (self::types() as $type => [$model, $flag, , $name]) {
            $query = $model::query()->select(['id', $name.' as heading', 'published_at', 'updated_at'])
                ->selectRaw('? as kind', [$type]);
            if ($model === SectorEntry::class) {
                $query->where('module', $type);
                if (SectorCatalog::MODULES[$type]['publicationConsent'] ?? false) {
                    $query->where('details->publication_consent', true);
                }
            }
            if ($flag) {
                $query->where($flag, $state !== 'draft');
            }
            match ($state) {
                'scheduled' => $query->where('published_at', '>', now()),
                'draft' => $flag ?: $query->whereNull('published_at'),
                'live' => $flag ? $query->due() : $query->published(),
            };
            $union = $union ? $union->unionAll($query->toBase()) : $query->toBase();
        }
        abort_unless($union, 403);

        return DB::connection('tenant')->query()->fromSub($union, 'publications');
    }

    public static function rows(array $keys, string $state): Collection
    {
        if (! $keys || count($keys) !== count(array_unique($keys))) {
            self::fail('Sıraya en az bir farklı içerik ekleyin.');
        }
        $rows = self::entries($state)->where(function (Builder $query) use ($keys) {
            $byType = [];
            foreach ($keys as $key) {
                if (! is_string($key) || ! preg_match('/^([a-z_]+):([1-9][0-9]*)$/D', $key, $match)) {
                    self::fail('Geçersiz içerik seçimi.');
                }
                $byType[$match[1]][] = (int) $match[2];
            }
            foreach ($byType as $type => $ids) {
                $query->orWhere(fn ($q) => $q->where('kind', $type)->whereIntegerInRaw('id', $ids));
            }
        })->get()->keyBy(fn ($row) => $row->kind.':'.$row->id);
        if ($rows->count() !== count($keys)) {
            self::fail('İçerik durumu veya erişim değişti. Seçimi temizleyip yeniden kontrol edin.');
        }

        return collect($keys)->map(fn ($key) => $rows[$key]);
    }

    public static function preview(array $keys, string $date, string $hours): array
    {
        $times = preg_split('/[\s,;]+/u', trim($hours), -1, PREG_SPLIT_NO_EMPTY);
        $today = CarbonImmutable::now(self::ZONE);
        validator(['date' => $date, 'times' => $times], [
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.$today->toDateString(), 'before:9999-01-01'],
            'times' => ['required', 'array'], 'times.*' => ['distinct:strict', 'date_format:H:i'],
        ], ['date.*' => 'Bugün veya daha ileri bir tarih seçin.', 'times.*.*' => 'Saatler 09:00 biçiminde ve birbirinden farklı olmalı.', 'times.required' => 'En az bir saat girin.'])->validate();
        sort($times);
        $rows = self::rows($keys, 'draft');
        $day = CarbonImmutable::parse($date, self::ZONE)->startOfDay();
        $busy = self::entries('scheduled')->where('published_at', '>=', $day->utc())
            ->pluck('published_at')->mapWithKeys(fn ($time) => [substr($time, 0, 16) => true]);
        $plan = [];
        while (count($plan) < $rows->count()) {
            foreach ($times as $clock) {
                $slot = $day->setTimeFromTimeString($clock);
                if ($slot <= $today || isset($busy[$slot->utc()->format('Y-m-d H:i')])) {
                    continue;
                }
                $row = $rows[count($plan)];
                $plan[] = [
                    'key' => $row->kind.':'.$row->id, 'heading' => $row->heading,
                    'revision' => $row->updated_at, 'time' => $slot->format('Y-m-d H:i'),
                ];
                if (count($plan) === $rows->count()) {
                    break;
                }
            }
            $day = $day->addDay();
        }

        return $plan;
    }

    public static function schedule(array $keys, string $date, string $hours, array $preview): void
    {
        DB::connection('tenant')->transaction(function () use ($keys, $date, $hours, $preview) {
            $plan = self::preview($keys, $date, $hours);
            if ($plan !== $preview) {
                self::fail('Takvim veya içerik değişti. Güncel dağılımı yeniden önizleyin.');
            }
            foreach ($plan as $item) {
                [$type, $id] = explode(':', $item['key']);
                self::update($type, (int) $id, CarbonImmutable::parse($item['time'], self::ZONE)->utc(), 'draft');
            }
        }, 3);
    }

    public static function change(string $key, string $previous, ?string $time): void
    {
        DB::connection('tenant')->transaction(function () use ($key, $previous, $time) {
            $row = self::rows([$key], 'scheduled')->first();
            if ($row->published_at !== $previous) {
                self::fail('Bu yayının saati değişmiş. Listeyi yenileyin.');
            }
            $slot = null;
            if ($time !== null) {
                validator(['time' => $time], ['time' => 'required|date_format:Y-m-d\TH:i'], ['time.*' => 'Geçerli bir tarih ve saat seçin.'])->validate();
                $slot = CarbonImmutable::parse($time, self::ZONE)->utc();
                if ($slot->isPast() || self::entries('scheduled')->whereBetween('published_at', [$slot, $slot->endOfMinute()])->exists()) {
                    self::fail('İleride, boş bir dakika seçin.');
                }
            }
            self::update($row->kind, $row->id, $slot, 'scheduled');
        }, 3);
    }

    private static function update(string $type, int $id, ?CarbonImmutable $time, string $state): void
    {
        [$model, $flag] = self::types()[$type];
        if ($time !== null && ! $time->isFuture()) {
            self::fail('Yayın zamanı geçti. Takvimi tekrar önizleyin.');
        }
        $query = $model::whereKey($id);
        $changes = ['published_at' => $time];
        if ($flag) {
            $query->where($flag, $state === 'scheduled');
            $changes[$flag] = $time !== null;
        }
        if ($model === SectorEntry::class) {
            $query->where('module', $type);
        }
        if ($state === 'scheduled') {
            $query->where('published_at', '>', now());
        } elseif (! $flag) {
            $query->whereNull('published_at');
        }
        if ($query->update($changes) !== 1) {
            self::fail('Kayıt değişti. Takvimi yenileyin.');
        }
    }

    private static function fail(string $message): never
    {
        throw ValidationException::withMessages(['calendar' => $message]);
    }
}
