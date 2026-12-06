@extends('admin.master')

@section('title')
    Popup Campaign Details
@endsection

@section('content')

    <section class="my-5">
        <!--breadcrumb-->
        <div class="d-flex justify-content-between">
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">
                    <a href="{{ route('pop-up-category.index') }}">Popup Campaign</a>
                </div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Popup Campaign Detail Page</li>
                        </ol>
                    </nav>
                </div>
            </div>
            @php
                $permissionData = json_decode(Auth::user()->permission, true);
            @endphp
            @if($permissionData && isset($permissionData['popups_all']['campaign']['campaign_create']) && $permissionData['popups_all']['campaign']['campaign_create'] == 'campaign_create')
                <div class="">
                    <a class="btn all-btn-same rounded-3" href="{{ route('pop-up-category.create') }}">FAQ Add Popup Campaign</a>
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
                        <div class="card-header fs-3 fw-bold">Popup Campaign Detail Page</div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th> Campaign ID </th>
                                    <td>{{$pop_category->id}}</td>
                                </tr>
                                <tr>
                                    <th> Campaign Create Time </th>
                                    <td>
                                        {{ $pop_category->created_at->setTimezone('Asia/Dhaka')->format('M d, Y, h:ia') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th> Campaign Name </th>
                                    <td>{{$pop_category->name}}</td>
                                </tr>
                                <tr>
                                    <th> Status</th>
                                    <td>
                                        {{$pop_category->status}}
                                        @php
                                            $permissionData = json_decode(Auth::user()->permission, true);
                                        @endphp
                                        @if($permissionData && isset($permissionData['popups_all']['campaign']['campaign_status']) && $permissionData['popups_all']['campaign']['campaign_status'] == 'campaign_status')
                                            @if($pop_category->status == 'active')
                                                <a href="{{ route('change.status.pop.category', $pop_category->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')"  class="btn btn-success">Change</a>
                                            @else($pop_category->status == 'inActive')
                                                <a href="{{ route('change.status.pop.category', $pop_category->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">Change</a>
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
                                            @if($permissionData && isset($permissionData['popups_all']['campaign']['campaign_edit']) && $permissionData['popups_all']['campaign']['campaign_edit'] == 'campaign_edit')
                                                <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Edit">
                                                    <a href="{{route('pop-up-category.edit', Crypt::encryptString($pop_category->id) )}}" class="text-warning mx-2"><i class="fa fa-edit"></i></a>
                                                </span>
                                            @endif
                                            @if($permissionData && isset($permissionData['popups_all']['campaign']['campaign_delete']) && $permissionData['popups_all']['campaign']['campaign_delete'] == 'campaign_delete')
                                                <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Delete">
                                                    <form action="{{ route('pop-up-category.destroy', $pop_category->id )}}" method="post" id="deleteForm{{ $pop_category->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="text-danger border-0 mx-2" type="button" onclick="return deleteAction('{{ $pop_category->id }}', 'Are you sure to delete this campaign?', 'btn-danger')">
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
