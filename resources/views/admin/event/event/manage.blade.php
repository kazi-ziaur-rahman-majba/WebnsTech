@extends('admin.master')

@section('title')
    Event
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
                            <li class="breadcrumb-item active" aria-current="page">Manage Event</li>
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
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered text-nowrap border-bottom w-100" id="file-datatable" style="width:100%">
                        <thead>
                        <tr>
                            <th> SL </th>
                            <th> Category Name </th>
                            <th> Event Title </th>
                            <th> Event Image </th>
                            @php
                                $permissionData = json_decode(Auth::user()->permission, true);
                            @endphp
                            @if($permissionData && isset($permissionData['event_all']['events']['event_status']) && $permissionData['event_all']['events']['event_status'] == 'event_status')
                                <th> Event Status </th>
                            @endif
                            @if($permissionData && isset($permissionData['event_all']['events']['event_popular_status']) && $permissionData['event_all']['events']['event_popular_status'] == 'event_popular_status')
                                <th> More Events Status </th>
                            @endif
                            <th> Actions </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($events->sortByDesc('created_at') as $event)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>
                                    {{$event->event_category->name}}
                                </td>
                                <td>{{$event->title}}</td>
                                <td>
                                    <img class="img-fluid" src="{{ asset( $event->image ) }}" alt="{{ $event->alt }}" style="height: 100px; width: auto;" />
                                </td>
                                @php
                                    $permissionData = json_decode(Auth::user()->permission, true);
                                @endphp
                                @if($permissionData && isset($permissionData['event_all']['events']['event_status']) && $permissionData['event_all']['events']['event_status'] == 'event_status')
                                    <td>
                                        @if($event->status == 'Publish')
                                            <a href="{{ route('change.status.event', $event->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')" class="btn btn-success">Publish</a>
                                        @else($event->status == 'Draft')
                                            <a href="{{ route('change.status.event', $event->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">Draft</a>
                                        @endif
                                    </td>
                                @endif
                                @if($permissionData && isset($permissionData['event_all']['events']['event_popular_status']) && $permissionData['event_all']['events']['event_popular_status'] == 'event_popular_status')
                                    <td>
                                        @if($event->popular_status == 'active')
                                            <a href="{{ route('change.status.popular.event', $event->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')" class="btn btn-success">Active</a>
                                        @else($event->popular_status == 'inActive')
                                            <a href="{{ route('change.status.popular.event', $event->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">InActive</a>
                                        @endif
                                    </td>
                                @endif
                                <td>
                                    <div class="table-actions d-flex align-items-center gap-3 fs-6">
                                        @php
                                            $permissionData = json_decode(Auth::user()->permission, true);
                                        @endphp
                                        @if($permissionData && isset($permissionData['event_all']['events']['event_detail']) && $permissionData['event_all']['events']['event_detail'] == 'event_detail')
                                            <span class="d-inline-block ms-2" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="View">
                                                <a href="{{route('event.show', Crypt::encryptString($event->id))}}" class="text-primary mx-1"><i class="fa fa-eye"></i></a>
                                            </span>
                                        @endif
                                        @if($permissionData && isset($permissionData['event_all']['events']['event_edit']) && $permissionData['event_all']['events']['event_edit'] == 'event_edit')
                                            <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Edit">
                                                <a href="{{route('event.edit', Crypt::encryptString($event->id))}}" class="text-warning mx-1"><i class="fa fa-edit"></i></a>
                                            </span>
                                        @endif
                                        @if($permissionData && isset($permissionData['event_all']['events']['event_delete']) && $permissionData['event_all']['events']['event_delete'] == 'event_delete')
                                            <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Delete">
                                                <form action="{{ route('event.destroy', $event->id )}}" method="post" id="deleteForm{{ $event->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="text-danger border-0" type="button" onclick="return deleteAction('{{ $event->id }}', 'Are you sure to delete this category?', 'btn-danger')">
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
