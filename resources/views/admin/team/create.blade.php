@extends('admin.master')

@section('title')
    Add Team Member
@endsection

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Add Team Member</h4>
        <a href="{{ route('team-members.index') }}" class="btn btn-secondary btn-sm">Back</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('team-members.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Designation *</label>
                        <input type="text" name="designation" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Department *</label>
                        <select name="department" class="form-control" required>
                            <option value="Board of Directors">Board of Directors</option>
                            <option value="Management">Management</option>
                            <option value="Business Development">Business Development</option>
                            <option value="Digital Marketing">Digital Marketing</option>
                            <option value="Software Development">Software Development</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Photo</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Bio</label>
                        <textarea name="bio" rows="3" class="form-control"></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Save Team Member</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
