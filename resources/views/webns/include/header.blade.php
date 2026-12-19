<!-- Header -->
@php
    $cms = \App\Models\Admin\HeaderFooterCms::getSettings();
@endphp
<link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" />

<!-- Top Bar -->
<div class="top-navbar-bar">
    <div class="w-100 d-flex flex-wrap justify-content-between align-items-center h-100">
        <div class="top-bar-contact d-flex align-items-center gap-2">
            @if(!empty($cms->header_phone))
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $cms->header_phone) }}" class="d-inline-flex align-items-center gap-2 text-black text-decoration-none">
                    <span class="top-bar-contact-icon">
                        <i class="fa-solid fa-phone"></i>
                    </span>
                    <span>{{ $cms->header_phone }}</span>
                </a>
            @endif
            @if(!empty($cms->header_email))
                <a href="mailto:{{ $cms->header_email }}" class="d-inline-flex align-items-center gap-2 text-black text-decoration-none">
                    <span class="top-bar-contact-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <span>{{ $cms->header_email }}</span>
                </a>
            @endif
        </div>
        <div class="top-bar-social d-flex align-items-center gap-2">
            @if(!empty($cms->linkedin_url))
                <a href="{{ $cms->linkedin_url }}" target="_blank" class="top-social-circle social-linkedin" title="LinkedIn">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>
            @endif
            @if(!empty($cms->facebook_url))
                <a href="{{ $cms->facebook_url }}" target="_blank" class="top-social-circle social-facebook" title="Facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
            @endif
            @if(!empty($cms->youtube_url))
                <a href="{{ $cms->youtube_url }}" target="_blank" class="top-social-circle social-youtube" title="YouTube">
                    <i class="fa-brands fa-youtube"></i>
                </a>
            @endif
            @if(!empty($cms->pinterest_url))
                <a href="{{ $cms->pinterest_url }}" target="_blank" class="top-social-circle social-pinterest" title="Pinterest">
                    <i class="fa-brands fa-pinterest-p"></i>
                </a>
            @endif
            @if(!empty($cms->twitter_url))
                <a href="{{ $cms->twitter_url }}" target="_blank" class="top-social-circle social-twitter" title="X (Twitter)">
                    <i class="fa-brands fa-x-twitter"></i>
                </a>
            @endif
            @if(!empty($cms->quora_url))
                <a href="{{ $cms->quora_url }}" target="_blank" class="top-social-circle social-quora" title="Quora">
                    <i class="fa-brands fa-quora"></i>
                </a>
            @endif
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
        margin-top: 36px !important;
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

<nav id="nav" class="nav scrolled">
    <i class="uil uil-bars navOpenBtn"></i>
    {{--    Logo--}}
    <div id="logo" class="me-lg-0 my-1">
        <a href="{{ route('home') }}" class="logo">
            <img class="img-fluid" style="height: 50px; width: auto;" src="{{ asset($cms->header_logo ?: 'company/images/header/webns-logo.png') }}" alt="WEBNS Technology Ltd Logo">
        </a>
    </div>
    <!-- #logo end -->

    <ul class="nav-links">
        <i class="uil uil-times navCloseBtn text-white"></i>
        <li>
            <a class="menu-bottom-hover fw-500 black-text" href="{{ route('home') }}">
                Home
            </a>
        </li>
        <li>
            <a class="menu-bottom-hover fw-500 black-text" href="{{ route('about') }}">
                About Us
            </a>
        </li>

        <li class="software-menu1">
            <a class="fw-500 black-text" href="{{ route('home.product') }}">
                Softwares
            </a>
        </li>

        <li class="my-mega-menu">
            <button class="menu-bottom-hover border-0 p-0 bg-transparent mt-0 fw-500 black-text software-menu2 d-inline-flex align-items-center gap-1" style="margin-bottom: 5px;" type="button" aria-expanded="false" aria-controls="software-menu">
                Softwares <i class="fa-solid fa-angle-down" style="color: var(--yellow);"></i>
            </button>
            @include('webns.include.megamenu.software')
        </li>
        <style>
            @media screen and (min-width: 993px) {
                .my-mega-menu .software-menu2 i {
                    font-size: 12px;
                    transition: transform 0.25s ease;
                }
                .my-mega-menu:hover .software-menu2 i {
                    transform: rotate(180deg);
                }
                .my-mega-menu:hover #software-menu {
                    display: block !important;
                    opacity: 1 !important;
                    visibility: visible !important;
                }
                #software-menu::before {
                    content: "";
                    position: absolute;
                    top: -40px;
                    left: 0;
                    right: 0;
                    height: 40px;
                    background: transparent;
                }
            }
        </style>

        <style>
            @media screen and (min-width: 993px) {
                .nav .nav-links {
                    display: flex;
                    align-items: center;
                    gap: 24px;
                }
            }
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
            <a class="menu-bottom-hover fw-500 black-text d-inline-flex align-items-center gap-1" href="javascript:void(0)">
                Products <i class="fa-solid fa-angle-down product-arrow"></i>
            </a>
            <ul class="product-submenu">
                @foreach(\App\Models\Admin\Software\Software::where('status', 'active')->get() as $navSoftware)
                    @php
                        $navLabel = $navSoftware->short_name;
                        if (preg_match('/^steps/i', $navLabel)) {
                            $navLabel = preg_replace('/^steps\s*/i', 'steps', str_replace(' ', '', $navLabel));
                        } elseif (preg_match('/^vat\s*bangla$/i', trim($navLabel))) {
                            $navLabel = 'VATbangla';
                        }
                    @endphp
                    <li><a href="{{ $navSoftware->software_slug ? route('home.product.landing', $navSoftware->software_slug) : route('home.product') }}">{{ $navLabel }}</a></li>
                    @if($loop->first)
                        <li><a href="{{ url('/' . \App\Models\Admin\PageSlug::getSlug('cashboi.home', 'cashBoi')) }}" target="_blank" rel="noopener noreferrer">CashBoi</a></li>
                    @endif
                @endforeach
            </ul>
        </li>
        <link rel="stylesheet" href="{{ asset('company/css/header-custom.css') }}?v=1.3">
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
            <a class="menu-bottom-hover fw-500 black-text" href="{{ route('contact') }}">
                Contact
            </a>
        </li>
        <li>
            <a class="menu-bottom-hover fw-500 black-text" href="{{ route('career') }}">
                Career
            </a>
        </li>
        <li class="" style="margin-top: -6px;">
            <a href="{{ $cms->header_button_url ?: route('demo.request') }}" class="btn get-demo-btn fw-bold">{{ $cms->header_button_text ?: 'Book a Demo' }}</a>
        </li>
        <li class="header-social-icon" style="margin-left: -20px;">
            <ul class="navbar d-flex">
                <li class="nav-link p-0 mx-1">
                    <a class="nav-item" href="https://www.linkedin.com/company/webns-tech/mycompany/" target="_blank">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>
                </li>
                <li class="nav-link p-0 mx-1">
                    <a class="nav-item" href="https://www.facebook.com/WebnsTech" target="_blank">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                </li>
                <li class="nav-link p-0 mx-1">
                    <a class="nav-item" href="https://www.youtube.com/@webnstechnologyltd" target="_blank">
                        <i class="fa-brands fa-youtube"></i>
                    </a>
                </li>
                <li class="nav-link p-0 mx-1">
                    <a class="nav-item" href="https://www.pinterest.com/webnstechnologyltd" target="_blank">
                        <i class="fa-brands fa-pinterest-p"></i>
                    </a>
                </li>
                <li class="nav-link p-0 mx-1">
                    <a class="nav-item" href="https://twitter.com/WEBNSTechnology" target="_blank">
                        <i class="fa-brands fa-x-twitter"></i>
                    </a>
                </li>
                <li class="nav-link p-0 m-1">
                    <a class="nav-item" href="https://webnstechnologyltdsspace.quora.com" target="_blank">
                        <i class="fa-brands fa-quora"></i>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-copyright">
            <p class="text-black pe-3" style="font-size: 12px;">
                &copy; 2024 All Rights Reserved by WEBNS Technology Ltd.
            </p>
        </li>
    </ul>

    <i class="uil uil-search search-icon" id="searchIcon"></i>
    <div class="search-box">
        <form class="d-flex" action="#" method="GET">
            <input type="text" placeholder="Search here..." />
            <button type="submit" class="border-0 bg-transparent">
                <i class="uil uil-search search-icon"></i>
            </button>
        </form>
    </div>

    <div class="search-container">
        <form action="/search" method="get">
            <input class="search expandright" id="searchright" type="search" name="q" placeholder="Search">
            <label class="button searchbutton" for="searchright"><span class="mglass">&#9906;</span></label>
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
        // if (nav.classList.contains("openSearch")) {
        //     searchIcon.classList.replace("uil-search", "uil-times");
        // } else {
        //     searchIcon.classList.replace("uil-times", "uil-search");
        // }
    });

    navOpenBtn.addEventListener("click", () => {
        nav.classList.add("openNav");
        nav.classList.remove("openSearch");
        searchIcon.classList.replace("uil-times", "uil-search");
    });

    navCloseBtn.addEventListener("click", () => {
        nav.classList.remove("openNav");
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
            // searchIcon.classList.replace("uil-times", "uil-search",);
        }
    });

</script>
