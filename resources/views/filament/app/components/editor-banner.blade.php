<div class="mp-editor-banner">
    <div>
        <p>{{ $label }}</p>
        <h2>{{ $heading }}</h2>
        <span>{{ $description }}</span>
    </div>
    @if (! empty($links))
        <nav aria-label="Düzenleyici bağlantıları">
            @foreach ($links as $text => $link)
                <a href="{{ $link }}">{{ $text }}</a>
            @endforeach
        </nav>
    @endif
</div>
