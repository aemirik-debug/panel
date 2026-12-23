@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $pageTitle = isset($title) ? $title.' · '.$siteName : ($settings?->meta_title ?: $siteName);
    $summary = Str::limit(strip_tags($description ?? $settings?->meta_description ?? $preset['intro']), 155, '');
    $logo = $settings?->logo ? Storage::disk('public')->url($settings->logo) : null;
    $accent = preg_match('/\A#[a-f0-9]{6}\z/i', (string) $settings?->primary_color) ? $settings->primary_color : null;
    $schema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => ($module ?? null) === 'news' && isset($record) ? 'NewsArticle' : 'WebPage',
        'name' => $pageTitle, 'headline' => $record->title ?? null, 'url' => request()->url(),
        'description' => $summary, 'inLanguage' => 'tr', 'datePublished' => isset($record) ? $record->published_at?->toIso8601String() : null,
        'publisher' => ['@type' => 'Organization', 'name' => $siteName, 'url' => url('/')],
    ]);
@endphp
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $summary }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $summary }}">
    <link rel="canonical" href="{{ request()->url() }}">
    @if ($settings?->favicon)
        <link rel="icon" href="{{ Storage::disk('public')->url($settings->favicon) }}">
    @endif
    <script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) !!}</script>
    @vite('resources/css/sector-portal.css')
</head>
<body class="sector-site sector-{{ $profile ?? 'kurumsal' }}" @if ($accent) style="--sector-brand: {{ $accent }}" @endif>
    <a class="sector-skip" href="#icerik">İçeriğe geç</a>
    <header class="sector-header">
        <div class="sector-wrap sector-masthead">
            <a class="sector-brand" href="/">
                @if ($logo)
                    <img src="{{ $logo }}" alt="{{ $siteName }}" width="128" height="50">
                @else
                    <span>{{ $siteName }}</span>
                @endif
            </a>
            @if ($profile && $requestsEnabled)
                <a class="sector-action sector-action--quiet" href="{{ route('sector.apply') }}">Başvuru <span aria-hidden="true">↗</span></a>
            @elseif ($contactEnabled)
                <a class="sector-action sector-action--quiet" href="{{ route('contact.index') }}">İletişim</a>
            @endif
        </div>
        @if ($navigation || $links->isNotEmpty())
            <nav class="sector-wrap sector-nav" aria-label="Site menüsü">
                @foreach ($navigation as $link)
                    <a href="{{ $link['url'] }}" @if (str_starts_with(request()->url(), $link['url'])) aria-current="page" @endif>{{ $link['label'] }}</a>
                @endforeach
                @foreach ($links as $link)
                    @continue(collect($navigation)->contains(fn ($item) => $item['url'] === url($link['url'])))
                    <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
        @endif
    </header>
    <main id="icerik">@yield('content')</main>
    <footer class="sector-footer">
        <div class="sector-wrap sector-footer-inner">
            <div><strong>{{ $siteName }}</strong>@if ($settings?->address)<p>{{ $settings->address }}</p>@endif</div>
            <div>
                @if ($settings?->email)<a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>@endif
                @if ($settings?->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}">{{ $settings->phone }}</a>@endif
            </div>
            @if ($settings?->footer_text || tenant('footer_credit_text'))
                <p>{{ $settings?->footer_text ?: tenant('footer_credit_text') }}</p>
            @endif
        </div>
    </footer>
</body>
</html>
