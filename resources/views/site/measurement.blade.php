@unless (($demo ?? false) || !tenant() || \App\Support\SiteQuality::noindex(tenant(), $settings ?? null) || tenant()->sectorProfile() === 'saglik')
    @php
        $analyticsId = \App\Support\SiteQuality::analytics($settings ?? null);
        $pixelId = \App\Support\SiteQuality::settings($settings ?? null)['meta_pixel'] ?? null;
        $en = !($studio ?? false) && app()->getLocale() === 'en';
    @endphp
    @if ($analyticsId || $pixelId)
        <aside class="mp-consent" data-site-measurement data-count="{{ route('desk.count') }}" data-token="{{ csrf_token() }}" data-ga="{{ $analyticsId }}" data-pixel="{{ $pixelId }}" data-lead="{{ session('site_lead') }}" aria-label="{{ $en ? 'Privacy preferences' : 'Gizlilik tercihleri' }}" hidden>
            <p><strong>{{ $en ? 'Privacy preferences' : 'Gizlilik tercihleri' }}</strong><br>{{ $en ? 'Choose whether you allow optional analytics and advertising measurement.' : 'İsteğe bağlı ziyaret ve reklam ölçümüne izin verip vermeyeceğinizi seçin.' }}</p>
            <div class="mp-consent-options">
                @if ($analyticsId)<label><input type="checkbox" name="analytics"> {{ $en ? 'Analytics' : 'Ziyaret ölçümü' }}</label>@endif
                @if ($pixelId)<label><input type="checkbox" name="marketing"> {{ $en ? 'Advertising measurement' : 'Reklam ölçümü' }}</label>@endif
            </div>
            <div class="mp-consent-actions">
                <button type="button" data-consent-action="deny">{{ $en ? 'Reject optional' : 'İsteğe bağlıları reddet' }}</button>
                <button type="button" data-consent-action="save">{{ $en ? 'Save choices' : 'Seçimlerimi kaydet' }}</button>
                <button type="button" data-consent-action="allow">{{ $en ? 'Allow all' : 'Tümüne izin ver' }}</button>
            </div>
        </aside>
        <button type="button" class="mp-privacy-toggle" data-consent-open aria-expanded="false" hidden>{{ $en ? 'Privacy preferences' : 'Gizlilik tercihleri' }}</button>
        <link rel="stylesheet" href="{{ \App\Support\SiteQuality::versionedAsset('studio/privacy-preferences.css') }}">
        <script src="{{ \App\Support\SiteQuality::versionedAsset('studio/site-measurement.js') }}" defer></script>
    @endif
@endunless
