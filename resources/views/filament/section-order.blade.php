<ol class="mp-sequence">
    @forelse (array_filter($sections, fn ($section) => $section['is_visible']) as $section)
        <li><span>{{ $loop->iteration }}</span>{{ $section['label'] }}</li>
    @empty
        <li>Bu listedeki tüm bölümler gizli.</li>
    @endforelse
</ol>
