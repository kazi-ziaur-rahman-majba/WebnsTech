@extends('admin.master')

@section('title')
    Team Members
@endsection

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Team Members</h4>
        <a href="{{ route('team-members.create') }}" class="btn btn-primary btn-sm">+ Add Team Member</a>
    </div>

    @if(session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($team_members as $key => $member)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>
                                @if($member->image)
                                    <img src="{{ asset($member->image) }}" alt="{{ $member->name }}" style="height: 45px; width: 45px; object-fit: cover; border-radius: 6px;">
                                @endif
                            </td>
                            <td>{{ $member->name }}</td>
                            <td>{{ $member->designation }}</td>
                            <td>{{ $member->department }}</td>
                            <td>
                                <span class="badge {{ $member->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($member->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('team-members.edit', $member->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('team-members.destroy', $member->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this member?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No team members found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
