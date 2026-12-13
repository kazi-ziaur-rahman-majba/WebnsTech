@extends('admin.master')

@section('title')
    Add About
@endsection

@section('content')

    <section class="py-5 mb-5">

        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-5">
            <div class="breadcrumb-title pe-3">
                <a href="{{ route('about.index') }}">About</a>
            </div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Add New About Section</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        {{--        message--}}
        <p class="text-center text-primary">{{session('message')}}</p>
        <hr>
        <!-- Create Blog Form-->
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card">
                    <div class="card-header py-3 bg-transparent">
                        <h5 class="mb-0">Add New About </h5>
                    </div>
                    <div class="card-body">
                        <div class="border p-3 ">
                            <form class="row g-3" method="post" action="{{route('about.store')}}" enctype="multipart/form-data" >
                                @csrf
                                @method('post')

                                <div class="col-12">
                                    <label for="image" class="form-label"> Header Image </label>
                                    <input class="form-control" type="file" name="image" id="image" placeholder="Enter header image " />
                                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                                </div>

                                <div class="col-12">
                                    <label for="alt" class="form-label"> Header Image Alt </label>
                                    <input class="form-control" type="text" name="alt" id="alt" placeholder="Enter header image alt " />
                                    <x-input-error :messages="$errors->get('alt')" class="mt-2" />
                                </div>

                                <div class="col-12">
                                    <label for="header" class="form-label"> Header </label>
                                    <input class="form-control" type="text" name="header" id="header" placeholder="Enter header image " />
                                    <x-input-error :messages="$errors->get('header')" class="mt-2" />
                                </div>

                                <div class="col-12">
                                    <label for="description" class="form-label"> Description </label>
                                    <textarea class="form-control summernote" name="description" id="editor" cols="30" rows="10"></textarea>
                                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                                </div>

                                <div class="col-12 text-center">
                                    <button class="btn all-btn-same px-4" formnovalidate="formnovalidate" type="submit">Create</button>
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
