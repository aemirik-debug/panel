<div class="orbit-showcase">
    @foreach ($projects as $project)
        @php($info = $project->story())
        <article class="orbit-feature">
            <a href="{{ route('studio.case', ['projectSlug' => $project->slug]) }}" class="orbit-case-link">
                @include('studio.project-cover')
                <div class="orbit-feature-text">
                    <div class="orbit-tagline">{{ implode('  ·  ', array_filter([$info['industry'] ?? '', $info['platform'] ?? ''])) }}</div>
                    @if (($info['status'] ?? '') === 'soon')<strong class="orbit-soon">Geliştirme aşamasında · Çok yakında</strong>@endif
                    <h3>{{ $project->title }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit(strip_tags((string) $project->description), 180) }}</p>
                    <span class="orbit-open">Projeyi incele <x-heroicon-o-arrow-up-right/></span>
                </div>
            </a>
        </article>
    @endforeach
</div>
