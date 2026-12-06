@extends('admin.master')

@section('title')
    Event Gallery Image Details
@endsection

@section('content')

    <section class="my-5">
        <!--breadcrumb-->
        <div class="d-flex justify-content-between">
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">
                    <a href="{{ route('event-gallery.index') }}">Event Gallery Image</a>
                </div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Event Gallery Image Detail Page</li>
                        </ol>
                    </nav>
                </div>
            </div>
            @php
                $permissionData = json_decode(Auth::user()->permission, true);
            @endphp
            @if($permissionData && isset($permissionData['event_all']['event_gallery']['event_gallery_create']) && $permissionData['event_all']['event_gallery']['event_gallery_create'] == 'event_gallery_create')
                <div class="">
                    <a class="btn all-btn-same rounded-3" href="{{ route('event-gallery.create') }}">Add Event Gallery Image</a>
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
                        <div class="card-header fs-3 fw-bold">Event Gallery Image Detail Page</div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th> Event Gallery Image ID </th>
                                    <td>{{$event_gallery->id}}</td>
                                </tr>
                                <tr>
                                    <th> Event Category Name </th>
                                    <td>{{$event_gallery->event_category->name}}</td>
                                </tr>
                                <tr>
                                    <th> Event Title </th>
                                    <td>{{$event_gallery->event->title}}</td>
                                </tr>
                                <tr>
                                    <th> Event Date </th>
                                    <td>
                                        @php
                                            use Carbon\Carbon;
                                        @endphp
                                        {{ Carbon::parse($event_gallery->event->date_time)->setTimezone('Asia/Dhaka')->format('M d, Y, h:ia') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th> Event Gallery Image </th>
                                    <td>
                                        <img class="img-fluid m-2" src="{{ asset($event_gallery->image) }}" alt="{{ $event_gallery->alt }}" style="height: 100px; width: 150px;" />
                                    </td>
                                </tr>
                                <tr>
                                    <th> Event Gallery Image Alt </th>
                                    <td>{{$event_gallery->alt}}</td>
                                </tr>
                                <tr>
                                    <th> Category Status</th>
                                    <td>
                                        {{$event_gallery->status}}
                                        @php
                                            $permissionData = json_decode(Auth::user()->permission, true);
                                        @endphp
                                        @if($permissionData && isset($permissionData['event_all']['event_gallery']['event_gallery_status']) && $permissionData['event_all']['event_gallery']['event_gallery_status'] == 'event_gallery_status')
                                            @if($event_gallery->status == 'active')
                                                <a href="{{ route('change.status.event.gallery', $event_gallery->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')"  class="btn btn-success">Change</a>
                                            @else($event_gallery->status == 'inActive')
                                                <a href="{{ route('change.status.event.gallery', $event_gallery->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">Change</a>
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
                                            @if($permissionData && isset($permissionData['event_all']['event_gallery']['event_gallery_edit']) && $permissionData['event_all']['event_gallery']['event_gallery_edit'] == 'event_gallery_edit')
                                                <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Edit">
                                                    <a href="{{route('event-gallery.edit', Crypt::encryptString($event_gallery->id) )}}" class="text-warning mx-2"><i class="fa fa-edit"></i></a>
                                                </span>
                                            @endif
                                            @if($permissionData && isset($permissionData['event_all']['event_gallery']['event_gallery_delete']) && $permissionData['event_all']['event_gallery']['event_gallery_delete'] == 'event_gallery_delete')
                                                <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Delete">
                                                    <form action="{{ route('event-gallery.destroy', $event_gallery->id )}}" method="post" id="deleteForm{{ $event_gallery->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="text-danger border-0 mx-2" type="button" onclick="return deleteAction('{{ $event_gallery->id }}', 'Are you sure to delete this event gallery image?', 'btn-danger')">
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
