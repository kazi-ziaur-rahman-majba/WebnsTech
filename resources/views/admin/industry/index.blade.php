@extends('admin.master')

@section('title', 'Industry Page Management')

@section('content')
<style>
    .ind-admin {
        --ia-ink: #111f33;
        --ia-muted: #4c5e73;
        --ia-line: #e0e7ef;
        --ia-soft: #f5f7fa;
        --ia-primary: #1d4ed8;
        --ia-primary-d: #1e40af;
        --ia-gold: #ffc343;
        color: var(--ia-ink);
    }
    .ind-admin .card {
        border: 1px solid var(--ia-line);
        border-radius: 14px;
        overflow: hidden;
    }
    .ind-admin .card-header {
        background: #fff !important;
        border-bottom: 1px solid var(--ia-line);
        padding: 14px 20px;
    }
    .ind-admin .nav-tabs {
        border-bottom: 2px solid var(--ia-line);
        gap: 6px;
    }
    .ind-admin .nav-tabs .nav-link {
        color: #334155 !important;
        background: #f8fafc !important;
        border: 1px solid transparent !important;
        border-radius: 10px 10px 0 0;
        font-weight: 600;
        padding: 10px 16px;
        transition: background-color 0.15s, color 0.15s, border-color 0.15s;
    }
    .ind-admin .nav-tabs .nav-link:hover,
    .ind-admin .nav-tabs .nav-link:focus {
        color: #111f33 !important;
        background: #e2e8f0 !important;
        border-color: #cbd5e1 !important;
    }
    .ind-admin .nav-tabs .nav-link.active {
        color: #fff !important;
        background: var(--ia-ink) !important;
        border-color: var(--ia-ink) !important;
    }
    .ind-admin .table {
        color: var(--ia-ink) !important;
        margin-bottom: 0;
    }
    .ind-admin .table thead th {
        background: #f1f5f9 !important;
        color: #1e293b !important;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 1px solid #cbd5e1 !important;
        padding: 12px 16px;
    }
    .ind-admin .table tbody td {
        color: #1e293b !important;
        background: #fff;
        padding: 12px 16px;
        border-color: #e2e8f0;
        vertical-align: middle;
    }
    .ind-admin .table-hover tbody tr:hover td {
        background: #f1f5f9 !important;
        color: #0f172a !important;
    }
    .ind-admin .table-hover tbody tr:hover a:not(.btn) {
        color: var(--ia-primary-d) !important;
    }
    .ind-admin .table-hover tbody tr:hover .text-muted {
        color: #475569 !important;
    }
    .ind-admin .badge {
        font-weight: 600;
        font-size: 11.5px;
        padding: 5px 9px;
        border-radius: 6px;
    }
    .ind-admin .bg-info-transparent {
        background: #e0f2fe !important;
        color: #075985 !important;
        border: 1px solid #bae6fd;
    }
    .ind-admin .bg-dark {
        background: #111f33 !important;
        color: #fff !important;
    }
    .ind-admin .bg-primary {
        background: #1d4ed8 !important;
        color: #fff !important;
    }
    .ind-admin .bg-success {
        background: #15803d !important;
        color: #fff !important;
    }
    .ind-admin .bg-secondary {
        background: #64748b !important;
        color: #fff !important;
    }
    .ind-admin .btn-primary {
        background: var(--ia-primary) !important;
        border-color: var(--ia-primary) !important;
        color: #fff !important;
    }
    .ind-admin .btn-primary:hover,
    .ind-admin .btn-primary:focus {
        background: var(--ia-primary-d) !important;
        border-color: var(--ia-primary-d) !important;
        color: #fff !important;
    }
    .ind-admin .btn-outline-primary {
        color: #1d4ed8 !important;
        border-color: #1d4ed8 !important;
        background: #fff !important;
    }
    .ind-admin .btn-outline-primary:hover,
    .ind-admin .btn-outline-primary:focus {
        color: #fff !important;
        background: #1d4ed8 !important;
        border-color: #1d4ed8 !important;
    }
    .ind-admin .btn-outline-danger {
        color: #b91c1c !important;
        border-color: #dc2626 !important;
        background: #fff !important;
    }
    .ind-admin .btn-outline-danger:hover,
    .ind-admin .btn-outline-danger:focus {
        color: #fff !important;
        background: #dc2626 !important;
        border-color: #dc2626 !important;
    }
    .ind-admin .btn-outline-secondary {
        color: #334155 !important;
        border-color: #94a3b8 !important;
        background: #fff !important;
    }
    .ind-admin .btn-outline-secondary:hover,
    .ind-admin .btn-outline-secondary:focus {
        color: #fff !important;
        background: #334155 !important;
        border-color: #334155 !important;
    }
    .ind-admin .btn-success {
        background: #15803d !important;
        border-color: #15803d !important;
        color: #fff !important;
    }
    .ind-admin .btn-success:hover,
    .ind-admin .btn-success:focus {
        background: #166534 !important;
        border-color: #166534 !important;
        color: #fff !important;
    }
    .ind-admin .btn-light {
        background: #f1f5f9 !important;
        border-color: #cbd5e1 !important;
        color: #1e293b !important;
    }
    .ind-admin .btn-light:hover {
        background: #e2e8f0 !important;
        color: #0f172a !important;
    }
    .ind-admin .form-label {
        color: #1e293b !important;
    }
    .ind-admin .form-control,
    .ind-admin .form-select {
        color: #0f172a !important;
        background-color: #fff !important;
        border-color: #cbd5e1 !important;
    }
    .ind-admin .form-control:focus,
    .ind-admin .form-select:focus {
        border-color: #1d4ed8 !important;
        box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.14) !important;
    }
    .ind-admin .modal-content,
    .ind-modal .modal-content {
        background: #fff !important;
        color: #0f172a !important;
        border-radius: 14px;
        border: 1px solid #cbd5e1;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.25);
    }
    .ind-admin .modal-header,
    .ind-admin .modal-footer,
    .ind-modal .modal-header,
    .ind-modal .modal-footer {
        background: #f8fafc !important;
        border-color: #e2e8f0 !important;
    }
    .ind-modal .form-label,
    .ind-modal .form-check-label {
        color: #1e293b !important;
    }
    .ind-modal .form-control,
    .ind-modal .form-select {
        color: #0f172a !important;
        background-color: #fff !important;
        border-color: #cbd5e1 !important;
    }
    .ind-modal .form-control:focus,
    .ind-modal .form-select:focus {
        border-color: #1d4ed8 !important;
        box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.14) !important;
    }
    .ind-modal .btn-primary {
        background: #1d4ed8 !important;
        border-color: #1d4ed8 !important;
        color: #fff !important;
    }
    .ind-modal .btn-primary:hover {
        background: #1e40af !important;
        border-color: #1e40af !important;
        color: #fff !important;
    }
    .ind-modal .btn-light {
        background: #f1f5f9 !important;
        border-color: #cbd5e1 !important;
        color: #1e293b !important;
    }
    .ind-modal .btn-light:hover {
        background: #e2e8f0 !important;
        color: #0f172a !important;
    }
    .modal-backdrop {
        z-index: 10000 !important;
    }
    .ind-modal {
        z-index: 10050 !important;
    }
    .ind-modal .modal-dialog {
        z-index: 10060 !important;
        margin: 1.5rem auto !important;
    }
    .ind-modal .modal-content {
        position: relative !important;
        z-index: 10070 !important;
        max-height: calc(100vh - 3rem) !important;
        display: flex !important;
        flex-direction: column !important;
        overflow: hidden !important;
    }
    .ind-modal .modal-body {
        overflow-y: auto !important;
    }
</style>
<div class="container-fluid py-4 ind-admin">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1 fw-bold">Industry Page CMS</h1>
            <p class="text-muted mb-0">Manage the hero showcase, clients directory, and FAQs.</p>
        </div>
        <a href="{{ route('home.industries') }}" target="_blank" rel="noopener" class="btn btn-outline-primary">
            <i class="fe fe-external-link me-1"></i> View Live Page
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item">
            <a class="nav-link {{ $tab === 'settings' ? 'active' : '' }}" href="{{ route('admin.industry.index', ['tab' => 'settings']) }}">
                Page Settings &amp; Hero
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $tab === 'clients' ? 'active' : '' }}" href="{{ route('admin.industry.index', ['tab' => 'clients']) }}">
                Clients ({{ $totalClientsCount }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $tab === 'faqs' ? 'active' : '' }}" href="{{ route('admin.industry.index', ['tab' => 'faqs']) }}">
                FAQs ({{ $faqs->count() }})
            </a>
        </li>
    </ul>

    {{-- TAB 1: SETTINGS --}}
    @if($tab === 'settings')
        <form action="{{ route('admin.industry.settings.update') }}" method="POST" class="card shadow-sm">
            @csrf
            @method('PUT')
            <div class="card-body">
                <h5 class="fw-bold mb-3 border-bottom pb-2">Hero Section</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Eyebrow</label>
                        <input type="text" name="eyebrow" class="form-control" value="{{ old('eyebrow', $setting->eyebrow) }}" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Hero Headline</label>
                        <input type="text" name="hero_title" class="form-control" value="{{ old('hero_title', $setting->hero_title) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Hero Subtitle</label>
                        <textarea name="hero_subtitle" rows="2" class="form-control" required>{{ old('hero_subtitle', $setting->hero_subtitle) }}</textarea>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Primary CTA Label</label>
                        <input type="text" name="hero_primary_cta_label" class="form-control" value="{{ old('hero_primary_cta_label', $setting->hero_primary_cta_label) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Primary CTA URL</label>
                        <input type="text" name="hero_primary_cta_url" class="form-control" value="{{ old('hero_primary_cta_url', $setting->hero_primary_cta_url) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Secondary CTA Label</label>
                        <input type="text" name="hero_secondary_cta_label" class="form-control" value="{{ old('hero_secondary_cta_label', $setting->hero_secondary_cta_label) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Secondary CTA URL</label>
                        <input type="text" name="hero_secondary_cta_url" class="form-control" value="{{ old('hero_secondary_cta_url', $setting->hero_secondary_cta_url) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Top Badge Number</label>
                        <input type="text" name="hero_badge_top_number" class="form-control" value="{{ old('hero_badge_top_number', $setting->hero_badge_top_number) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Top Badge Label</label>
                        <input type="text" name="hero_badge_top_label" class="form-control" value="{{ old('hero_badge_top_label', $setting->hero_badge_top_label) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Bottom Badge Number</label>
                        <input type="text" name="hero_badge_bottom_number" class="form-control" value="{{ old('hero_badge_bottom_number', $setting->hero_badge_bottom_number) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Bottom Badge Label</label>
                        <input type="text" name="hero_badge_bottom_label" class="form-control" value="{{ old('hero_badge_bottom_label', $setting->hero_badge_bottom_label) }}">
                    </div>
                </div>

                <h5 class="fw-bold mb-3 border-bottom pb-2">Section Headings</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Featured Clients Title</label>
                        <input type="text" name="featured_title" class="form-control" value="{{ old('featured_title', $setting->featured_title) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Featured Clients Subtitle</label>
                        <input type="text" name="featured_subtitle" class="form-control" value="{{ old('featured_subtitle', $setting->featured_subtitle) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Directory Title</label>
                        <input type="text" name="directory_title" class="form-control" value="{{ old('directory_title', $setting->directory_title) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Directory Subtitle</label>
                        <input type="text" name="directory_subtitle" class="form-control" value="{{ old('directory_subtitle', $setting->directory_subtitle) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">FAQ Title</label>
                        <input type="text" name="faq_title" class="form-control" value="{{ old('faq_title', $setting->faq_title) }}" required>
                    </div>
                </div>

                <h5 class="fw-bold mb-3 border-bottom pb-2">SEO Meta</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $setting->meta_title) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Meta Keywords</label>
                        <input type="text" name="meta_keywords" class="form-control" value="{{ old('meta_keywords', $setting->meta_keywords) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Meta Description</label>
                        <textarea name="meta_description" rows="2" class="form-control">{{ old('meta_description', $setting->meta_description) }}</textarea>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-end">
                <button type="submit" class="btn btn-primary px-4">Save Settings</button>
            </div>
        </form>
    @endif

    {{-- TAB 2: CLIENTS --}}
    @if($tab === 'clients')
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <form id="clientFilterForm" method="GET" action="{{ route('admin.industry.index') }}" class="d-flex flex-wrap gap-2 align-items-center">
                    <input type="hidden" name="tab" value="clients">
                    <input type="search" id="clientSearchInput" name="q" value="{{ $filterSearch }}" class="form-control form-control-sm" style="width:220px;" placeholder="Search client..." autocomplete="off">
                    <select id="clientSectorSelect" name="sector" class="form-select form-select-sm" style="width:190px;" onchange="this.form.submit()">
                        <option value="">All sectors</option>
                        @foreach($sectors as $slug => $label)
                            <option value="{{ $slug }}" @selected($filterSector === $slug)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-outline-secondary">Filter</button>
                    @if($filterSearch !== '' || $filterSector !== '')
                        <a href="{{ route('admin.industry.index', ['tab' => 'clients']) }}" class="btn btn-sm btn-outline-danger">Reset</a>
                    @endif
                </form>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#clientModal" onclick="openClientModal()">
                    <i class="fe fe-plus me-1"></i> Add Client
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:60px;">Order</th>
                            <th>Logo</th>
                            <th>Name</th>
                            <th>Sector</th>
                            <th>Flags</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="clientsTableBody">
                        @forelse($clients as $client)
                            <tr data-client-row data-sector="{{ $client->sector_slug }}" data-search="{{ mb_strtolower(trim($client->name.' '.$client->short_name.' '.$client->sector_label.' '.$client->monogram.' '.$client->website_url)) }}">
                                <td>{{ $client->sort_order }}</td>
                                <td>
                                    @if($client->logo_url)
                                        <img src="{{ $client->logo_url }}" alt="{{ $client->name }}" style="height:34px;max-width:90px;object-fit:contain;">
                                    @else
                                        <span class="badge bg-light text-primary border">{{ $client->monogram }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $client->name }}</div>
                                    @if($client->website_url)
                                        <a href="{{ $client->website_url }}" target="_blank" rel="noopener" class="small text-muted">{{ $client->website_url }}</a>
                                    @endif
                                </td>
                                <td><span class="badge bg-info-transparent text-info">{{ $client->sector_label }}</span></td>
                                <td>
                                    @if($client->is_hero_showcase) <span class="badge bg-dark">Hero</span> @endif
                                    @if($client->is_featured) <span class="badge bg-primary">Featured</span> @endif
                                </td>
                                <td>
                                    <form action="{{ route('admin.industry.clients.toggle', $client) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $client->status === 'active' ? 'btn-success' : 'btn-outline-secondary' }}">
                                            {{ ucfirst($client->status) }}
                                        </button>
                                    </form>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal" data-bs-target="#clientModal"
                                        onclick='openClientModal(@json($client))'>Edit</button>
                                    <form action="{{ route('admin.industry.clients.destroy', $client) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this client?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center py-4 text-muted">No clients found.</td></tr>
                        @endforelse
                        <tr id="clientNoMatchRow" style="display:none;">
                            <td colspan="7" class="text-center py-4 text-muted">No clients found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Client Modal --}}
        <div class="modal fade ind-modal" id="clientModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <form id="clientForm" method="POST" enctype="multipart/form-data" class="modal-content" action="{{ route('admin.industry.clients.store') }}">
                    @csrf
                    <input type="hidden" name="_method" id="clientFormMethod" value="POST">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="clientModalTitle">Add Client</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Client Name *</label>
                            <input type="text" name="name" id="c_name" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Short Name (Hero)</label>
                            <input type="text" name="short_name" id="c_short_name" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Sector Filter *</label>
                            <select name="sector_slug" id="c_sector_slug" class="form-select" required>
                                @foreach($sectors as $slug => $label)
                                    <option value="{{ $slug }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Sector Display Label</label>
                            <input type="text" name="sector_label" id="c_sector_label" class="form-control" placeholder="e.g. Pharmaceuticals">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Monogram</label>
                            <input type="text" name="monogram" id="c_monogram" class="form-control" maxlength="8" placeholder="Auto">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Order</label>
                            <input type="number" name="sort_order" id="c_sort_order" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Website URL</label>
                            <input type="url" name="website_url" id="c_website_url" class="form-control" placeholder="https://example.com">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status *</label>
                            <select name="status" id="c_status" class="form-select" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Logo Image</label>
                            <input type="file" name="logo" class="form-control" accept="image/*,.svg">
                            <div class="form-check mt-1" id="c_remove_logo_wrap" style="display:none;">
                                <input class="form-check-input" type="checkbox" name="remove_logo" value="1" id="c_remove_logo">
                                <label class="form-check-label small" for="c_remove_logo">Remove current logo</label>
                            </div>
                        </div>
                        <div class="col-md-4 d-flex flex-column justify-content-end gap-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="c_is_featured">
                                <label class="form-check-label fw-semibold" for="c_is_featured">Featured Wall</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_hero_showcase" value="1" id="c_is_hero_showcase">
                                <label class="form-check-label fw-semibold" for="c_is_hero_showcase">Hero 3x3 Showcase</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Client</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- TAB 5: FAQS --}}
    @if($tab === 'faqs')
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Buyer FAQs</h6>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#faqModal" onclick="openFaqModal()">
                    <i class="fe fe-plus me-1"></i> Add FAQ
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Order</th><th>Question</th><th>Status</th><th class="text-end">Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse($faqs as $faq)
                            <tr>
                                <td>{{ $faq->sort_order }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $faq->question }}</div>
                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit($faq->answer, 110) }}</div>
                                </td>
                                <td><span class="badge {{ $faq->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($faq->status) }}</span></td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#faqModal" onclick='openFaqModal(@json($faq))'>Edit</button>
                                    <form action="{{ route('admin.industry.faqs.destroy', $faq) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this FAQ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">No FAQs found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal fade ind-modal" id="faqModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <form id="faqForm" method="POST" class="modal-content" action="{{ route('admin.industry.faqs.store') }}">
                    @csrf
                    <input type="hidden" name="_method" id="faqFormMethod" value="POST">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="faqModalTitle">Add FAQ</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Order</label>
                            <input type="number" name="sort_order" id="f_sort_order" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status *</label>
                            <select name="status" id="f_status" class="form-select" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Question *</label>
                            <input type="text" name="question" id="f_question" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Answer *</label>
                            <textarea name="answer" id="f_answer" rows="4" class="form-control" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save FAQ</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

<script>
    (function () {
        document.querySelectorAll('.ind-modal').forEach(function (modal) {
            if (modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }
        });
    })();

    function openClientModal(item) {
        var form = document.getElementById('clientForm');
        var method = document.getElementById('clientFormMethod');
        var title = document.getElementById('clientModalTitle');
        var rmWrap = document.getElementById('c_remove_logo_wrap');
        document.getElementById('c_remove_logo').checked = false;

        if (item) {
            title.textContent = 'Edit Client';
            form.action = '{{ url("/admin/industry-page/clients") }}/' + item.id;
            method.value = 'PUT';
            document.getElementById('c_name').value = item.name || '';
            document.getElementById('c_short_name').value = item.short_name || '';
            document.getElementById('c_sector_slug').value = item.sector_slug || 'pharma';
            document.getElementById('c_sector_label').value = item.sector_label || '';
            document.getElementById('c_monogram').value = item.monogram || '';
            document.getElementById('c_sort_order').value = item.sort_order ?? 0;
            document.getElementById('c_website_url').value = item.website_url || '';
            document.getElementById('c_status').value = item.status || 'active';
            document.getElementById('c_is_featured').checked = !!item.is_featured;
            document.getElementById('c_is_hero_showcase').checked = !!item.is_hero_showcase;
            rmWrap.style.display = item.logo_path ? 'block' : 'none';
        } else {
            title.textContent = 'Add Client';
            form.action = '{{ route("admin.industry.clients.store") }}';
            method.value = 'POST';
            form.reset();
            document.getElementById('c_sort_order').value = 0;
            document.getElementById('c_status').value = 'active';
            rmWrap.style.display = 'none';
        }
    }

    function openFaqModal(item) {
        var form = document.getElementById('faqForm');
        var method = document.getElementById('faqFormMethod');
        var title = document.getElementById('faqModalTitle');

        if (item) {
            title.textContent = 'Edit FAQ';
            form.action = '{{ url("/admin/industry-page/faqs") }}/' + item.id;
            method.value = 'PUT';
            document.getElementById('f_question').value = item.question || '';
            document.getElementById('f_answer').value = item.answer || '';
            document.getElementById('f_sort_order').value = item.sort_order ?? 0;
            document.getElementById('f_status').value = item.status || 'active';
        } else {
            title.textContent = 'Add FAQ';
            form.action = '{{ route("admin.industry.faqs.store") }}';
            method.value = 'POST';
            form.reset();
            document.getElementById('f_sort_order').value = 0;
            document.getElementById('f_status').value = 'active';
        }
    }

    (function () {
        var searchInput = document.getElementById('clientSearchInput');
        var rows = Array.prototype.slice.call(document.querySelectorAll('#clientsTableBody tr[data-client-row]'));
        var emptyRow = document.getElementById('clientNoMatchRow');
        if (!searchInput || !rows.length) return;

        function filterLive() {
            var q = searchInput.value.trim().toLowerCase();
            var visible = 0;
            rows.forEach(function (row) {
                var hay = row.getAttribute('data-search') || '';
                var show = !q || hay.indexOf(q) !== -1;
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            if (emptyRow) {
                emptyRow.style.display = visible === 0 ? '' : 'none';
            }
        }

        searchInput.addEventListener('input', filterLive);
    })();
</script>
@endsection
