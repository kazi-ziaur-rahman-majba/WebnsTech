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
@if(request()->routeIs('home', 'about', 'contact', 'career', 'career.detail', 'home.software.single', 'home.product', 'home.product.landing', 'home.industries'))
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

@if(request()->routeIs('home', 'about', 'contact', 'career', 'career.detail', 'home.software.single', 'home.product', 'home.product.landing', 'home.industries'))
    @include('webns.include.site-styles')
@endif

@if(request()->routeIs('home.product.landing'))
    <link rel="stylesheet" href="{{ asset('company/fonts/fa6/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('company/fonts/fa6/css/solid.min.css') }}">
@endif
@if(request()->routeIs('home.product', 'home.product.landing'))
    <link rel="stylesheet" href="{{ asset('company/css/product-landing.css') }}?v=3.58">
@endif

@if(request()->routeIs('contact'))
    @include('webns.pages.contact.include.styles')
@endif

@if(request()->routeIs('career', 'career.detail'))
    @include('webns.pages.career.styles')
@endif
@if(request()->routeIs('career.detail'))
    @include('webns.pages.career.detail-styles')
@endif
<link rel="stylesheet" href="{{ asset('company/css/description.css') }}">

<style>
    /* Shared WEBNS action sizes. Keep icon controls, accordions and menu toggles independent. */
    #wrapper {
        --wn-button-padding: 8px 14px;
        --wn-button-height: 40px;
        --wn-filter-padding: 6px 10px;
    }
    @media (max-width: 620px) {
        #wrapper {
            --wn-button-padding: 7px 6px;
            --wn-button-height: 38px;
            --wn-filter-padding: 6px 4px;
        }
    }
    #wrapper :is(.wn-btn, .wa-button, .ws-button, .pl-btn-primary, .pl-btn-outline,
                 .cr-button, .cr-actions a, .wc-columns button[type="submit"]) {
        padding: var(--wn-button-padding);
        min-height: var(--wn-button-height);
    }
    #wrapper :is(.wa-filters button, .pl-filter-btn, .cr-head nav a) {
        padding: var(--wn-filter-padding);
        min-height: 36px;
    }
    #wrapper #nav .get-demo-btn { padding: 6px 12px !important; }
    #wrapper footer .subscription button { padding: 6px 10px; height: 100%; }
    #wrapper .wn-photo button { padding: 4px 12px 4px 4px; }

    /* Bootstrap text buttons and the older templates with a bordered inner label. */
    #wrapper :is(a, button, input).btn:not(.btn-sm, .rounded-circle, .accordion-button, .copyUrlButton, [data-bs-dismiss]) {
        --bs-btn-padding-y: 5px;
        --bs-btn-padding-x: 10px;
    }
    #wrapper a.btn.btn-sm {
        --bs-btn-padding-y: 3px;
        --bs-btn-padding-x: 7px;
    }
    #wrapper .btn[data-filter] { padding: var(--wn-filter-padding) !important; }
    #wrapper :is(.custom-btn-ticket, .custom-btn-2, .custom-btn-4, .custom-btn-8) { padding: 5px 10px; }
    #wrapper .custom-btn-contact { padding: 2px 9px !important; }
    #wrapper .custom-btn-9 { padding: 5px 14px !important; }

    #wrapper .top-text:has(> .heading-top-style) {
        height: auto !important;
        min-height: 96px;
    }
    #wrapper .blog-hero-banner { height: auto; min-height: 246px; }

    /* Keep the individual banner layouts' smaller type on phones and tablets. */
    @media (min-width: 993px) {
        #wrapper :is(.wn-hero h1, .wa h1, .ws-detail h1, .pl-hero-title, .wn-contact h1,
                     .cr-hero h1, .blog-hero-title, .top-text > .heading-top-style) {
            font-size: 50px;
            overflow-wrap: anywhere;
        }
        #wrapper .top-text > .heading-top-style { margin-top: 9px; line-height: 1.15; }
    }
    @media (min-width: 993px) and (max-width: 1199px) {
        #wrapper .wn-hero .wn-split { grid-template-columns: 1.24fr 1fr; gap: 3%; }
    }
    #wrapper .carousel-caption .section-container:has(> :is(.industries-h1, .service-h1)) {
        width: 100%;
        margin: 0;
        padding: 0 0 0 4%;
    }
    #wrapper :is(.industries-h1, .service-h1) {
        font-size: clamp(22px, 3.8vw, 50px);
        line-height: 1.15;
        overflow-wrap: anywhere;
    }
    #wrapper #bs-carousel .carousel-caption .left-text { font-size: clamp(16px, 1.5vw, 18px); }
    #wrapper :is(.industries-h1, .service-h1) span { max-width: 100%; overflow-wrap: anywhere; vertical-align: top; }
    @media (max-width: 992px) {
        #wrapper .blog-hero-title { font-size: 26px; }
    }
    @media (min-width: 400px) and (max-width: 992px) {
        #wrapper .top-text > .heading-top-style { font-size: max(16px, 3.7vw); }
    }
    @media (max-width: 767.98px) {
        #wrapper .blog-hero-title { font-size: 19px; }
    }

    /* Custom Scrollbar */
    @php
        $scrollbarColor = request()->routeIs('cashboi.*') ? '#002E63' : '#ffc343';
    @endphp
    :root {
        --wn-scrollbar-thumb: {{ $scrollbarColor }};
    }
    html:has(.ws-site) {
        --wn-scrollbar-thumb: #002E63;
    }
    @supports not selector(::-webkit-scrollbar) {
        html {
            scrollbar-color: var(--wn-scrollbar-thumb) #f1f3f5;
            scrollbar-width: thin;
        }
    }
    ::-webkit-scrollbar {
        width: 8px;
        height: 12px;
    }
    ::-webkit-scrollbar-track {
        background: #f1f3f5;
    }
    ::-webkit-scrollbar-thumb {
        background-color: {{ $scrollbarColor }};
    }
    ::-webkit-scrollbar-thumb:vertical {
        min-height: 60px;
    }
    html:has(.ws-site)::-webkit-scrollbar-thumb {
        background-color: #002E63;
    }
</style>
