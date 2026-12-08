@extends('webns.master')

@php
    // Admin > Blog > Meta Title / Meta Description, falling back to the post itself.
    $seoTitle = $blog->meta_title ?: $blog->title;
    $seoDescription = $blog->meta_description ?: \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($blog->description)))), 160);
@endphp

@section('meta-info')
    <meta name="keywords" content="{{ $blog->tags->pluck('name')->implode(', ') }}">
    <meta name="author" content="WEBNS Technology Ltd.">
    <meta name="title" content="{{ $seoTitle }}">
    <meta name="description" content="{{ $seoDescription }}">

    <!-- Open Graph Meta Tags -->
    <meta property="og:type" content="blog">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:image" content="{{ asset($blog->image) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="WEBNS Technology Ltd.">
    <meta name="robots" content="index, follow">


@endsection

@section('title')
    {{ $seoTitle }}
@endsection

@section('content')

    {{--    Left Side Social Icon--}}
    <section class="left-social-icons">
        @include('webns.include.left-side-social-icon')
    </section>

    <section class="py-5">

        <div class="container-fluid pb-3 mb-2">
            <div class="row">
                <div class="col-md-12 p-0 text-center">
                    <div class="top-text" style="height: 100px; position: relative; overflow: hidden;">
                        <p class="fw-900 text-uppercase heading-down-style">Read Some</p>
                        <p class="fw-900 top-contact text-capitalize heading-top-style">Blog Detail</p>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center p-0 m-0">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: var(--ash)!important; font-size: 14px; position: relative; z-index: 3;">Home</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('home.blog') }}" style="color: var(--ash)!important; font-size: 14px; position: relative; z-index: 3;">Blogs</a></li>
                                <li class="breadcrumb-item active">
                                    <span class="fw-bold" style="font-size: 14px; position: relative; z-index: 3;">
                                        {{ $blog->title }}
                                    </span>
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="row">
                            @if($blog->status == 'Publish')
                                <div class="col-lg-12 py-3">
                                    <div class="card p-4 border custom-left-shadow-light h-translatey-sm all-ts overflow-hidden" style="border-radius: 10px;">
                                        <h2 class="pt-3 black-text fw-bold" style="font-size: 28px;">
                                            {{ $blog->title }}
                                        </h2>
                                        <div class="">
                                            <div class="d-flex float-start pt-2">
                                                <hr style="width: 15px; margin-top: 13px !important;" />
                                                <p class="ps-2 text-color">{{ $blog->category->name }}</p>
                                            </div>
                                        </div>
                                        <div class="">
                                            <div class="float-md-start text-sm-center">
                                                <p class="text-color">Published: {{ $blog->created_at->format('d F, Y') }}</p>
                                            </div>
                                            <div class="social d-flex float-md-end" style="margin-top: -4px;">
                                                {!! $shareButtons !!}
                                                <!-- Button to copy current URL -->
                                                <button class="copyUrlButton btn text-warning bg-transparent border-0" data-bs-placement="top" title="URL Copied" style="font-size: 20px; margin-top: -15px; margin-left: -8px;">
                                                    <i class="fa-solid fa-link"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="">
                                            <img class="py-3 img-fluid object-fit-cover rounded-0" srcset="{{ asset( $blog->image ) }}" src="{{ asset( $blog->image) }}" alt="{{ $blog->alt }}" style="height: 350px; width: auto;" />
                                        </div>
                                        <span class="py-2">
                                            {!! $blog->description !!}
                                        </span>
                                        <div class="">
                                            <div class="d-flex float-start pt-2">
                                                <p class="pe-2 fw-bold" style="font-size: 24px;">Share: </p>
                                            </div>
                                            <div class="social d-flex mt-2">
                                                {!! $shareButtons !!}
                                                <!-- Button to copy current URL -->
                                                <button class="copyUrlButton btn text-warning bg-transparent border-0" data-bs-placement="top" title="URL Copied" style="font-size: 20px; margin-top: -15px; margin-left: -8px;">
                                                    <i class="fa-solid fa-link"></i>
                                                </button>
                                            </div>
                                        </div>
{{--                                        <div class="">--}}
{{--                                            @include('webns.pages.blog.comment.index')--}}
{{--                                        </div>--}}
                                    </div>
                                </div>
                            @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="row">
                        <div class="col-md-12 px-4 py-3">
                            <div class="row card py-2 border custom-left-shadow-light h-translatey-sm all-ts overflow-hidden" style="border-radius: 10px;">
                                <h3 class="px-4 pt-3 pb-2 fw-700" style="color: var(--ash);">Popular Blogs</h3>
                                @foreach($blogs as $popularBlog)
                                    @if($popularBlog->status == 'Publish')
                                        @if($popularBlog->popular_status == 'active')
                                            <div class="d-flex py-2 border-top">
                                                <div class="col-md-4">
                                                    <img src="{{asset($popularBlog->image)}}" alt="{{$popularBlog->alt}}" class="img-fluid object-fit-cover" style="border-radius: 10px; height: 120px; width: auto;">
                                                </div>
                                                <div class="col-md-8">
                                                    <div class="p-2">
                                                        <a href="{{ route('blog.single', $popularBlog->slug) }}" style="color: black;">
                                                            <h5 class="black-text">
                                                                {{ strlen($popularBlog->title) >= 100 ? substr($popularBlog->title, 0, 60) . '...' : $popularBlog->title }}
                                                            </h5>
                                                        </a>
                                                        <p class="text-color">{{ $popularBlog->category->name }}</p>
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
        </div>

    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize tooltips for all buttons with the class 'copyUrlButton'
            var copyButtons = document.querySelectorAll('.copyUrlButton');
            copyButtons.forEach(function(button) {
                var tooltip = new bootstrap.Tooltip(button, {
                    trigger: 'manual'
                });

                button.addEventListener('click', function() {
                    // Get the current URL using PHP
                    var currentUrl = "{{ url()->current() }}";

                    // Create a temporary input element
                    var tempInput = document.createElement('input');
                    tempInput.value = currentUrl;
                    document.body.appendChild(tempInput);

                    // Select the URL text
                    tempInput.select();
                    tempInput.setSelectionRange(0, 99999); /* For mobile devices */

                    // Copy the URL to the clipboard
                    document.execCommand('copy');

                    // Remove the temporary input
                    document.body.removeChild(tempInput);

                    // Show the tooltip
                    tooltip.show();

                    // Hide the tooltip after 2 seconds
                    setTimeout(function() {
                        tooltip.hide();
                    }, 2000);
                });
            });
        });
    </script>

    <style>
        .social ul{
            display: flex !important;
            margin-top: 0;
            padding: 5px 0 0 0 !important;
        }
        .social ul>li{
            text-decoration: none !important;
            display: flex !important;
        }
        .social a span{
            color: #f8c243;
            margin: 0 10px 0 0 !important;
            font-size: 20px !important;
        }
        .social a span:hover{
            color: var(--ash);
        }

        .social .copyUrlButton i:hover{
            color: var(--ash);
        }

        .tooltip-inner {
            background-color: var(--yellow) !important;
            color: #ffffff; /* Adjust text color for contrast */
        }
        .tooltip-arrow::before {
            border-bottom-color: var(--yellow) !important;
            border-top-color: var(--yellow) !important;
        }

    </style>

@endsection
