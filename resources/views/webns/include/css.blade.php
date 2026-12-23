<!-- Font Imports -->
<!--<link rel="preconnect" href="https://fonts.googleapis.com">-->
<!--<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>-->
<!--<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital@0;1&display=swap" rel="stylesheet">-->

<!-- Core Style -->
<!--<link rel="stylesheet" href="{{ asset('/') }}company/main-folder-files/style.css">-->

<!-- Fav icon-->
<!--<link  rel="icon" type="image/x-icon" href="{{ asset('/') }}company/images/section/icons-img/favicon.png">-->

<!-- Font Icons -->
<!--<link rel="stylesheet" href="{{ asset('/') }}company/css/font-icons.css">-->

<!-- Plugins/Components CSS -->
<!--<link rel="stylesheet" href="{{ asset('/') }}company/css/swiper.css">-->

<!--{{-- fontawesome --}}-->
<!--<link rel="stylesheet" href="{{ asset('/') }}company/fontawesome/css/fontawesome.min.css">-->

<!-- Custom CSS -->
<!--<link rel="stylesheet" href="{{ asset('/') }}company/css/custom.css">-->

<!--{{--bootstrap--}}-->
<!--<link rel="stylesheet" href="{{ asset('/') }}company/css/icons/font-awesome/fa-bands-400.ttf">-->
<!--<link rel="stylesheet" href="{{ asset('/') }}company/css/icons/font-awesome/fa-regular-400.ttf">-->
<!--<link rel="stylesheet" href="{{ asset('/') }}company/boostrap_5.3/dist/css/bootstrap.min.css">-->

<!-- Font Imports -->
@if(request()->routeIs('home', 'about', 'contact', 'career', 'home.software.single', 'home.product', 'home.product.landing'))
<link rel="preload" href="{{ asset('company/fonts/inter/files/inter-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
<style>
    @font-face {
        font-family: Inter;
        src: url("{{ asset('company/fonts/inter/files/inter-latin-wght-normal.woff2') }}") format("woff2");
        font-weight: 100 900;
        font-display: swap;
    }
</style>
@else
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital@0;1&display=swap" rel="stylesheet">
@endif

<!-- Core Style -->
<link rel="stylesheet" href="{{ asset('/') }}company/main-folder-files/style.css">

<!-- Fav icon-->
<link  rel="icon" type="image/x-icon" href="{{ asset('/') }}company/images/section/icons-img/favicon.png">

<!-- Plugins/Components CSS -->
{{-- <link rel="stylesheet" href="{{ asset('/') }}company/css/swiper.css"> --}}

<!-- Custom CSS -->
<link rel="stylesheet" href="{{ asset('/') }}company/css/custom.css">

{{--bootstrap--}}
<!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">-->
<link href="{{ asset('/') }}company/bootstrap/css/bootstrap.min.css" rel="stylesheet">

<!-- product carousel -->
<link href="{{ asset('/') }}company/customize/product-carousel/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

@if(request()->routeIs('home', 'about', 'contact', 'career', 'home.software.single', 'home.product', 'home.product.landing'))
    @include('webns.include.site-styles')
@endif

@if(request()->routeIs('home.product.landing'))
    <link rel="stylesheet" href="{{ asset('company/fonts/fa6/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('company/fonts/fa6/css/solid.min.css') }}">
@endif
@if(request()->routeIs('home.product', 'home.product.landing'))
    <link rel="stylesheet" href="{{ asset('company/css/product-landing.css') }}?v=3.0">
@endif

@if(request()->routeIs('contact'))
    @include('webns.pages.contact.include.styles')
@endif

@if(request()->routeIs('career'))
    @include('webns.pages.career.styles')
@endif

<style>
    /* Keep the individual banner layouts' smaller type on phones and tablets. */
    @media (min-width: 993px) {
        #wrapper :is(.wn-hero h1, .wa h1, .ws-detail h1, .pl-hero-title, .wn-contact h1,
                     .cr-hero h1, .blog-hero-title, .top-text > .heading-top-style,
                     .industries-h1, .service-h1) {
            font-size: 55px;
            overflow-wrap: anywhere;
        }
        #wrapper .top-text:has(> .heading-top-style) {
            height: auto !important;
            min-height: 100px;
        }
        #wrapper .top-text > .heading-top-style { margin-top: 10px; line-height: 1.15; }
        #wrapper .blog-hero-banner { height: auto; min-height: 250px; }
    }
    @media (min-width: 993px) and (max-width: 1199px) {
        #wrapper .wn-hero .wn-split { grid-template-columns: 1.24fr 1fr; gap: 3%; }
    }
    #wrapper .carousel-caption .section-container:has(> :is(.industries-h1, .service-h1)) {
        width: 100%;
        margin: 0;
        padding: 0 0 0 4%;
    }
    #wrapper :is(.industries-h1, .service-h1) { line-height: 1.15; }
    #wrapper :is(.industries-h1, .service-h1) span { max-width: 100%; overflow-wrap: anywhere; vertical-align: top; }
    @media (max-width: 992px) {
        #wrapper :is(.industries-h1, .service-h1) { font-size: clamp(24px, 5vw, 38px); }
    }
</style>
