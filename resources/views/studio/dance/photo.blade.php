@php
    $custom = \App\Support\DanceSchool::image($item['image'] ?? null);
    $preset = $item['photo'] ?? 'barre';
@endphp
<span class="photo {{ $custom ? 'custom' : $preset }}">
    <img src="{{ $custom ?: '/studio/pekcan/'.($preset === 'stage' ? 'sahne' : 'studio').'.webp' }}" alt="{{ $item['caption'] ?? $item['title'] ?? '' }}" loading="lazy" decoding="async">
</span>
