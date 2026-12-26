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
    @php($seo = $page['props']['seo'] ?? null)
    @if($seo)
        @isset($seo['title'])<title data-inertia="">{{ $seo['title'] }}</title>@endisset
        @isset($seo['description'])<meta name="description" content="{{ $seo['description'] }}" data-inertia="description">@endisset
        @isset($seo['keywords'])<meta name="keywords" content="{{ $seo['keywords'] }}" data-inertia="keywords">@endisset
        @isset($seo['robots'])<meta name="robots" content="{{ $seo['robots'] }}" data-inertia="robots">@endisset
        @isset($seo['og_title'])<meta property="og:title" content="{{ $seo['og_title'] }}" data-inertia="og:title">@endisset
        @isset($seo['og_description'])<meta property="og:description" content="{{ $seo['og_description'] }}" data-inertia="og:description">@endisset
    @endif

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
