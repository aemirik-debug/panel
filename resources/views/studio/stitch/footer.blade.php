@include('studio.published', ['block' => 'footer'])
<footer class="moonpik-footer" aria-label="Site alt bilgisi">
    <div class="moonpik-footer-inner">
        <div class="moonpik-footer-grid">
            <div class="moonpik-footer-brand">
                <a href="/" aria-label="MoonPik Teknoloji ana sayfa">
                    <img src="{{ $logo ?? '/studio/stitch/moonpik.svg' }}" alt="MoonPik Teknoloji" width="193" height="38" loading="lazy" decoding="async">
                </a>
                <p>{{ $edited['footer_text'] ?? 'Web siteleri, mobil uygulamalar ve işletmelere özel yazılımlar geliştiriyoruz.' }}</p>
            </div>

            <nav class="moonpik-footer-group" aria-label="Alt menü">
                <h2>Sayfalar</h2>
                <a href="/hizmetler">Hizmetler</a>
                <a href="/projeler">Projeler</a>
                @if (\App\Models\ServiceArea::published()->exists())
                    <a href="/hizmet-bolgeleri">Hizmet bölgeleri</a>
                @endif
                @if (tenant()->publishesModule('posts') && \App\Models\Post::due()->where('is_published', true)->exists())
                    <a href="/blog">Blog</a>
                @endif
                <a href="/sektorler">Sektörler</a>
                <a href="/hakkimizda">Hakkımızda</a>
                <a href="/iletisim">İletişim</a>
                @include('studio.panel-links')
            </nav>

            <nav class="moonpik-footer-group" aria-label="Ürünler">
                <h2>Ürünler</h2>
                <a href="https://berbergo.com.tr/">BerberGo Beauty</a>
                <a href="https://store.berbergo.com.tr/">BerberGo Store</a>
                @if (isset($featureProjects) && $featureProjects->has('moonpik-panel'))
                    <a href="/projeler/moonpik-panel">MoonPik Web</a>
                @endif
                @foreach (($featureProjects ?? collect())->only(array_keys(\App\Support\MoonPikStudio::OWN_PRODUCTS)) as $product)
                    <a href="{{ route('studio.case', ['projectSlug' => $product->slug]) }}">{{ $product->title }}</a>
                @endforeach
            </nav>

            <address class="moonpik-footer-group moonpik-footer-contact">
                <h2>İletişim</h2>
                <a href="mailto:{{ $companyEmail }}">{{ $companyEmail }}</a>
                <a href="tel:{{ $companyPhoneLink }}">{{ $companyPhone }}</a>
                <p>{{ $companyAddress }}</p>
                @foreach ($studioLinks as $network => $url)
                    <a href="{{ $url }}" rel="me noopener noreferrer" aria-label="Moonpik Teknoloji {{ $network }}">{{ $network }}</a>
                @endforeach
            </address>
        </div>

        <div class="moonpik-footer-bottom">
            <small>© {{ now()->year }} MoonPik Teknoloji</small>
            <a href="#top"><span>Yukarı dön</span><span class="material-symbols-outlined" aria-hidden="true">arrow_upward</span></a>
        </div>
    </div>
</footer>
