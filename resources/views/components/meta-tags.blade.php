@props(['title' => 'DomainInfo - Domain Monitoring & WHOIS Lookup', 'description' => 'Free domain monitoring tool with WHOIS lookup, SSL certificate checker, and email alerts. Monitor your domain expiry dates and get notified before they expire.', 'keywords' => 'domain monitoring, WHOIS lookup, domain expiry, SSL certificate, domain checker, domain alerts', 'image' => null, 'url' => null])

<!-- Primary Meta Tags -->
<title>{{ $title }}</title>
<meta name="title" content="{{ $title }}">
<meta name="description" content="{{ $description }}">
<meta name="keywords" content="{{ $keywords }}">
<meta name="robots" content="index, follow">
<meta name="language" content="English">
<meta name="author" content="DomainInfo">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:url" content="{{ $url ?? request()->url() }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
@if($image)
<meta property="og:image" content="{{ $image }}">
@else
<meta property="og:image" content="{{ asset('images/socialimage.png') }}">
@endif

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="{{ $url ?? request()->url() }}">
<meta property="twitter:title" content="{{ $title }}">
<meta property="twitter:description" content="{{ $description }}">
@if($image)
<meta property="twitter:image" content="{{ $image }}">
@else
<meta property="twitter:image" content="{{ asset('images/socialimage.png') }}">
@endif

<!-- Additional SEO Meta Tags -->
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#000000">
<meta name="msapplication-TileColor" content="#000000">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

<!-- Canonical URL -->
<link rel="canonical" href="{{ $url ?? request()->url() }}">

<!-- Favicon -->
<link rel="icon" type="image/png" href="{{ asset('images/small_favicon.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/large_favicon.png') }}">
