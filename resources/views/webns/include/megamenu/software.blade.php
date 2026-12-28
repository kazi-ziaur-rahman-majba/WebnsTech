@php
    $previews = [
        'ERP' => ['STEPS Enterprise Resource Planning', 'Steps ERP is the best ERP solution for business automation and seamless process flow.'],
        'HRMS' => ['STEPS Human Resources Management System', 'Transform your workforce with Steps HRMS software, streamline operations, and boost productivity.'],
        'AFS' => ['STEPS Accounting & Financial System', 'Empower your accounting & financial future with precision and efficiency through Steps AFS software.'],
        'SDM' => ['STEPS Sales & Distribution Management', 'Automation sales, drive sales success, and maximize distribution efficiency with Steps SDM software.'],
        'VMS' => ['STEPS Vehicle Management System', 'Revamp your fleet with advanced Steps VMS software, optimizing operations for maximum productivity.'],
    ];
    $slugs = $navProducts->pluck('software_slug', 'short_name');
    $menuLinks = [];
    foreach ($previews as $code => $preview) {
        if ($slug = $slugs->get('Steps '.$code)) {
            $menuLinks[$code] = route('home.software.single', $slug);
        }
    }
@endphp
<div class="my-megamenu collapse shadow" id="software-menu">
    <div class="container-fluid">
        <div class="row d-flex">
            <div class="first-part p-0">
                <div class="card mx-3 mt-2 mb-2 px-3 pt-3 pb-0 border-0 bg-transparent my-megamenu-card" style="border-radius: 20px;">
                    <div class="row py-1">
                        <div class="col-md-12">
                            <p class="fw-bold p-0 m-0 top-text">Top Softwares</p>
                            <div class="mb-1" style="border: 2px solid #f8c243; width: 30%"></div>
                        </div>
                        <ul class="menuFilter">
                            @foreach($menuLinks as $code => $url)
                                <li class="nav-link m-0 pb-1 pt-0 px-0">
                                    <a href="{{ $url }}" class="fw-semibold m-0 p-0" data-preview="{{ $loop->index }}">
                                        <div class="card shadow border-0 custom-btn-menu li-card lh-1">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <p class="fw-700 short-name">STEPS {{ $code }}</p>
                                                    <p class="fw-500 text-color full-name">{{ $previews[$code][0] }}</p>
                                                </div>
                                                <div>
                                                    <img class="img-fluid arrow-icon-img" src="{{ asset('company/images/section/icons-img/right-arrow-icon.png') }}" alt="">
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="row">
                        <div class="col-md-12 pb-2">
                            <div class="text-center">
                                <a target="_blank" rel="noopener noreferrer" class="btn border-0 shadow fw-bolder custom-btn-5 view-more-btn" href="{{ route('home.product') }}#catalog">
                                    View More
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="border-menu"></div>
                </div>
            </div>
            @if($menuLinks)
                <div class="second-part">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 my-auto menus" id="menus">
                            <div id="software-previews" class="carousel mt-4" data-bs-ride="carousel" data-bs-pause="false">
                                <div class="carousel-inner">
                                    @foreach($menuLinks as $code => $url)
                                        <div class="carousel-item @if($loop->first) active @endif">
                                            <p class="fw-700 slide-top-name">STEPS {{ $code }}</p>
                                            <div class="slide-bottom-border"></div>
                                            <a href="{{ $url }}" class="d-flex justify-content-center" aria-label="STEPS {{ $code }} details">
                                                @foreach($code === 'ERP' ? ['hrms', 'afs', 'sdm', 'vms'] : ['01', '02', '03', '04'] as $image)
                                                    <img src="{{ asset('company/images/section/megamenu/steps_'.strtolower($code).'_'.$image.'.jpg') }}" class="d-block shadow single-software-feature-img" alt="">
                                                @endforeach
                                            </a>
                                            <div class="row">
                                                <div class="col-lg-9 col-md-9">
                                                    <div class="bottom-card">
                                                        <p class="fw-700 card border-0 shadow bottom-card-text">{{ $previews[$code][1] }}</p>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-md-3">
                                                    <div class="float-end">
                                                        <a target="_blank" rel="noopener noreferrer" class="btn border-0 fw-bold text-white custom-btn-5 read-more-btn" href="{{ $url }}">
                                                            Read More <i class="fa-solid fa-arrow-right-long" style="color: #ffffff;"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const menu = document.getElementById('software-menu');
        const previews = menu.querySelector('#software-previews');
        if (!previews) return;

        const carousel = bootstrap.Carousel.getOrCreateInstance(previews);
        menu.querySelectorAll('[data-preview]').forEach(link => {
            const preview = () => {
                carousel.pause();
                carousel.to(Number(link.dataset.preview));
            };
            link.addEventListener('mouseenter', preview);
            link.addEventListener('focus', preview);
        });
        menu.addEventListener('mouseleave', () => carousel.cycle());
    });
</script>

<!-- Add jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Add Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.1.0/js/bootstrap.bundle.min.js"></script>

{{--Menu hide Effect--}}
<style>
    .my-mega-menu {
        position: static;
    }
    .my-megamenu {
        position: absolute;
        top: 100%;
        background-color: rgb(255, 255, 255);
        border-bottom-right-radius: 20px;
        border-bottom-left-radius: 20px;
        left: 50%;
        transform: translateX(-50%);
        height: auto;
        justify-content: center;
        margin-top: 0;
        transition: opacity 0.2s ease-in-out;
        width: 75%;
        z-index: 999;
    }
    @media screen and (min-width: 1200px) and (max-width: 1600px) {
        .my-megamenu {
            width: 90%;
        }
    }
    .collapse.show {
        display: block;
        opacity: 1;
    }

    /* Keep flush with navbar bottom when scrolled */
    .my-megamenu.scrolled {
        margin-top: 0 !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var softwareButton = document.querySelector('.software-menu2');
        var megaMenu = document.querySelector('.my-megamenu');
        var icon = softwareButton.querySelector('svg');

        softwareButton.addEventListener('pointerenter', function() {
            megaMenu.hidden = false;
        });

        megaMenu.querySelector('.view-more-btn').addEventListener('click', function() {
            megaMenu.classList.remove('show');
            megaMenu.hidden = true;
            icon.style.color = 'var(--yellow)';
        });

        softwareButton.addEventListener('click', function(event) {
            event.stopPropagation();
            megaMenu.hidden = false;
            if (megaMenu.classList.contains('show')) {
                megaMenu.classList.remove('show');
                icon.style.color = 'var(--yellow)';
            } else {
                megaMenu.classList.add('show');
                icon.style.color = 'var(--black-text)';
            }
        });

        document.addEventListener('click', function(event) {
            if (!megaMenu.contains(event.target) && !softwareButton.contains(event.target)) {
                megaMenu.classList.remove('show');
                icon.style.color = 'var(--yellow)';
            }
        });

        window.addEventListener('scroll', function() {
            if (window.scrollY >= 510) {
                megaMenu.classList.add('scrolled');
            } else {
                megaMenu.classList.remove('scrolled');
            }
        });
    });
</script>

{{--Image Zoom Effect--}}
{{--<style>--}}
{{--    @keyframes zoomOut {--}}
{{--        0%{--}}
{{--            transform: scale(0);--}}
{{--        }--}}
{{--        100% {--}}
{{--            transform: scale(1);--}}
{{--        }--}}
{{--    }--}}

{{--    /* CSS styles for hiding images initially */--}}
{{--    .my-megamenu .single-software-feature-img {--}}
{{--        visibility: hidden;--}}
{{--    }--}}

{{--</style>--}}

{{--<script>--}}
{{--    // JavaScript to animate images after slider comes--}}
{{--    function animateImages() {--}}
{{--        const images = document.querySelectorAll('.my-megamenu .single-software-feature-img');--}}
{{--        let delay = 0;--}}

{{--        images.forEach((image, index) => {--}}
{{--            setTimeout(() => {--}}
{{--                image.style.visibility = 'visible'; // Show the image--}}
{{--                image.style.animation = `zoomOut 0.4s ease forwards`; // Apply zoomOut animation--}}
{{--            }, delay);--}}
{{--            delay += 150; // Adjust the delay for each image--}}
{{--        });--}}
{{--    }--}}

{{--    document.addEventListener("DOMContentLoaded", function() {--}}
{{--        animateImages(); // Initially animate images--}}

{{--        // Reset animation on slide change--}}
{{--        const carousel = document.querySelector('.carousel');--}}
{{--        carousel.addEventListener('slide.bs.carousel', function () {--}}
{{--            const images = document.querySelectorAll('.my-megamenu .single-software-feature-img');--}}
{{--            images.forEach((image, index) => {--}}
{{--                image.style.visibility = 'hidden'; // Hide images--}}
{{--                image.style.animation = 'none'; // Reset animation--}}
{{--            });--}}

{{--            setTimeout(animateImages, 100); // Restart animation after a short delay--}}
{{--        });--}}
{{--    });--}}
{{--</script>--}}
