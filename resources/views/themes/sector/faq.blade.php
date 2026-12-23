@use('App\Support\SectorPortal')
<div class="sector-stitch-faq">
    @foreach ($faq as $question)
        <details><summary>{{ SectorPortal::copy($question, 'title') }}</summary><p>{{ SectorPortal::copy($question, 'body') ?: SectorPortal::copy($question, 'summary') }}</p></details>
    @endforeach
</div>
