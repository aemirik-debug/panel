@foreach ($extras['links'] as $link)
    <a href="{{ $link['url'] }}">@if ($link['parent']){{ $link['parent'] }} / @endif{{ $link['title'] }}</a>
@endforeach
