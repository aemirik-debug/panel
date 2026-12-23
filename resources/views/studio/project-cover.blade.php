<div class="orbit-cover">
    @if ($project->featured_image)
        <x-site.image :path="$project->featured_image" :alt="$project->title" :priority="$priority ?? false"/>
    @elseif (in_array($project->slug, ['berbergo-beauty','moonpik-panel'], true))
        @include('studio.product')
    @elseif ($project->slug === 'berbergo-store')
        <img class="orbit-backing" src="/studio/pazaryeri.webp" alt="" loading="lazy">
    @elseif ($project->slug === 'istanbul-erkek-berberleri-odasi')
        <div class="orbit-chamber" aria-hidden="true"><x-heroicon-o-scissors/><span>İstanbul<br>Erkek Berberleri<br>Odası</span></div>
    @else
        <img src="/studio/mark.svg" class="orbit-generic" alt="" loading="lazy">
    @endif
</div>
