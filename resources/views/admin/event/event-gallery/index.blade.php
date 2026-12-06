@extends('admin.master')

@section('title')
    Add Event Gallery Image
@endsection

@section('content')

    <section class="py-5">

        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-5">
            <div class="breadcrumb-title pe-3">
                <a href="{{ route('event-gallery.index') }}">Event Gallery Image</a>
            </div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Add New Event Gallery Image</li>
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
                        <h5 class="mb-0">Add New Event Gallery Image </h5>
                    </div>
                    <div class="card-body">
                        <div class="border p-3 ">
                            <form class="row g-3" method="post" action="{{route('event-gallery.store')}}" enctype="multipart/form-data">
                                @csrf
                                @method('post')

                                <div class="col-12 form-group">
                                    <label for="eventCategory" class="form-label"> Event Category </label>
                                    <select class="form-control select2 form-select" name="event_category_id" id="eventCategory" data-placeholder="Choose one event category" required>
                                        <option value="" selected>Choose one event category</option>
                                        @foreach($event_categories as $category)
                                            <option value="{{ $category->id }}" {{$category->event_gallery_id == $category->id ? 'selected' : ''}} >{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('event_category_id')" class="mt-2" />
                                </div>

                                <div class="col-12 form-group">
                                    <label for="event" class="form-label"> Event </label>
                                    <select class="form-control select2 form-select" name="event_id" id="event" data-placeholder="Choose one event" required>
                                        <option value="">Select Event</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('event_id')" class="mt-2" />
                                </div>

                                <div class="col-12">
                                    <label for="image" class="form-label"> Event Gallery Image </label>
                                    <input class="form-control" type="file" name="image" id="image" placeholder="Enter event gallery image" required />
                                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                                </div>

                                <div class="col-12">
                                    <label for="alt" class="form-label"> Event Gallery Image Alt </label>
                                    <input class="form-control" type="text" name="alt" id="alt" placeholder="Enter event gallery alt" required />
                                    <x-input-error :messages="$errors->get('alt')" class="mt-2" />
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
