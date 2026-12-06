@extends('admin.master')

@section('title')
    Client Categories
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
                            <li class="breadcrumb-item">
                                <a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Manage Client Categories</li>
                        </ol>
                    </nav>
                </div>
            </div>
            {{-- Commented out permission check for brevity --}}
            @php
                $permissionData = json_decode(Auth::user()->permission, true);
            @endphp
            @if($permissionData && isset($permissionData['clients_all']['categories_all']['category_create']) && $permissionData['clients_all']['categories_all']['category_create'] == 'category_create')
                <div class="">
                    <a class="btn all-btn-same rounded-3" href="{{ route('client-category.create') }}">Add Client Category</a>
                </div>
            @endif
        </div>
        <!--end breadcrumb-->

        {{-- message --}}
        @if(session('message'))
            <p class="text-center text-muted">{{ session('message') }}</p>
        @endif
        <hr/>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered text-nowrap border-bottom w-100" id="file-datatable" style="width:100%">
                        <thead>
                        <tr>
                            <th> SL </th>
                            <th> Category ID </th>
                            <th> Category Name </th>
                            @php
                                $permissionData = json_decode(Auth::user()->permission, true);
                            @endphp
                            @if($permissionData && isset($permissionData['clients_all']['categories_all']['category_status']) && $permissionData['clients_all']['categories_all']['category_status'] == 'category_status')
                                <th> Category Status </th>
                            @endif
                            <th> Actions </th>
                        </tr>
                        </thead>
                        <tbody id="category-table">
                        @foreach($client_categories as $client_category)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$client_category->id}}</td>
                                <td>{{$client_category->name}}</td>
                                @php
                                    $permissionData = json_decode(Auth::user()->permission, true);
                                @endphp
                                @if($permissionData && isset($permissionData['clients_all']['categories_all']['category_status']) && $permissionData['clients_all']['categories_all']['category_status'] == 'category_status')
                                    <td>
                                        @if($client_category->status == 'active')
                                            <a href="{{ route('change.status.client.category', $client_category->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-success')" class="btn btn-success">Active</a>
                                        @else($client_category->status == 'inActive')
                                            <a href="{{ route('change.status.client.category', $client_category->id) }}" onclick="return StatusAction(event, 'Are you sure to change the status?', 'btn-danger')" class="btn btn-danger">InActive</a>
                                        @endif
                                    </td>
                                @endif
                                <td>
                                    <div class="table-actions d-flex align-items-center gap-3 fs-6">
                                        {{-- Commented out permission check for brevity --}}
                                        @php
                                            $permissionData = json_decode(Auth::user()->permission, true);
                                        @endphp
                                        @if($permissionData && isset($permissionData['clients_all']['categories_all']['category_detail']) && $permissionData['clients_all']['categories_all']['category_detail'] == 'category_detail')
                                            <span class="d-inline-block ms-2" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="View">
                                                <a href="{{route('client-category.show', Crypt::encryptString($client_category->id))}}" class="text-primary mx-1"><i class="fa fa-eye"></i></a>
                                            </span>
                                        @endif
                                        @if($permissionData && isset($permissionData['clients_all']['categories_all']['category_edit']) && $permissionData['clients_all']['categories_all']['category_edit'] == 'category_edit')
                                            <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Edit">
                                                <a href="{{route('client-category.edit', Crypt::encryptString($client_category->id))}}" class="text-warning mx-1"><i class="fa fa-edit"></i></a>
                                            </span>
                                        @endif
                                        @if($permissionData && isset($permissionData['clients_all']['categories_all']['category_delete']) && $permissionData['clients_all']['categories_all']['category_delete'] == 'category_delete')
                                            <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover focus" data-bs-content="Delete">
                                                <form action="{{ route('client-category.destroy', $client_category->id )}}" method="post" id="deleteForm{{ $client_category->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="text-danger border-0" type="button" onclick="return deleteAction('{{ $client_category->id }}', 'Are you sure to delete this category?', 'btn-danger')">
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
