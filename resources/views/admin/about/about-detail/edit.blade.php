@extends('admin.master')

@section('title')
    Edit About
@endsection

@section('content')

    <section class="py-5">

        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">
                <a href="{{ route('about.index') }}">About</a>
            </div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Edit About</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        {{--        message--}}
        <p class="text-center text-primary">{{session('message')}}</p>

        <hr/>

        <!-- edit FAQ Form-->
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card">
                    <div class="card-header py-3 bg-transparent">
                        <h5 class="mb-0">Edit About >> ID {{ $about_detail->id }} </h5>
                    </div>
                    <div class="card-body">
                        <div class="border p-3 ">
                            <form class="row g-3" method="post" action="{{route('about.update', Crypt::encryptString($about_detail->id) )}}" enctype="multipart/form-data">
                                @csrf
                                @method('patch')

                                <div class="col-12">
                                    <label for="image" class="form-label"> Header Image </label>
                                    <input class="form-control" type="file" name="image" id="image" value="{{$about_detail->image}}" placeholder="Enter header image" />
                                    @if($about_detail->image)
                                        <img src="{{ asset($about_detail->image) }}" alt="{{ $about_detail->alt }}" class="img-fluid my-2" style="height: 100px; width: auto;">
                                    @endif
                                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                                </div>

                                @if($about_detail->image)
                                    <div class="col-12">
                                        <input type="checkbox" name="remove_image" id="remove_image" value="1">
                                        <label for="remove_image">Remove Image</label>
                                        <x-input-error :messages="$errors->get('remove_image')" class="mt-2" />
                                    </div>
                                @endif

                                <div class="col-12">
                                    <label for="alt" class="form-label"> Header Image Alt </label>
                                    <input class="form-control" type="text" name="alt" id="alt" value="{{$about_detail->alt}}" placeholder="Enter header image alt " />
                                    <x-input-error :messages="$errors->get('alt')" class="mt-2" />
                                </div>

                                <div class="col-12">
                                    <label for="header" class="form-label"> Header </label>
                                    <input class="form-control" type="text" name="header" id="header" value="{{$about_detail->header}}" placeholder="Enter header image " />
                                    <x-input-error :messages="$errors->get('header')" class="mt-2" />
                                </div>

                                <div class="col-12">
                                    <label for="description" class="form-label"> Description </label>
                                    <textarea class="form-control summernote" name="description" id="editor" cols="30" rows="10">{{$about_detail->description}}</textarea>
                                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                                </div>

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
