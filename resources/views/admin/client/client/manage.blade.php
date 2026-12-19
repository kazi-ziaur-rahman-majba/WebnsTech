@extends('admin.master')

@section('title', 'Clients')

@section('content')
<section class="py-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="h4 mb-4">Clients</h2>
            @if(session('message'))
                <div role="status" class="alert alert-success">{{ session('message') }}</div>
            @endif
            <a class="btn btn-primary mb-3" href="{{ route('client.create') }}">Add client</a>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Company</th><th>Category</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                    @forelse($clients as $client)
                        <tr>
                            <td><a href="{{ route('client.show', $client) }}">{{ $client->company_name }}</a></td>
                            <td>{{ $client->category?->name ?? 'Unassigned' }}</td>
                            <td>{{ $client->status }}</td>
                            <td class="d-flex gap-2">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('client.edit', $client) }}">Edit</a>
                                <form action="{{ route('change.status.client', $client) }}" method="post">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-outline-secondary">{{ $client->status === 'Publish' ? 'Unpublish' : 'Publish' }}</button>
                                </form>
                                <form action="{{ route('client.destroy', $client) }}" method="post" onsubmit="return confirm('Delete this client?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">No clients yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $clients->links('pagination::bootstrap-5') }}
        </div>
    </div>
</section>
@endsection
