@extends('admin.master')

@section('title')
    Popup Campaign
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
                            <li class="breadcrumb-item active" aria-current="page">Manage Popup Campaign</li>
                        </ol>
                    </nav>
                </div>
            </div>
            @php
                $permissionData = json_decode(Auth::user()->permission, true);
            @endphp
            @if($permissionData && isset($permissionData['popups_all']['campaign']['campaign_create']) && $permissionData['popups_all']['campaign']['campaign_create'] == 'campaign_create')
                <div class="">
                    <a class="btn all-btn-same rounded-3" href="{{ route('pop-up-category.create') }}">Add Popup Campaign</a>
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
                            <th> Campaign Create Time </th>
                            <th> Campaign ID </th>
                            <th> Campaign Name </th>
                            @php
                                $permissionData = json_decode(Auth::user()->permission, true);
                            @endphp
                            @if($permissionData && isset($permissionData['popups_all']['campaign']['campaign_status']) && $permissionData['popups_all']['campaign']['campaign_status'] == 'campaign_status')
                                <th> Status </th>
                            @endif
                            <th> Actions </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($pop_categories->sortByDesc('created_at') as $category)
                            <tr>
                                <td>
                                    {{$loop->iteration}}
                                </td>
                                <td>
                                    {{ $category->created_at->setTimezone('Asia/Dhaka')->format('M d, Y, h:ia') }}
                                </td>
                                <td>

                                    {{$category->id}}
                                </td>
                                <td>
                                    {{$category->name}}
                                </td>
                                @php
                                    $permissionData = json_decode(Auth::user()->permission, true);
                                @endphp
                                @if($permissionData && isset($permissionData['popups_all']['campaign']['campaign_status']) && $permissionData['popups_all']['campaign']['campaign_status'] == 'campaign_status')
                                    <td>
                                        @if($category->status == 'active')
                                            <a href="{{ route('change.status.pop.category', $category->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')" class="btn all-btn-same">Active</a>
                                        @else($category->status == 'inActive')
                                            <a href="{{ route('change.status.pop.category', $category->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">InActive</a>
                                        @endif
                                    </td>
                                @endif
                                <td>
                                    <div class="table-actions d-flex align-items-center gap-3 fs-6">
                                        @php
                                            $permissionData = json_decode(Auth::user()->permission, true);
                                        @endphp
                                        @if($permissionData && isset($permissionData['popups_all']['campaign']['campaign_detail']) && $permissionData['popups_all']['campaign']['campaign_detail'] == 'campaign_detail')
                                            <span class="d-inline-block ms-2" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="View">
                                                <a href="{{route('pop-up-category.show', Crypt::encryptString($category->id) )}}" class="text-primary mx-1"><i class="fa fa-eye"></i></a>
                                            </span>
                                        @endif
                                        @if($permissionData && isset($permissionData['popups_all']['campaign']['campaign_edit']) && $permissionData['popups_all']['campaign']['campaign_edit'] == 'campaign_edit')
                                            <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Edit">
                                                <a href="{{route('pop-up-category.edit', Crypt::encryptString($category->id) )}}" class="text-warning mx-1"><i class="fa fa-edit"></i></a>
                                            </span>
                                        @endif
                                        @if($permissionData && isset($permissionData['popups_all']['campaign']['campaign_delete']) && $permissionData['popups_all']['campaign']['campaign_delete'] == 'campaign_delete')
                                            <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Delete">
                                                <form action="{{ route('pop-up-category.destroy', $category->id )}}" method="post" enctype="multipart/form-data" id="deleteForm{{ $category->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="text-danger border-0" type="submit" onclick="return deleteAction('{{ $category->id }}', 'Are you sure to delete this campaign?', 'btn-danger')">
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
