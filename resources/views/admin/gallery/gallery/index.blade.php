@extends('admin.master')

@section('title')
    Add Gallery Image
@endsection

@section('content')

    <section class="py-5">

        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-5">
            <div class="breadcrumb-title pe-3">
                <a href="{{ route('gallery.index') }}">Gallery Image</a>
            </div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Add New Gallery Image</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

{{--                message--}}
        <p class="text-center text-primary">{{session('message')}}</p>

        <hr>
        <!-- Create Category Form-->
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card">
                    <div class="card-header py-3 bg-transparent">
                        <h5 class="mb-0">Add New Gallery Image </h5>
                    </div>
                    <div class="card-body">
                        <div class="border p-3 ">
                            <form class="row g-3" method="post" action="{{route('gallery.store')}}" enctype="multipart/form-data">
                                @csrf
                                @method('post')

                                <div class="col-12 form-group">
                                    <label for="gallery_category_id" class="form-label"> Gallery Category </label>
                                    <select class="form-control select2 form-select" name="gallery_category_id" id="gallery_category_id" >
                                        <option value="" selected > Select Gallery Category </option>
                                        @foreach($gallery_categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label for="image" class="form-label"> Gallery Image </label>
                                    <input class="form-control" type="file" name="image" id="image" placeholder="Enter gallery image" required />
                                </div>

                                <div class="col-12">
                                    <label for="alt" class="form-label"> Gallery Image Alt</label>
                                    <input class="form-control" type="text" name="alt" id="alt" placeholder="Enter gallery image alt" required />
                                </div>

                                <div class="col-12 text-center">
                                    <button class="btn all-btn-same px-4" type="submit">Create</button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

@endsection
