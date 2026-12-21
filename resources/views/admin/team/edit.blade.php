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
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-semibold mb-0">Department *</label>
                            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" data-bs-toggle="modal" data-bs-target="#quickAddDeptModal">
                                + Quick Add Department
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
                            <img id="memberImagePreview"
                                 src="{{ $member->image ? asset($member->image) : '#' }}"
                                 alt="{{ $member->name }}"
                                 class="rounded-3 border {{ $member->image ? '' : 'd-none' }}"
                                 style="height: 64px; width: 64px; object-fit: cover;">
                            <small class="text-muted">Upload a new photo to replace the current one (JPG, PNG, WebP, max 2MB).</small>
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

{{-- Quick Add Department Modal --}}
<div class="modal fade" id="quickAddDeptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <form id="quickAddDeptForm">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Quick Add Department</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="quickDeptError" class="alert alert-danger py-2 small d-none"></div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Department Name *</label>
                        <input type="text" id="quickDeptName" class="form-control form-control-sm" placeholder="e.g. Support Team" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Section Subtitle</label>
                        <input type="text" id="quickDeptSubtitle" class="form-control form-control-sm" value="OUR TEAM MEMBERS">
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm" id="quickDeptSaveBtn">Add & Select</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var quickModal = document.getElementById('quickAddDeptModal');
        if (quickModal) {
            document.body.appendChild(quickModal);
        }
    });

    document.getElementById('memberImageInput').addEventListener('change', function (e) {
        var preview = document.getElementById('memberImagePreview');
        var file = e.target.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        }
    });

    document.getElementById('quickAddDeptForm').addEventListener('submit', function (e) {
        e.preventDefault();
        var errorBox = document.getElementById('quickDeptError');
        var saveBtn = document.getElementById('quickDeptSaveBtn');
        errorBox.classList.add('d-none');
        saveBtn.disabled = true;

        fetch("{{ route('team-departments.store') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                name: document.getElementById('quickDeptName').value,
                subtitle: document.getElementById('quickDeptSubtitle').value,
                status: 'active'
            })
        })
        .then(function (res) {
            return res.json().then(function (data) {
                return { ok: res.ok, data: data };
            });
        })
        .then(function (result) {
            if (!result.ok) {
                var msg = result.data.message || 'Could not create department.';
                if (result.data.errors && result.data.errors.name) {
                    msg = result.data.errors.name[0];
                }
                errorBox.textContent = msg;
                errorBox.classList.remove('d-none');
                return;
            }
            var select = document.getElementById('departmentSelect');
            var option = document.createElement('option');
            option.value = result.data.department.name;
            option.textContent = result.data.department.name;
            option.selected = true;
            select.appendChild(option);

            document.getElementById('quickDeptName').value = '';
            bootstrap.Modal.getOrCreateInstance(document.getElementById('quickAddDeptModal')).hide();
        })
        .catch(function () {
            errorBox.textContent = 'Something went wrong. Please try again.';
            errorBox.classList.remove('d-none');
        })
        .finally(function () {
            saveBtn.disabled = false;
        });
    });
</script>
@endsection
