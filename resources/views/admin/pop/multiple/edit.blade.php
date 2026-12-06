@extends('admin.master')

@section('title')
    Edit Multiple Popup
@endsection

@section('content')

    <section class="py-5">

        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">
                <a href="{{ route('multiple-pop-up.index') }}">Multiple Popup</a>
            </div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Multiple Popup</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        {{--        message--}}
        <p class="text-center text-primary">{{session('message')}}</p>

        <hr/>

        <!-- edit Multiple Popup Form-->
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card">
                    <div class="card-header py-3 bg-transparent">
                        <h5 class="mb-0">Edit Multiple Popup >> ID {{ $pop_multiple->id }} </h5>
                    </div>
                    <div class="card-body">
                        <div class="border p-3 ">
                            <form class="row g-3" method="post" action="{{route('multiple-pop-up.update', Crypt::encryptString($pop_multiple->id) )}}" enctype="multipart/form-data">
                                @csrf
                                @method('patch')

                                <div class="col-12 form-group">
                                    <label for="pop_category_id" class="form-label"> Campaign </label>
                                    <select class="form-control select2 form-select" name="pop_category_id" data-placeholder="Choose popup campaign" required>
                                        <option value="" >Choose one campaign</option>
                                        @foreach($pop_categories as $category)
                                            <option value="{{ $category->id }}" {{$category->id == $pop_multiple->pop_category_id ? 'selected' : ''}}>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('pop_category_id')" class="mt-2" />
                                </div>

                                <div class="col-12">
                                    <label for="image" class="form-label"> Multiple Popup Image </label>
                                    <input class="form-control" type="file" name="image" id="image" placeholder="Enter multiple popup image " />
                                    @if($pop_multiple->image)
                                        <img class="p-2" src="{{ asset( $pop_multiple->image ) }}" alt="" style="height: 100px;" width="auto;">
                                    @endif
                                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                                </div>

                                <div class="col-12">
                                    <label for="alt" class="form-label"> Multiple Popup Image Alt </label>
                                    <input class="form-control" type="text" name="alt" id="alt" value="{{ $pop_multiple->alt }}" placeholder="Enter multiple popup image alt text " required />
                                    <x-input-error :messages="$errors->get('alt')" class="mt-2" />
                                </div>

                                <div class="col-12">
                                    <label for="btn_name" class="form-label"> Multiple Popup Button Name </label>
                                    <input class="form-control" type="text" name="btn_name" id="btn_name" value="{{ $pop_multiple->btn_name }}" placeholder="Enter multiple popup button name" />
                                    <x-input-error :messages="$errors->get('btn_name')" class="mt-2" />
                                </div>

                                <div class="col-12">
                                    <label for="slug" class="form-label"> Multiple Popup Button Link </label>
                                    <input class="form-control" type="text" name="slug" id="slug" value="{{ $pop_multiple->slug }}" placeholder="Enter multiple popup button link" />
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
