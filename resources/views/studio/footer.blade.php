@php($extras = \App\Support\StudioPublications::content('other', $settings))
@include('studio.published', ['block' => 'footer', 'screen' => 'other'])
<footer class="orbit-footer" id="hakkimizda">
    <div class="orbit-wrap">
        <div class="orbit-end">
            <div>
                <a href="/"><img class="orbit-brand" src="{{ $logo ?: '/studio/moonpik.svg' }}" alt="{{ $siteName }}" width="182" height="36"></a>
                <p>{{ strip_tags($settings->footer_text) }}</p>
            </div>
            <div>
                <h2>Hakkımızda</h2>
                @include('studio.panel-links')
                <p>MoonPik Teknoloji Group olarak işletmelerin günlük işlerini kolaylaştıran yazılımlar geliştiriyoruz. Tasarım, geliştirme ve teknik desteği aynı ekipte bir araya getiriyoruz.</p>
            </div>
            <address>
                <h2>İletişim</h2>
                @if ($settings->address)<p>{{ $settings->address }}</p>@endif
                @if ($phone)<a href="tel:{{ $phone }}">{{ $settings->phone }}</a>@endif
                @if ($settings->email)<a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>@endif
                <a href="/iletisim">İletişim formu <x-heroicon-o-arrow-up-right/></a>
                @foreach ($socialLinks as $label => $href)<a href="{{ $href }}" rel="noopener noreferrer">{{ $label }}</a>@endforeach
            </address>
        </div>
        <div class="orbit-legal"><span>© {{ now()->year }} {{ $siteName }} Teknoloji Group</span><a href="/yonetim">Yönetim paneli <x-heroicon-o-arrow-up-right/></a></div>
    </div>
</footer>
