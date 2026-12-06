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

{{--Meta Infos--}}
    @yield('meta-info')

{{--    CSS Links--}}
    @include('webns.include.css')

    <!-- Document Title
    ============================================= -->
    <title>@yield('title')</title>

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
