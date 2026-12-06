@extends('admin.master')

@section('title')
    Event Details
@endsection

@section('content')

    <section class="my-5">
        <!--breadcrumb-->
        <div class="d-flex justify-content-between">
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">
                    <a href="{{ route('event.index') }}">Event</a>
                </div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Event Detail Page</li>
                        </ol>
                    </nav>
                </div>
            </div>
            @php
                $permissionData = json_decode(Auth::user()->permission, true);
            @endphp
            @if($permissionData && isset($permissionData['event_all']['events']['event_create']) && $permissionData['event_all']['events']['event_create'] == 'event_create')
                <div class="">
                    <a class="btn all-btn-same rounded-3" href="{{ route('event.create') }}">Add Event</a>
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
                        <div class="card-header fs-3 fw-bold">Event Detail Page</div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th> Event ID </th>
                                    <td>{{$event->id}}</td>
                                </tr>
                                <tr>
                                    <th> Event Create </th>
                                    <td>{{$event->created_at->setTimezone('Asia/Dhaka')->format('M d, Y, h:ia') }}</td>
                                </tr>
                                <tr>
                                    <th> Event Create </th>
                                    <td>{{$event->event_status }}</td>
                                </tr>
                                <tr>
                                    <th> Event Category Name </th>
                                    <td>{{$event->event_category->name}}</td>
                                </tr>
                                <tr>
                                    <th> Event Tags </th>
                                    <td>
                                        {{unserialize($event->tag)}},
                                    </td>
                                </tr>
                                <tr>
                                    <th> Event Date & Time </th>
                                    <td>
                                        @php
                                            use Carbon\Carbon;
                                        @endphp
                                        {{ Carbon::parse($event->date_time)->setTimezone('Asia/Dhaka')->format('M d, Y, h:ia') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th> Event Location </th>
                                    <td>{{$event->location}}</td>
                                </tr>
                                <tr>
                                    <th> Event Title </th>
                                    <td>
                                        {{$event->title}}
                                    </td>
                                </tr>
                                <tr>
                                    <th> Event Short Description </th>
                                    <td>
                                        <textarea name="short_description" id="editor1" cols="30" rows="10" >
                                            {{ $event->short_description }}
                                        </textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <th> Event Description </th>
                                    <td>
                                        <textarea name="short_description" id="editor" cols="30" rows="10">
                                            {{ $event->description }}
                                        </textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <th> Event Image </th>
                                    <td>
                                        <img class="img-fluid" src="{{ asset( $event->image ) }}" alt="{{$event->alt}}" style="height: 100px; width: 200px;" />
                                    </td>
                                </tr>
                                <tr>
                                    <th> Event Alt </th>
                                    <td>{{$event->alt}}</td>
                                </tr>
                                <tr>
                                    <th> Event Gallery Images </th>
                                    <td>
                                        <img class="img-fluid" src="{{ asset( $event->image ) }}" alt="{{$event->alt}}" style="height: 100px; width: 200px;" />
                                    </td>
                                </tr>
                                <tr>
                                    <th> Event Status</th>
                                    <td>
                                        {{$event->status}}
                                        @php
                                            $permissionData = json_decode(Auth::user()->permission, true);
                                        @endphp
                                        @if($permissionData && isset($permissionData['event_all']['events']['event_status']) && $permissionData['event_all']['events']['event_status'] == 'event_status')
                                            @if($event->status == 'Publish')
                                                <a href="{{ route('change.status.event', $event->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')"  class="btn btn-success">Change</a>
                                            @else($event->status == 'Draft')
                                                <a href="{{ route('change.status.event', $event->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">Change</a>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th> More Event Status</th>
                                    <td>
                                        {{$event->popular_status}}
                                        @php
                                            $permissionData = json_decode(Auth::user()->permission, true);
                                        @endphp
                                        @if($permissionData && isset($permissionData['event_all']['events']['event_popular_status']) && $permissionData['event_all']['events']['event_popular_status'] == 'event_popular_status')
                                            @if($event->popular_status == 'active')
                                                <a href="{{ route('change.status.popular.event', $event->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')"  class="btn btn-success">Change</a>
                                            @else($event->popular_status == 'inActive')
                                                <a href="{{ route('change.status.popular.event', $event->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">Change</a>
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
                                            @if($permissionData && isset($permissionData['event_all']['events']['event_edit']) && $permissionData['event_all']['events']['event_edit'] == 'event_edit')
                                                <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Edit">
                                                    <a href="{{route('event.edit', Crypt::encryptString($event->id) )}}" class="text-warning mx-2"><i class="fa fa-edit"></i></a>
                                                </span>
                                            @endif
                                            @if($permissionData && isset($permissionData['event_all']['events']['event_delete']) && $permissionData['event_all']['events']['event_delete'] == 'event_delete')
                                                <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Delete">
                                                    <form action="{{ route('event.destroy', $event->id )}}" method="post" id="deleteForm{{ $event->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="text-danger border-0 mx-2" type="button" onclick="return deleteAction('{{ $event->id }}', 'Are you sure to delete this event?', 'btn-danger')">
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
