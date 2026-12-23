<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;
use Stancl\Tenancy\Database\Concerns\TenantConnection;

class SectorRequest extends Model
{
    use TenantConnection;

    public const STATUSES = [
        'new' => 'Yeni', 'reviewing' => 'İnceleniyor', 'approved' => 'Onaylandı',
        'declined' => 'Reddedildi', 'cancelled' => 'İptal edildi',
    ];

    protected $fillable = ['kind', 'name', 'email', 'phone', 'message', 'quantity'];

    public function entry(): BelongsTo
    {
        return $this->belongsTo(SectorEntry::class, 'sector_entry_id');
    }

    public function review(string $status, ?string $note): void
    {
        $this->getConnection()->transaction(function () use ($status, $note): void {
            $changed = self::query()->whereKey($this->id)->where('status', $this->status)->update([
                'status' => $status, 'note' => $note,
            ]);

            if (! $changed) {
                throw ValidationException::withMessages(['status' => 'Talep güncellendi. Listeyi yenileyip yeniden açın.']);
            }

            if ($this->sector_entry_id === null || $this->status === $status) {
                return;
            }

            $entry = SectorEntry::query()->whereKey($this->sector_entry_id);
            if ($status === 'approved') {
                $reserved = $entry
                    ->where(fn ($query) => $query->whereNull('capacity')->orWhereColumn('confirmed_count', '<', 'capacity'))
                    ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '>', now()))
                    ->increment('confirmed_count');

                if (! $reserved) {
                    throw ValidationException::withMessages(['status' => 'Kontenjan dolu veya etkinliğin tarihi geçti.']);
                }
            } elseif ($this->status === 'approved') {
                $entry->where('confirmed_count', '>', 0)->decrement('confirmed_count');
            }
        }, attempts: 3);
    }
}
