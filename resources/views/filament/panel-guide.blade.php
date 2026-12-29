@if($guide)
    <details class="mp-guide" data-screen="{{ $guide['key'] }}" wire:key="mp-guide-{{ $guide['key'] }}">
        <summary>
            <span class="mp-guide-mark"><x-heroicon-o-book-open /></span>
            <span class="mp-guide-title">{{ $guide['title'] }}</span>
            <span class="mp-guide-toggle">Nasıl yapılır?</span><x-heroicon-m-chevron-down class="mp-guide-arrow"/>
        </summary>
        <ol>
            @foreach ($guide['steps'] as $step)
                <li><span>{{ $loop->iteration }}</span><p>{{ $step }}</p></li>
            @endforeach
        </ol>
    </details>
@endif
