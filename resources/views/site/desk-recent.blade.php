@if (request()->is('/') && empty($demo) && \App\Models\DeskPost::enabled())
    @php($updates = \App\Models\DeskPost::visible()->limit(3)->get())
    @if ($updates->isNotEmpty())
        <link rel="stylesheet" href="{{ \App\Support\SiteQuality::versionedAsset('studio/desk-posts.css') }}">
        <section class="mp-stories" aria-label="Son paylaşımlar">
            <h2>Son paylaşımlar</h2>
            @include('site.desk-cards', ['list'=>$updates])
            <a href="{{ route('desk.index') }}">Tüm paylaşımlar →</a>
        </section>
    @endif
@endif
