@extends('webns.master')

@section('meta-info')
    <meta name="title" content="">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="WEBNS Technology Ltd.">
@endsection

@section('title')
    Ibrahim Khalil - WEBNS Technology Ltd.
@endsection

@section('content')

    {{--    Left Side Social Icon--}}
    <section class="left-social-icons">
        @include('webns.include.left-side-social-icon')
    </section>

    <section class="about-single-page">

        <div class="container-fluid pb-3 mb-2">
            <div class="row">
                <div class="col-md-12 p-0 text-center">
                    <div class="top-text" style="height: 100px; position: relative; overflow: hidden;">
                        <p class="fw-900 text-uppercase heading-down-style">Directors</p>
                        <p class="fw-900 top-contact text-capitalize heading-top-style">OUR TOP MANAGEMENT</p>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center p-0 m-0">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: var(--ash)!important; font-size: 14px; position: relative; z-index: 3;">Home</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('about') }}" style="color: var(--ash)!important; font-size: 14px; position: relative; z-index: 3;">About Us</a></li>
                                <li class="breadcrumb-item active">
                                    <span style="font-size: 14px; position: relative; z-index: 3;">
                                        Managing Director & CEO
                                    </span>
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

{{--        <div class="container">--}}
{{--            <div class="row">--}}
{{--                <div class="col-md-12">--}}
{{--                    <div class="text-center p-0" style="line-height: 15px;">--}}
{{--                        <h2 class="fw-900" style="font-size: 40px; color: var(--yellow);">S M Alif Ahmmed</h2>--}}
{{--                        <p class="fw-700" style="font-size: 22px; color: var(--ash);">Managing Director</p>--}}
{{--                        <p class="fw-700" style="font-size: 22px; color: var(--ash);">& CEO</p>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}

        <div class="container">
            <div class="row py-3 my-3 first-card">
                <div class="col-md-12">
                    <div class="card d-flex border-0 shadow p-5">
                        <div class="row">
                            <div class="col-md-4 text-center">
                                <img class="custom-left-shadow-light img-fluid about-single-img" src="{{ asset('/') }}company/images/section/team/Ibrahim_khalil_MD_and_CEO_webns_Technology_Ltd.jpg" alt="Ibrahim_khalil_MD_and_CEO_webns_Technology_Ltd" />
                            </div>
                            <div class="col-md-8 my-auto">
                                <div class="text-start single-name" style="line-height: 15px;">
                                    <h1 class="fw-900 " style="font-size: 36px; color: var(--yellow);">Ibrahim Khalil</h1>
                                    <p class="fw-700" style="font-size: 22px; color: var(--ash);">Managing Director & CEO</p>
                                    <p class="fw-700" style="margin-top: -5px; font-size: 16px; color: rgba(0,0,0,0.6);">WEBNS Technology Ltd.</p>
                                </div>
                                <div class="text-justify text-color py-3">
                                    <p>
                                        MD. Ibrahim Khalil, the Managing Director & CEO of WEBNS Technology Ltd, is a visionary leader in the field of information technology, and he has played a pivotal role in driving the success of the company since its establishment in 2005. During his tenure as managing director and CEO, MD. Ibrahim Khalil guided the company through a period of innovation and growth, establishing it as a significant player in Bangladesh's ERP (Enterprise Resource Planning) software services market.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row py-5">
                <div class="col-md-6 my-auto order-sm-1">
{{--                    <p class="text-center fw-700" style="font-size: 36px;">--}}
{{--                        What we have in our product?--}}
{{--                    </p>--}}
                    <p class="fw-700 lh-sm black-text text-justify" style="font-size: 22px;">
                        WEBNS Technology has developed into a technical powerhouse under the intelligent guidance of MD. Ibrahim Khalil.The company offers a full suite of ERP software that is specifically designed to fulfill the needs of businesses in a variety of sectors like Pharmaceuticals, Hospital etc.
                    </p>
                    <p class="text-justify text-color">
                        MD. Ibrahim Khalil's strategic vision and in-depth knowledge of the rapidly changing technology industry, WEBNS Technology Ltd. is now recognized as a leader in the digital transformation of companies, enabling them to increase productivity, simplify processes, and experience long-term success.
                        The unrelenting dedication and unwavering commitment of MD. Ibrahim Khalil's excellence and customer fulfillment have been significant in developing enduring relationships with a wide range of clients, from small businesses to major organizations. At WEBNS Technology Ltd., he has created an atmosphere that values innovation, honesty, and client-centered solutions. This stimulates creativity and advances the development of cutting-edge technology.
                    </p>
                </div>
                <div class="col-md-6 text-center order-sm-2">
                    <img class="img-fluid custom-left-shadow-light second-img" src="{{ asset('/') }}company/images/section/team/Ibrahim_Khalil_Managing_Director_WEBNS_Technology_Ltd.jpg" alt="Ibrahim_Khalil_Managing_Director_WEBNS_Technology_Ltd" />
                </div>
            </div>

            <div class="row py-5">
                <div class="col-md-6 text-center order-sm-4">
                    <img class="img-fluid custom-left-shadow-light second-img" src="{{ asset('/') }}company/images/section/team/Ibrahim_Khalil_webns_Technology_Ltd_IBF.jpg" alt="Ibrahim_Khalil_webns_Technology_Ltd_IBF" />
                </div>
                <div class="col-md-6 my-auto order-sm-3">
{{--                    <p class="text-center fw-700" style="font-size: 36px;">--}}
{{--                        How easy to use our product?--}}
{{--                    </p>--}}
                    <p class="fw-700 lh-sm black-text text-justify" style="font-size: 22px;">
                        Along with his leadership position at WEBNS Technology, MD. Ibrahim Khalil has made a significant contribution to the development of Bangladesh's IT industry by promoting the use of cutting-edge technology solutions to support the nation's digital infrastructure.
                    </p>
                    <p class="text-justify text-color">
                        By his efforts, MD. Ibrahim Khalil has gained respect and recognition from the industry as well as established WEBNS Technology as a significant player in Bangladesh's technical scene.
                        MD. Ibrahim Khalil continues to lead WEBNS Technology to new heights as the CEO of a reputable ERP software firm. He does this by using his experience to lead the creation of cutting-edge solutions that transform how organizations run and prosper in the digital age. A new generation of tech enthusiasts and entrepreneurs are inspired by MD. Ibrahim Khalil to push the frontiers of innovation and redefine the possibilities of technological development, as he continues to be a prominent figure in the tech sector with a clear vision and a tireless passion for perfection.
                    </p>
                </div>
            </div>

        </div>

        <div class="container-fluid p-0" style="height: 200px; width: auto; overflow: hidden;" >
            <div class="row">
                <div class="col-md-12 contact-section">
                    {{--            <img src="{{asset('/')}}company/images/section/section-images/contact-back.png" alt="">--}}
                    <img class="img-fluid w-100" src="{{asset('/')}}company/images/section/section-images/contact-back-1.png" alt="">
                    <div class="text-center contact-text position-relative pt-4">
                        <p class="fw-900 text-white" style="font-size: 36px; margin: 0; padding: 0;">"Let's Talk"</p>
                        <p class="text-white fw-700" style="font-size: 20px;">To know more about the software and get demo</p>
                        <a target="_blank" rel="noopener noreferrer" href="{{ route('contact') }}" class="btn border-0 custom-btn-5 mb-2" style="font-size: 24px;">
                            <i class="fa-solid fa-angles-right text-white" style="font-size: 16px;"></i>
                            <span class="fw-700 custom-btn-contact" style="padding-left: 15px;">
                                Click Here
                            </span>
                            <i class="fa-solid fa-angles-left text-white" style="font-size: 16px; padding-left: 6px;"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </section>

@endsection


