@extends('themes.corporate_v2.layout')
@section('moonpik_stitch', '1')
@if ($screenTitle)
    @section('title', $screenTitle . ' · MoonPik Teknoloji')
@endif
@if (isset($activeService))
    @section('meta_description', $activeService->meta_description ?: strip_tags((string) $activeService->short_description))
@elseif (isset($activeProject))
    @section('meta_description', \App\Support\SiteQuality::description($activeProject->description, $featuredApplication['description'] ?? null))
@elseif (isset($screenDescription))
    @section('meta_description', $screenDescription)
@endif

@section('content')
    @php
        $contact = \App\Support\MoonPikStudio::CONTACT;
        $companyEmail = filter_var($settings?->email, FILTER_VALIDATE_EMAIL) ?: $contact['email'];
        $companyPhone = filled($settings?->phone) ? $settings->phone : $contact['phone'];
        $companyPhoneLink = preg_replace('/[^0-9+]/', '', $companyPhone);
        if (preg_match('/^0\d{10}$/', $companyPhoneLink)) {
            $companyPhoneLink = '+90'.substr($companyPhoneLink, 1);
        }
        $companyAddress = filled($settings?->address) ? $settings->address : $contact['address'];
        if ($screen === 'contact') {
            $topic = request()->query('konu');
            $quoteSubject = is_string($topic) ? \Illuminate\Support\Str::limit(trim($topic), 255, '') : '';
        }
        $headline = $settings?->hero_title;
        if (blank($headline) || $headline === \App\Support\MoonPikStudio::TITLE) {
            $headline = $screen === 'home' ? 'İşinize özel yazılım sistemleri üretiyoruz.' : $headline;
        }
        $intro = $settings?->hero_subtitle;
        if (blank($intro) || $intro === \App\Support\MoonPikStudio::INTRO) {
            $intro = 'Web siteleri, mobil uygulamalar, pazaryerleri ve işletme yönetim sistemleri geliştiriyoruz. Kendi ürünlerimizden edindiğimiz deneyimi kurumların projelerine taşıyoruz.';
        }
        $sections = collect(\App\Support\MoonPikStudio::sections($settings?->home_sections))->where('is_visible', true)->pluck('key');
        $featureProjects ??= collect();
        $featuredSlugs = array_keys(\App\Support\MoonPikStudio::PROJECTS + \App\Support\MoonPikStudio::OWN_PRODUCTS);
        $visibleFeatured = collect(\App\Support\MoonPikStudio::showcaseOrder($settings?->home_sections))
            ->filter(fn ($slug) => $featureProjects->has($slug))
            ->mapWithKeys(fn ($slug) => [array_search($slug, $featuredSlugs, true) => $slug]);
        $showProjectLinks = $sections->contains('references') && $featureProjects->isNotEmpty();
    @endphp
    @foreach (['desktop', 'mobile'] as $device)
        <div data-mp-root="{{ $screen }}-{{ $device }}" data-mp-device="{{ $device }}" data-mp-anchor="icerik" @isset($activeProject) data-active-project="{{ $activeProject->slug }}" @endisset>
            @include('studio.stitch.' . $screen . '-' . $device)
        </div>
    @endforeach
@endsection
