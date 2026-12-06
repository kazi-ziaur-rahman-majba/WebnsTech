@extends('admin.master')

@section('title')
    Gallery
@endsection

@section('content')

    <section class="py-5">
        <!--breadcrumb-->
        <div class="d-flex justify-content-between">
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                </div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Manage Gallery</li>
                        </ol>
                    </nav>
                </div>
            </div>
            @php
                $permissionData = json_decode(Auth::user()->permission, true);
            @endphp
            @if($permissionData && isset($permissionData['gallery_all']['gallery']['gallery_create']) && $permissionData['gallery_all']['gallery']['gallery_create'] == 'gallery_create')
                <div class="">
                    <a class="btn all-btn-same rounded-3" href="{{ route('gallery.create') }}">Add Gallery Image</a>
                </div>
            @endif
        </div>
        <!--end breadcrumb-->

        {{--        message--}}
        <p class="text-center text-muted">{{session('message')}}</p>

        <hr/>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered text-nowrap border-bottom w-100" id="file-datatable" style="width:100%">
                        <thead>
                        <tr>
                            <th> SL </th>
                            <th> Category Name </th>
                            <th> Gallery Image </th>
                            <th> Gallery Image Alt </th>
                            @php
                                $permissionData = json_decode(Auth::user()->permission, true);
                            @endphp
                            @if($permissionData && isset($permissionData['gallery_all']['gallery']['gallery_status']) && $permissionData['gallery_all']['gallery']['gallery_status'] == 'gallery_status')
                                <th> Gallery Status </th>
                            @endif
                            <th> Actions </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($galleries->sortByDesc('created_at') as $gallery)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$gallery->gallery_category->name}}</td>
                                <td>
                                    <img class="img-fluid" src="{{ asset( $gallery->image ) }}" alt="{{ $gallery->alt }}" style="height: 100px; width: auto;" />
                                </td>
                                <td>{{$gallery->alt}}</td>
                                @php
                                    $permissionData = json_decode(Auth::user()->permission, true);
                                @endphp
                                @if($permissionData && isset($permissionData['gallery_all']['gallery']['gallery_status']) && $permissionData['gallery_all']['gallery']['gallery_status'] == 'gallery_status')
                                <td>
                                    @if($gallery->status == 'active')
                                        <a href="{{ route('change.status.gallery', $gallery->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')" class="btn btn-success">Active</a>
                                    @else($gallery->status == 'inActive')
                                        <a href="{{ route('change.status.gallery', $gallery->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">InActive</a>
                                    @endif
                                </td>
                                @endif
                                <td>
                                    <div class="table-actions d-flex align-items-center gap-3 fs-6">
                                        @php
                                            $permissionData = json_decode(Auth::user()->permission, true);
                                        @endphp
                                        @if($permissionData && isset($permissionData['gallery_all']['gallery']['gallery_detail']) && $permissionData['gallery_all']['gallery']['gallery_detail'] == 'gallery_detail')
                                            <span class="d-inline-block ms-2" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="View">
                                                <a href="{{route('gallery.show', Crypt::encryptString($gallery->id))}}" class="text-primary mx-1"><i class="fa fa-eye"></i></a>
                                            </span>
                                        @endif
                                        @if($permissionData && isset($permissionData['gallery_all']['gallery']['gallery_edit']) && $permissionData['gallery_all']['gallery']['gallery_edit'] == 'gallery_edit')
                                            <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Edit">
                                                <a href="{{route('gallery.edit', Crypt::encryptString($gallery->id))}}" class="text-warning mx-1"><i class="fa fa-edit"></i></a>
                                            </span>
                                        @endif
                                        @if($permissionData && isset($permissionData['gallery_all']['gallery']['gallery_delete']) && $permissionData['gallery_all']['gallery']['gallery_delete'] == 'gallery_delete')
                                            <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Delete">
                                                <form action="{{ route('gallery.destroy', $gallery->id )}}" method="post" id="deleteForm{{ $gallery->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="text-danger border-0" type="button" onclick="return deleteAction('{{ $gallery->id }}', 'Are you sure to delete this category?', 'btn-danger')">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </section>

@endsection
