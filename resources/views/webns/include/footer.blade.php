<!-- Footer-->
@php
    $cms = $cms ?? \App\Models\Admin\HeaderFooterCms::getSettings();
@endphp
<footer class="bg-white border-width-1 border-f5 block-footer-1"  style="overflow: hidden;">

    <div class="container ">

        <!-- Footer Widgets -->
        <div class="footer-widgets-wrap py-3">

            <div class="row">
                <div class="col-lg-3 col-md-12 col-sm-12">

                    <div class="widget footer-logo">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset($cms->footer_logo ?: 'company/images/footer/images/webns-logo.png') }}" alt="Image" class="footer-logo " height="65">
                        </a>
                    </div>
                    <div class="lh-2 footer-contact">
                        <p class="fs-6 text-color">
                            <div class="fw-bolder black-text" style="font-size: 28px;">{{ $cms->footer_contact_title ?: 'Contact Us' }}</div>
                            Contact: {{ $cms->footer_phone ?: '+88 01988-000800-01' }}
                            <br>
                            Address:
                            {{ $cms->footer_address ?: '69/1, Chandrashila Suvastu Tower, Suite #7-B, Panthapath, Dhaka-1205.' }}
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
                                        <a href="{{ route('faq') }}" class="nav-link text-color" >FAQ</a>
                                    </li>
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

                                <p class="text-transform-none fw-bolder black-text" style="font-size: 16px;">Legal</p>

                                <ul class="navbar-nav" style="font-size: 14px; line-height: 0.8;">
                                    <li class="nav-item d-flex">
                                        <img src="{{ asset('/') }}company/images/footer/icons/logo-copy-yellow.png" alt="" class="mt-1 me-1" style="height: 18px; width: 18px;">
                                        <a href="{{ route('terms') }}" class="nav-link text-color" >Terms &amp; Conditions</a>
                                    </li>
                                    <li class="nav-item d-flex">
                                        <img src="{{ asset('/') }}company/images/footer/icons/logo-copy-yellow.png" alt="" class="mt-1 me-1" style="height: 18px; width: 18px;">
                                        <a href="{{ route('privacy') }}" class="nav-link text-color" >Privacy Policy</a>
                                    </li>
                                    <li class="nav-item d-flex">
                                        <img src="{{ asset('/') }}company/images/footer/icons/logo-copy-yellow.png" alt="" class="mt-1 me-1" style="height: 18px; width: 18px;">
                                        <a href="{{ route('cookies') }}" class="nav-link text-color" >Cookie Policy</a>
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
                                <p class="fw-bolder black-text" style="font-size: 16px;">{{ $cms->footer_subscribe_title ?: 'Subscribe' }}</p>
                                <p class="fw-400 text-color" style="font-size: 14px;">{!! $cms->footer_subscribe_subtitle ?: '<strong>Subscribe</strong> to our newsletter for essential news, exclusive offers, and insider insights!' !!}</p>
                                <form class="subscription" action="{{ route('subscribe.email.store') }}" method="post">
                                    @csrf
                                    @method('POST')

                                    <div class="input-group mb-3">
                                        <span class="input-group-text">
                                            <x-webns-icon name="Mail" size="17" />
                                        </span>
                                        <input type="email" id="email" name="email" class="form-control focus-ring focus-ring-warning" placeholder="Enter Email" value="{{ old('email') }}" required>
                                        <span class="input-group-text back-gradient-yellow btn p-0 m-0">
                                            <button class="btn text-white back-gradient-yellow border-0" type="submit">Subscribe</button>
                                        </span>
                                    </div>
                                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-decoration-none" />
                                </form>
                                <div class="">
                                    <a href="{{ $cms->footer_nbr_url ?: 'https://nbr.gov.bd/nbr-enlisted/eng' }}" target="_blank">
                                        <img class="img-fluid px-1" src="{{ asset($cms->footer_nbr_logo ?: 'company/images/footer/images/national_board_of_revenue_bangladesh_webns_technology_ltd.png') }}" alt="national_board_of_revenue_bangladesh_webns_technology_ltd" style="height: 60px; width: auto;">
                                    </a>
                                    <a href="{{ $cms->footer_basis_url ?: 'https://basis.org.bd/company-profile/19-05-1023' }}" target="_blank">
                                        <img class="img-fluid px-1" src="{{ asset($cms->footer_basis_logo ?: 'company/images/footer/images/Basis.png') }}" alt="Basis Logo" style="height: 60px; width: auto;">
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

    @if(request()->routeIs('home', 'about', 'contact', 'career', 'home.software.single', 'home.product', 'home.product.landing'))
        <a class="wn-back" href="#wrapper">Back to top <x-webns-icon name="ChevronUp" /></a>
    @endif
    <!-- Copyrights -->
    <div class="wn-footer-bottom">
        <div class="container">
            <div class="wn-footer-bottom-inner">
                <ul class="wn-footer-social" aria-label="Social links">
                    @if(!empty($cms->linkedin_url))
                        <li><a class="wn-social-linkedin" href="{{ $cms->linkedin_url }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><x-webns-icon name="LinkedinIn" size="15" /></a></li>
                    @endif
                    @if(!empty($cms->facebook_url))
                        <li><a class="wn-social-facebook" href="{{ $cms->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><x-webns-icon name="FacebookF" size="15" /></a></li>
                    @endif
                    @if(!empty($cms->youtube_url))
                        <li><a class="wn-social-youtube" href="{{ $cms->youtube_url }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><x-webns-icon name="Youtube" size="15" /></a></li>
                    @endif
                    @if(!empty($cms->pinterest_url))
                        <li><a class="wn-social-pinterest" href="{{ $cms->pinterest_url }}" target="_blank" rel="noopener noreferrer" aria-label="Pinterest"><x-webns-icon name="PinterestP" size="15" /></a></li>
                    @endif
                    @if(!empty($cms->twitter_url))
                        <li><a class="wn-social-twitter" href="{{ $cms->twitter_url }}" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><x-webns-icon name="XTwitter" size="15" /></a></li>
                    @endif
                    @if(!empty($cms->quora_url))
                        <li><a class="wn-social-quora" href="{{ $cms->quora_url }}" target="_blank" rel="noopener noreferrer" aria-label="Quora"><x-webns-icon name="Quora" size="15" /></a></li>
                    @endif
                </ul>

                <p class="wn-footer-copy">
                    {!! $cms->footer_copyright ?: '&copy; 2024 All Rights Reserved by WEBNS Technology Ltd.' !!}
                </p>
            </div>
        </div>
    </div>
    <style>
        .wn-footer-bottom {
            background: #f8fafc;
            border-top: 1px solid #e1e7ee;
            padding: 14px 0;
        }
        .wn-footer-bottom-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px 24px;
            flex-wrap: wrap;
        }
        .wn-footer-social {
            display: flex;
            align-items: center;
            gap: 8px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .wn-footer-social a {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: #111f33;
            border: 1px solid transparent;
            color: #ffffff;
            text-decoration: none;
            transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;
        }
        .wn-footer-social a.wn-social-linkedin { background: #0a66c2; }
        .wn-footer-social a.wn-social-facebook { background: #1877f2; }
        .wn-footer-social a.wn-social-youtube { background: #ff0000; }
        .wn-footer-social a.wn-social-pinterest { background: #e60023; }
        .wn-footer-social a.wn-social-twitter { background: #0f1419; }
        .wn-footer-social a.wn-social-quora { background: #b92b27; }
        .wn-footer-social a:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(17, 31, 51, 0.18);
            filter: brightness(1.08);
            color: #ffffff;
        }
        .wn-footer-copy {
            margin: 0;
            font-size: 13.5px;
            line-height: 1.5;
            color: #526176;
            text-align: right;
        }
        .wn-footer-copy br {
            display: none;
        }
        @media (max-width: 767px) {
            .wn-footer-bottom {
                padding: 16px 0;
            }
            .wn-footer-bottom-inner {
                flex-direction: column;
                justify-content: center;
                text-align: center;
                gap: 10px;
            }
            .wn-footer-social {
                justify-content: center;
            }
            .wn-footer-copy {
                text-align: center;
                font-size: 13px;
            }
        }
    </style>
    <!-- #copyrights end -->
</footer>
<!-- #footer end -->
