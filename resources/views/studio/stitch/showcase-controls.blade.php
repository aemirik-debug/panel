<div class="moonpik-showcase-controls">
    <div class="flex items-center gap-gutter-sm">
        <button type="button" data-hero-step="-1" aria-label="Önceki proje" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:border-moonpik-teal">
            <span class="text-title-lg" aria-hidden="true">←</span>
        </button>
        <span data-hero-counter class="px-1 font-label text-label-sm tabular-nums text-light-on-surface-variant" aria-live="polite">01 / {{ sprintf('%02d', $visibleFeatured->count()) }}</span>
        <button type="button" data-hero-step="1" aria-label="Sonraki proje" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:border-moonpik-teal">
            <span class="text-title-lg" aria-hidden="true">→</span>
        </button>
    </div>
</div>
