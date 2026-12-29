<link rel="stylesheet" href="{{ \App\Support\SiteQuality::versionedAsset('studio/desk.css') }}">
<script src="{{ \App\Support\SiteQuality::versionedAsset('studio/desk.js') }}"></script>
@auth
    <link rel="stylesheet" href="{{ \App\Support\SiteQuality::versionedAsset('studio/workspace.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\SiteQuality::versionedAsset('studio/photo-frame.css') }}">
    <script type="module" src="{{ \App\Support\SiteQuality::versionedAsset('studio/photo-frame.js') }}"></script>
@endauth
