@extends('admin.master')

@section('title')
    Home Page Sections
@endsection

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                Home Page Sections
                @if($activeGroup)
                    <span class="badge bg-warning text-dark text-capitalize ms-2">{{ $activeGroup }}</span>
                @endif
            </h4>
            <p class="text-muted mb-0">Manage all dynamic content, images, videos, and buttons shown on the home page.</p>
        </div>
        @if($activeGroup)
            <a href="{{ route('admin.home-sections.index') }}" class="btn btn-outline-secondary btn-sm">
                View All Sections
            </a>
        @endif
    </div>

    @if(session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Section</th>
                        <th>Group</th>
                        <th>Title</th>
                        <th>Media</th>
                        <th>Status</th>
                        <th style="width: 110px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Home page SEO: shown on every group filter so it is always one click away --}}
                    <tr>
                            <td>—</td>
                            <td><span class="fw-semibold">Home Page SEO</span></td>
                            <td><span class="badge bg-light text-dark border">SEO</span></td>
                            <td>
                                @if($seo->exists)
                                    <div>{{ \Illuminate\Support\Str::limit($seo->meta_title, 50) ?: '—' }}</div>
                                    <small class="text-muted">{{ \Illuminate\Support\Str::limit($seo->meta_description, 40) }}</small>
                                @else
                                    <span class="text-muted small">Meta title and description for Google</span>
                                @endif
                            </td>
                            <td><span class="text-muted small">—</span></td>
                            <td>
                                @if($seo->exists)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Not set</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.home-sections.seo.edit') }}" class="btn btn-primary btn-sm">
                                    <i class="fa fa-edit me-1"></i> Edit
                                </a>
                            </td>
                    </tr>
                    @forelse($sections as $index => $section)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <span class="fw-semibold">{{ ucwords(str_replace('_', ' ', $section->section_key)) }}</span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border text-capitalize">{{ $section->group_name }}</span>
                            </td>
                            <td>
                                <div>{{ \Illuminate\Support\Str::limit($section->title, 50) }}</div>
                                @if($section->subtitle)
                                    <small class="text-muted">{{ \Illuminate\Support\Str::limit($section->subtitle, 40) }}</small>
                                @endif
                            </td>
                            <td>
                                @if($section->image)
                                    <img src="{{ asset($section->image) }}" alt="" style="height: 36px; width: auto;" class="rounded border p-1 bg-white">
                                @endif
                                @if($section->video)
                                    <span class="badge bg-info text-dark">Video</span>
                                @endif
                                @if(!$section->image && !$section->video)
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td>
                                @if($section->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.home-sections.edit', $section->id) }}" class="btn btn-primary btn-sm">
                                    <i class="fa fa-edit me-1"></i> Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No home sections found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
