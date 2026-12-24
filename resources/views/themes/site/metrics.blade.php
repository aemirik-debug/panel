@use('App\Support\SectorPortal')
@if (($siteMetrics ?? collect())->isNotEmpty())
    <dl class="mp-site-metrics" aria-label="Kurum göstergeleri">
        @foreach ($siteMetrics as $metric)
            <div>
                <dt>{{ SectorPortal::copy($metric, 'title') }}</dt>
                <dd>{{ $metric->details['value'] ?? '' }}</dd>
            </div>
        @endforeach
    </dl>
@endif
