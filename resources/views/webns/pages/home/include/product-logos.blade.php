<div class="testimonial software-logo" style="overflow: hidden;">
    <div class="container">
        <div class="row">
            <div class="d-flex">
                <div class="col-md-3 left-img-box">
                    <img class="img-fluid left-img" src="{{ asset('/') }}company/images/section/section-images/software2.jpg" alt="image">
                </div>
                <div class="owl-carousel testimonials-carousel overflow-hidden">
                    @foreach($software as $soft)
                        @if($soft->status == 'active')
                            <div class="testimonial-item py-3 mt-2 mx-3">
                                <div class="d-flex border back-gradient-yellow shadow full-box my-auto p-2">
                                    <div class="col-md-5 card shadow rounded-3 my-auto full-box-img-box">
                                        <img class="img-fluid my-auto" src="{{ asset($soft->logo) }}" alt="{{ $soft->logo_alt }}">
                                    </div>
                                    <div class="col-md-7 mx-auto">
                                        <div class="testimonial-text text-center">
                                            <p class="text-start text-white  fw-700 full-box-text">
                                                {{ $soft->featured_description }}
                                            </p>
                                            <a href="{{ route('home.software.single', $soft->software_slug) }}" class="btn btn-sm border-white bg-transparent border-2 fw-bold text-white custom-btn-5 full-box-btn">
                                                Read More
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
