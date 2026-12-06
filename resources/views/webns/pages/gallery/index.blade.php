@extends('webns.master')

@section('meta-info')
    <meta name="title" content="">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="WEBNS Technology Ltd.">
@endsection

@section('title')
    Gallery
@endsection

@section('content')

    {{--    Left Side Social Icon--}}
    <section class="left-social-icons">
        @include('webns.include.left-side-social-icon')
    </section>

    <div class="container-fluid pb-3 my-2">
        <div class="row">
            <div class="col-md-12 p-0 text-center">
                <div class="top-text" style="height: 100px; position: relative; overflow: hidden;">
                    <p class="fw-900 text-uppercase heading-down-style">View Our</p>
                    <p class="fw-900 top-contact text-capitalize heading-top-style">Gallery</p>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center p-0 m-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}" style="color: var(--ash)!important; font-size: 14px; position: relative; z-index: 3;">Home</a>
                            </li>
                            <li class="breadcrumb-item active">
                                    <span style="font-size: 14px; position: relative; z-index: 3;">
                                        Gallery
                                    </span>
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="pb-5">
        <div class="container">
            <div class="row gallery-order">

                <div class="col-md-12">
                    <div class="gallery-category">
                        <div class="p-3">
                            <a href="{{ route('gallery') }}" class="btn btn-warning fw-bold fw-400 px-3 py-2 gallery_cat" data-filter="all" style="margin: 3px 1px; color: white; font-size: 16px !important;">All</a>
                            @foreach($gallery_categories as $category)
                                @if($category->status == 'active')
                                    <a href="{{ route('gallery.filter', $category->gallery_cat) }}" class="btn btn-warning fw-bold fw-400 px-3 py-2" data-filter=".{{ $category->gallery_cat }}" style="margin: 3px 1px; color: white;font-size: 16px !important;">{{ $category->name }} </a>
                                @else
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="row galleries" id="galleries">
                        @foreach($galleries->sortByDesc('created_at') as $gallery)
                            @if($gallery->status == 'active')
                                @if($gallery->gallery_category->status == 'active')
                                    <div class="col-lg-4 col-md-6 col-sm-12">
                                        <div class="gallery m-1 {{$gallery->gallery_category->gallery_cat}} ">
                                            <a class="img-fluid" href="{{ asset( $gallery->image ) }}" data-fancybox="gallery">
                                                <img class="img-fluid w-100" src="{{ asset( $gallery->image ) }}" alt="{{ $gallery->alt }}" style="height: 250px;" />
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="pagination-simple col-md-12 pt-5">
                    {{ $galleries->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </section>

    <style>
        .pagination-simple .page-item.active .page-link {
            background-color: var(--yellow);
            color: var(--black);
            outline: none;
        }

        .pagination-simple .page-item.active .page-link,
        .pagination-simple .page-item.active .page-link:focus {
            outline: rgb(248, 194, 67) !important; /* Remove focus ring */
        }

        .pagination{
            --bs-pagination-focus-ring: var(--yellow);
            --bs-pagination-focus-bg: var(--yellow);
            --bs-pagination-focus-box-shadow: var(--yellow);
            --bs-pagination-focus-active-border-color: var(--yellow);
        }

        .gallery_cat{
            color: black !important;
        }

        .fancybox-button--close {
            top: calc(100px + 10px);
            left: calc(-30px + 10px);
        }
        @media screen and (max-width: 768px) {
            .fancybox-button--close {
                top: calc(100px + 10px);
                left: calc(-30px + 10px);
            }
        }
        @media screen and (min-width: 769px) and (max-width: 1200px) {
            .fancybox-button--close {
                top: calc(100px + 10px);
                left: calc(-30px + 10px);
            }
        }
        @media screen and (min-width: 1201px) and (max-width: 1600px) {
            .fancybox-button--close {
                top: calc(100px + 10px);
                left: calc(-30px + 10px);
            }
        }
        @media screen and (min-width: 1601px) and (max-width: 1900px) {
            .fancybox-button--close {
                top: calc(100px + 10px);
                left: calc(-30px + 10px);
            }
        }

        .fancybox-slide img {
            width: 100% !important; /* Set fixed width for the images */
            height: 100% !important; /* Set fixed height for the images */
            object-fit: cover; /* Maintain aspect ratio */
            position: absolute; /* Position the image absolutely */
            top: 50%; /* Move the top edge of the image to the vertical center */
            left: 50%; /* Move the left edge of the image to the horizontal center */
            transform: translate(-50%, -50%); /* Adjust the position to center the image */
        }


        @media screen and (max-width: 767px) {
            .fancybox-slide img {
                width: 60%; /* Adjust the width for mobile */
                max-height: 70vh; /* Set maximum height relative to the viewport height */
            }
        }

        @media screen and (max-width: 992px) {
            .fancybox-slide img {
                width: 75%; /* Adjust the width for tablets */
                max-height: 70vh; /* Set maximum height relative to the viewport height */
            }
        }

        @media screen and (max-width: 1200px) {
            .fancybox-slide img {
                width: 80%; /* Adjust the width for tablets */
                max-height: 70vh; /* Set maximum height relative to the viewport height */
            }
        }

        @media screen and (max-width: 1600px) {
            .fancybox-slide img {
                width: 85%; /* Adjust the width for tablets */
                max-height: 80vh; /* Set maximum height relative to the viewport height for larger screens */
            }
        }

    </style>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>

@endsection

