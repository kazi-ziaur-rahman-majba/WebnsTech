@extends('webns.master')

@section('meta-info')
    <meta name="title" content="">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="WEBNS Technology Ltd.">
@endsection

@section('title')
    FAQ
@endsection

@section('content')

    {{--    Left Side Social Icon--}}
    <section class="left-social-icons">
        @include('webns.include.left-side-social-icon')
    </section>

    <section>
        <div class="container-fluid pb-3 mb-2">
            <div class="row">
                <div class="col-md-12 p-0 text-center">
                    <div class="top-text" style="height: 100px; position: relative; overflow: hidden;">
                        <p class="fw-900 text-uppercase heading-down-style">FAQ</p>
                        <p class="fw-900 top-contact text-capitalize heading-top-style">Frequently Asked Questions</p>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center p-0 m-0">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: var(--ash)!important; font-size: 14px; position: relative; z-index: 3;">Home</a></li>
                                <li class="breadcrumb-item active">
                                    <span class="fw-700 black-text" style="font-size: 14px; position: relative; z-index: 3;">
                                        FAQ
                                    </span>
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>

{{--    <div class="container-fluid py-3 mb-2">--}}
{{--    </div> --}}{{-- dont remove this, breadcrumb / hide problem solve--}}

    <section class="my-5">
        <div class="container">
            <div class="row">
                <div class="col-md-10 mx-auto">
                    <div class="accordion accordion-flush" id="accordionFlushExample">
                        @foreach($faqs as $faq)
                            @php
                                $faqCategory = $faq->faq_category; // Assuming the category relationship is named 'category'
                            @endphp

                            @if($faqCategory && $faqCategory->status == 'active' && $faq->status == 'active')

                                <div class="accordion-item mb-3 border-0">
                                    <h2 class="accordion-header back-gradient-yellow rounded-2" id="flush-heading-{{ $faq->id }}">
                                        <button class="accordion-button collapsed bg-transparent py-1 fw-700 text-white" type="button" data-bs-target="#flush-collapse-{{ $faq->id }}" aria-expanded="false" aria-controls="flush-collapse-{{ $faq->id }}">
                                            {{$faq->question}}
                                        </button>
                                    </h2>
                                    <div id="flush-collapse-{{ $faq->id }}" class="accordion-collapse collapse" aria-labelledby="flush-heading-{{ $faq->id }}" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body back-gradient-ash-two text-color answer-border rounded-bottom-2">
                                            {!! $faq->answer !!}
                                        </div>
                                    </div>
                                </div>

                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .accordion-button:focus {
            box-shadow: none;
        }


        .answer-border{
            border: 2px solid #f8c243;
        }

    </style>

    <section>

        <div class="container-fluid mb-3 px-0 mx-0 mt-0 contact-us-footer">
            <div class="row">
                <div class="col-md-12 contact-section">
                    <img class="img-fluid w-100" src="{{asset('/')}}company/images/section/section-images/contact-back-1.png" alt="image">
                    <div class="text-center contact-text position-relative pt-4">
                        <h2 class="fw-700 text-white">"Still have a question? "</h2>
                        <p class="text-white col-md-7 mx-auto" style="font-size: 18px;">
                            If you can not find the answers of your questions in our FAQ, you can always Contact Us . We will get back to you shortly!
                        </p>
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

{{--    <script>--}}
{{--        jQuery(document).ready(function(){--}}
{{--            var $faqItems = jQuery('#faqs .faq');--}}
{{--            if( window.location.hash != '' ) {--}}
{{--                var getFaqFilterHash = window.location.hash;--}}
{{--                var hashFaqFilter = getFaqFilterHash.split('#');--}}
{{--                if( $faqItems.hasClass( hashFaqFilter[1] ) ) {--}}
{{--                    jQuery('.grid-filter li').removeClass('activeFilter');--}}
{{--                    jQuery( '[data-filter=".'+ hashFaqFilter[1] +'"]' ).parent('li').addClass('activeFilter');--}}
{{--                    var hashFaqSelector = '.' + hashFaqFilter[1];--}}
{{--                    $faqItems.css('display', 'none');--}}
{{--                    if( hashFaqSelector != 'all' ) {--}}
{{--                        jQuery( hashFaqSelector ).fadeIn(500);--}}
{{--                    } else {--}}
{{--                        $faqItems.fadeIn(500);--}}
{{--                    }--}}
{{--                }--}}
{{--            }--}}

{{--            jQuery('.grid-filter a').on( 'click', function(){--}}
{{--                jQuery('.grid-filter li').removeClass('activeFilter');--}}
{{--                jQuery(this).parent('li').addClass('activeFilter');--}}
{{--                var faqSelector = jQuery(this).attr('data-filter');--}}
{{--                $faqItems.css('display', 'none');--}}
{{--                if( faqSelector != 'all' ) {--}}
{{--                    jQuery( faqSelector ).fadeIn(500);--}}
{{--                } else {--}}
{{--                    $faqItems.fadeIn(500);--}}
{{--                }--}}
{{--                return false;--}}
{{--            });--}}

{{--        });--}}
{{--    </script>--}}

@endsection
