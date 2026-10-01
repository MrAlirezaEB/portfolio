{{-- Meta tags from the page's `seo` prop (App\Support\Seo). --}}
@php
    $seo = $page['props']['seo'] ?? [];
    $general = app(\App\Settings\GeneralSettings::class);
    $title = $seo['title'] ?? $general->site_name;
    $image = $seo['image'] ?? null;
    $ld = ['@context' => 'https://schema.org', '@graph' => $seo['json_ld'] ?? []];
@endphp
<title>{{ $title }}</title>
@isset($seo['description'])
<meta name="description" content="{{ $seo['description'] }}">
@endisset
<meta name="robots" content="{{ $seo['robots'] ?? 'index,follow' }}">
@isset($seo['canonical'])
<link rel="canonical" href="{{ $seo['canonical'] }}">
@endisset
<meta property="og:type" content="{{ $seo['type'] ?? 'website' }}">
<meta property="og:title" content="{{ $title }}">
@isset($seo['description'])
<meta property="og:description" content="{{ $seo['description'] }}">
@endisset
@isset($seo['canonical'])
<meta property="og:url" content="{{ $seo['canonical'] }}">
@endisset
@if ($image)
<meta property="og:image" content="{{ $image }}">
@endif
<meta property="og:site_name" content="{{ $general->site_name }}">
<meta property="og:locale" content="en_US">
@isset($seo['published_time'])
<meta property="article:published_time" content="{{ $seo['published_time'] }}">
@endisset
@isset($seo['modified_time'])
<meta property="article:modified_time" content="{{ $seo['modified_time'] }}">
@endisset
@foreach ($seo['tags'] ?? [] as $tag)
<meta property="article:tag" content="{{ $tag }}">
@endforeach
<meta name="twitter:card" content="{{ $image ? 'summary_large_image' : 'summary' }}">
@if ($general->twitter_handle)
<meta name="twitter:site" content="{{ '@'.ltrim($general->twitter_handle, '@') }}">
@endif
<meta name="twitter:title" content="{{ $title }}">
@isset($seo['description'])
<meta name="twitter:description" content="{{ $seo['description'] }}">
@endisset
@if ($image)
<meta name="twitter:image" content="{{ $image }}">
@endif
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="alternate" type="application/rss+xml" title="{{ $general->site_name }} — Writing" href="{{ url('/feed.xml') }}">
<script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
