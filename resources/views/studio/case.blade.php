@extends('themes.corporate_v2.layout')
@section('title', $project->title)
@section('meta_description', strip_tags((string) $project->description))
@section('schema_type', 'Article')
@section('schema_date', $project->created_at?->toAtomString() ?? '')
@section('content')
    @php
        $info = $project->story();
        $chapters = $info['chapters'] ?? [];
        $website = \App\Support\SiteTheme::safeLink($info['website'] ?? null);
        $shareImage = $project->featured_image
            ? url(\Illuminate\Support\Facades\Storage::disk('public')->url($project->featured_image))
            : ($project->slug === 'berbergo-store' ? url('/studio/pazaryeri.webp') : null);
    @endphp
    <div class="orbit-home orbit-case">
        <article>
            <header class="orbit-wrap orbit-case-head">
                <a href="/projeler" class="orbit-down"><x-heroicon-o-arrow-left/>Tüm referanslar</a>
                @if (($info['status'] ?? '') === 'soon')<strong class="orbit-soon">Geliştirme aşamasında · Çok yakında</strong>@endif
                <h1 class="orbit-huge">{{ $project->title }}</h1>
                <div class="orbit-case-intro">
                    <p>{{ strip_tags((string) $project->description) }}</p>
                    <dl>
                        @foreach (['industry' => 'Sektör', 'platform' => 'Platform'] as $key => $label)
                            @if (filled($info[$key] ?? ''))<div><dt>{{ $label }}</dt><dd>{{ $info[$key] }}</dd></div>@endif
                        @endforeach
                    </dl>
                </div>
                <a class="orbit-open" href="{{ route('contact.index', ['konu' => $project->title.' benzeri bir proje']) }}">Benzer bir proje için teklif isteyin <x-heroicon-o-arrow-up-right/></a>
                @if ($website && ($info['status'] ?? '') !== 'soon')<a class="orbit-open" href="{{ $website }}" rel="noopener noreferrer" target="_blank">Ürüne git <x-heroicon-o-arrow-up-right/></a>@endif
                @include('studio.project-cover', ['priority' => true])
            </header>
            @if ($chapters)
                <div class="orbit-document">
                    <div class="orbit-wrap orbit-reading">
                        <nav aria-label="Proje bölümleri">
                            <p class="orbit-label"><span></span>Proje hikâyesi</p>
                            @foreach ($chapters as $part)
                                <a href="#bolum-{{ $loop->iteration }}">{{ $part['heading'] }}</a>
                            @endforeach
                        </nav>
                        <div>
                            @foreach ($chapters as $part)
                                <section id="bolum-{{ $loop->iteration }}">
                                    <span>{{ sprintf('%02d', $loop->iteration) }}</span>
                                    <h2>{{ $part['heading'] }}</h2>
                                    <p>{{ $part['body'] }}</p>
                                </section>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
            @if ($project->images)
                <section class="orbit-wrap orbit-section">
                    <h2>Projeden kareler</h2>
                    <div class="orbit-projects">
                        @foreach ($project->images as $image)
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image) }}" class="orbit-cover">
                                <x-site.image :path="$image" :alt="$project->title.' · '.$loop->iteration.'. görsel'"/>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </article>
        @if ($next)
            <a class="orbit-wrap orbit-next" href="{{ route('studio.case', ['projectSlug' => $next->slug]) }}">
                <span class="orbit-label"><span></span>Sıradaki proje</span>
                <strong>{{ $next->title }} <x-heroicon-o-arrow-right/></strong>
            </a>
        @endif
        @include('studio.invite', ['topic' => $project->title.' benzeri bir proje'])
    </div>
@endsection
