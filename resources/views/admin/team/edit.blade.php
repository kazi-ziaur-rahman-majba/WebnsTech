@extends('admin.master')

@section('title')
    Edit Team Member
@endsection

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Edit Team Member</h4>
        <a href="{{ route('team-members.index') }}" class="btn btn-secondary btn-sm">Back</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('team-members.update', $member->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Name *</label>
                        <input type="text" name="name" class="form-control" value="{{ $member->name }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Designation *</label>
                        <input type="text" name="designation" class="form-control" value="{{ $member->designation }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Department *</label>
                        <select name="department" class="form-control" required>
                            @foreach(['Board of Directors', 'Management', 'Business Development', 'Digital Marketing', 'Software Development'] as $dept)
                                <option value="{{ $dept }}" {{ $member->department === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Photo</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        @if($member->image)
                            <img src="{{ asset($member->image) }}" alt="{{ $member->name }}" class="mt-2" style="height: 50px; border-radius: 6px;">
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ $member->sort_order }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="active" {{ $member->status === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $member->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Bio</label>
                        <textarea name="bio" rows="3" class="form-control">{{ $member->bio }}</textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Update Team Member</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
