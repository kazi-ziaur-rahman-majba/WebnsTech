@extends('admin.master')

@section('title')
    Home Page SEO
@endsection

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit: Home Page SEO</h4>
            <p class="text-muted mb-0">Title and description of the home page on Google.</p>
        </div>
        <a href="{{ route('admin.home-sections.index') }}" class="btn btn-outline-secondary btn-sm">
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
            <form class="row g-3" method="POST" action="{{ route('admin.home-sections.seo') }}">
                @csrf
                @method('PUT')
                @include('admin.include.seo-fields', ['seo' => $seo])
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
