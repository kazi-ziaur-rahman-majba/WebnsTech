<!-- Header -->
<link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css" />

<nav id="nav" class="nav scrolled">
    <i class="uil uil-bars navOpenBtn"></i>
    {{--    Logo--}}
    <div id="logo" class="me-lg-0 my-1">
        <a href="{{ route('home') }}" class="logo">
            <img class="img-fluid" style="height: 50px; width: auto;" src="{{ asset('company/images/header/webns-logo.png') }}" alt="WEBNS Technology Ltd Logo">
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

        <li class="software-menu1">
            <a class="fw-500 black-text" href="{{ route('home.product') }}">
                Softwares
            </a>
        </li>

        <li class="my-mega-menu">
            <button class="menu-bottom-hover border-0 p-0 bg-white mt-0 fw-500 black-text software-menu2 d-inline-flex align-items-center gap-1" style="margin-bottom: 5px;" type="button" aria-expanded="false" aria-controls="software-menu">
                Softwares <i class="fa-solid fa-angle-down" style="color: var(--yellow);"></i>
            </button>
            @include('webns.include.megamenu.software')
        </li>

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

        {{--        <li>--}}
{{--            <a class="menu-bottom-hover fw-500 black-text" href="{{ route('home.service') }}">--}}
{{--                Services--}}
{{--            </a>--}}
{{--        </li>--}}
{{--        <li>--}}
{{--            <a class="menu-bottom-hover fw-500 black-text" href="{{ route('home.tools') }}">--}}
{{--                Tools & Platform--}}
{{--            </a>--}}
{{--        </li>--}}
        <li>
            <a class="menu-bottom-hover fw-500 black-text" href="{{ route('home.tools') }}">
                Tools & Platform
            </a>
        </li>

{{--        <li>--}}
{{--            <a class="menu-bottom-hover fw-500 black-text" href="{{ route('home.industries') }}">--}}
{{--                Industries--}}
{{--            </a>--}}
{{--        </li>--}}
        <li>
            <a class="menu-bottom-hover fw-500 black-text" href="{{ route('about') }}">
                About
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
            <a href="{{ route('demo.request') }}" class="btn get-demo-btn fw-bold">Get Demo</a>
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
