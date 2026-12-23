<?php

namespace App\Http\Controllers;

use App\Support\SiteTheme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class SiteImageController
{
    public function __invoke(Request $request, int $width): Response
    {
        $path = $request->query('file');

        abort_unless(is_string($path) && SiteTheme::canResizeImage($path), 404);

        $disk = Storage::disk('public');
        abort_unless($disk->exists($path), 404);

        $source = $disk->path($path);
        $cacheKey = 'corporate-image:'.hash('sha256', tenant('id')."|{$path}|{$width}|".$disk->lastModified($path));
        $image = Cache::remember($cacheKey, now()->addDays(2), fn () => $this->webp($source, $width));

        if ($image === null) {
            return redirect($disk->url($path));
        }

        return response($image, 200, [
            'Content-Type' => 'image/webp',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    private function webp(string $source, int $width): ?string
    {
        if (! function_exists('imagewebp') || ! (imagetypes() & IMG_WEBP) || filesize($source) > 8_000_000) {
            return null;
        }

        $dimensions = @getimagesize($source);

        if ($dimensions === false || $dimensions[0] * $dimensions[1] > 12_000_000) {
            return null;
        }

        $original = match ($dimensions[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($source),
            IMAGETYPE_PNG => @imagecreatefrompng($source),
            IMAGETYPE_WEBP => @imagecreatefromwebp($source),
            default => false,
        };

        if ($original === false) {
            return null;
        }

        $preview = $dimensions[0] > $width ? imagescale($original, $width) : $original;

        if ($preview === false) {
            return null;
        }

        imagesavealpha($preview, true);
        ob_start();

        try {
            return imagewebp($preview, null, 82) ? ob_get_contents() : null;
        } finally {
            ob_end_clean();
        }
    }
}
