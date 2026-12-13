@extends('admin.master')

@section('title')
    Edit CashBoi Blog
@endsection

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit CashBoi Blog Post</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <a href="{{ route('admin.cashboi.blog.index') }}" class="btn btn-outline-secondary">
                <i class="fa fa-arrow-left me-1"></i> Back to List
            </a>
        </div>
    </div>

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

    <div class="card mb-5" style="margin-bottom: 80px !important;">
        <div class="card-body">
            <form action="{{ route('admin.cashboi.blog.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $blog->title) }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Slug</label>
                        <input type="text" name="slug" class="form-control" value="{{ old('slug', $blog->slug) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Category / Tag</label>
                        <select name="category_id" class="form-select">
                            <option value="">-- Select Category --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $blog->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Author</label>
                        <input type="text" name="author" class="form-control" value="{{ old('author', $blog->author) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Reading Minutes</label>
                        <input type="number" name="reading_minutes" class="form-control" value="{{ old('reading_minutes', $blog->reading_minutes) }}" min="1" max="120">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="Publish" {{ old('status', $blog->status) === 'Publish' ? 'selected' : '' }}>Publish</option>
                            <option value="Draft" {{ old('status', $blog->status) === 'Draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Featured Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        @if($blog->image)
                            <div class="mt-2">
                                <img src="{{ asset($blog->image) }}" alt="{{ $blog->alt ?? $blog->title }}" class="rounded" style="height: 80px; object-fit: cover;">
                            </div>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Image Alt Text</label>
                        <input type="text" name="alt" class="form-control" value="{{ old('alt', $blog->alt) }}">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Short Description</label>
                        <textarea name="short_description" id="cb_short_description" class="form-control" rows="3">{{ old('short_description', $blog->short_description) }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Content / Description</label>
                        <textarea name="description" id="cb_description" class="form-control" rows="10">{{ old('description', $blog->description) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Meta Title (SEO)</label>
                        <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $blog->meta_title) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Meta Description (SEO)</label>
                        <input type="text" name="meta_description" class="form-control" value="{{ old('meta_description', $blog->meta_description) }}">
                    </div>

                    <div class="col-12 mt-3">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fa fa-save me-1"></i> Update Blog Post
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof jQuery !== 'undefined' && jQuery.fn.summernote) {
                const toolbarConfig = [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear']],
                    ['fontname', ['fontname']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video', 'hr']],
                    ['view', ['fullscreen', 'codeview', 'help']],
                    ['misc', ['undo', 'redo']]
                ];
                jQuery('#cb_short_description').summernote({
                    height: 140,
                    toolbar: toolbarConfig
                });
                jQuery('#cb_description').summernote({
                    height: 320,
                    toolbar: toolbarConfig
                });
            }
        });
    </script>
@endsection
