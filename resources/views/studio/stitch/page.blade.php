@extends('themes.corporate_v2.layout')
@section('moonpik_stitch', '1')
@if ($screenTitle)
    @section('title', $screenTitle . ' · MoonPik Teknoloji')
@endif

@section('content')
    @php
        $companyEmail = filter_var($settings?->email, FILTER_VALIDATE_EMAIL) ?: null;
        $companyPhone = $settings?->phone;
        $companyPhoneLink = preg_replace('/[^0-9+]/', '', (string) $companyPhone);
        $companyAddress = $settings?->address;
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
        $visibleFeatured = collect(array_keys(\App\Support\MoonPikStudio::PROJECTS))->filter(fn ($slug) => $featureProjects->has($slug));
    @endphp
    @foreach (['desktop', 'mobile'] as $device)
        <div data-mp-root="{{ $screen }}-{{ $device }}" data-mp-device="{{ $device }}" data-mp-anchor="icerik" @isset($activeProject) data-active-project="{{ $activeProject->slug }}" @endisset>
            @include('studio.stitch.' . $screen . '-' . $device)
        </div>
    @endforeach
@endsection
