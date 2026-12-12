@props([
    'title'       => null,
    'description' => null,
    'ogImage'     => null,
    'ogTitle'     => null,
    'ogDescription' => null,
    'canonical'   => null,
    'robots'      => null,
    'ogType'      => 'website',
    'twitterCard' => 'summary_large_image',
    'publishedAt' => null,
    'modifiedAt'  => null,
])

@php
    /** @var \App\Services\SeoService $seoSvc */
    $seoSvc       = app(\App\Services\SeoService::class);
    $siteName     = setting('site_name', config('app.name', 'BizScoopMENA'));

    // ── Title & Description ────────────────────────────────────────
    $displayTitle       = $title       ?? setting('default_meta_title', $siteName);
    $displayDescription = $description ?? setting('default_meta_description', '');

    // ── Canonical ─────────────────────────────────────────────────
    // Priority: prop passed from controller → auto-generated from current path
    $displayCanonical = $canonical ?? $seoSvc->currentCanonical();

    // ── Robots ────────────────────────────────────────────────────
    $displayRobots = $robots ?? $seoSvc->defaultRobots('default');

    // ── OG Image ─────────────────────────────────────────────────
    $displayOgImage = $ogImage ?: (setting('site_logo') ? Storage::url(setting('site_logo')) : '');
    $displayOgTitle = $ogTitle ?: $displayTitle;
    $displayOgDescription = $ogDescription ?: $displayDescription;
    $twitterHandle = null;
    if (setting('social_twitter')) {
        $twitterPath = trim(parse_url(setting('social_twitter'), PHP_URL_PATH) ?? '', '/');
        $twitterHandle = $twitterPath ? '@' . ltrim(basename($twitterPath), '@') : null;
    }
@endphp

<title>{{ $displayTitle }}</title>
<meta name="description" content="{{ $displayDescription }}">
<meta name="robots" content="{{ $displayRobots }}">

<!-- Canonical -->
@if(setting('seo_canonical_tags_enabled', '1'))
<link rel="canonical" href="{{ $displayCanonical }}">
@endif

<!-- Open Graph / Facebook -->
<meta property="og:type"        content="{{ $ogType }}">
<meta property="og:url"         content="{{ $displayCanonical }}">
<meta property="og:title"       content="{{ $displayOgTitle }}">
<meta property="og:description" content="{{ $displayOgDescription }}">
<meta property="og:image"       content="{{ $displayOgImage }}">
<meta property="og:site_name"   content="{{ $siteName }}">
@if($ogType === 'article' && $publishedAt)
<meta property="article:published_time" content="{{ $publishedAt->toIso8601String() }}">
@endif
@if($ogType === 'article' && $modifiedAt)
<meta property="article:modified_time" content="{{ $modifiedAt->toIso8601String() }}">
@endif
@if(!$ogImage && setting('site_logo_alt'))
<meta property="og:image:alt"   content="{{ setting('site_logo_alt') }}">
@endif

<!-- Twitter -->
<meta name="twitter:card"        content="{{ $twitterCard }}">
<meta name="twitter:url"         content="{{ $displayCanonical }}">
<meta name="twitter:title"       content="{{ $displayOgTitle }}">
<meta name="twitter:description" content="{{ $displayOgDescription }}">
<meta name="twitter:image"       content="{{ $displayOgImage }}">
@if($twitterHandle)
<meta name="twitter:site" content="{{ $twitterHandle }}">
@endif
