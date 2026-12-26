@extends('admin.master')

@section('title')
    Team Members & Departments
@endsection

@section('content')
<style>
    .tm-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.52);
        backdrop-filter: blur(2px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 100000;
        padding: 16px;
    }
    .tm-modal-overlay.show {
        display: flex;
    }
    .tm-modal-card {
        background: #ffffff;
        border-radius: 14px;
        width: 100%;
        max-width: 440px;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.22);
        animation: tmModalPop 0.16s ease-out;
        overflow: hidden;
    }
    .tm-modal-card.tm-modal-delete {
        max-width: 410px;
        padding: 24px;
        text-align: center;
    }
    @keyframes tmModalPop {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    .tm-modal-icon-danger {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: #fef2f2;
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 12px;
    }
    .tm-btn-danger {
        background: #dc2626;
        border: 1px solid #dc2626;
        color: #ffffff !important;
        font-weight: 600;
        font-size: 13px;
        padding: 8px 16px;
        border-radius: 7px;
        cursor: pointer;
        transition: background 0.15s ease;
    }
    .tm-btn-danger:hover {
        background: #b91c1c;
        border-color: #b91c1c;
    }
    .tm-page {
        padding: 16px 6px 24px;
    }
    .tm-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }
    .tm-title {
        font-size: 20px;
        font-weight: 700;
        color: #111827;
        margin: 0;
        line-height: 1.25;
    }
    .tm-subtitle {
        font-size: 12.5px;
        color: #6b7280;
        margin: 2px 0 0;
    }
    .tm-btn-primary {
        background: #f7941d;
        border: 1px solid #f7941d;
        color: #ffffff !important;
        font-weight: 600;
        font-size: 13px;
        padding: 7px 14px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: background 0.15s ease;
    }
    .tm-btn-primary:hover {
        background: #e0820f;
        border-color: #e0820f;
        color: #ffffff !important;
    }
    .tm-btn-outline {
        background: #ffffff;
        border: 1px solid #d1d5db;
        color: #1f2937 !important;
        font-weight: 600;
        font-size: 13px;
        padding: 7px 14px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .tm-btn-outline:hover {
        background: #f9fafb;
        border-color: #9ca3af;
        color: #111827 !important;
    }

    /* Compact Stat Cards */
    .tm-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 14px;
    }
    @media (max-width: 991px) {
        .tm-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 575px) {
        .tm-stats-grid { grid-template-columns: 1fr; }
    }
    .tm-stat-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }
    .tm-stat-label {
        font-size: 12px;
        font-weight: 500;
        color: #6b7280;
        margin-bottom: 2px;
    }
    .tm-stat-value {
        font-size: 22px;
        font-weight: 700;
        line-height: 1.1;
        color: #111827;
    }
    .tm-stat-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }
    .tm-icon-blue { background: #eff6ff; color: #2563eb; }
    .tm-icon-green { background: #ecfdf5; color: #059669; }
    .tm-icon-red { background: #fef2f2; color: #dc2626; }
    .tm-icon-amber { background: #fffbeb; color: #d97706; }

    /* Main Card & Tabs */
    .tm-main-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }
    .tm-tabs-bar {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px 0;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        margin: 0;
        list-style: none;
    }
    .tm-tabs-bar .tm-tab-btn {
        background: transparent;
        border: none;
        border-bottom: 2.5px solid transparent;
        color: #4b5563 !important;
        font-size: 13.5px;
        font-weight: 600;
        padding: 9px 14px 10px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
        border-radius: 6px 6px 0 0;
        transition: all 0.15s ease;
    }
    .tm-tabs-bar .tm-tab-btn:hover {
        color: #111827 !important;
        background: #f3f4f6;
    }
    .tm-tabs-bar .tm-tab-btn.active {
        color: #111827 !important;
        background: #ffffff;
        border-bottom-color: #f7941d;
        border-top: 1px solid #e5e7eb;
        border-left: 1px solid #e5e7eb;
        border-right: 1px solid #e5e7eb;
        margin-bottom: -1px;
    }
    .tm-count-pill {
        font-size: 11px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 999px;
        line-height: 1.3;
    }
    .tm-count-amber { background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; }
    .tm-count-blue { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }

    .tm-card-body {
        padding: 14px 16px;
    }

    /* Filter Bar */
    .tm-filter-bar {
        display: grid;
        grid-template-columns: 1.6fr 1fr 0.75fr auto;
        gap: 10px;
        align-items: end;
        margin-bottom: 14px;
        padding: 12px;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
    }
    @media (max-width: 991px) {
        .tm-filter-bar { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 575px) {
        .tm-filter-bar { grid-template-columns: 1fr; }
    }
    .tm-filter-bar label {
        display: block;
        font-size: 11.5px;
        font-weight: 600;
        color: #374151 !important;
        margin-bottom: 4px !important;
    }
    .tm-control {
        height: 36px !important;
        padding: 6px 10px !important;
        font-size: 13px !important;
        border: 1px solid #d1d5db !important;
        border-radius: 6px !important;
        background-color: #ffffff !important;
        color: #111827 !important;
    }
    .tm-control:focus {
        border-color: #f7941d !important;
        box-shadow: 0 0 0 2px rgba(247, 148, 29, 0.15) !important;
        outline: none;
    }
    .tm-filter-actions {
        display: flex;
        gap: 6px;
        align-items: center;
    }
    .tm-filter-actions .tm-btn-primary,
    .tm-filter-actions .tm-btn-outline {
        height: 36px;
        padding: 0 14px;
        white-space: nowrap;
    }

    /* Clean Table (overrides blinding orange theme hover) */
    .tm-table-wrap {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        overflow-x: auto;
    }
    .tm-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
        font-size: 13px;
        color: #1f2937;
    }
    .tm-table thead th {
        background: #f8fafc;
        color: #374151;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        padding: 10px 12px;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
    }
    .tm-table tbody td {
        padding: 10px 12px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        background: #ffffff;
        color: #1f2937;
    }
    .tm-table tbody tr:last-child td {
        border-bottom: none;
    }
    .tm-table tbody tr:hover td {
        background: #f8fafc !important;
        color: #111827 !important;
    }

    .tm-order-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 28px;
        height: 26px;
        padding: 0 6px;
        background: #f3f4f6;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        color: #374151;
    }
    .tm-avatar {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid #e5e7eb;
        flex-shrink: 0;
    }
    .tm-avatar-fallback {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fed7aa;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 16px;
        flex-shrink: 0;
    }
    .tm-dept-badge {
        display: inline-block;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.3;
        border-radius: 6px;
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        white-space: nowrap;
    }
    .tm-member-count-link {
        display: inline-block;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.3;
        border-radius: 6px;
        background: #fff7ed;
        color: #c2410c !important;
        border: 1px solid #fed7aa;
        text-decoration: none;
        white-space: nowrap;
    }
    .tm-member-count-link:hover {
        background: #ffedd5;
    }
    .tm-status-btn {
        border: none;
        border-radius: 999px;
        padding: 4px 12px;
        font-size: 11.5px;
        font-weight: 700;
        line-height: 1.3;
        cursor: pointer;
        transition: opacity 0.15s ease;
    }
    .tm-status-btn:hover { opacity: 0.88; }
    .tm-status-active { background: #10b981; color: #ffffff; }
    .tm-status-inactive { background: #6b7280; color: #ffffff; }

    .tm-action-btn {
        width: 32px;
        height: 32px;
        padding: 0;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .tm-action-edit {
        background: #fffbeb;
        color: #b45309 !important;
        border: 1px solid #fde68a;
    }
    .tm-action-edit:hover {
        background: #fef3c7;
        color: #92400e !important;
    }
    .tm-action-delete {
        background: #fef2f2;
        color: #dc2626 !important;
        border: 1px solid #fecaca;
    }
    .tm-action-delete:hover {
        background: #fee2e2;
        color: #b91c1c !important;
    }

    /* Inline Add Department Card */
    .tm-create-dept-box {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 14px;
        margin-bottom: 14px;
    }
    .tm-create-dept-grid {
        display: grid;
        grid-template-columns: 1.4fr 1.2fr 0.6fr 0.6fr auto;
        gap: 10px;
        align-items: end;
    }
    @media (max-width: 991px) {
        .tm-create-dept-grid { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 575px) {
        .tm-create-dept-grid { grid-template-columns: 1fr; }
    }
    .tm-create-dept-box label {
        display: block;
        font-size: 11.5px;
        font-weight: 600;
        color: #374151 !important;
        margin-bottom: 4px !important;
    }
</style>

<div class="tm-page container-fluid">
    {{-- Page Header --}}
    <div class="tm-header">
        <div>
            <h1 class="tm-title">Team Management</h1>
            <p class="tm-subtitle">Manage About Us team members and departments cleanly from one place.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('team-members.index', ['tab' => 'departments']) }}" class="tm-btn-outline">
                <i class="fe fe-folder-plus"></i> Add Department
            </a>
            <a href="{{ route('team-members.create') }}" class="tm-btn-primary">
                <i class="fe fe-user-plus"></i> Add Team Member
            </a>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('message'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3 mb-3" role="alert">
            <i class="fe fe-check-circle me-1"></i> {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show py-2 px-3 mb-3" role="alert">
            <i class="fe fe-alert-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show py-2 px-3 mb-3" role="alert">
            <ul class="mb-0 ps-3 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="tm-stats-grid">
        <div class="tm-stat-card">
            <div>
                <div class="tm-stat-label">Total Members</div>
                <div class="tm-stat-value">{{ $stats['total_members'] }}</div>
            </div>
            <span class="tm-stat-icon tm-icon-blue">
                <i class="fe fe-users"></i>
            </span>
        </div>
        <div class="tm-stat-card">
            <div>
                <div class="tm-stat-label">Active Members</div>
                <div class="tm-stat-value" style="color: #059669;">{{ $stats['active_members'] }}</div>
            </div>
            <span class="tm-stat-icon tm-icon-green">
                <i class="fe fe-user-check"></i>
            </span>
        </div>
        <div class="tm-stat-card">
            <div>
                <div class="tm-stat-label">Inactive Members</div>
                <div class="tm-stat-value" style="color: #dc2626;">{{ $stats['inactive_members'] }}</div>
            </div>
            <span class="tm-stat-icon tm-icon-red">
                <i class="fe fe-user-x"></i>
            </span>
        </div>
        <div class="tm-stat-card">
            <div>
                <div class="tm-stat-label">Departments</div>
                <div class="tm-stat-value" style="color: #d97706;">{{ $stats['total_departments'] }}</div>
            </div>
            <span class="tm-stat-icon tm-icon-amber">
                <i class="fe fe-layers"></i>
            </span>
        </div>
    </div>

    {{-- Main Tabbed Card --}}
    <div class="tm-main-card">
        <ul class="tm-tabs-bar" id="teamManagementTabs" role="tablist">
            <li role="presentation">
                <a href="{{ route('team-members.index') }}"
                   class="tm-tab-btn text-decoration-none {{ $activeTab !== 'departments' ? 'active' : '' }}"
                   id="members-tab">
                    <i class="fe fe-users"></i>
                    <span>Team Members</span>
                    <span class="tm-count-pill tm-count-amber">{{ $stats['total_members'] }}</span>
                </a>
            </li>
            <li role="presentation">
                <a href="{{ route('team-members.index', ['tab' => 'departments']) }}"
                   class="tm-tab-btn text-decoration-none {{ $activeTab === 'departments' ? 'active' : '' }}"
                   id="departments-tab">
                    <i class="fe fe-layers"></i>
                    <span>Departments</span>
                    <span class="tm-count-pill tm-count-blue">{{ $stats['total_departments'] }}</span>
                </a>
            </li>
        </ul>

        <div class="tm-card-body">
            <div class="tab-content" id="teamManagementTabsContent">
                {{-- TAB 1: TEAM MEMBERS --}}
                <div class="tab-pane fade {{ $activeTab !== 'departments' ? 'show active' : '' }}" id="members-pane" role="tabpanel">
                    <form method="GET" action="{{ route('team-members.index') }}" class="tm-filter-bar">
                        <div>
                            <label>Search</label>
                            <input type="text"
                                   name="search"
                                   class="form-control tm-control"
                                   placeholder="Search by name, designation or department..."
                                   value="{{ request('search') }}">
                        </div>
                        <div>
                            <label>Department</label>
                            <select name="department" class="form-select tm-control">
                                <option value="">All Departments</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->name }}" {{ request('department') === $dept->name ? 'selected' : '' }}>
                                        {{ $dept->name }} ({{ $dept->members_count }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label>Status</label>
                            <select name="status" class="form-select tm-control">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="tm-filter-actions">
                            <button type="submit" class="tm-btn-primary">
                                <i class="fe fe-filter"></i> Filter
                            </button>
                            <a href="{{ route('team-members.index') }}" class="tm-btn-outline">
                                Reset
                            </a>
                        </div>
                    </form>

                    <div class="tm-table-wrap">
                        <table class="tm-table">
                            <thead>
                                <tr>
                                    <th style="width: 65px;">Order</th>
                                    <th>Member</th>
                                    <th>Designation</th>
                                    <th>Department</th>
                                    <th style="width: 110px;">Status</th>
                                    <th class="text-end" style="width: 105px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($team_members as $member)
                                    <tr>
                                        <td>
                                            <span class="tm-order-badge">{{ $member->sort_order }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if($member->image)
                                                    <img src="{{ asset($member->image) }}" alt="{{ $member->name }}" class="tm-avatar">
                                                @else
                                                    <span class="tm-avatar-fallback">{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                                                @endif
                                                <div class="min-w-0">
                                                    <div class="fw-semibold" style="color: #111827;">{{ $member->name }}</div>
                                                    @if($member->bio)
                                                        <div class="text-muted small text-truncate" style="max-width: 240px;">
                                                            {{ $member->bio }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $member->designation }}</td>
                                        <td>
                                            <span class="tm-dept-badge">{{ $member->department }}</span>
                                        </td>
                                        <td>
                                            <form action="{{ route('team-members.toggle-status', $member->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="tm-status-btn {{ $member->status === 'active' ? 'tm-status-active' : 'tm-status-inactive' }}"
                                                        title="Click to toggle status">
                                                    {{ ucfirst($member->status) }}
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex gap-1">
                                                <a href="{{ route('team-members.edit', $member->id) }}" class="tm-action-btn tm-action-edit" title="Edit">
                                                    <i class="fe fe-edit"></i>
                                                </a>
                                                <button type="button"
                                                        class="tm-action-btn tm-action-delete"
                                                        title="Delete"
                                                        data-delete-url="{{ route('team-members.delete', $member, false) }}"
                                                        data-delete-method="POST"
                                                        data-delete-title="Delete Team Member?"
                                                        data-delete-name="{{ $member->name }}"
                                                        onclick="openTmDeleteModal(this)">
                                                    <i class="fe fe-trash-2"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            No team members found.
                                            <a href="{{ route('team-members.create') }}" class="fw-semibold ms-1" style="color: #d97706;">Add your first member</a>.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- TAB 2: DEPARTMENTS --}}
                <div class="tab-pane fade {{ $activeTab === 'departments' ? 'show active' : '' }}" id="departments-pane" role="tabpanel">
                    <div class="tm-create-dept-box">
                        <div class="fw-bold mb-2" style="font-size: 13.5px; color: #111827;">
                            <i class="fe fe-plus-circle me-1" style="color: #f7941d;"></i> Create New Department
                        </div>
                        <form action="{{ route('team-departments.store') }}" method="POST" class="tm-create-dept-grid">
                            @csrf
                            <div>
                                <label>Department Name *</label>
                                <input type="text"
                                       name="name"
                                       id="newDepartmentName"
                                       class="form-control tm-control"
                                       placeholder="e.g. Support & Operations"
                                       value="{{ old('name') }}"
                                       required>
                            </div>
                            <div>
                                <label>Section Subtitle</label>
                                <input type="text"
                                       name="subtitle"
                                       class="form-control tm-control"
                                       placeholder="OUR TEAM MEMBERS"
                                       value="{{ old('subtitle', 'OUR TEAM MEMBERS') }}">
                            </div>
                            <div>
                                <label>Order</label>
                                <input type="number"
                                       name="sort_order"
                                       class="form-control tm-control"
                                       min="1"
                                       value="{{ old('sort_order', ($departments->max('sort_order') ?? 0) + 1) }}">
                            </div>
                            <div>
                                <label>Status</label>
                                <select name="status" class="form-select tm-control">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            <div>
                                <button type="submit" class="tm-btn-primary" style="height: 36px; white-space: nowrap;">
                                    <i class="fe fe-save"></i> Create
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="tm-table-wrap">
                        <table class="tm-table">
                            <thead>
                                <tr>
                                    <th style="width: 70px;">Order</th>
                                    <th>Department Name</th>
                                    <th>Section Subtitle</th>
                                    <th style="width: 120px;">Members</th>
                                    <th style="width: 110px;">Status</th>
                                    <th class="text-end" style="width: 105px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($departments as $dept)
                                    <tr>
                                        <td>
                                            <span class="tm-order-badge">{{ $dept->sort_order }}</span>
                                        </td>
                                        <td class="fw-semibold" style="color: #111827;">{{ $dept->name }}</td>
                                        <td class="text-muted">{{ $dept->subtitle ?: 'OUR TEAM MEMBERS' }}</td>
                                        <td>
                                            <a href="{{ route('team-members.index', ['department' => $dept->name]) }}"
                                               class="tm-member-count-link">
                                                {{ $dept->members_count }} member{{ $dept->members_count === 1 ? '' : 's' }}
                                            </a>
                                        </td>
                                        <td>
                                            <form action="{{ route('team-departments.toggle-status', $dept->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="tm-status-btn {{ $dept->status === 'active' ? 'tm-status-active' : 'tm-status-inactive' }}"
                                                        title="Click to toggle status">
                                                    {{ ucfirst($dept->status) }}
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex gap-1">
                                                <button type="button"
                                                        class="tm-action-btn tm-action-edit"
                                                        title="Edit Department"
                                                        data-dept="{{ json_encode($dept) }}"
                                                        onclick="openEditDeptModal(this)">
                                                    <i class="fe fe-edit"></i>
                                                </button>
                                                <button type="button"
                                                        class="tm-action-btn tm-action-delete"
                                                        title="Delete Department"
                                                        data-delete-url="{{ route('team-departments.destroy', $dept->id) }}"
                                                        data-delete-title="Delete Department?"
                                                        data-delete-name="{{ $dept->name }}"
                                                        onclick="openTmDeleteModal(this)">
                                                    <i class="fe fe-trash-2"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            No departments found. Create your first department above.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Edit Department Modal (custom overlay — never blocked by Bootstrap backdrop) --}}
<div class="tm-modal-overlay" id="editDepartmentModal" role="dialog" aria-modal="true" aria-labelledby="editDeptModalTitle">
    <div class="tm-modal-card">
        <form id="editDepartmentForm" method="POST">
            @csrf
            @method('PUT')
            <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom" style="background: #f9fafb;">
                <h5 class="mb-0 fw-bold" id="editDeptModalTitle" style="font-size: 15px; color: #111827;">Edit Department</h5>
                <button type="button" class="btn-close" aria-label="Close" onclick="closeEditDeptModal()"></button>
            </div>
            <div class="p-3">
                <div class="mb-3">
                    <label class="form-label fw-semibold small" style="color: #374151;">Department Name *</label>
                    <input type="text" name="name" id="editDeptName" class="form-control tm-control" required>
                    <small class="text-muted">Renaming updates all assigned team members automatically.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small" style="color: #374151;">Section Subtitle</label>
                    <input type="text" name="subtitle" id="editDeptSubtitle" class="form-control tm-control" placeholder="OUR TEAM MEMBERS">
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label fw-semibold small" style="color: #374151;">Sort Order</label>
                        <input type="number" name="sort_order" id="editDeptOrder" class="form-control tm-control" min="1">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small" style="color: #374151;">Status</label>
                        <select name="status" id="editDeptStatus" class="form-select tm-control">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 px-3 py-2 border-top" style="background: #f9fafb;">
                <button type="button" class="tm-btn-outline" onclick="closeEditDeptModal()">Cancel</button>
                <button type="submit" class="tm-btn-primary">Update Department</button>
            </div>
        </form>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div class="tm-modal-overlay" id="tmDeleteModal" role="dialog" aria-modal="true" aria-labelledby="tmDeleteModalTitle">
    <div class="tm-modal-card tm-modal-delete">
        <div class="tm-modal-icon-danger">
            <i class="fe fe-trash-2"></i>
        </div>
        <h5 class="fw-bold mb-2" id="tmDeleteModalTitle" style="font-size: 17px; color: #0f172a;">Confirm Delete?</h5>
        <p class="mb-4" style="font-size: 13.5px; color: #64748b; line-height: 1.5;">
            Are you sure you want to delete <strong id="tmDeleteTargetName" style="color: #111827;">this item</strong>? This action cannot be undone.
        </p>
        <div class="d-flex justify-content-center gap-2">
            <button type="button" class="tm-btn-outline" onclick="closeTmDeleteModal()">Cancel</button>
            <form id="tmDeleteForm" method="POST" action="" class="m-0">
                @csrf
                @method('DELETE')
                <button type="submit" class="tm-btn-danger">Yes, Delete</button>
            </form>
        </div>
    </div>
</div>

<script>
    function switchToDepartmentTab() {
        var deptTab = document.getElementById('departments-tab');
        if (deptTab && window.bootstrap) {
            bootstrap.Tab.getOrCreateInstance(deptTab).show();
            setTimeout(function () {
                var input = document.getElementById('newDepartmentName');
                if (input) input.focus();
            }, 200);
        }
    }

    function openEditDeptModal(button) {
        var dept = JSON.parse(button.getAttribute('data-dept') || '{}');
        var modalEl = document.getElementById('editDepartmentModal');
        if (modalEl.parentElement !== document.body) {
            document.body.appendChild(modalEl);
        }

        var form = document.getElementById('editDepartmentForm');
        form.action = "{{ url('/team-departments') }}/" + dept.id;
        document.getElementById('editDeptName').value = dept.name || '';
        document.getElementById('editDeptSubtitle').value = dept.subtitle || 'OUR TEAM MEMBERS';
        document.getElementById('editDeptOrder').value = dept.sort_order ?? 1;
        document.getElementById('editDeptStatus').value = dept.status || 'active';

        modalEl.classList.add('show');
    }

    function closeEditDeptModal() {
        document.getElementById('editDepartmentModal').classList.remove('show');
    }

    function openTmDeleteModal(button) {
        var modalEl = document.getElementById('tmDeleteModal');
        if (modalEl.parentElement !== document.body) {
            document.body.appendChild(modalEl);
        }

        var form = document.getElementById('tmDeleteForm');
        form.action = button.dataset.deleteUrl;
        form.elements['_method'].disabled = button.dataset.deleteMethod === 'POST';
        form.querySelector('button[type="submit"]').disabled = false;
        document.getElementById('tmDeleteModalTitle').textContent = button.getAttribute('data-delete-title') || 'Confirm Delete?';
        document.getElementById('tmDeleteTargetName').textContent = button.getAttribute('data-delete-name') || 'this item';

        modalEl.classList.add('show');
    }

    function closeTmDeleteModal() {
        document.getElementById('tmDeleteModal').classList.remove('show');
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('tmDeleteForm').addEventListener('submit', function () {
            this.querySelector('button[type="submit"]').disabled = true;
        });

        ['editDepartmentModal', 'tmDeleteModal'].forEach(function (id) {
            var el = document.getElementById(id);
            if (!el) return;
            document.body.appendChild(el);
            el.addEventListener('click', function (e) {
                if (e.target === el) {
                    el.classList.remove('show');
                }
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeEditDeptModal();
                closeTmDeleteModal();
            }
        });

        var membersTab = document.getElementById('members-tab');
        var deptTab = document.getElementById('departments-tab');
        if (membersTab) {
            membersTab.addEventListener('shown.bs.tab', function () {
                var url = new URL(window.location.href);
                url.searchParams.delete('tab');
                window.history.replaceState({}, '', url);
            });
        }
        if (deptTab) {
            deptTab.addEventListener('shown.bs.tab', function () {
                var url = new URL(window.location.href);
                url.searchParams.set('tab', 'departments');
                window.history.replaceState({}, '', url);
            });
        }
    });
</script>
@endsection
