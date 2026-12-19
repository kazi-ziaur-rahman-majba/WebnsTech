@extends('admin.master')

@section('title', 'Product Landing Pages')

@section('content')
<div class="main-container container-fluid">
    <div class="page-header">
        <div>
            <h1 class="page-title">Product Landing Pages</h1>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Product Landing Pages</li>
            </ol>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">Manage Per-Product Landing Pages (Excludes CashBoi)</h3>
        </div>
        <div class="card-body">
            <style>
                #plAdminTable tbody tr:hover,
                #plAdminTable tbody tr:hover > td {
                    background-color: #f8fafc !important;
                }
            </style>
            <div class="table-responsive">
                <table id="plAdminTable" class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Product</th>
                            <th>Slug</th>
                            <th>Connected Page Slug</th>
                            <th>Active Sections</th>
                            <th>Status</th>
                            <th style="width: 190px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($softwares as $index => $soft)
                            @php
                                $landing = $landings->get($soft->id);
                                $sections = $landing ? ($landing->sections ?? []) : [];
                                $activeCount = $landing
                                    ? collect($sections)->filter(fn($s) => !empty($s['is_active']))->count()
                                    : 8;
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $soft->short_name }}</td>
                                <td><code>/{{ $soft->software_slug }}</code></td>
                                <td>
                                    @if($landing && $landing->pageSlug)
                                        <span class="badge bg-info text-dark">{{ $landing->pageSlug->page_label }}</span>
                                    @else
                                        <span class="text-muted">Default ({{ $soft->software_slug }})</span>
                                    @endif
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $activeCount }} / 8</span></td>
                                <td>
                                    @if(!$landing)
                                        <span class="badge bg-secondary">Default Template</span>
                                    @elseif($landing->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.product-landing.edit', $soft->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fe fe-edit"></i> Configure
                                    </a>
                                    @if($soft->software_slug && (!$landing || $landing->is_active))
                                        <a href="{{ route('home.product.landing', $soft->software_slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                            <i class="fe fe-external-link"></i> View
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No active products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
