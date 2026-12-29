<?php

namespace App\Support;

use App\Models\Contact;
use App\Models\DeskPost;
use App\Models\Product;
use App\Models\SectorEntry;
use App\Models\SectorRequest;
use App\Models\Setting;
use App\Models\SocialMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Keep just the last operation, scoped to this signed-in user and tenant. */
final class DeskUndo
{
    private static function key(): string
    {
        return 'desk_'.hash('sha256', json_encode([tenant('id'), auth()->id()]));
    }

    public static function version(?Model $model): string
    {
        return hash('sha256', serialize($model?->getRawOriginal()));
    }

    public static function verify(?Model $model, string $version): void
    {
        if (! hash_equals(self::version($model), $version)) {
            throw ValidationException::withMessages(['change' => 'Başka bir düzenleme var. Sayfayı yenileyip tekrar kontrol edin.']);
        }
    }

    public static function snapshot(Model $record, array $before, ?string $source = null, ?string $stage = null): array
    {
        $row = $record->fresh();
        $restore = array_filter($before, fn ($value, $key) => $value !== $row->getRawOriginal($key), ARRAY_FILTER_USE_BOTH);
        if (! $before) {
            if ($row instanceof DeskPost || $row instanceof SectorEntry) {
                $restore = $row->published_at ? ['published_at' => null] : [];
            } elseif ($row instanceof SocialMedia) {
                $restore = ['whatsapp_number' => null];
            } elseif ($row instanceof Setting) {
                $restore = ['site_name' => null, 'phone' => null, 'email' => null, 'address' => null];
            }
        }
        unset($restore['id'], $restore['created_at'], $restore['updated_at']);

        return [$row::class, $row->getKey(), self::version($row), $restore, $source, $stage];
    }

    public static function remember(array $rows): void
    {
        $rows = array_filter($rows, fn ($row) => $row[3] || $row[4]);
        session()->put(self::key(), ['until' => $rows ? time() + 900 : 0, 'rows' => $rows]);
    }

    public static function label(): string
    {
        $row = collect(session(self::key())['rows'] ?? [])->first();

        return match ($row[0] ?? null) {
            DeskPost::class => 'Paylaşım',
            SectorEntry::class => 'Sektör kaydı',
            Setting::class, SocialMedia::class => 'İletişim bilgileri',
            Product::class => 'Ürün fiyatı',
            Contact::class, SectorRequest::class => 'Talep takibi',
            default => '',
        };
    }

    public static function available(): bool
    {
        return (session(self::key())['until'] ?? 0) > time();
    }

    public static function restore(): void
    {
        if (! self::available()) {
            throw ValidationException::withMessages(['change' => 'Geri alma süresi doldu.']);
        }
        $db = DB::connection('tenant');
        $db->transaction(function () use ($db) {
            foreach (session(self::key())['rows'] as [$class,$id,$version,$restore,$source,$stage]) {
                $row = $class::find($id);
                self::verify($row, $version);
                abort_unless(match ($class) {
                    SectorEntry::class => tenant()->hasModule($row->module),
                    DeskPost::class => DeskPost::enabled(),
                    Product::class => isset(DeskPrices::groups()['products']),
                    Setting::class => tenant()->hasModule('settings'),
                    SocialMedia::class => tenant()->hasModule('social_media'),
                    Contact::class, SectorRequest::class => (DeskInbox::sources()[$source] ?? null) === $class,
                    default => false,
                }, 403);
                if ($source) {
                    DeskInbox::progress($source, $id, $stage, array_key_exists('note', $restore) ? $restore['note'] : $row->note);
                }
                if ($restore) {
                    $db->table($row->getTable())->where('id', $id)->update($restore + ['updated_at' => now()]);
                }
            }
        });
        session()->forget(self::key());
    }
}
