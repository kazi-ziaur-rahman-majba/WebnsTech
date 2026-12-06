@extends('admin.master')

@section('title')
    Edit Single Popup
@endsection

@section('content')

    <section class="py-5">

        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">
                <a href="{{ route('pop-up.index') }}">Single Popup</a>
            </div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Single Popup</li>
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
                        <h5 class="mb-0">Edit Single Popup >> ID {{ $pop_up->id }} </h5>
                    </div>
                    <div class="card-body">
                        <div class="border p-3 ">
                            <form class="row g-3" method="post" action="{{route('pop-up.update', Crypt::encryptString($pop_up->id) )}}" enctype="multipart/form-data">
                                @csrf
                                @method('patch')

                                <div class="col-12 form-group">
                                    <label for="pop_category_id" class="form-label"> Campaign </label>
                                    <select class="form-control select2 form-select" name="pop_category_id" data-placeholder="Choose popup campaign" required>
                                        <option value="" >Choose one campaign</option>
                                        @foreach($pop_categories as $category)
                                            <option value="{{ $category->id }}" {{$category->id == $pop_up->pop_category_id ? 'selected' : ''}}>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('pop_category_id')" class="mt-2" />
                                </div>

                                <div class="col-12">
                                    <label for="image" class="form-label"> Single Popup Image </label>
                                    <input class="form-control" type="file" name="image" id="image" placeholder="Enter single popup image " />
                                    @if($pop_up->image)
                                        <img class="p-2" src="{{ asset( $pop_up->image ) }}" alt="" style="height: 100px;" width="auto;">
                                    @endif
                                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                                </div>

                                <div class="col-12">
                                    <label for="alt" class="form-label"> Single Popup Image Alt </label>
                                    <input class="form-control" type="text" name="alt" id="alt" value="{{ $pop_up->alt }}" placeholder="Enter single popup image alt text " required />
                                    <x-input-error :messages="$errors->get('alt')" class="mt-2" />
                                </div>

                                <div class="col-12">
                                    <label for="btn_name" class="form-label"> Single Popup Button Name </label>
                                    <input class="form-control" type="text" name="btn_name" id="btn_name" value="{{ $pop_up->btn_name }}" placeholder="Enter single popup button name" />
                                    <x-input-error :messages="$errors->get('btn_name')" class="mt-2" />
                                </div>

                                <div class="col-12">
                                    <label for="slug" class="form-label"> Single Popup Button Link </label>
                                    <input class="form-control" type="text" name="slug" id="slug" value="{{ $pop_up->slug }}" placeholder="Enter single popup button link" />
                                    <x-input-error :messages="$errors->get('slug')" class="mt-2" />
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
