@extends('admin.master')

@section('title')
    CashBoi Home Sections
@endsection

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">CashBoi Home Sections</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <a href="{{ route('cashboi.home') }}" target="_blank" class="btn btn-outline-primary me-2">
                <i class="fa fa-external-link me-1"></i> View /cashBoi/home
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row" style="margin-bottom: 80px;">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Manage All Sections of /cashBoi/home</h3>
                    <span class="badge bg-primary">{{ $sections->count() }} Sections</span>
                </div>
                <div class="card-body p-3">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-nowrap mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">#</th>
                                    <th>Section Name</th>
                                    <th>Key</th>
                                    <th style="width: 120px;">Status</th>
                                    <th style="width: 180px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sections as $section)
                                    <tr>
                                        <td>{{ $section->sort_order }}</td>
                                        <td><strong>{{ $section->title }}</strong></td>
                                        <td><code>{{ $section->section_key }}</code></td>
                                        <td>
                                            <form action="{{ route('admin.cashboi.home.toggle', $section->section_key) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm {{ $section->is_active ? 'btn-success' : 'btn-secondary' }}">
                                                    {{ $section->is_active ? 'Active' : 'Hidden' }}
                                                </button>
                                            </form>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.cashboi.home.edit', $section->section_key) }}" class="btn btn-sm btn-primary">
                                                <i class="fa fa-edit me-1"></i> Edit Section
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
