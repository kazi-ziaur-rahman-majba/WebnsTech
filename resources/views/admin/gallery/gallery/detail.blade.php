@extends('admin.master')

@section('title')
    Gallery Details
@endsection

@section('content')

    <section class="my-5">
        <!--breadcrumb-->
        <div class="d-flex justify-content-between">
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">
                    <a href="{{ route('gallery.index') }}">Gallery</a>
                </div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Gallery Detail Page</li>
                        </ol>
                    </nav>
                </div>
            </div>
            @php
                $permissionData = json_decode(Auth::user()->permission, true);
            @endphp
            @if($permissionData && isset($permissionData['gallery_all']['gallery']['gallery_create']) && $permissionData['gallery_all']['gallery']['gallery_create'] == 'gallery_create')
                <div class="">
                    <a class="btn all-btn-same rounded-3" href="{{ route('gallery.create') }}">Add Gallery</a>
                </div>
            @endif
        </div>
        <!--end breadcrumb-->

        {{--        message--}}
        <p class="text-center text-muted">{{session('message')}}</p>

        <hr/>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header fs-3 fw-bold">Gallery Detail Page</div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th> Gallery ID </th>
                                    <td>{{$gallery->id}}</td>
                                </tr>
                                <tr>
                                    <th> Gallery Category Name </th>
                                    <td>{{$gallery->gallery_category->name}}</td>
                                </tr>
                                <tr>
                                    <th> Gallery Image </th>
                                    <td>
                                        <img class="img-fluid" src="{{ asset( $gallery->image ) }}" alt="{{$gallery->alt}}" style="height: 100px; width: 200px;" />
                                    </td>
                                </tr>
                                <tr>
                                    <th> Gallery Alt </th>
                                    <td>{{$gallery->alt}}</td>
                                </tr>
                                <tr>
                                    <th> Gallery Status</th>
                                    <td>
                                        {{$gallery->status}}
                                        @php
                                            $permissionData = json_decode(Auth::user()->permission, true);
                                        @endphp
                                        @if($permissionData && isset($permissionData['gallery_all']['gallery']['gallery_status']) && $permissionData['gallery_all']['gallery']['gallery_status'] == 'gallery_status')
                                            @if($gallery->status == 'active')
                                                <a href="{{ route('change.status.gallery', $gallery->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')"  class="btn btn-success">Change</a>
                                            @else($gallery->status == 'inActive')
                                                <a href="{{ route('change.status.gallery', $gallery->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">Change</a>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Action</th>
                                    <td>
                                        <div class="d-flex">
                                            @php
                                                $permissionData = json_decode(Auth::user()->permission, true);
                                            @endphp
                                            @if($permissionData && isset($permissionData['gallery_all']['gallery']['gallery_edit']) && $permissionData['gallery_all']['gallery']['gallery_edit'] == 'gallery_edit')
                                                <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Edit">
                                                    <a href="{{route('gallery.edit', Crypt::encryptString($gallery->id) )}}" class="text-warning mx-2"><i class="fa fa-edit"></i></a>
                                                </span>
                                            @endif
                                            @if($permissionData && isset($permissionData['gallery_all']['gallery']['gallery_delete']) && $permissionData['gallery_all']['gallery']['gallery_delete'] == 'gallery_delete')
                                                <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Delete">
                                                    <form action="{{ route('gallery.destroy', $gallery->id )}}" method="post" id="deleteForm{{ $gallery->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="text-danger border-0 mx-2" type="button" onclick="return deleteAction('{{ $gallery->id }}', 'Are you sure to delete this category?', 'btn-danger')">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
