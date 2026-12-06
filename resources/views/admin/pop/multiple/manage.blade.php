@extends('admin.master')

@section('title')
    Multiple Popup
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
                            <li class="breadcrumb-item active" aria-current="page">Manage Multiple Popup</li>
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
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered text-nowrap border-bottom w-100" id="file-datatable" style="width:100%">
                        <thead>
                        <tr>
                            <th> SL </th>
                            <th> Create Time </th>
                            <th> Campaign Name </th>
                            <th> Multiple Popup Image </th>
                            @php
                                $permissionData = json_decode(Auth::user()->permission, true);
                            @endphp
                            @if($permissionData && isset($permissionData['popups_all']['multiple_popup']['multiple_popup_status']) && $permissionData['popups_all']['multiple_popup']['multiple_popup_status'] == 'multiple_popup_status')
                                <th> Status </th>
                            @endif
                            @if($permissionData && isset($permissionData['popups_all']['multiple_popup']['multiple_popup_first_status']) && $permissionData['popups_all']['multiple_popup']['multiple_popup_first_status'] == 'multiple_popup_first_status')
                                <th> First Slide Status </th>
                            @endif
                            <th> Actions </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($pop_multiples as $pop)
                            <tr>
                                <td>
                                    {{$loop->iteration}}
                                </td>
                                <td>
                                    {{ $pop->created_at->setTimezone('Asia/Dhaka')->format('M d, Y, h:ia') }}
                                </td>
                                <td>
                                    {{$pop->pop_category->name}}
                                </td>
                                <td>
                                    <img class="img-fluid" src="{{ asset( $pop->image) }}" alt="{{ $pop->alt }}" style="height: 50px; width: auto;" />
                                </td>
                                @php
                                    $permissionData = json_decode(Auth::user()->permission, true);
                                @endphp
                                @if($permissionData && isset($permissionData['popups_all']['multiple_popup']['multiple_popup_status']) && $permissionData['popups_all']['multiple_popup']['multiple_popup_status'] == 'multiple_popup_status')
                                    <td>
                                        @if($pop->status == 'Publish')
                                        <a href="{{ route('change.status.pop-up.multiple', $pop->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')" class="btn all-btn-same">Publish</a>
                                        @else($pop->status == 'Draft')
                                        <a href="{{ route('change.status.pop-up.multiple', $pop->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">Draft</a>
                                        @endif
                                    </td>
                                @endif
                                @if($permissionData && isset($permissionData['popups_all']['multiple_popup']['multiple_popup_first_status']) && $permissionData['popups_all']['multiple_popup']['multiple_popup_first_status'] == 'multiple_popup_first_status')
                                    <td>
                                        @if($pop->first_status == 'active')
                                            <a href="{{ route('change.status.pop-up.first.multiple', $pop->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')" class="btn all-btn-same">On</a>
                                        @else($pop->first_status == 'Off')
                                            <a href="{{ route('change.status.pop-up.first.multiple', $pop->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">Off</a>
                                        @endif
                                    </td>
                                @endif
                                <td>
                                    <div class="table-actions d-flex align-items-center gap-3 fs-6">
                                        @php
                                            $permissionData = json_decode(Auth::user()->permission, true);
                                        @endphp
                                        @if($permissionData && isset($permissionData['popups_all']['multiple_popup']['multiple_popup_detail']) && $permissionData['popups_all']['multiple_popup']['multiple_popup_detail'] == 'multiple_popup_detail')
                                            <span class="d-inline-block ms-2" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="View">
                                                <a href="{{route('multiple-pop-up.show', Crypt::encryptString($pop->id) )}}" class="text-primary mx-1"><i class="fa fa-eye"></i></a>
                                            </span>
                                        @endif
                                        @if($permissionData && isset($permissionData['popups_all']['multiple_popup']['multiple_popup_edit']) && $permissionData['popups_all']['multiple_popup']['multiple_popup_edit'] == 'multiple_popup_edit')
                                            <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Edit">
                                                <a href="{{route('multiple-pop-up.edit', Crypt::encryptString($pop->id) )}}" class="text-warning mx-1"><i class="fa fa-edit"></i></a>
                                            </span>
                                        @endif
                                        @if($permissionData && isset($permissionData['popups_all']['multiple_popup']['multiple_popup_delete']) && $permissionData['popups_all']['multiple_popup']['multiple_popup_delete'] == 'multiple_popup_delete')
                                            <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Delete">
                                                <form action="{{ route('multiple-pop-up.destroy', $pop->id )}}" method="post" enctype="multipart/form-data" id="deleteForm{{ $pop->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="text-danger border-0" type="submit" onclick="return deleteAction('{{ $pop->id }}', 'Are you sure to delete this popup?', 'btn-danger')">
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
