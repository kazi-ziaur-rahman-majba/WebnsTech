@extends('admin.master')

@section('title')
    Demo Request Messages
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
                            <li class="breadcrumb-item active" aria-current="page">Manage Demo Request Messages</li>
                        </ol>
                    </nav>
                </div>
            </div>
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
                            <th> Create Time </th>
                            <th> Full Name </th>
                            <th> Company Name </th>
                            <th> Product </th>
                            @php
                                $permissionData = json_decode(Auth::user()->permission, true);
                            @endphp
                            @if($permissionData && isset($permissionData['query_all']['demo_request_all']['demo_request_status']) && $permissionData['query_all']['demo_request_all']['demo_request_status'] == 'demo_request_status')
                                <th> Status </th>
                            @endif
                            <th> Actions </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($demo_requests->sortByDesc('created_at') as $demo_request)
                            <tr>
                                <td>
                                    {{$loop->iteration}}
                                </td>
                                <td>
                                    {{$demo_request->created_at->setTimezone('Asia/Dhaka')->format('M d, Y, h:ia')}}
                                </td>
                                <td>
                                    {{$demo_request->full_name}}
                                </td>
                                <td>
                                    {{$demo_request->company_name}}
                                </td>
                                <td>
                                    {{$demo_request->choose_product}}
                                </td>
                                @php
                                    $permissionData = json_decode(Auth::user()->permission, true);
                                @endphp
                                @if($permissionData && isset($permissionData['query_all']['demo_request_all']['demo_request_status']) && $permissionData['query_all']['demo_request_all']['demo_request_status'] == 'demo_request_status')
                                    <td>
                                        @if($demo_request->status == 'Read')
                                            <a href="{{ route('demo-request.change.status', $demo_request->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')" class="btn btn-success">Read</a>
                                        @elseif($demo_request->status == 'UnRead')
                                            <a href="{{ route('demo-request.change.status', $demo_request->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">UnRead</a>
                                        @endif

                                    </td>
                                @endif
                                <td>
                                    <div class="table-actions d-flex align-items-center gap-3 fs-6">
                                        @php
                                            $permissionData = json_decode(Auth::user()->permission, true);
                                        @endphp
                                        @if($permissionData && isset($permissionData['query_all']['demo_request_all']['demo_request_detail']) && $permissionData['query_all']['demo_request_all']['demo_request_detail'] == 'demo_request_detail')
                                            <span class="d-inline-block ms-2" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="View">
                                                <a href="{{route('demo-request.show', Crypt::encryptString($demo_request->id))}}" class="text-primary mx-1"><i class="fa fa-eye"></i></a>
                                            </span>
                                        @endif
                                        @if($permissionData && isset($permissionData['query_all']['demo_request_all']['demo_request_delete']) && $permissionData['query_all']['demo_request_all']['demo_request_delete'] == 'demo_request_delete')
                                            <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Delete">
                                                <form action="{{ route('demo-request.destroy', $demo_request->id )}}" method="post" id="deleteForm{{ $demo_request->id }}">
                                                    @csrf

                                                    <button class="text-danger border-0" type="submit" onclick="return deleteAction('{{ $demo_request->id }}', 'Are you sure to delete this contact message?', 'btn-danger')">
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
