<div class="container-fluid">
    <div class="row justify-content-center mw-lg pb-5 mx-auto gutter-20">

        <div class="col-md-11 mx-auto">
            <div class="container-fluid">
                <div class="row">

                    @foreach($software as $soft)
                        @if($soft->status == 'active')
                            <div id="{{$soft->software_slug}}" class="col-lg-4 col-md-6 col-sm-12 col-12 p-3">
                                <div class="card custom-left-shadow-light h-100">
                                    <div class="card-header mx-auto bg-white border-bottom-0 p-0 my-3 ">
                                        @if(!empty($soft->description))
                                            <a href="{{ route('home.software.single', $soft->software_slug) }}">
                                                <img class="img-fluid shadow mt-3" src="{{ asset($soft->logo) }}" alt="{{ $soft->logo_alt }}" style="border-radius: 5px; height: 100px; width: auto;" />
                                            </a>
                                        @else
                                            <a class="shadow" href="">
                                                <img class="img-fluid shadow mt-3" src="{{ asset($soft->logo) }}" alt="{{ $soft->logo_alt }}" style="border-radius: 5px; height: 100px; width: auto;" />
                                            </a>
                                        @endif
                                    </div>
                                    <div class="card-body" style="padding: 8px;">
                                        <div class="p-0 m-0">
                                            <p class="fw-600 text-center black-text" style="font-size: 20px;">{{ $soft->short_name }} </p>
                                            <p class="fw-400 text-center px-2 text-color" style="color: #6C757D; font-size: 16px;">
                                                {!! $soft->short_description !!}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="card-footer border-0 bg-white m-0 p-0">
                                        <div class="text-center mb-3">
                                            @if(!empty($soft->description))
                                                <a href="{{ route('home.software.single', $soft->software_slug) }}" class="btn border-0 custom-btn-5">
                                                    <span class="back-gradient-yellow text-white fw-bold py-2 px-3" style="border-radius: 5px;">
                                                        Read More
                                                    </span>
                                                </a>
                                            @else
                                                <a href="" class="btn border-0 custom-btn-5">
                                                    <span class="back-gradient-yellow text-white fw-bold py-2 px-3" style="border-radius: 5px;">
                                                        Read More
                                                    </span>
                                                </a>
                                            @endif

                                        </div>
                                        <ul class="list-group mb-4">
                                            <li class="list-group-item border-0">
                                                <div class="d-flex" style="font-size: 16px;">
                                                    <i class="fa-solid fa-circle-check text-color" style="padding: 4px 14px 6px 6px; font-size: 16px;"></i>
                                                    <span class="text-color">{{ $soft->feature_one }}</span>
                                                </div>
                                                <div class="product-underline p-0 m-0"></div>
                                            </li>
                                            <li class="list-group-item border-0">
                                                <div class="d-flex">
                                                    <i class="fa-solid fa-circle-check text-color" style="padding: 4px 14px 6px 6px; font-size: 16px;"></i>
                                                    <span class="text-color">{{ $soft->feature_two }}</span>
                                                </div>
                                                <div class="product-underline p-0 m-0"></div>
                                            </li>
                                            <li class="list-group-item border-0">
                                                <div class="d-flex">
                                                    <i class="fa-solid fa-circle-check text-color" style="padding: 4px 14px 6px 6px; font-size: 16px;"></i>
                                                    <span class="text-color">{{ $soft->feature_three }}</span>
                                                </div>
                                                <div class="product-underline p-0 m-0"></div>
                                            </li>
                                        </ul>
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



