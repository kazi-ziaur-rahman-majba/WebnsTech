@extends('admin.master')

@section('title')
    Page Slugs / URL Settings
@endsection

@section('content')
<section class="py-4">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0 fw-bold">Page Slugs / URL Settings</h4>
            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-secondary">Back to Dashboard</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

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
                <p class="text-muted mb-3">
                    Set custom URL slugs for menu pages below. Leave a field blank to use its default route slug.
                </p>

                <form action="{{ route('admin.page.slugs.update') }}" method="POST">
                    @csrf
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Page</th>
                                    <th>Route Name</th>
                                    <th>Default Slug</th>
                                    <th>Custom Slug (Optional)</th>
                                    <th>Active URL</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pageSlugs as $item)
                                    @php
                                        $activeSlug = $item->custom_slug ?: $item->default_slug;
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold">{{ $item->page_label }}</td>
                                        <td><code>{{ $item->route_name }}</code></td>
                                        <td><code>/{{ $item->default_slug }}</code></td>
                                        <td>
                                            <input
                                                type="text"
                                                name="custom_slugs[{{ $item->id }}]"
                                                class="form-control form-control-sm"
                                                value="{{ old('custom_slugs.' . $item->id, $item->custom_slug) }}"
                                                placeholder="Leave empty for /{{ $item->default_slug }}"
                                            >
                                        </td>
                                        <td>
                                            <a href="{{ url('/' . $activeSlug) }}" target="_blank" class="text-primary">
                                                /{{ $activeSlug }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <h5 class="fw-bold mt-4 mb-3">Product / Software Submenu Slugs</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Product Name</th>
                                    <th>Custom Slug</th>
                                    <th>Active URL</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($softwareSlugs as $software)
                                    <tr>
                                        <td class="fw-semibold">{{ $software->short_name }}</td>
                                        <td>
                                            <input
                                                type="text"
                                                name="software_slugs[{{ $software->id }}]"
                                                class="form-control form-control-sm"
                                                value="{{ old('software_slugs.' . $software->id, $software->software_slug) }}"
                                            >
                                        </td>
                                        <td>
                                            <a href="{{ url('/' . $software->software_slug) }}" target="_blank" class="text-primary">
                                                /{{ $software->software_slug }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
