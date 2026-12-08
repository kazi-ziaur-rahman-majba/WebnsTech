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
@endphp

{{--Meta Infos--}}
    @hasSection('meta-info')
        @yield('meta-info')
    @elseif($pageSeo)
        @if($pageSeo->meta_title)
            <meta name="title" content="{{ $pageSeo->meta_title }}">
        @endif
        @if($pageSeo->meta_description)
            <meta name="description" content="{{ $pageSeo->meta_description }}">
        @endif
        @if($pageSeo->meta_keywords)
            <meta name="keywords" content="{{ $pageSeo->meta_keywords }}">
        @endif
        @if($pageSeo->meta_robots)
            <meta name="robots" content="{{ $pageSeo->meta_robots }}">
        @endif
        @if($pageSeo->og_title || $pageSeo->meta_title)
            <meta property="og:title" content="{{ $pageSeo->og_title ?? $pageSeo->meta_title }}">
        @endif
        @if($pageSeo->og_description || $pageSeo->meta_description)
            <meta property="og:description" content="{{ $pageSeo->og_description ?? $pageSeo->meta_description }}">
        @endif
    @endif

{{--    CSS Links--}}
    @include('webns.include.css')

    <!-- Document Title
    ============================================= -->
    <title>@hasSection('title')@yield('title')@elseif($pageSeo && $pageSeo->meta_title){{ $pageSeo->meta_title }}@else{{ config('app.name', 'Webns Technology') }}@endif</title>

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


<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PXV88M5H"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

</body>
</html>
