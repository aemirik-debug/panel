<?php

namespace App\Support;

use App\Filament\App\Pages\SectorRequests;
use App\Filament\App\Resources\Contacts\ContactResource;
use App\Models\Contact;
use App\Models\SectorRequest;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

final class DeskInbox
{
    public const STAGES = [
        'new' => 'Yeni talep', 'seen' => 'İncelendi', 'called' => 'Görüşüldü',
        'quoted' => 'Teklif verildi', 'won' => 'İş alındı', 'done' => 'Tamamlandı', 'lost' => 'Olumsuz',
    ];

    public static function sources(): array
    {
        return array_filter([
            'contact' => ContactResource::canAccess() ? Contact::class : null,
            'request' => SectorRequests::canAccess() ? SectorRequest::class : null,
        ]);
    }

    public static function rows(): Builder
    {
        $db = DB::connection('tenant');
        $union = null;
        foreach (self::sources() as $source => $model) {
            $contact = $source === 'contact';
            $q = $db->table((new $model)->getTable().' as r')
                ->leftJoin('desk_leads as d', fn ($join) => $join->on('r.id', '=', 'd.record_id')->where('d.source', $source))
                ->select('r.id', 'r.name', 'r.phone', 'r.created_at')
                ->selectRaw('? as source', [$source])
                ->addSelect($contact ? 'r.subject as subject' : 'r.kind as subject')
                ->selectRaw($contact
                    ? "coalesce(d.stage,case when r.is_read then 'seen' else 'new' end) as stage"
                    : "coalesce(d.stage,case when r.status = 'new' then 'new' else 'seen' end) as stage");
            $union = $union ? $union->unionAll($q) : $q;
        }
        abort_unless($union, 403);

        return $db->query()->fromSub($union, 'leads');
    }

    public static function record(string $source, int $id): Contact|SectorRequest
    {
        $model = self::sources()[$source] ?? abort(403);

        return $model::findOrFail($id);
    }

    public static function progress(string $source, int $id, string $stage, ?string $note): void
    {
        abort_unless(isset(self::STAGES[$stage]), 422);
        $db = DB::connection('tenant');
        $db->transaction(function () use ($source, $id, $stage, $note, $db) {
            $r = self::record($source, $id);
            if ($r instanceof Contact) {
                $r->is_read = $stage !== 'new';
            }
            // Never change appointment approval or inventory from a sales stage.
            $r->note = $note;
            $r->save();
            $db->table('desk_leads')->upsert([[
                'source' => $source, 'record_id' => $id, 'stage' => $stage,
                'created_at' => now(), 'updated_at' => now(),
            ]], ['source', 'record_id'], ['stage', 'updated_at']);
        });
    }
}
