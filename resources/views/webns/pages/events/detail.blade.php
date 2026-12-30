@extends('webns.master')

@if(!empty($event->image))
@section('og-image', asset($event->image))
@endif

@section('meta-info')
    <meta name="title" content="{{ $event->title }}">
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($event->description ?? '')))), 160) }}">
    <meta name="keywords" content="">
    <meta name="author" content="WEBNS Technology Ltd.">
@endsection

@section('title')
    {{ $event->title }}
@endsection

@section('content')

    {{--    Left Side Social Icon--}}
    <section class="left-social-icons">
        @include('webns.include.left-side-social-icon')
    </section>

    <section class="">
        <div class="container-fluid py-3 mb-2">
            <div class="row">
                <div class="col-md-12 p-0 text-center">
                    <div class="top-text" style="height: 100px; position: relative; overflow: hidden;">
                        <p class="fw-900 text-uppercase heading-down-style">Read Some</p>
                        <p class="fw-900 top-contact text-capitalize heading-top-style">Event Detail</p>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center p-0 m-0">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: var(--ash)!important; font-size: 14px; position: relative; z-index: 3;">Home</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('events') }}" style="color: var(--ash)!important; font-size: 14px; position: relative; z-index: 3;">Events</a></li>
                                <li class="breadcrumb-item active">
                                    <span class="black-text fw-700" style="font-size: 14px; position: relative; z-index: 3;">
                                        {{ $event->title }}
                                    </span>
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">

        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-lg-12 py-3">
                            <div class="card p-4 border custom-left-shadow-light h-translatey-sm all-ts overflow-hidden" style="border-radius: 10px;">
                                <h1 class="pt-3 black-text">
                                    {{ $event->title }}
                                </h1>
                                {{--                                        <hr style="width: 15px; margin-top: 13px !important;" />--}}
                                <div class="d-flex justify-content-between">
                                    <div class="text-start">
                                        <p class="ps-2 black-text">{{ $event->location }}</p>
                                    </div>
                                    <div class="text-end">
                                        <p class="ps-2 black-text">
                                            @php
                                                use Carbon\Carbon;
                                            @endphp
                                            {{ Carbon::parse($event->date_time)->setTimezone('Asia/Dhaka')->format('M d, Y, h:ia') }}
                                        </p>
                                    </div>
                                </div>
                                <img class="img-fluid w-100" src="{{ asset($event->image) }}" alt="{{ $event->alt }}" style="height: 300px; width: 800px;" />
                                <div class="py-3 text-color event-description">
                                    {!! $event->description !!}
                                </div>
                                {{--                                    <a href="{{ route('events.cricket.form') }}" class="btn btn-warning">form</a>--}}
                            </div>
                        </div>
                    </div>
                </div>


{{--                <div class="col-md-4">--}}

{{--                    Tournament Registered Company List--}}

{{--                    <div class="row">--}}
{{--                        <div class="col-md-12 px-4 py-3">--}}
{{--                            <div class="card py-2 border custom-left-shadow-light h-translatey-sm all-ts overflow-hidden" style="border-radius: 10px;">--}}
{{--                                <section class="news-ticker">--}}
{{--                                    <div class="news">--}}
{{--                                        @foreach($outside_users as $outside_user)--}}
{{--                                            <div class="row border-bottom">--}}
{{--                                                <div class="col-md-12">--}}
{{--                                                        <span>--}}
{{--                                                            <div class="row align-items-center">--}}
{{--                                                                <div class="col-md-3">--}}
{{--                                                                    <img class="p-2" src="{{ asset($outside_user->company_logo) }}" alt="" style="height: 50px; width: auto;">--}}
{{--                                                                </div>--}}
{{--                                                                <div class="col-md-9">--}}
{{--                                                                    <div class="row" style="line-height: 10px;">--}}
{{--                                                                        <div class="col-md-12">--}}
{{--                                                                            <p class="px-1" style="font-size: 14px;">{{ $outside_user->company_name }}</p>--}}
{{--                                                                        </div>--}}
{{--                                                                        <div class="col-md-6">--}}
{{--                                                                            <p class="px-1" style="font-size: 12px;">{{ $outside_user->created_at->setTimezone('Asia/Dhaka')->format('M D, Y') }}</p>--}}
{{--                                                                        </div>--}}
{{--                                                                        <div class="col-md-6">--}}
{{--                                                                            <p class="px-1" style="font-size: 12px;">{{ $outside_user->created_at->setTimezone('Asia/Dhaka')->format('h:ia') }}</p>--}}
{{--                                                                        </div>--}}
{{--                                                                    </div>--}}
{{--                                                                </div>--}}
{{--                                                            </div>--}}
{{--                                                        </span>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        @endforeach--}}
{{--                                    </div>--}}
{{--                                </section>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <style>--}}
{{--                        .news-ticker {--}}
{{--                            padding: 0px;--}}
{{--                            display: flex;--}}
{{--                            align-items: center;--}}
{{--                        }--}}

{{--                        .news {--}}
{{--                            height: 300px;--}}
{{--                            overflow: hidden;--}}
{{--                        }--}}

{{--                        .news>div {--}}
{{--                            animation: slide 7s linear infinite;--}}
{{--                            margin-bottom: 12px;--}}
{{--                        }--}}

{{--                        @keyframes slide {--}}
{{--                            0% {--}}
{{--                                transform: translateY(0);--}}
{{--                            }--}}
{{--                            100% {--}}
{{--                                transform: translateY(calc(-50px * 1)); /* Adjust the number based on the number of news items */--}}
{{--                            }--}}
{{--                        }--}}
{{--                    </style>--}}

{{--                    Event Gallery--}}

{{--                    <div class="row">--}}
{{--                        <div class="col-md-12 px-4 py-3">--}}
{{--                            <div class="card py-2 border custom-left-shadow-light h-translatey-sm all-ts overflow-hidden" style="border-radius: 10px;">--}}
{{--                                <h3 class="px-4 pt-3 pb-2 fw-700 border-bottom" style="color: var(--ash);">Event Gallery</h3>--}}
{{--                                <div class="row d-flex">--}}
{{--                                    @foreach($event_galleries->sortbyDesc('created_at')->take(9) as $gallery)--}}
{{--                                        <div class="col-md-4">--}}
{{--                                            <a class="img-fluid" href="{{ asset( $gallery->image ) }}" data-fancybox="gallery">--}}
{{--                                                <img class="img-fluid p-1" src="{{ asset($gallery->image) }}" alt="{{ $gallery->alt }}" style="height: 100px; width: auto;" />--}}
{{--                                            </a>--}}
{{--                                        </div>--}}
{{--                                    @endforeach--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}

            </div>
        </div>

    </section>
    <section class="pt-3">

        <!-- Testimonial Start -->
        <div class="testimonial software-logo" style="overflow: hidden;">
            <div class="container">
                <div class="row">
                    <div class="d-flex">
                        <div class="col-md-3 left-img-box">
                            <img class="img-fluid left-img" src="{{ asset('/') }}company/images/section/section-images/more-events.jpg" alt="image">
                        </div>
                        <div class="owl-carousel testimonials-carousel overflow-hidden">
                            @foreach($events as $event)
                                @if($event->popular_status == 'active')
                                    @if($event->status == 'Publish')
                                        <div class="testimonial-item py-3 mt-2 mx-3">
                                            <div class="d-flex border back-gradient-yellow shadow full-box my-auto p-2">
                                                <div class="col-md-5 card shadow rounded-3 my-auto full-box-img-box">
                                                    <img class="img-fluid my-auto" src="{{ asset($event->image) }}" alt="{{$event->alt}}">
                                                </div>
                                                <div class="col-md-7 mx-auto">
                                                    <div class="testimonial-text text-center">
                                                        <p class="text-start text-white fw-bold full-box-text">
                                                            {{ $event->title }}
                                                        </p>
                                                        <a target="_blank" rel="noopener noreferrer" href="{{ route('events.detail', $event->event_slug) }}" class="btn btn-sm border-white bg-transparent border-2 fw-bold text-white custom-btn-5 full-box-btn">
                                                            Read More
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Testimonial End -->

    </section>

{{--    <style>--}}
{{--        .fancybox-button--close {--}}
{{--            top: calc(100px + 10px);--}}
{{--            left: calc(-30px + 10px);--}}
{{--        }--}}
{{--        @media screen and (max-width: 768px) {--}}
{{--            .fancybox-button--close {--}}
{{--                top: calc(100px + 10px);--}}
{{--                left: calc(-30px + 10px);--}}
{{--            }--}}
{{--        }--}}
{{--        @media screen and (min-width: 769px) and (max-width: 1200px) {--}}
{{--            .fancybox-button--close {--}}
{{--                top: calc(100px + 10px);--}}
{{--                left: calc(-30px + 10px);--}}
{{--            }--}}
{{--        }--}}
{{--        @media screen and (min-width: 1201px) and (max-width: 1600px) {--}}
{{--            .fancybox-button--close {--}}
{{--                top: calc(100px + 10px);--}}
{{--                left: calc(-30px + 10px);--}}
{{--            }--}}
{{--        }--}}
{{--        @media screen and (min-width: 1601px) and (max-width: 1900px) {--}}
{{--            .fancybox-button--close {--}}
{{--                top: calc(100px + 10px);--}}
{{--                left: calc(-30px + 10px);--}}
{{--            }--}}
{{--        }--}}

{{--        .fancybox-slide img {--}}
{{--            width: 100% !important; /* Set fixed width for the images */--}}
{{--            height: 100% !important; /* Set fixed height for the images */--}}
{{--            object-fit: cover; /* Maintain aspect ratio */--}}
{{--            position: absolute; /* Position the image absolutely */--}}
{{--            top: 50%; /* Move the top edge of the image to the vertical center */--}}
{{--            left: 50%; /* Move the left edge of the image to the horizontal center */--}}
{{--            transform: translate(-50%, -50%); /* Adjust the position to center the image */--}}
{{--        }--}}


{{--        @media screen and (max-width: 767px) {--}}
{{--            .fancybox-slide img {--}}
{{--                width: 60%; /* Adjust the width for mobile */--}}
{{--                max-height: 70vh; /* Set maximum height relative to the viewport height */--}}
{{--            }--}}
{{--        }--}}

{{--        @media screen and (max-width: 992px) {--}}
{{--            .fancybox-slide img {--}}
{{--                width: 75%; /* Adjust the width for tablets */--}}
{{--                max-height: 70vh; /* Set maximum height relative to the viewport height */--}}
{{--            }--}}
{{--        }--}}

{{--        @media screen and (max-width: 1200px) {--}}
{{--            .fancybox-slide img {--}}
{{--                width: 80%; /* Adjust the width for tablets */--}}
{{--                max-height: 70vh; /* Set maximum height relative to the viewport height */--}}
{{--            }--}}
{{--        }--}}

{{--        @media screen and (max-width: 1600px) {--}}
{{--            .fancybox-slide img {--}}
{{--                width: 85%; /* Adjust the width for tablets */--}}
{{--                max-height: 80vh; /* Set maximum height relative to the viewport height for larger screens */--}}
{{--            }--}}
{{--        }--}}

{{--    </style>--}}

{{--    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css">--}}
{{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>--}}

@endsection



