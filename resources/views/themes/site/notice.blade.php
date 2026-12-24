@use('App\Support\SectorPortal')
@use('App\Support\SitePresentation')
@if ($siteNotice ?? null)
    @php($noticeLink = SitePresentation::link($siteNotice->details['action_url'] ?? null, tenant()))
    <aside class="mp-site-notice" aria-label="Güncel duyuru">
        <strong>{{ SectorPortal::copy($siteNotice, 'title') }}</strong>
        @if ($text = SectorPortal::copy($siteNotice, 'summary'))<span>{{ $text }}</span>@endif
        @if ($noticeLink && filled($siteNotice->details['action_label'] ?? null))
            <a href="{{ $noticeLink }}">{{ $siteNotice->details['action_label'] }} ↗</a>
        @endif
    </aside>
@endif
