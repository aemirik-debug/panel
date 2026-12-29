<?php

namespace App\Support;

final class MapLocation
{
    public static function embed(?string $input): ?string
    {
        $value = trim((string) $input);
        if ($value === '' || mb_strlen($value) > 8000) {
            return null;
        }
        if (str_starts_with($value, '<')) {
            if (! preg_match('~^<iframe\s+[^>]*?\bsrc\s*=\s*(["\'])([^"\'<>]+)\1[^>]*>\s*</iframe>$~isD', $value, $m)) {
                return null;
            }
            $value = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5);
        }
        if (preg_match('~^https?://~i', $value)) {
            if (! filter_var($value, FILTER_VALIDATE_URL)) {
                return null;
            }
            $u = parse_url($value);
            if (! $u || ($u['scheme'] ?? '') !== 'https' || isset($u['user']) || isset($u['pass']) || isset($u['port'])) {
                return null;
            }
            $host = strtolower($u['host'] ?? '');
            $path = $u['path'] ?? '';
            $query = $u['query'] ?? '';
            if (in_array($host, ['www.google.com', 'maps.google.com', 'maps.google.com.tr', 'www.google.com.tr', 'google.com'], true)
                && preg_match('~^/maps(?:/|$)~', $path)) {
                if (str_starts_with($path, '/maps/embed') && $query !== '') {
                    $src = 'https://www.google.com'.$path.'?'.$query;
                } else {
                    parse_str($query, $params);
                    $location = $params['q'] ?? $params['query'] ?? null;
                    if (preg_match('~!3d(-?\d+(?:\.\d+)?)!4d(-?\d+(?:\.\d+)?)~', $path, $point)) {
                        $location = $point[1].','.$point[2];
                    } elseif (! $location && preg_match('~/maps/place/([^/]+)~', $path, $name)) {
                        $location = urldecode($name[1]);
                    }
                    if (! is_string($location) || trim($location) === '') {
                        return null;
                    }
                    $src = self::search($location);
                }
            } elseif ($host === 'www.openstreetmap.org' && $path === '/export/embed.html' && $query !== '') {
                $src = $value;
            } else {
                return null;
            }
        } else {
            if (mb_strlen($value) < 4 || mb_strlen($value) > 500 || preg_match('~[<>]|://|^(?:www\.|maps\.app\.|goo\.gl/)|^[a-z]+:~i', $value)) {
                return null;
            }
            $src = self::search($value);
        }

        return '<iframe src="'.e($src).'" width="100%" height="380" style="border:0;" loading="lazy" title="Konum" allowfullscreen></iframe>';
    }

    public static function editable(?string $value): ?string
    {
        if (preg_match('~src="https://maps\.google\.com/maps\?q=([^"&]+)&(?:amp;)?output=embed"~', (string) $value, $m)) {
            return urldecode($m[1]);
        }

        return $value;
    }

    private static function search(string $address): string
    {
        return 'https://maps.google.com/maps?q='.rawurlencode(trim($address)).'&output=embed';
    }
}
