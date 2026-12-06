@extends('admin.master')

@section('title')
    Software Details
@endsection

@section('content')

    <section class="py-5">
        <!--breadcrumb-->
        <div class="d-flex justify-content-between">
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">
                    <a href="{{ route('software.index') }}">Software</a>
                </div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Software Detail Page</li>
                        </ol>
                    </nav>
                </div>
            </div>
            @php
                $permissionData = json_decode(Auth::user()->permission, true);
            @endphp
            @if($permissionData && isset($permissionData['software_all']['softwares']['software_create']) && $permissionData['software_all']['softwares']['software_create'] == 'software_create')
                <div class="">
                    <a class="btn all-btn-same rounded-3" href="{{ route('software.create') }}">Add Software</a>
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
                        <div class="card-header fs-3 fw-bold">Software Details Page</div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th> Software Create Date </th>
                                    <td>
                                        {{ $software->created_at->setTimezone('Asia/Dhaka')->format('M d, Y, h:ia') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th> Software Id </th>
                                    <td>{{$software->id}}</td>
                                </tr>
                                <tr>
                                    <th> Software Name </th>
                                    <td>{{$software->name}}</td>
                                </tr>
                                <tr>
                                    <th> Featured Description </th>
                                    <td>{{$software->featured_description}}</td>
                                </tr>
                                <tr>
                                    <th> More Software Description </th>
                                    <td>{{$software->more_product_description}}</td>
                                </tr>
                                <tr>
                                    <th> Software Logo </th>
                                    <td>
                                        <img class="img-fluid my-2" src="{{ asset($software->logo) }}" alt="{{ $software->logo_alt }}" style="height: 60px; width: auto;" />
                                    </td>
                                </tr>
                                <tr>
                                    <th> Software Logo Alt Text </th>
                                    <td>{{$software->logo_alt}}</td>
                                </tr>
                                <tr>
                                    <th> Software Cover Image </th>
                                    <td>
                                        <img class="img-fluid my-2" src="{{ asset($software->image) }}" alt="{{ $software->alt }}" style="height: 60px; width: auto;" />
                                    </td>
                                </tr>
                                <tr>
                                    <th> Software Cover Image Alt Text </th>
                                    <td>{{$software->alt}}</td>
                                </tr>
                                <tr>
                                    <th> Software Short Description </th>
                                    <td>{{$software->short_description}}</td>
                                </tr>
                                <tr>
                                    <th> Software Key Feature One</th>
                                    <td>{{$software->feature_one}}</td>
                                </tr>
                                <tr>
                                    <th> Software Key Feature Two</th>
                                    <td>{{$software->feature_two}}</td>
                                </tr>
                                <tr>
                                    <th> Software Key Feature Three</th>
                                    <td>{{$software->feature_three}}</td>
                                </tr>
                                <tr>
                                    <th> Software Description </th>
                                    <td>
                                        {!! $software->description !!}
                                    </td>
                                </tr>
                                <tr>
                                    <th> Software Status</th>
                                    <td>
                                        {{$software->status}}
                                        @php
                                            $permissionData = json_decode(Auth::user()->permission, true);
                                        @endphp
                                        @if($permissionData && isset($permissionData['software_all']['softwares']['software_status']) && $permissionData['software_all']['softwares']['software_status'] == 'software_status')
                                            @if($software->status == 'Publish')
                                                <a href="{{ route('change.status.software', $software->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')" class="btn btn-success">Change</a>
                                            @else($software->status == 'Draft')
                                                <a href="{{ route('change.status.software', $software->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">Change</a>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th> Software Popular Status</th>
                                    <td>
                                        {{$software->popular_status}}
                                        @php
                                            $permissionData = json_decode(Auth::user()->permission, true);
                                        @endphp
                                        @if($permissionData && isset($permissionData['software_all']['softwares']['software_popular_status']) && $permissionData['software_all']['softwares']['software_popular_status'] == 'software_popular_status')
                                            @if($software->popular_status == 'active')
                                                <a href="{{ route('change.popular.status.software', $software->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')" class="btn btn-success">Change</a>
                                            @else($software->popular_status == 'inActive')
                                                <a href="{{ route('change.popular.status.software', $software->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">Change</a>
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
                                            @if($permissionData && isset($permissionData['software_all']['softwares']['software_edit']) && $permissionData['software_all']['softwares']['software_edit'] == 'software_edit')
                                                <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Edit">
                                                    <a href="{{route('software.edit', Crypt::encryptString($software->id) )}}" class="text-warning mx-2"><i class="fa fa-edit"></i></a>
                                                </span>
                                            @endif
                                            @if($permissionData && isset($permissionData['software_all']['softwares']['software_delete']) && $permissionData['software_all']['softwares']['software_delete'] == 'software_delete')
                                                <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Delete">
                                                    <form action="{{ route('software.destroy', $software->id )}}" method="post" enctype="multipart/form-data" id="deleteForm{{ $software->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="text-danger border-0 mx-2" type="submit" onclick="return deleteAction('{{ $software->id }}', 'Are you sure to delete this blog?', 'btn-danger')">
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
