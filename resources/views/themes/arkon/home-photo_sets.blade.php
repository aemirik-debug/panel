@use('App\Support\SectorPortal')
@if ($gallery->isNotEmpty() || $brochure)
        <section class="arkon-wrap arkon-section arkon-gallery-section">
            <div>
                <p class="arkon-kicker">Mimari Detay ve Malzeme</p>
                <h2>{{ ($sectionSettings['photo_sets']['heading'] ?? null) ?: ($gallery->first()?->title ?: 'Mimari Galeri') }}</h2>
                <p class="arkon-lede">{{ $sectionSettings['photo_sets']['description'] ?? $gallery->first()?->summary }}</p>
                @if ($brochure)
                    <a class="sector-action sector-action--quiet" href="{{ ! $demo && isset($brochure->details['document_pdf']) ? route('sector.file', ['belgeler', $brochure->slug, 'document_pdf']) : SectorPortal::url('show', ['belgeler', $brochure->slug]) }}">Proje Kataloğunu İndir (PDF)</a>
                @endif
                @if (isset($navigation['photo_sets']))<p><a class="arkon-text-link" href="{{ $navigation['photo_sets']['url'] }}">Fotoğraf albümlerini aç ↗</a></p>@endif
            </div>
            <div class="arkon-gallery-grid">
                @foreach ($gallery->flatMap(fn ($album) => $album->details['gallery'] ?? [$album->image])->filter()->take(3) as $photo)
                    <img src="{{ SectorPortal::image($photo, 960) }}" alt="Mimari galeri görseli" loading="lazy" width="720" height="475">
                @endforeach
            </div>
        </section>
    @endif
