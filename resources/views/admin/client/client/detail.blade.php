@extends('admin.master')

@section('title', 'Clients')

@section('content')
<section class="py-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="h4 mb-4">{{ $client->company_name }}</h2>
            @if(session('message'))
                <div role="status" class="alert alert-success">{{ session('message') }}</div>
            @endif
            <img width="160" class="mb-3" src="{{ $client->logo_url }}" alt="{{ $client->company_logo_alt }}">
            <p>{{ $client->category?->name }} · {{ $client->status }}</p>
            <p>{{ $client->website_url }}</p>
            <p>{{ $client->description }}</p>
            <a class="btn btn-primary" href="{{ route('client.edit', $client) }}">Edit</a>
            <a class="btn btn-light" href="{{ route('client.index') }}">Back to clients</a>
        </div>
    </div>
</section>
@endsection
