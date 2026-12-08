@extends('admin.master')

@section('title')
    Edit Software
@endsection

@section('content')

    <section class="py-5">

        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">
                <a href="{{ route('software.index') }}">Software</a>
            </div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Software</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        {{--        message--}}
        <p class="text-center text-primary">{{session('message')}}</p>

        <hr/>

        <!-- edit Software Form-->
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card">
                    <div class="card-header py-3 bg-transparent">
                        <h5 class="mb-0">Edit Software >> ID {{ $software->id }} </h5>
                    </div>
                    <div class="card-body">
                        <div class="border p-3 ">
                            <form class="row g-3" method="post" action="{{route('software.update', $software->id )}}" enctype="multipart/form-data">
                                @csrf
                                @method('patch')

                                <div class="col-12">
                                    <label for="short_name" class="form-label"> Software Short Name </label>
                                    <input class="form-control" type="text" name="short_name" id="short_name" maxlength="60" value="{{ $software->short_name }}" placeholder="Enter software short name " required />
                                </div>

                                <div class="col-12">
                                    <label for="name" class="form-label"> Software Name (Full Form) </label>
                                    <input class="form-control" type="text" name="name" id="name" value="{{ $software->name }}" placeholder="Enter software name " required />
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>

                                <div class="col-12">
                                    <label for="featured_description" class="form-label"> Featured Description </label>
                                    <input class="form-control" type="text" name="featured_description" id="featured_description" minlength="70" maxlength="73" value="{{ $software->featured_description }}" placeholder="Enter software featured description " required />
                                    <x-input-error :messages="$errors->get('featured_description')" class="mt-2" />
                                </div>

                                <div class="col-12">
                                    <label for="more_product_description" class="form-label"> More Software Description </label>
                                    <input class="form-control" type="text" name="more_product_description" id="more_product_description" minlength="80" maxlength="100" value="{{ $software->more_product_description }}" placeholder="Enter Home Page more software description " />
                                    <x-input-error :messages="$errors->get('more_product_description')" class="mt-2" />
                                </div>

                                <div class="col-12">
                                    <label for="logo" class="form-label"> Software Logo </label>
                                    <input class="form-control" type="file" name="logo" id="logo" value="{{ $software->logo }}" placeholder="Choose software logo" />
                                    <img class="img-fluid my-2" src="{{ asset($software->logo) }}" alt="{{ $software->logo_alt }}" style="height: 60px; width: auto;" />
                                </div>

                                <div class="col-12">
                                    <label for="logo_alt" class="form-label"> Software Logo Alt Text </label>
                                    <input class="form-control" type="text" name="logo_alt" id="logo_alt" value="{{ $software->logo_alt }}" placeholder="Enter software logo alt text " required />
                                </div>

                                <div class="col-12">
                                    <label for="image" class="form-label"> Software Cover Image </label>
                                    <input class="form-control" type="file" name="image" id="image" value="{{ $software->image }}" placeholder="Choose software cover image" />
                                    <img class="img-fluid my-2" src="{{ asset($software->image) }}" alt="{{ $software->alt }}" style="height: 60px; width: auto;" />
                                </div>

                                <div class="col-12">
                                    <label for="alt" class="form-label"> Software Cover Image Alt Text </label>
                                    <input class="form-control" type="text" name="alt" id="alt" value="{{ $software->alt }}" placeholder="Enter software cover image alt text " required />
                                </div>

                                <div class="col-12">
                                    <label for="short_description" class="form-label"> Software Short Description </label>
                                    <textarea class="form-control" name="short_description" id="short_description" cols="30" rows="3" maxlength="150" placeholder="Enter software short description" required >{!! $software->short_description !!}</textarea>
                                </div>

                                <div class="col-12">
                                    <label for="feature_one" class="form-label"> Software Key Feature One</label>
                                    <input class="form-control" type="text" name="feature_one" id="feature_one" value="{{ $software->feature_one }}" maxlength="35" placeholder="Enter software key feature " required />
                                </div>

                                <div class="col-12">
                                    <label for="feature_two" class="form-label"> Software Key Feature Two</label>
                                    <input class="form-control" type="text" name="feature_two" id="feature_two" value="{{ $software->feature_two }}" maxlength="35" placeholder="Enter software key feature " required />
                                </div>

                                <div class="col-12">
                                    <label for="feature_three" class="form-label"> Software Key Feature Three</label>
                                    <input class="form-control" type="text" name="feature_three" id="feature_three" value="{{ $software->feature_three }}" maxlength="35" placeholder="Enter software key feature " required />
                                </div>

                                <div class="col-12">
                                    <label for="description" class="form-label"> Software Description </label>
                                    <textarea class=form-control" name="description" id="editor" cols="30" rows="10" placeholder="Enter software description" >{{ $software->description }}</textarea>
                                </div>

                                @include('admin.include.seo-fields', ['seo' => $seo])

                                <div class="col-12 text-center">
                                    <button class="btn all-btn-same px-4" type="submit">Update</button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.0/jquery.easing.js" type="text/javascript"></script>

@endsection
