@use('App\Support\SectorPortal')
@use('Illuminate\Support\Str')
<article class="mp-site-information">
    <a href="{{ SectorPortal::url('home') }}">← Ana sayfa</a>
    <h1>{{ $customPage->title }}</h1>
    @if ($customPage->excerpt)<p>{{ $customPage->excerpt }}</p>@endif
    @if ($customPage->featured_image)
        <img src="{{ SectorPortal::image($customPage->featured_image, 1440) }}" alt="" width="1440" height="720" decoding="async">
    @endif
    <div class="mp-site-prose mp-site-rich">{!! Str::sanitizeHtml((string) $customPage->content) !!}</div>
</article>
@include('themes.site.blocks', ['placement' => 'page', 'pageSlug' => $customPage->slug])
