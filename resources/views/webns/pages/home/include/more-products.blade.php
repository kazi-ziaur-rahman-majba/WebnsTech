<div class="container-fluid pb-3 mb-2">
    <div class="row">
        <div class="col-md-12 p-0 text-center">
            <div class="top-text" style="height: 100px; position: relative; overflow: hidden;">
                <p class="fw-900 text-uppercase heading-down-style">Our Featured</p>
                <p class="fw-900 top-contact text-capitalize heading-top-style">Softwares</p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid back-gradient-ash-two py-5" style=" overflow: hidden;">
    <div class="row">
        <div class="col-12">
            <div class="container">
                <div class="row">
                    @php
                        $softwares = $software->where('status', 'active')->slice(1, 8); // Get the second to the ninth software
                    @endphp
                    @foreach($softwares as $software)
                        <div class="col-lg-3 col-md-4 col-sm-12 p-3">
                            <div class="card border-0 shadow back-gradient-yellow h-100">
                                <div class="shadow rounded-3 my-3 mx-auto">
                                    <img class="img-fluid object-fit-cover" src="{{ asset( $software->logo ) }}" alt="{{ $software->logo_alt }}" style="height: 90px; width: auto;" />
                                </div>
                                <div class="m-3 text-center">
                                    <h3 class="text-white fw-700" style="font-size: 20px;">
                                        {{ $software->short_name }}
                                    </h3>
                                    <p class="mt-2 text-white fw-500">
                                        {{ $software->more_product_description }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="col-lg-12 col-md-12 col-sm-12 col-12 pt-5 text-center">
                        <a target="_blank" rel="noopener noreferrer" href="{{ route('home.product') }}" class="btn border-0 custom-btn-5">
                            <span class="custom-btn-1 back-gradient-yellow fw-bold ">
                                Learn More
                            </span>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
