<!-- Footer-->
<footer class="bg-white border-width-1 border-f5 block-footer-1"  style="overflow: hidden;">

    <div class="container ">

        <!-- Footer Widgets -->
        <div class="footer-widgets-wrap py-3">

            <div class="row">
                <div class="col-lg-3 col-md-12 col-sm-12">

                    <div class="widget footer-logo">
                        <a href="{{ route('home') }}">
                            <img src="{{asset('/')}}company/images/footer/images/webns-logo.png" alt="Image" class="footer-logo " height="65">
                        </a>
                    </div>
                    <div class="lh-2 footer-contact">
                        <p class="fs-6 text-color">
                            <div class="fw-bolder black-text" style="font-size: 28px;">Contact Us</div>
                            Contact: +88 01988-000800-01
                            <br>
                            Address:
                            69/1, Chandrashila Suvastu Tower, Suite #7-B, 
                            Panthapath, Dhaka-1205.
                        </p>
                    </div>

                </div>

                <div class="col-lg-9 col-md-12 col-sm-12">

                    <div class="row gutter-50">

                        <div class="col-lg-3 col-md-6 col-sm-12">

                            <div class="widget footer-menu-one">

                                <p class="text-transform-none fw-bolder black-text" style="font-size: 16px;">Quick Links</p>

                                <ul class="navbar-nav" style="font-size: 14px; line-height: 0.8;">
                                    <li class="nav-item d-flex">
                                        <img src="{{ asset('/') }}company/images/footer/icons/logo-copy-ASH.png" alt="" class="mt-1 me-1" style="height: 18px; width: 18px;">
                                        <a href="{{ route('career') }}" class="nav-link text-color" >Career</a>
                                    </li>

                                    <li class="nav-item d-flex">
                                        <img src="{{ asset('/') }}company/images/footer/icons/logo-copy-ASH.png" alt="" class="mt-1 me-1" style="height: 18px; width: 18px;">
                                        <a href="{{ route('home.blog') }}" class="nav-link text-color" >Blog</a>
                                    </li>
{{--                                    <li class="nav-item d-flex">--}}
{{--                                        <img src="{{ asset('/') }}company/images/footer/icons/logo-copy-ASH.png" alt="" class="mt-1 me-1" style="height: 18px; width: 18px;">--}}
{{--                                        <a href="{{ route('press.release') }}" class="nav-link text-color" >Press Release</a>--}}
{{--                                    </li>--}}
{{--                                    <li class="nav-item d-flex">--}}
{{--                                        <img src="{{ asset('/') }}company/images/footer/icons/logo-copy-ASH.png" alt="" class="mt-1 me-1" style="height: 18px; width: 18px;">--}}
{{--                                        <a href="#" class="nav-link text-color" >Software Training</a>--}}
{{--                                    </li>--}}
                                    <li class="nav-item d-flex">
                                        <img src="{{ asset('/') }}company/images/footer/icons/logo-copy-ASH.png" alt="" class="mt-1 me-1" style="height: 18px; width: 18px;">
                                        <a href="{{ route('events') }}" class="nav-link text-color" >Events</a>
                                    </li>
                                    <li class="nav-item d-flex">
                                     <img src="{{ asset('/') }}company/images/footer/icons/logo-copy-ASH.png" alt="" class="mt-1 me-1" style="height: 18px; width: 18px;">
                                       <a href="{{ route('gallery') }}" class="nav-link text-color" >Gallery</a>
                                    </li>

                                </ul>

                            </div>

                        </div>

                        <div class="col-lg-3 col-md-6 col-sm-12">

                            <div class="widget footer-menu-two">

                                <p class="text-transform-none fw-bolder black-text" style="font-size: 16px;">Related</p>

                                <ul class="navbar-nav" style="font-size: 14px; line-height: 0.8;">
                                    <li class="nav-item d-flex">
                                        <img src="{{ asset('/') }}company/images/footer/icons/logo-copy-yellow.png" alt="" class="mt-1 me-1" style="height: 18px; width: 18px;">
                                        <a href="{{ route('home.support') }}" class="nav-link text-color" >Client Area</a>
                                    </li>
                                    <li class="nav-item d-flex">
                                        <img src="{{ asset('/') }}company/images/footer/icons/logo-copy-yellow.png" alt="" class="mt-1 me-1" style="height: 18px; width: 18px;">
                                        <a href="{{ route('faq') }}" class="nav-link text-color" >FAQ</a>
                                    </li>
{{--                                    <li class="nav-item d-flex">--}}
{{--                                        <img src="{{ asset('/') }}company/images/footer/icons/logo-copy-yellow.png" alt="" class="mt-1 me-1" style="height: 18px; width: 18px;">--}}
{{--                                        <a href="#" class="nav-link text-color" >Customer Stories</a>--}}
{{--                                    </li>--}}
                                    <li class="nav-item d-flex">
                                        <img src="{{ asset('/') }}company/images/footer/icons/logo-copy-yellow.png" alt="" class="mt-1 me-1" style="height: 18px; width: 18px;">
                                        <a href="{{ route('home.sitemap') }}" class="nav-link text-color" >Sitemap</a>
                                    </li>

{{--                                    @php--}}
{{--                                        $outside_user = Session::has('outside_user_id') ? \App\Models\OutsideUsers\OutsideUser::find(Session::get('outside_user_id')) : null;--}}
{{--                                    @endphp--}}

{{--                                    @if($outside_user === null)--}}
{{--                                        <li class="nav-item d-flex">--}}
{{--                                            <img src="{{ asset('/') }}company/images/footer/icons/logo-copy-yellow.png" alt="" class="mt-1 me-1" style="height: 18px; width: 18px;">--}}
{{--                                            <a href="{{ route('outsider.login') }}" class="nav-link text-color" > User Login</a>--}}
{{--                                        </li>--}}
{{--                                        <li class="nav-item d-flex">--}}
{{--                                            <img src="{{ asset('/') }}company/images/footer/icons/logo-copy-yellow.png" alt="" class="mt-1 me-1" style="height: 18px; width: 18px;">--}}
{{--                                            <a href="{{ route('outsider.register') }}" class="nav-link text-color" > User Registration</a>--}}
{{--                                        </li>--}}
{{--                                    @else--}}
{{--                                        @if(Session::has('outside_user_id'))--}}
{{--                                            <li class="nav-item d-flex">--}}
{{--                                                <img src="{{ asset('/') }}company/images/footer/icons/logo-copy-yellow.png" alt="" class="mt-1 me-1" style="height: 18px; width: 18px;">--}}
{{--                                                <a href="{{ route('outsider.user.dashboard', ['id' => $outside_user->id]) }}" class="nav-link text-color" > User Dashboard</a>--}}
{{--                                            </li>--}}
{{--                                        @else--}}
{{--                                            <li class="nav-item d-flex">--}}
{{--                                                <img src="{{ asset('/') }}company/images/footer/icons/logo-copy-yellow.png" alt="" class="mt-1 me-1" style="height: 18px; width: 18px;">--}}
{{--                                                <a href="{{ route('outsider.login') }}" class="nav-link text-color" > User Login</a>--}}
{{--                                            </li>--}}
{{--                                            <li class="nav-item d-flex">--}}
{{--                                                <img src="{{ asset('/') }}company/images/footer/icons/logo-copy-yellow.png" alt="" class="mt-1 me-1" style="height: 18px; width: 18px;">--}}
{{--                                                <a href="{{ route('outsider.register') }}" class="nav-link text-color" > User Registration</a>--}}
{{--                                            </li>--}}
{{--                                        @endif--}}
{{--                                    @endif--}}

                                </ul>

                            </div>

                        </div>

                        <div class="col-lg-6 col-md-12 col-sm-12">
                            <div class="footer-subscribe">
                                <p class="fw-bolder black-text" style="font-size: 16px;">Subscribe</p>
                                <p class="fw-400 text-color" style="font-size: 14px;"><strong>Subscribe</strong> to our newsletter for essential news, exclusive offers, and insider insights!</p>
                                <form class="subscription" action="{{ route('subscribe.email.store') }}" method="post">
                                    @csrf
                                    @method('POST')

                                    <div class="input-group mb-3">
                                        <span class="input-group-text">
                                            <i class="fa-regular fa-envelope"></i>
                                        </span>
                                        <input type="email" id="email" name="email" class="form-control focus-ring focus-ring-warning" placeholder="Enter Email" value="{{ old('email') }}" required>
                                        <span class="input-group-text back-gradient-yellow btn p-0 m-0">
                                            <button class="btn text-white back-gradient-yellow border-0" type="submit">Subscribe</button>
                                        </span>
                                    </div>
                                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-decoration-none" />
                                </form>
                                <div class="">
                                    <a href="https://nbr.gov.bd/nbr-enlisted/eng" target="_blank">
                                        <img class="img-fluid px-1" src="{{ asset('/') }}company/images/footer/images/national_board_of_revenue_bangladesh_webns_technology_ltd.png" alt="national_board_of_revenue_bangladesh_webns_technology_ltd" style="height: 60px; width: auto;">
                                    </a>
                                    <a href="https://basis.org.bd/company-profile/19-05-1023" target="_blank">
                                        <img class="img-fluid px-1" src="{{ asset('/') }}company/images/footer/images/Basis.png" alt="Basis Logo" style="height: 60px; width: auto;">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
        <!-- .footer-widgets-wrap end -->

    </div>

    <!-- Copyrights -->
    <div id="" class="bg-light">
        <hr>
        <div class="container py-2">

            <div class="row">

                <div class="col-md-4 order-md-1 text-center text-md-start">
                    <div class="d-flex justify-content-center justify-content-md-start">

                        <div id="top-bar" class="transparent-topbar border-0 py-md-2">
                            <div class="container">
                                <div class="row align-items-center">

                                    <ul id="top-social" class="justify-content-center justify-content-lg-end">
                                            <li>
                                                <a href="https://www.linkedin.com/company/webns-tech/mycompany/" target="_blank" class="h-bg-linkedin">
                                                    <span class="ts-icon">
                                                        <i class="fa-brands fa-linkedin-in"></i>
                                                    </span>
                                                    <span class="ts-text h-bg-linkedin">
                                                        Linkedin
                                                    </span>
                                                </a>
                                            </li>

                                        <style>
                                            footer #top-social .ts-icon i{
                                                color: #F8C243;
                                            }
                                            footer #top-social a:hover i{
                                                color: #FFFFFF;
                                            }
                                        </style>

                                            <li>
                                                <a href="https://www.facebook.com/WebnsTechnologyLtd" target="_blank" class="h-bg-facebook">
                                                    <span class="ts-icon">
                                                        <i class="fa-brands fa-facebook-f"></i>
                                                    </span>
                                                    <span class="ts-text">
                                                        Facebook
                                                    </span>
                                                </a>
                                            </li>
{{--                                            <li>--}}
{{--                                                <a href="#" target="_blank" class="h-bg-instagram">--}}
{{--                                                    <span class="ts-icon">--}}
{{--                                                        <i class="fa-brands fa-instagram"></i>--}}
{{--                                                    </span>--}}
{{--                                                    <span class="ts-text">--}}
{{--                                                        Instagram--}}
{{--                                                    </span>--}}
{{--                                                </a>--}}
{{--                                            </li>--}}
                                        <li>
                                            <a href="https://www.youtube.com/@webnstechnologyltd" target="_blank" class="h-bg-youtube">
                                                <span class="ts-icon">
                                                    <i class="fa-brands fa-youtube" style="font-size: 18px;"></i>
                                                </span>
                                                <span class="ts-text">
                                                    Youtube
                                                </span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="https://www.pinterest.com/webnstechnologyltd" target="_blank" class="h-bg-pinterest">
                                                <span class="ts-icon">
                                                    <i class="fa-brands fa-pinterest-p" style="font-size: 18px;"></i>
                                                </span>
                                                <span class="ts-text">
                                                    Pinterest
                                                </span>
                                            </a>
                                        </li>
                                            <li>
                                                <a href="https://twitter.com/WEBNSTechnology" target="_blank" class="h-bg-x-twitter">
                                                    <span class="ts-icon">
                                                        <i class="fa-brands fa-x-twitter"></i>
                                                    </span>
                                                    <span class="ts-text">
                                                        Twitter
                                                    </span>
                                                </a>
                                            </li>
{{--                                            <li>--}}
{{--                                                <a href="#" target="_blank" class="h-bg-reddit">--}}
{{--                                                    <span class="ts-icon">--}}
{{--                                                        <i class="fa-brands fa-reddit"></i>--}}
{{--                                                    </span>--}}
{{--                                                    <span class="ts-text">--}}
{{--                                                        Reddit--}}
{{--                                                    </span>--}}
{{--                                                </a>--}}
{{--                                            </li>--}}

                                        <li>
                                            <a href="https://webnstechnologyltdsspace.quora.com" target="_blank" class="h-bg-quora">
                                                    <span class="ts-icon">
                                                        <i class="fa-brands fa-quora"></i>
                                                    </span>
                                                <span class="ts-text">
                                                        Quora
                                                    </span>
                                            </a>
                                        </li>


                                        <style>
                                            footer .h-bg-youtube:hover .ts-icon{
                                                background-color: #ff0000;
                                            }
                                            footer .h-bg-youtube:hover .ts-text{
                                                background-color: #ff0000 !important;
                                                color: white;
                                            }

                                        </style>

                                        </ul>

                                </div>

                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-md-4 order-md-2 text-center footer-copyright text-md-center text-color">
                    &copy; 2024 All Rights Reserved by <br> WEBNS Technology Ltd.
                </div>

                <div class="col-md-4 order-md-3" style="font-size: 16px;">
                    <div class="footer-term bottom-footer-terms">
                        <div class="">
                            <a href="{{ route('terms') }}" class="text-decoration-none text-color">Terms & Conditions</a> <span class="fw-700" style="color: #F8C243;"><i class="fa-solid fa-minus"></i></span> <a href="{{ route('privacy') }}" class="text-decoration-none text-color">Privacy Policy</a>
                        </div>
                        <div class="">
                            <span class="fw-700 ms-1" style="color: #F8C243;"><i class="fa-solid fa-minus"></i></span> <a href="{{ route('cookies') }}" class="text-decoration-none text-color">Cookie Policy</a>
                        </div>
                    </div>
                </div>

                <style>
                    @media screen and (max-width: 576px) {
                        .order-md-1 {
                            order: 2 !important; /* Change order for small screens */
                        }
                        .order-md-2 {
                            order: 3 !important; /* Change order for small screens */
                        }

                        .order-md-3 {
                            order: 1 !important; /* Change order for small screens */
                        }
                    }
                </style>

            </div>

        </div>
    </div>
    <!-- #copyrights end -->
</footer>
<!-- #footer end -->
