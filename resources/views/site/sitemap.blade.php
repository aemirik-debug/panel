<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach($locations as $location)
    <url><loc>{{ $location }}</loc>@isset($modified[$location])<lastmod>{{ $modified[$location] }}</lastmod>@endisset</url>
@endforeach
</urlset>
