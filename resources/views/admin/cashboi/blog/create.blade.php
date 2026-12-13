@extends('admin.master')

@section('title')
    Create CashBoi Blog
@endsection

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Create CashBoi Blog Post</h1>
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
            <form action="{{ route('admin.cashboi.blog.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Category / Tag</label>
                        <select name="category_id" class="form-select">
                            <option value="">-- Select Category --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Slug / Endpoint</label>
                        <input type="text" name="slug" class="form-control" value="{{ old('slug') }}" placeholder="Enter custom slug / endpoint (optional)">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Author</label>
                        <input type="text" name="author" class="form-control" value="{{ old('author', 'CashBoi Team') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Reading Minutes</label>
                        <input type="number" name="reading_minutes" class="form-control" value="{{ old('reading_minutes', 3) }}" min="1" max="120">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="Publish" {{ old('status', 'Publish') === 'Publish' ? 'selected' : '' }}>Publish</option>
                            <option value="Draft" {{ old('status') === 'Draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Featured Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Image Alt Text</label>
                        <input type="text" name="alt" class="form-control" value="{{ old('alt') }}" placeholder="Optional alt text">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Short Description</label>
                        <textarea name="short_description" id="cb_short_description" class="form-control" rows="3" placeholder="Brief summary shown on blog cards...">{{ old('short_description') }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Content / Description</label>
                        <textarea name="description" id="cb_description" class="form-control" rows="10" placeholder="Full blog content (supports HTML or plain text)...">{{ old('description') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Meta Title (SEO)</label>
                        <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Meta Description (SEO)</label>
                        <input type="text" name="meta_description" class="form-control" value="{{ old('meta_description') }}">
                    </div>

                    <div class="col-12 mt-3">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fa fa-save me-1"></i> Save Blog Post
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
                    placeholder: 'Brief summary shown on blog cards...',
                    toolbar: toolbarConfig
                });
                jQuery('#cb_description').summernote({
                    height: 320,
                    placeholder: 'Write full blog content...',
                    toolbar: toolbarConfig
                });
            }
        });
    </script>
@endsection
