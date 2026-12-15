@extends('webns.master')

@section('meta-info')
    <meta name="title" content="">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="WEBNS Technology Ltd.">
@endsection

@section('title')
    {{ $software->short_name }} | WEBNS Technology Ltd.
@endsection

@section('content')

    {{--    Left Side Social Icon--}}
    <section class="left-social-icons">
        @include('webns.include.left-side-social-icon')
    </section>

    {{-- Top Orange Breadcrumb Banner --}}
    <section class="blog-hero-banner">
        <div class="container text-center position-relative" style="z-index: 2;">
            <h1 class="blog-hero-title mb-2">{{ $software->short_name }}</h1>
            <nav aria-label="breadcrumb" style="background: transparent; border: none;">
                <div class="d-flex justify-content-center align-items-center gap-2" style="font-size: 14px; font-weight: 500;">
                    <a href="{{ route('home') }}" style="color: rgba(255, 255, 255, 0.92); text-decoration: none;">
                        Home
                    </a>
                    <span style="color: rgba(255, 255, 255, 0.85); font-size: 13px;">::</span>
                    <a href="{{ route('home.product') }}" style="color: rgba(255, 255, 255, 0.92); text-decoration: none;">
                        Softwares
                    </a>
                    <span style="color: rgba(255, 255, 255, 0.85); font-size: 13px;">::</span>
                    <span style="color: #ffffff; font-weight: 700;">{{ $software->name }}</span>
                </div>
            </nav>
        </div>
    </section>

    <section class="py-3">

        <div class="container">
            <div class="row">
                <div class="col-md-10 text-center mx-auto">
                    <div class="back-image ">
                    </div>
                    <style>
                        .back-image{
                            height: 300px;
                            width: auto;
                            background-image: url("/{{ $software->image }}");
                            border-radius: 10px !important;
                            background-repeat: no-repeat;
                            background-size: center;
                            background-position: 50% 50%;
                            -webkit-box-shadow: 10px 10px 20px 5px rgba(0, 0, 0, 0.2);
                            -moz-box-shadow: 10px 10px 20px 5px rgba(0, 0, 0, 0.2);
                            box-shadow: 10px 10px 20px 5px rgba(0, 0, 0, 0.2);
                        }
                    </style>
                </div>
            </div>
            <div class="row pt-5 pb-3">
                <div class="col-md-10 mx-auto">
                    <h1 class="fw-900 text-center black-text" style="font-size: 36px;">{{ $software->name }}</h1>
                </div>
            </div>
            <div class="row">
                <div class="col-md-10 mx-auto pb-5 pt-3">
                    {!! $software->description !!}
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
                        <a href="{{ route('contact') }}" class="btn border-0 custom-btn-5 mb-3" style="font-size: 24px;">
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
