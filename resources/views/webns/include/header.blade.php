@include('webns.include.icons')
<!-- Header -->
@php
    $cms = \App\Models\Admin\HeaderFooterCms::getSettings();
    $socialLinks = [
        'linkedin' => ['LinkedIn', 'LinkedinIn'],
        'facebook' => ['Facebook', 'FacebookF'],
        'youtube' => ['YouTube', 'Youtube'],
        'pinterest' => ['Pinterest', 'PinterestP'],
        'twitter' => ['X (Twitter)', 'XTwitter'],
        'quora' => ['Quora', 'Quora'],
    ];
@endphp
<link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" />

<!-- Top Bar -->
<div class="top-navbar-bar">
    <div class="w-100 d-flex flex-wrap justify-content-between align-items-center h-100">
        <div class="top-bar-contact d-flex align-items-center gap-2">
            @if(!empty($cms->header_phone))
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $cms->header_phone) }}" class="d-inline-flex align-items-center gap-2 text-black text-decoration-none">
                    <span class="top-bar-contact-icon">
                        <x-webns-icon name="Phone" size="10" />
                    </span>
                    <span>{{ $cms->header_phone }}</span>
                </a>
            @endif
            @if(!empty($cms->header_email))
                <a href="mailto:{{ $cms->header_email }}" class="d-inline-flex align-items-center gap-2 text-black text-decoration-none">
                    <span class="top-bar-contact-icon">
                        <x-webns-icon name="Mail" size="10" />
                    </span>
                    <span>{{ $cms->header_email }}</span>
                </a>
            @endif
        </div>
        <div class="top-bar-social d-flex align-items-center gap-2">
            @foreach($socialLinks as $network => [$label, $icon])
                @if($url = $cms->{$network.'_url'})
                    <a href="{{ $url }}" target="_blank" rel="noopener" class="top-social-circle social-{{ $network }}" aria-label="{{ $label }}" title="{{ $label }}">
                        <x-webns-icon :name="$icon" size="11" />
                    </a>
                @endif
            @endforeach
        </div>
    </div>
</div>

<style>
    .top-navbar-bar {
        background-color: var(--yellow);
        color: #ffffff;
        height: 28px;
        width: 100%;
        padding: 0 68px;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1001;
        font-size: 12px;
    }
    #nav {
        top: 28px !important;
        border-bottom: none !important;
    }
    #software-menu {
        margin-top: 0 !important;
    }
    @media screen and (min-width: 993px) {
        #nav {
            flex-wrap: nowrap;
            padding-block: 0 !important;
        }
        #nav .logo {
            height: auto;
            padding-block: 0;
        }
        #nav .nav-links {
            gap: 24px;
            padding-left: 0;
        }
        #nav .nav-links > li > :is(a, button) {
            display: flex;
            align-items: center;
            margin: 0;
            line-height: 1.5;
            white-space: nowrap;
        }
        #nav .nav-links > li > button {
            gap: 5px;
            padding: 0 2px;
        }
        #nav .search-container {
            margin-block: 0;
        }
    }
    @media screen and (min-width: 993px) and (max-width: 1199px) {
        #nav {
            padding-inline: 20px !important;
        }
        #nav .nav-links {
            gap: 12px;
        }
    }
    .top-bar-contact-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 16px;
        height: 16px;
        background-color: #ffffff;
        color: #000000;
        border-radius: 3px;
        font-size: 9px;
    }
    .top-social-circle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        color: #ffffff !important;
        font-size: 9px;
        text-decoration: none;
        transition: transform 0.2s ease, opacity 0.2s ease;
    }
    .top-social-circle:hover {
        transform: translateY(-1px);
        opacity: 0.9;
        color: #ffffff !important;
    }
    .social-linkedin { background-color: #0077b5; }
    .social-facebook { background-color: #3b5998; }
    .social-youtube { background-color: #ff0000; }
    .social-pinterest { background-color: #bd081c; }
    .social-twitter { background-color: #111111; }
    .social-quora { background-color: #b92b27; }

    @media screen and (max-width: 767px) {
        .top-navbar-bar {
            height: auto;
            padding: 6px 0;
            font-size: 12px;
        }
        .top-navbar-bar .container {
            justify-content: center !important;
            gap: 6px;
        }
        #nav {
            top: 62px !important;
        }
    }
</style>

<link rel="stylesheet" href="{{ asset('company/css/header-custom.css') }}?v=2.4">
<nav id="nav" class="nav scrolled">
    <button type="button" class="navOpenBtn border-0 bg-transparent p-0" aria-label="Open menu"><x-webns-icon name="Menu" size="24" /></button>
    {{--    Logo--}}
    <div id="logo" class="me-lg-0 my-1">
        <a href="{{ route('home') }}" class="logo">
            <img class="img-fluid" style="height: 50px; width: auto;" src="{{ asset($cms->header_logo ?: 'company/images/header/webns-logo.png') }}" alt="WEBNS Technology Ltd Logo">
        </a>
    </div>
    <!-- #logo end -->

    <ul class="nav-links">
        <button type="button" class="navCloseBtn border-0 bg-transparent p-0" aria-label="Close menu"><x-webns-icon name="X" size="24" /></button>
        <li>
            <a class="menu-bottom-hover fw-500 black-text" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>
                Home
            </a>
        </li>
        <li>
            <a class="menu-bottom-hover fw-500 black-text" href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>
                About Us
            </a>
        </li>

        <li class="software-menu1">
            <a class="fw-500 black-text" href="{{ route('home.product') }}#catalog" @if(request()->routeIs('home.product', 'home.software.single')) aria-current="page" @endif>
                Software
            </a>
        </li>

        <li class="my-mega-menu">
            <button class="menu-bottom-hover border-0 bg-transparent fw-500 black-text software-menu2" type="button" aria-expanded="false" aria-controls="software-menu" @if(request()->routeIs('home.product', 'home.software.single')) aria-current="page" @endif>
                Software
                <svg width="13" height="13" viewBox="0 0 16 16" aria-hidden="true"><path d="m3 6 5 5 5-5" fill="none" stroke="currentColor" stroke-width="2"/></svg>
            </button>
            @include('webns.include.megamenu.software')
        </li>
        <style>
            @media screen and (min-width: 993px) {
                .my-mega-menu .software-menu2 svg {
                    color: var(--yellow);
                    transition: transform 0.25s ease;
                }
                .my-mega-menu:hover .software-menu2 svg {
                    transform: rotate(180deg);
                }
                .my-mega-menu:hover #software-menu:not([hidden]) {
                    display: block !important;
                    opacity: 1 !important;
                    visibility: visible !important;
                }
                #software-menu::before {
                    content: "";
                    position: absolute;
                    top: -30px;
                    left: 0;
                    right: 0;
                    height: 30px;
                    background: transparent;
                }
            }
        </style>

        <style>
            .software-menu1{
                @media screen and (max-width: 992px){
                    visibility: visible;
                }
                @media screen and (min-width: 993px){
                    visibility: hidden;
                    display: none;
                }
            }
            .software-menu2{
                @media screen and (max-width: 992px){
                    visibility: hidden;
                    display: none;
                }
                @media screen and (min-width: 993px){
                    visibility: visible;
                }
            }
        </style>

        <li class="product-dropdown">
            @include('webns.include.megamenu.products')
        </li>
        <li>
            <a class="menu-bottom-hover fw-500 black-text" href="{{ route('home.industries') }}">
                Industry
            </a>
        </li>
        <li>
            <a class="menu-bottom-hover fw-500 black-text" href="{{ route('home.blog') }}">
                Blog
            </a>
        </li>
        <li>
            <a class="menu-bottom-hover fw-500 black-text" href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>
                Contact
            </a>
        </li>
        <li>
            <a class="menu-bottom-hover fw-500 black-text" href="{{ route('career') }}" @if(request()->routeIs('career', 'career.detail')) aria-current="page" @endif>
                Career
            </a>
        </li>
        <li>
            <a target="_blank" rel="noopener noreferrer" href="{{ $cms->header_button_url ?: route('demo.request') }}" class="btn get-demo-btn fw-bold">{{ $cms->header_button_text ?: 'Book a Demo' }}</a>
        </li>
        <li class="header-social-icon" style="margin-left: -20px;">
            <ul class="navbar d-flex">
                @foreach($socialLinks as $network => [$label, $icon])
                    @if($url = $cms->{$network.'_url'})
                        <li class="nav-link p-0 mx-1">
                            <a class="nav-item" href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $label }}">
                                <x-webns-icon :name="$icon" size="16" />
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </li>
        <li class="menu-copyright">
            <p class="text-black pe-3" style="font-size: 12px;">
                &copy; {{ date('Y') }} All Rights Reserved by WEBNS Technology Ltd.
            </p>
        </li>
    </ul>

    <button type="button" class="search-icon border-0 bg-transparent p-0" id="searchIcon" aria-label="Search"><x-webns-icon name="Search" size="22" /></button>
    @php($catalogSearch = request()->routeIs('home.product', 'home.product.landing') ? route('home.product').'#catalog' : null)
    <div class="search-box">
        <form class="d-flex" action="{{ $catalogSearch ?? '#' }}" method="GET">
            <input type="text" @if($catalogSearch) name="q" @endif placeholder="Search here..." aria-label="Search" />
            <button type="submit" aria-label="Submit search" class="border-0 bg-transparent">
                <x-webns-icon name="Search" class="search-icon" />
            </button>
        </form>
    </div>

    <div class="search-container">
        <form action="{{ $catalogSearch ?? '/search' }}" method="get">
            <input class="search expandright" id="searchright" type="search" name="q" placeholder="Search">
            <label class="button searchbutton" for="searchright"><x-webns-icon name="Search" size="19" /><span class="visually-hidden">Search</span></label>
        </form>
    </div>


</nav>
<!-- #header end -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

    window.addEventListener('scroll', function() {
        var header = document.getElementById('nav');
        if (window.scrollY > 50) {
            header.style.background = 'rgba(255, 255, 255, 0.75)';
            header.style.backdropFilter = 'blur(8px)';
        } else {
            header.style.background = '#ffffff';
            header.style.backdropFilter = 'none';
        }
        if (window.scrollY >= 510) {
            header.style.height = '60px';
        } else {
            header.style.height = '75px';
        }
    });

    // Set initial height to 75px when the page loads
    window.addEventListener('load', function() {
        var header = document.getElementById('nav');
        header.style.height = '75px';
    });

    const nav = document.querySelector(".nav"),
        searchIcon = document.querySelector("#searchIcon"),
        searchBox = document.querySelector(".search-box"),
        navOpenBtn = document.querySelector(".navOpenBtn"),
        navCloseBtn = document.querySelector(".navCloseBtn");

    searchIcon.addEventListener("click", () => {
        nav.classList.toggle("openSearch");
        nav.classList.remove("openNav"); // Close navigation menu when opening search input
        if (nav.classList.contains("openSearch")) searchBox.querySelector("input").focus();
    });

    navOpenBtn.addEventListener("click", () => {
        nav.classList.add("openNav");
        nav.classList.remove("openSearch");
    });

    navCloseBtn.addEventListener("click", () => {
        nav.classList.remove("openNav");
    });

    nav.addEventListener("keydown", event => {
        if (event.key !== "Escape") return;
        const trigger = nav.classList.contains("openNav") ? navOpenBtn : searchIcon;
        if (nav.matches(".openNav, .openSearch")) {
            nav.classList.remove("openNav", "openSearch");
            trigger.focus();
        }
    });

    // Close header when clicking outside of it
    document.addEventListener("click", function(event) {
        const isClickInsideNav = nav.contains(event.target);
        if (!isClickInsideNav && window.innerWidth <= 992) {
            nav.classList.remove("openNav");
            nav.classList.remove("openSearch");
        }
    });

    document.addEventListener("click", function(event) {
        const isClickInsideNav = nav.contains(event.target);
        if (!isClickInsideNav) {
            nav.classList.remove("openSearch");

        }
    });

</script>
