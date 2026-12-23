{{-- Decorative examples, independent of live customer data. --}}
@if ($project->slug === 'berbergo-beauty')
    <div class="orbit-mock orbit-app" aria-hidden="true">
        <img class="orbit-backing" loading="lazy" alt="" src="/studio/salon-small.webp">
        <div class="orbit-phone">
            <span class="orbit-earpiece"></span>
            <div class="orbit-rail"><b>BerberGo</b><x-heroicon-o-bell/></div>
            <strong>Randevular</strong>
            <div class="orbit-dates"><span>Pzt<b>12</b></span><span>Sal<b>13</b></span><span>Çar<b>14</b></span><span>Per<b>15</b></span><span>Cum<b>16</b></span></div>
            <div class="orbit-slot">10.00 <b>Saç tasarımı</b></div>
            <div class="orbit-slot">11.30 <b>Cilt bakımı</b></div>
            <div class="orbit-slot">13.00 <b>Renklendirme</b></div>
        </div>
    </div>
@else
    <div class="orbit-mock orbit-web" aria-hidden="true">
        <img class="orbit-backing" loading="lazy" alt="" src="/studio/lunar-orbit-small.webp">
        <div class="orbit-window">
            <div class="orbit-rail"><img src="/studio/moonpik-ink.svg" alt="" width="110" height="22" loading="lazy"><x-heroicon-o-ellipsis-horizontal/></div>
            <div class="orbit-mast"><strong>Site yönetimi</strong><span>Siteyi görüntüle ↗</span></div>
            <div class="orbit-menu"><span><x-heroicon-o-document-text/>Sayfalar</span><span><x-heroicon-o-photo/>Galeri</span><span><x-heroicon-o-cog-6-tooth/>Ayarlar</span></div>
            <div class="orbit-rail"><strong>Son içerikler</strong><span>→</span></div>
        </div>
    </div>
@endif
