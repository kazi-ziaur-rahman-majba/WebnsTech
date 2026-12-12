@extends('admin.master')

@section('title')
    CashBoi Blog Management
@endsection

@section('content')
    <style>
        .cb-admin-header {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 18px 22px;
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }
        .cb-admin-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }
        .cb-admin-card-header {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
        }
        .cb-admin-table th {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            font-weight: 600;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 16px;
            white-space: nowrap;
        }
        .cb-admin-table td {
            padding: 14px 16px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }
        .cb-thumb-box {
            width: 64px;
            height: 44px;
            border-radius: 6px;
            object-fit: cover;
            display: block;
        }
        .cb-thumb-placeholder {
            width: 64px;
            height: 44px;
            border-radius: 6px;
            background: #e0f2fe;
            color: #0284c7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }
        .cb-slug-text {
            max-width: 260px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: block;
            font-size: 12px;
            color: #94a3b8;
        }
        .cb-cat-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            border: 1px solid #f1f5f9;
            border-radius: 8px;
            margin-bottom: 8px;
            background: #fafafa;
            transition: background 0.15s ease;
        }
        .cb-cat-row:hover {
            background: #f1f5f9;
        }
    </style>

    <div class="cb-admin-header">
        <div>
            <h4 class="mb-1 fw-bold text-dark">CashBoi Blog Management</h4>
            <p class="mb-0 text-muted" style="font-size: 13px;">Manage blog posts, categories, and publishing status</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('cashboi.blog') }}" target="_blank" class="btn btn-outline-primary">
                <i class="fa fa-external-link me-1"></i> View Live Blog
            </a>
            <a href="{{ route('admin.cashboi.blog.create') }}" class="btn btn-primary">
                <i class="fa fa-plus me-1"></i> Add New Blog
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        {{-- Blog Posts Table --}}
        <div class="col-xl-8 col-lg-7">
            <div class="cb-admin-card">
                <div class="cb-admin-card-header">
                    <h5 class="mb-0 fw-bold text-dark">All Blog Posts <span class="badge bg-primary ms-1">{{ $blogs->count() }}</span></h5>
                </div>
                <div class="table-responsive">
                    <table class="table cb-admin-table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 84px;">Image</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Author</th>
                                <th>Status</th>
                                <th class="text-end" style="width: 110px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($blogs as $blog)
                                <tr>
                                    <td>
                                        @if($blog->image)
                                            <img src="{{ asset($blog->image) }}" alt="{{ $blog->alt ?? $blog->title }}" class="cb-thumb-box">
                                        @else
                                            <div class="cb-thumb-placeholder" title="No Image">
                                                <i class="fa fa-image"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark" style="font-size: 14px; line-height: 1.35;">
                                            {{ \Illuminate\Support\Str::limit($blog->title, 55) }}
                                        </div>
                                        <span class="cb-slug-text">/{{ $blog->slug }}</span>
                                    </td>
                                    <td style="white-space: nowrap;">
                                        @if($blog->category)
                                            <span class="badge rounded-pill" style="background: #e0f2fe; color: #0284c7; font-weight: 600; padding: 6px 10px;">
                                                {{ $blog->category->name }}
                                            </span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td style="white-space: nowrap; font-size: 13.5px; color: #475569;">
                                        {{ $blog->author }}
                                    </td>
                                    <td style="white-space: nowrap;">
                                        <form action="{{ route('admin.cashboi.blog.toggle', $blog->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm rounded-pill px-3 {{ $blog->status === 'Publish' ? 'btn-success' : 'btn-warning' }}">
                                                {{ $blog->status }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-end" style="white-space: nowrap;">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('admin.cashboi.blog.edit', $blog->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.cashboi.blog.destroy', $blog->id) }}" method="POST" onsubmit="return confirm('Delete this blog post?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-5">
                                        No blog posts yet. Click <strong>Add New Blog</strong> to create one.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Categories Management --}}
        <div class="col-xl-4 col-lg-5">
            <div class="cb-admin-card">
                <div class="cb-admin-card-header">
                    <h5 class="mb-0 fw-bold text-dark">Blog Categories <span class="badge bg-secondary ms-1">{{ $categories->count() }}</span></h5>
                </div>
                <div class="p-3">
                    <form action="{{ route('admin.cashboi.blog.categories.store') }}" method="POST" class="mb-3">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="name" class="form-control" placeholder="New category name..." required>
                            <button type="submit" class="btn btn-primary px-3">
                                <i class="fa fa-plus me-1"></i> Add
                            </button>
                        </div>
                    </form>

                    <div>
                        @forelse($categories as $category)
                            <div class="cb-cat-row">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-semibold text-dark" style="font-size: 14px;">{{ $category->name }}</span>
                                    <span class="badge rounded-pill {{ $category->status === 'active' ? 'bg-success' : 'bg-secondary' }}" style="font-size: 11px;">
                                        {{ $category->status }}
                                    </span>
                                </div>
                                <div class="d-flex gap-1">
                                    <form action="{{ route('admin.cashboi.blog.categories.update', $category->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="name" value="{{ $category->name }}">
                                        <input type="hidden" name="status" value="{{ $category->status === 'active' ? 'inactive' : 'active' }}">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Toggle Status">
                                            <i class="fa fa-refresh"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.cashboi.blog.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Delete this category?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted text-center py-3 mb-0">No categories yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
