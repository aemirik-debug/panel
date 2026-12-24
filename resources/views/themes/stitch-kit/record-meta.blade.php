@use('App\Support\SectorPortal')
@php
    $details = $record->details ?? [];
    $facts = [];
    $files = [];
    foreach ($definition['fields'] as $key => [$label, $type]) {
        $value = $details[$key] ?? null;
        if (blank($value)) {
            continue;
        }
        if ($type === 'pdf' && !$demo) {
            $files[$label] = SectorPortal::url('file', [$definition['path'], $record->slug, $key]);
        } elseif ($type === 'url') {
            if ($url = \App\Support\SiteTheme::safeLink($value)) {
                $files[$label] = $url;
            }
        } elseif (is_scalar($value) && !in_array($type, ['pdf', 'image', 'textarea', 'date'], true)) {
            $facts[$label] = is_array($type) ? ($type[$value] ?? $value) : $value;
        }
    }
    if ($record->starts_at) {
        $facts['Tarih'] = $record->starts_at->copy()->timezone('Europe/Istanbul')->format('d.m.Y · H:i');
    }
    $facts += $details['specifications'] ?? [];
    if ($demo && ($url = \App\Support\SiteTheme::safeLink($details['document_url'] ?? null))) {
        $files['Örnek belgeyi aç'] = $url;
    }
@endphp
@if ($facts || $files)
    <div class="kit-record-meta">
        @if ($facts)
            <dl>
                @foreach ($facts as $label => $value)<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>@endforeach
            </dl>
        @endif
        @foreach ($files as $label => $url)<a href="{{ $url }}">{{ $label }} ↗</a>@endforeach
    </div>
@endif
