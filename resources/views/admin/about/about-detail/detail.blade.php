@extends('admin.master')

@section('title')
    About Details
@endsection

@section('content')

    <section class="py-5">
        <!--breadcrumb-->
        <div class="d-flex justify-content-between">
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">
                    <a href="{{ route('admin-faq.index') }}">About</a>
                </div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">About Detail Page</li>
                        </ol>
                    </nav>
                </div>
            </div>
            @php
                $permissionData = json_decode(Auth::user()->permission, true);
            @endphp
            @if($permissionData && isset($permissionData['abouts_all']['about_details_all']['about_create']) && $permissionData['abouts_all']['about_details_all']['about_create'] == 'about_create')
                <div class="">
                    <a class="btn all-btn-same rounded-3" href="{{ route('about.create') }}">Add About Section</a>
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
                        <div class="card-header fs-3 fw-bold">About Details Page</div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th> About Created </th>
                                    <td>
                                        {{ $about_detail->created_at->setTimezone('Asia/Dhaka')->format('M d, Y, h:ia') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th> Header Image </th>
                                    <td>
                                        @if($about_detail->image)
                                            <img src="{{ asset($about_detail->image) }}" alt="{{ $about_detail->alt }}" class="img-fluid" style="height: 100px; width: auto;">
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th> Header Image Alt </th>
                                    <td>
                                        @if($about_detail->alt)
                                            {{$about_detail->alt}}
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th> Header </th>
                                    <td>
                                        @if($about_detail->header)
                                            {{$about_detail->header}}
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th> Description </th>
                                    <td>
                                        @if($about_detail->description)
                                            {!! $about_detail->description !!}
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th> About Status</th>
                                    <td>
                                        {{$about_detail->status}}
                                        @php
                                            $permissionData = json_decode(Auth::user()->permission, true);
                                        @endphp
                                        @if($permissionData && isset($permissionData['abouts_all']['about_details_all']['about_status']) && $permissionData['abouts_all']['about_details_all']['about_status'] == 'about_status')
                                            @if($about_detail->status == 'Publish')
                                                <a href="{{ route('change.status.about.status', $about_detail->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')" class="btn btn-success">Change</a>
                                            @else($about_detail->status == 'Draft')
                                                <a href="{{ route('change.status.about.status', $about_detail->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">Change</a>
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
                                            @if($permissionData && isset($permissionData['abouts_all']['about_details_all']['about_edit']) && $permissionData['abouts_all']['about_details_all']['about_edit'] == 'about_edit')
                                                <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Edit">
                                                    <a href="{{route('about.edit', Crypt::encryptString($about_detail->id) )}}" class="text-warning mx-2"><i class="fa fa-edit"></i></a>
                                                </span>
                                            @endif
                                            @if($permissionData && isset($permissionData['abouts_all']['about_details_all']['about_delete']) && $permissionData['abouts_all']['about_details_all']['about_delete'] == 'about_delete')
                                                <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Delete">
                                                    <form action="{{ route('about.destroy', $about_detail->id )}}" method="post" enctype="multipart/form-data" id="deleteForm{{ $about_detail->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="text-danger border-0 mx-2" type="submit" onclick="return deleteAction('{{ $about_detail->id }}', 'Are you sure to delete this about?', 'btn-danger')">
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
