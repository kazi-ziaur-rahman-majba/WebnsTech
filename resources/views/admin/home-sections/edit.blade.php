@extends('admin.master')

@section('title')
    Edit Home Section
@endsection

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                Edit: {{ ucwords(str_replace('_', ' ', $section->section_key)) }}
            </h4>
            <p class="text-muted mb-0">Group: <span class="text-capitalize fw-semibold">{{ $section->group_name }}</span></p>
        </div>
        <a href="{{ route('admin.home-sections.index', ['group' => $section->group_name]) }}" class="btn btn-outline-secondary btn-sm">
            Back to List
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('admin.home-sections.update', $section->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $section->title) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Subtitle</label>
                        <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $section->subtitle) }}">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" rows="4" class="form-control summernote">{{ old('description', $section->description) }}</textarea>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Button Text</label>
                        <input type="text" name="button_text" class="form-control" value="{{ old('button_text', $section->button_text) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Button Link</label>
                        <input type="text" name="button_link" class="form-control" value="{{ old('button_link', $section->button_link) }}" placeholder="/about">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" {{ old('status', $section->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $section->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Image / Icon</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        @if($section->image)
                            <div class="mt-2">
                                <img src="{{ asset($section->image) }}" alt="" style="max-height: 80px;" class="rounded border p-1 bg-white">
                            </div>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Video (MP4 / WebM)</label>
                        <input type="file" name="video" class="form-control" accept="video/mp4,video/webm">
                        @if($section->video)
                            <div class="mt-2 small text-muted">
                                Current: <code>{{ $section->video }}</code>
                            </div>
                        @endif
                    </div>

                    @include('admin.include.seo-fields', [
                        'seo' => $seo,
                        'seoNote' => 'Home page meta title and description. Same in every section; changing it here updates the home page.',
                    ])

                    <div class="col-12 pt-3">
                        <button type="submit" class="btn btn-primary px-4">
                            Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
