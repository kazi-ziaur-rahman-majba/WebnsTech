@extends('admin.master')

@section('title')
    Edit Team Member
@endsection

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1 fw-bold">Edit Team Member</h4>
            <p class="text-muted mb-0 small">Update details for {{ $member->name }}.</p>
        </div>
        <a href="{{ route('team-members.index') }}" class="btn btn-secondary btn-sm d-inline-flex align-items-center gap-1">
            <i class="fe fe-arrow-left" style="line-height: 1;"></i>
            <span>Back</span>
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('team-members.update', $member->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Full Name *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $member->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Designation *</label>
                        <input type="text" name="designation" class="form-control" value="{{ old('designation', $member->designation) }}" required>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-1">
                            <label for="departmentSelect" class="form-label fw-semibold mb-0">Department *</label>
                            <button type="button" id="quickDeptOpen" aria-haspopup="dialog" aria-controls="quickAddDeptModal">
                                <i class="fe fe-plus" aria-hidden="true"></i> Quick Add Department
                            </button>
                        </div>
                        <select name="department" id="departmentSelect" class="form-select" required>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->name }}" {{ old('department', $member->department) === $dept->name ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Photo</label>
                        <input type="file" name="image" id="memberImageInput" class="form-control" accept="image/*">
                        <div class="mt-2 d-flex align-items-center gap-2">
                            <x-team-photo id="memberImagePreview"
                                          :src="$member->image ? asset($member->image) : '#'"
                                          :alt="$member->name"
                                          class="rounded-3 border {{ $member->image ? '' : 'd-none' }}"
                                          style="height: 64px; width: 64px;" />
                            <small class="text-muted">Use a transparent PNG or WebP to show the WEBNS background. JPG also accepted. Max 2 MB.</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', $member->sort_order) }}">
                        <small class="text-muted">Lower number appears first inside the department.</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" {{ old('status', $member->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $member->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Bio / Short Description</label>
                        <textarea name="bio" rows="3" class="form-control" placeholder="Optional short bio shown in the member details popup...">{{ old('bio', $member->bio) }}</textarea>
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-1">
                            <i class="fe fe-save" style="line-height: 1;"></i>
                            <span>Update Team Member</span>
                        </button>
                        <a href="{{ route('team-members.index') }}" class="btn btn-light d-inline-flex align-items-center">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@include('admin.team.quick-add-department')

<script>
    document.getElementById('memberImageInput').addEventListener('change', function (e) {
        var preview = document.getElementById('memberImagePreview');
        var file = e.target.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        }
    });
</script>
@endsection
