@extends('admin.master')

@section('title')
    Multiple Popup Details
@endsection

@section('content')

    <section class="py-5">
        <!--breadcrumb-->
        <div class="d-flex justify-content-between">
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">
                    <a href="{{ route('multiple-pop-up.index') }}">Multiple Popup</a>
                </div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Multiple Popup Detail Page</li>
                        </ol>
                    </nav>
                </div>
            </div>
            @php
                $permissionData = json_decode(Auth::user()->permission, true);
            @endphp
            @if($permissionData && isset($permissionData['popups_all']['multiple_popup']['multiple_popup_create']) && $permissionData['popups_all']['multiple_popup']['multiple_popup_create'] == 'multiple_popup_create')
                <div class="">
                    <a class="btn all-btn-same rounded-3" href="{{ route('multiple-pop-up.create') }}">Add Multiple Popup</a>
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
                        <div class="card-header fs-3 fw-bold">Multiple Popup Details Page</div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th> Multiple Popup Create Date </th>
                                    <td>
                                        {{ $pop_multiple->created_at->setTimezone('Asia/Dhaka')->format('M d, Y, h:ia') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th> Multiple Popup Id </th>
                                    <td>{{$pop_multiple->id}}</td>
                                </tr>
                                {{--                                @endif--}}
                                <tr>
                                    <th> Campaign </th>
                                    <td>{{$pop_multiple->pop_category->name}}</td>
                                </tr>
                                <tr>
                                    <th> Multiple Popup Image </th>
                                    <td>
                                        <img class="img-fluid my-2" src="{{ asset($pop_multiple->image) }}" alt="{{ $pop_multiple->alt }}" style="height: 60px; width: auto;" />
                                    </td>
                                </tr>
                                <tr>
                                    <th> Multiple Popup Image Alt </th>
                                    <td>{{$pop_multiple->alt}}</td>
                                </tr>
                                @if($pop_multiple->btn_name)
                                    <tr>
                                        <th> Multiple Popup Button Name </th>
                                        <td>{{$pop_multiple->btn_name}}</td>
                                    </tr>
                                @endif
                                @if($pop_multiple->slug)
                                    <tr>
                                        <th> Multiple Popup Button Link </th>
                                        <td>{{$pop_multiple->slug}}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <th> Multiple Popup Status</th>
                                    <td>
                                        {{$pop_multiple->status}}
                                        @php
                                            $permissionData = json_decode(Auth::user()->permission, true);
                                        @endphp
                                        @if($permissionData && isset($permissionData['popups_all']['multiple_popup']['multiple_popup_status']) && $permissionData['popups_all']['multiple_popup']['multiple_popup_status'] == 'multiple_popup_status')
                                            @if($pop_multiple->status == 'Publish')
                                                <a href="{{ route('change.status.pop-up.multiple', $pop_multiple->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')" class="btn all-btn-same">Change</a>
                                            @else($pop_multiple->status == 'Draft')
                                                <a href="{{ route('change.status.pop-up.multiple', $pop_multiple->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">Change</a>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th> Multiple Popup First Slider Status</th>
                                    <td>
                                        {{$pop_multiple->first_status}}
                                        @php
                                            $permissionData = json_decode(Auth::user()->permission, true);
                                        @endphp
                                        @if($permissionData && isset($permissionData['popups_all']['multiple_popup']['multiple_popup_first_status']) && $permissionData['popups_all']['multiple_popup']['multiple_popup_first_status'] == 'multiple_popup_first_status')
                                            @if($pop_multiple->first_status == 'active')
                                                <a href="{{ route('change.status.pop-up.first.multiple', $pop_multiple->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')" class="btn all-btn-same">Change</a>
                                            @else($pop_multiple->first_status == 'Off')
                                                <a href="{{ route('change.status.pop-up.first.multiple', $pop_multiple->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">Change</a>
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
                                            @if($permissionData && isset($permissionData['popups_all']['multiple_popup']['multiple_popup_edit']) && $permissionData['popups_all']['multiple_popup']['multiple_popup_edit'] == 'multiple_popup_edit')
                                                <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Edit">
                                                    <a href="{{route('multiple-pop-up.edit', Crypt::encryptString($pop_multiple->id) )}}" class="text-warning mx-2"><i class="fa fa-edit"></i></a>
                                                </span>
                                            @endif
                                            @if($permissionData && isset($permissionData['popups_all']['multiple_popup']['multiple_popup_delete']) && $permissionData['popups_all']['multiple_popup']['multiple_popup_delete'] == 'multiple_popup_delete')
                                                <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Delete">
                                                    <form action="{{ route('multiple-pop-up.destroy', $pop_multiple->id )}}" method="post" enctype="multipart/form-data" id="deleteForm{{ $pop_multiple->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="text-danger border-0 mx-2" type="submit" onclick="return deleteAction('{{ $pop_multiple->id }}', 'Are you sure to delete this popup?', 'btn-danger')">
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
