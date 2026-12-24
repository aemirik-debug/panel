@if ($records->isEmpty())
    <p class="kit-muted">Gösterilecek kayıt bulunamadı.</p>
@elseif ($records->hasPages())
    <nav class="kit-pagination" aria-label="Sonuç sayfaları">
        @if ($records->previousPageUrl())<a href="{{ $records->previousPageUrl() }}">← Önceki</a>@endif
        <span>{{ $records->currentPage() }} / {{ $records->lastPage() }}</span>
        @if ($records->nextPageUrl())<a href="{{ $records->nextPageUrl() }}">Sonraki →</a>@endif
    </nav>
@endif
