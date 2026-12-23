@php
    $records = $featureProjects->map(function ($record) {
        $story = \App\Support\ProjectStory::unpack($record->description);
        return [
            'title' => $record->title,
            'summary' => trim(strip_tags((string) ($story['description'] ?? ''))),
            'platform' => $story['platform'] ?? '',
            'status' => $story['status'] ?? '',
            'chapters' => $story['chapters'] ?? [],
            'detail' => route('studio.case', ['projectSlug' => $record->slug]),
            'website' => \App\Support\ProjectStory::website($record->slug, $story),
        ];
    });
@endphp
<script type="application/json" data-mp-projects>{!! $records->toJson(JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
