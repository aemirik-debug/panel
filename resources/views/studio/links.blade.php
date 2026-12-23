@if ($menus->isNotEmpty())
    @include('themes.corporate_v2.partials.navigation')
@else
    @foreach ($links as [$label,$anchor])
        <a href="/#{{ $anchor }}">{{ $label }}</a>
    @endforeach
    <a href="/#hakkimizda">Hakkımızda</a>
@endif
