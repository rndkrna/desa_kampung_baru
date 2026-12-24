@props([
    'title'       => null,
    'description' => null,
    'image'       => null,
    'type'        => 'website',
    'noindex'     => false,
])
@php
    $siteName    = $villageProfile->nama_desa ?? 'Desa Kampung Baru';
    $pageTitle   = $title ? $title . ' — ' . $siteName : $siteName;
    $pageDesc    = $description ?? ($villageProfile->deskripsi_singkat ?? 'Website resmi Pemerintah ' . $siteName);
    $pageDesc    = Str::limit(strip_tags($pageDesc), 160);
    $pageImage   = $image ?: asset('images/og-default.jpg');
    if (! \Illuminate\Support\Str::startsWith($pageImage, ['http://', 'https://'])) {
        $pageImage = url($pageImage);
    }
    $canonical   = url()->current();
@endphp
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDesc }}">
@if($noindex)
<meta name="robots" content="noindex, nofollow">
@else
<meta name="robots" content="index, follow">
@endif
<link rel="canonical" href="{{ $canonical }}">

{{-- Open Graph --}}
<meta property="og:type"            content="{{ $type }}">
<meta property="og:site_name"       content="{{ $siteName }}">
<meta property="og:title"           content="{{ $pageTitle }}">
<meta property="og:description"     content="{{ $pageDesc }}">
<meta property="og:url"             content="{{ $canonical }}">
<meta property="og:image"           content="{{ $pageImage }}">
<meta property="og:image:secure_url" content="{{ $pageImage }}">
<meta property="og:image:alt"       content="{{ $title ?? $siteName }}">
<meta property="og:locale"          content="id_ID">

{{-- Twitter Card --}}
<meta name="twitter:card"        content="summary_large_image">
<meta name="twitter:title"       content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $pageDesc }}">
<meta name="twitter:image"       content="{{ $pageImage }}">
