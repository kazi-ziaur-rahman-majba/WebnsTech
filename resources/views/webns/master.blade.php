<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>

    <meta http-equiv="content-type" content="text/html; charset=utf-8">
    <meta http-equiv="x-ua-compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

{{--    Google Links--}}
    @include('webns.include.google-links')

{{--    Schema link--}}
    @include('webns.include.schema')

@php
    $pageSeo = \App\Models\Admin\PageSeo::forRequest(request());
    $productPage = request()->routeIs('home.software.single', 'home.product.landing');
    $fallbackTitle = $productPage ? $software->short_name.' | WEBNS Technology Ltd.' : 'WEBNS Technology Ltd.';
    $description = $pageSeo?->meta_description ?: ($productPage ? $software->short_description : null);

    $resolvedTitle = trim($__env->yieldContent('title'))
        ?: ($pageSeo?->meta_title ?: $fallbackTitle);
    $ogTitle = $pageSeo?->og_title ?: $resolvedTitle;
    $ogDescription = $pageSeo?->og_description ?: $description;

    $defaultHeroImage = 'company/images/section/section-images/webns-erp-team.webp';
    $homeHeroImage = isset($homeSections)
        ? $homeSections->get('hero')?->image
        : \App\Models\Admin\Home\HomeSection::where('section_key', 'hero')->value('image');
    $yieldedOgImage = trim($__env->yieldContent('og-image'));
    $rawOgImage = $yieldedOgImage !== ''
        ? $yieldedOgImage
        : ($homeHeroImage ?: $defaultHeroImage);
    $ogImage = \Illuminate\Support\Str::startsWith($rawOgImage, ['http://', 'https://'])
        ? $rawOgImage
        : asset($rawOgImage);
@endphp

{{--Meta Infos--}}
    @hasSection('meta-info')
        @yield('meta-info')
    @else
        <meta name="author" content="WEBNS Technology Ltd.">
        @if($description)
            <meta name="description" content="{{ $description }}">
        @endif
        @if($pageSeo)
            @if($pageSeo->meta_title)
                <meta name="title" content="{{ $pageSeo->meta_title }}">
            @endif
            @if($pageSeo->meta_keywords)
                <meta name="keywords" content="{{ $pageSeo->meta_keywords }}">
            @endif
            @if($pageSeo->meta_robots)
                <meta name="robots" content="{{ $pageSeo->meta_robots }}">
            @endif
        @endif
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:site_name" content="WEBNS Technology Ltd.">
        @if($ogTitle)
            <meta property="og:title" content="{{ $ogTitle }}">
        @endif
        @if($ogDescription)
            <meta property="og:description" content="{{ $ogDescription }}">
        @endif
    @endif

{{--    Social Share Preview Image (Open Graph & Twitter Card) --}}
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:alt" content="{{ $ogTitle }}">
    <meta name="twitter:card" content="summary_large_image">
    @if($ogTitle)
        <meta name="twitter:title" content="{{ $ogTitle }}">
    @endif
    @if($ogDescription)
        <meta name="twitter:description" content="{{ $ogDescription }}">
    @endif
    <meta name="twitter:image" content="{{ $ogImage }}">

{{--    CSS Links--}}
    @include('webns.include.css')

    <!-- Document Title
    ============================================= -->
    <title>@hasSection('title')@yield('title')@elseif($pageSeo && $pageSeo->meta_title){{ $pageSeo->meta_title }}@else{{ $fallbackTitle }}@endif</title>

</head>

<body class="stretched" data-menu-breakpoint="1200">

{{--@include('webns.include.loader')--}}

<!-- Document Wrapper
============================================= -->
<div id="wrapper">

    {{--    pop-up--}}
    @include('webns.include.pop-up')
    {{--    pop-up end--}}

    <!-- Header
    ============================================= -->
    @include('webns.include.header')
    <!-- #header end -->

{{--    Main section--}}
    @yield('content')
{{--    End Main Section--}}

    @include('webns.include.lets-talk')

    <!-- Footer
    ============================================= -->
    @include('webns.include.footer')
    <!-- #footer end -->

</div><!-- #wrapper end -->

<!-- Go To Top
============================================= -->
@include('webns.include.top')

<!-- JavaScripts
============================================= -->
@include('webns.include.js')
@include('include.toasts')


<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PXV88M5H"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

</body>
</html>
