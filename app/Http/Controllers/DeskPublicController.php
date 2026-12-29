<?php

namespace App\Http\Controllers;

use App\Models\DeskPost;
use App\Models\Setting;
use App\Support\DeskMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

final class DeskPublicController
{
    public function show(?string $slug = null)
    {
        abort_unless(DeskPost::enabled(), 404);
        $settings = Setting::first();
        $post = $slug ? DeskPost::visible()->where('slug', $slug)->firstOrFail() : null;
        $posts = $post ? null : DeskPost::visible()->paginate(12);

        return response()->view('site.desk-view', compact('settings', 'post', 'posts'))
            ->header('Cache-Control', 'private, no-store');
    }

    public function media(Request $request, string $slug, int $slot)
    {
        abort_unless(DeskPost::enabled(), 404);
        $row = DeskPost::where('slug', $slug);
        if (! ($request->hasValidSignature() && auth()->check())) {
            $row->visible();
        }
        $media = $row->firstOrFail()->media[$slot] ?? abort(404);
        $disk = Storage::disk('local');
        abort_unless(str_starts_with($media['path'], 'desk/'.hash('sha256', (string) tenant('id')).'/') && $disk->exists($media['path']), 404);

        return response()->file($disk->path($media['path']), [
            'Content-Type' => $media['type'], 'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store', 'Content-Security-Policy' => "default-src 'none'",
        ])->setPrivate();
    }

    public function count(Request $request)
    {
        $event = $request->input('event');
        abort_unless(in_array($event, ['views', 'calls', 'whatsapp'], true) && $request->input('analytics') === 'yes' && DeskMenu::measures(), 404);
        $table = DB::connection('tenant')->table('desk_metrics');
        $today = now('Europe/Istanbul')->toDateString();
        $table->insertOrIgnore(['day' => $today]);
        $table->where('day', $today)->increment($event);

        return response()->noContent();
    }
}
