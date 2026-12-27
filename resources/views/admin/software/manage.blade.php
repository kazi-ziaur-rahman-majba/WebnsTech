@extends('admin.master')

@section('title')
    Software
@endsection

@section('content')

    @include('admin.software.table-tools')

    <section class="py-5">

        <!--breadcrumb-->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                </div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Manage Software ({{ $records->count() }})</li>
                        </ol>
                    </nav>
                </div>
            </div>
            @php
                $permissionData = json_decode(Auth::user()->permission, true);
            @endphp
            @if($permissionData && isset($permissionData['software_all']['softwares']['software_create']) && $permissionData['software_all']['softwares']['software_create'] == 'software_create')
                <div class="d-flex align-items-center gap-2">
                    @unless($hasVatBangla)
                        <form method="post" action="{{ route('software.store') }}">
                            @csrf
                            <button type="submit" name="restore_default" value="vatbangla" class="btn btn-outline-primary rounded-3">
                                Add VATBangla
                            </button>
                        </form>
                    @endunless
                    <a class="btn all-btn-same rounded-3" href="{{ route('software.create') }}">Add Software</a>
                </div>
            @endif
        </div>
        <!--end breadcrumb-->

        <hr class="mt-1 mb-3"/>
        <div class="card">
            <div class="card-body">
                <div class="software-list">
                    <table class="table table-bordered text-nowrap border-bottom w-100" id="software-table" style="width:100%">
                        <thead>
                        <tr>
                            <th> SL </th>
                            <th> Software ID </th>
                            <th> Software Name </th>
                            <th> Software Logo </th>
                            @if($permissionData && isset($permissionData['software_all']['softwares']['software_status']) && $permissionData['software_all']['softwares']['software_status'] == 'software_status')
                                <th> Status </th>
                            @endif
                            @if($permissionData && isset($permissionData['software_all']['softwares']['software_popular_status']) && $permissionData['software_all']['softwares']['software_popular_status'] == 'software_popular_status')
                                <th> Popular Status </th>
                            @endif
                            <th> Actions </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($records as $software)
                            <tr id="software-{{ $software->id }}">
                                <td>
                                    {{$loop->iteration}}
                                </td>
                                <td>
                                    {{$software->id}}
                                </td>
                                <td data-search="{{ $software->short_name }} {{ $software->name }} {{ $software->software_slug }}">
                                    @if(($permissionData['software_all']['softwares']['software_edit'] ?? null) === 'software_edit')
                                        <a class="fw-semibold text-primary" href="{{ route('software.edit', [$software->software_slug, 'record' => $software->id]) }}">{{ $software->short_name }}</a>
                                    @else
                                        <strong>{{ $software->short_name }}</strong>
                                    @endif
                                    @if($software->name !== $software->short_name)
                                        <div class="small text-muted">{{ $software->name }}</div>
                                    @endif
                                    @if($software->original_id != $software->id)
                                        <span class="badge bg-secondary">Hidden duplicate of #{{ $software->original_id }}</span>
                                    @endif
                                </td>
                                <td>
                                    <img class="img-fluid" src="{{ asset( $software->logo) }}" alt="{{ $software->logo_alt }}" style="height: 50px; width: auto;" />
                                </td>
                                @if($permissionData && isset($permissionData['software_all']['softwares']['software_status']) && $permissionData['software_all']['softwares']['software_status'] == 'software_status')
                                    <td>
                                        @if($software->status == 'active')
                                            <a href="{{ route('change.status.software', $software->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')" class="btn all-btn-same">Active</a>
                                            @else
                                            <a href="{{ route('change.status.software', $software->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">InActive</a>
                                            @endif
                                    </td>
                                @endif
                                @if($permissionData && isset($permissionData['software_all']['softwares']['software_popular_status']) && $permissionData['software_all']['softwares']['software_popular_status'] == 'software_popular_status')
                                    <td>
                                        @if($software->popular_status == 'active')
                                            <a href="{{ route('change.popular.status.software', $software->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')" class="btn all-btn-same">Active</a>
                                        @else
                                            <a href="{{ route('change.popular.status.software', $software->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">InActive</a>
                                        @endif
                                    </td>
                                @endif
                                <td>
                                    <div class="table-actions d-flex align-items-center gap-3 fs-6">
                                        @php
                                            $permissionData = json_decode(Auth::user()->permission, true);
                                        @endphp
                                        @if($permissionData && isset($permissionData['software_all']['softwares']['software_detail']) && $permissionData['software_all']['softwares']['software_detail'] == 'software_detail')
                                            <span class="d-inline-block ms-2" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="View">
                                                <a href="{{ route('software.show', [$software->software_slug, 'record' => $software->id]) }}" class="text-primary mx-1"><i class="fa fa-eye"></i></a>
                                            </span>
                                        @endif
                                        @if($permissionData && isset($permissionData['software_all']['softwares']['software_edit']) && $permissionData['software_all']['softwares']['software_edit'] == 'software_edit')
                                            <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Edit">
                                                <a href="{{ route('software.edit', [$software->software_slug, 'record' => $software->id]) }}" class="text-warning mx-1"><i class="fa fa-edit"></i></a>
                                            </span>
                                        @endif
                                        @if($permissionData && isset($permissionData['software_all']['softwares']['software_delete']) && $permissionData['software_all']['softwares']['software_delete'] == 'software_delete')
                                            <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Delete">
                                                <form action="{{ route('software.destroy', $software->id )}}" method="post" enctype="multipart/form-data" id="deleteForm{{ $software->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="text-danger border-0" type="submit" onclick="return deleteAction('{{ $software->id }}', 'Delete software #{{ $software->id }}?', 'btn-danger')">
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
