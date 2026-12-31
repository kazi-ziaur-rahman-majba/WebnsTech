<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8">
    <meta http-equiv="x-ua-compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Google Links --}}
    @include('webns.include.google-links')

    {{-- Schema link --}}
    @include('webns.include.schema')

    {{-- Page SEO (Admin > Page SEO). Rendered on the server so crawlers see it on first load;
         the data-inertia keys match resources/js/Components/PageSeoHead.jsx so Inertia replaces them on navigation. --}}
    @php
        $seo = $page['props']['seo'] ?? null;
        $cbBlog = $page['props']['blog'] ?? null;
        $isCashboi = $cbBlog || request()->routeIs('cashboi.*');
        $cashboiOgLogo = 'cashboi-og-logo.png';
        $defaultHeroImage = 'company/images/section/section-images/webns-erp-team.webp';
        $rawOgImage = $cbBlog
            ? (($cbBlog['image'] ?? null) ?: ($seo['og_image'] ?? null) ?: $cashboiOgLogo)
            : ($isCashboi
                ? $cashboiOgLogo
                : (($seo['og_image'] ?? null) ?: (\App\Models\Admin\Home\HomeSection::where('section_key', 'hero')->value('image') ?: $defaultHeroImage)));
        $ogImage = \Illuminate\Support\Str::startsWith($rawOgImage, ['http://', 'https://'])
            ? $rawOgImage
            : asset(ltrim($rawOgImage, '/'));
        $isCashboiOgLogo = $rawOgImage === $cashboiOgLogo;
        $fallbackTitle = $isCashboi ? 'ক্যাশবই (CashBoi)' : 'WEBNS Technology Ltd.';
        $ogTitle = ($seo['og_title'] ?? null)
            ?: ($seo['title'] ?? null)
            ?: ($cbBlog ? (($cbBlog['meta_title'] ?? null) ?: ($cbBlog['title'] ?? $fallbackTitle)) : $fallbackTitle);
        $ogDescription = ($seo['og_description'] ?? null)
            ?: ($seo['description'] ?? null)
            ?: ($cbBlog ? (($cbBlog['meta_description'] ?? null) ?: ($cbBlog['short_description'] ?? null)) : null);
        $ogSiteName = $isCashboi ? 'CashBoi' : 'WEBNS Technology Ltd.';
    @endphp
    @if($seo)
        @isset($seo['title'])<title data-inertia="">{{ $seo['title'] }}</title>@endisset
        @isset($seo['description'])<meta name="description" content="{{ $seo['description'] }}" data-inertia="description">@endisset
        @isset($seo['keywords'])<meta name="keywords" content="{{ $seo['keywords'] }}" data-inertia="keywords">@endisset
        @isset($seo['robots'])<meta name="robots" content="{{ $seo['robots'] }}" data-inertia="robots">@endisset
        @isset($seo['og_title'])<meta property="og:title" content="{{ $seo['og_title'] }}" data-inertia="og:title">@endisset
        @isset($seo['og_description'])<meta property="og:description" content="{{ $seo['og_description'] }}" data-inertia="og:description">@endisset
    @elseif($cbBlog)
        <title data-inertia="">{{ $ogTitle }}</title>
        @if($ogDescription)<meta name="description" content="{{ $ogDescription }}" data-inertia="description">@endif
        <meta property="og:title" content="{{ $ogTitle }}" data-inertia="og:title">
        @if($ogDescription)<meta property="og:description" content="{{ $ogDescription }}" data-inertia="og:description">@endif
    @endif
    <meta property="og:type" content="{{ $cbBlog ? 'article' : 'website' }}" data-inertia="og:type">
    <meta property="og:url" content="{{ url()->current() }}" data-inertia="og:url">
    <meta property="og:site_name" content="{{ $ogSiteName }}">
    <meta property="og:image" content="{{ $ogImage }}" data-inertia="og:image">
    <meta property="og:image:secure_url" content="{{ $ogImage }}" data-inertia="og:image:secure_url">
    @if($isCashboiOgLogo)
        <meta property="og:image:type" content="image/png" data-inertia="og:image:type">
        <meta property="og:image:width" content="1200" data-inertia="og:image:width">
        <meta property="og:image:height" content="630" data-inertia="og:image:height">
    @endif
    <meta property="og:image:alt" content="{{ $ogTitle }}" data-inertia="og:image:alt">
    <meta name="twitter:card" content="summary_large_image" data-inertia="twitter:card">
    <meta name="twitter:title" content="{{ $ogTitle }}" data-inertia="twitter:title">
    @if($ogDescription)<meta name="twitter:description" content="{{ $ogDescription }}" data-inertia="twitter:description">@endif
    <meta name="twitter:image" content="{{ $ogImage }}" data-inertia="twitter:image">

    {{-- CSS Links --}}
    @include('webns.include.css')

    @viteReactRefresh
    @vite(['resources/js/inertia.jsx'])
    @inertiaHead
</head>

<body class="stretched" data-menu-breakpoint="1200">

    @inertia

    <!-- JavaScripts -->
    @include('webns.include.js')
    @include('include.toasts', ['interactive' => true])

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PXV88M5H"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

</body>
</html>
