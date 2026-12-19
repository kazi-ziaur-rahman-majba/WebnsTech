@extends('admin.master')

@section('title')
    Applicant List
@endsection

@section('content')

    <style>
        .applicant-card {
            background: #ffffff;
            border: 1px solid #e8ecf2;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            width: 100%;
            max-width: 100%;
        }
        .applicant-card .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .applicant-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            padding: 20px 24px;
            background: linear-gradient(180deg, #ffffff 0%, #fafbfe 100%);
            border-bottom: 1px solid #eef1f6;
        }
        .applicant-title-group {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .applicant-title {
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            letter-spacing: -0.01em;
        }
        .applicant-count-badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 9999px;
            background: #eef2ff;
            color: #4f46e5;
            font-size: 12px;
            font-weight: 600;
        }
        .applicant-controls-group {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .applicant-show-select,
        .applicant-filter-select {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 6px 12px;
            background: #ffffff;
            font-size: 13px;
            color: #64748b;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .applicant-show-select:hover,
        .applicant-filter-select:hover {
            border-color: #cbd5e1;
        }
        .applicant-show-select:focus-within,
        .applicant-filter-select:focus-within {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
        }
        .applicant-show-select select,
        .applicant-filter-select select {
            border: none;
            outline: none;
            background: transparent;
            font-weight: 600;
            color: #1e293b;
            cursor: pointer;
            font-size: 13px;
        }
        .btn-filter-reset {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 12px;
            border-radius: 9px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
            font-size: 12.5px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .btn-filter-reset:hover {
            background: #f8fafc;
            color: #0f172a;
            border-color: #cbd5e1;
        }
        .btn-export-csv {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: #ffffff !important;
            border: none;
            border-radius: 9px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(79, 70, 229, 0.25);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .btn-export-csv:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.32);
        }
        .applicant-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }
        .applicant-table thead th {
            background-color: #f8fafc;
            color: #475569;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 12px 10px;
            border-bottom: 1px solid #e8ecf2;
            white-space: nowrap;
        }
        .applicant-table tbody tr.applicant-row {
            border-bottom: 1px solid #f1f5f9;
            transition: background-color 0.15s ease;
        }
        .applicant-table tbody tr.applicant-row:hover {
            background-color: #f8fafc;
        }
        .applicant-table tbody td {
            padding: 12px 10px;
            font-size: 13px;
            color: #334155;
            vertical-align: middle;
            word-break: break-word;
        }
        .applicant-name-cell {
            font-weight: 600;
            color: #0f172a;
        }
        .department-pill {
            display: inline-flex;
            align-items: center;
            max-width: 120px;
            padding: 4px 9px;
            border-radius: 7px;
            background: #f1f5f9;
            color: #334155;
            font-size: 12px;
            font-weight: 600;
            white-space: normal;
        }
        .applied-position-text {
            max-width: 120px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            cursor: pointer;
            color: #334155;
            transition: color 0.15s ease;
        }
        .applied-position-text:hover {
            color: #4f46e5;
        }
        .applied-position-text.expanded {
            white-space: normal;
            overflow: visible;
            text-overflow: unset;
            word-break: break-word;
        }
        .btn-expand-row {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            cursor: pointer;
            margin-right: 4px;
            transition: all 0.15s ease;
        }
        .btn-expand-row:hover {
            border-color: #6366f1;
            color: #6366f1;
        }
        .btn-expand-row.active {
            background: #ef4444;
            border-color: #ef4444;
            color: #ffffff;
        }
        .action-icon-btn {
            width: 32px;
            height: 32px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #ffffff;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .action-icon-btn:hover {
            background: #eef2ff;
            border-color: #c7d2fe;
            color: #4f46e5;
        }
        .action-icon-btn.delete-btn:hover {
            background: #fef2f2;
            border-color: #fecaca;
            color: #dc2626;
        }
        .applicant-expand-row td {
            background-color: #f8fafc;
            padding: 16px 24px !important;
            border-bottom: 1px solid #e2e8f0;
        }
        .status-toggles-wrap {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 28px;
        }
        .status-toggle-item {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }
        .status-toggle-label {
            font-size: 12px;
            font-weight: 600;
            color: #334155;
        }
        .applicant-empty-state {
            text-align: center;
            padding: 48px 20px !important;
            color: #64748b;
        }
        .applicant-empty-state i {
            font-size: 28px;
            color: #cbd5e1;
            margin-bottom: 10px;
            display: block;
        }
        .delete-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(2px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1050;
            padding: 16px;
        }
        .delete-modal-backdrop.show {
            display: flex;
        }
        .delete-modal-box {
            background: #ffffff;
            border-radius: 14px;
            width: 100%;
            max-width: 420px;
            padding: 24px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.18);
            text-align: center;
            animation: modalPopIn 0.16s ease-out;
        }
        @keyframes modalPopIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        .delete-modal-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #fef2f2;
            color: #dc2626;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 14px;
        }
        .delete-modal-title {
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }
        .delete-modal-desc {
            font-size: 13.5px;
            color: #64748b;
            margin-bottom: 22px;
            line-height: 1.5;
        }
        .delete-modal-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .btn-modal-cancel {
            padding: 8px 18px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-modal-cancel:hover {
            background: #f8fafc;
        }
        .btn-modal-confirm {
            padding: 8px 18px;
            border-radius: 8px;
            border: none;
            background: #dc2626;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-modal-confirm:hover {
            background: #b91c1c;
        }
    </style>

    @php
        $permissionData = json_decode(Auth::user()->permission, true);
        $canViewName = $permissionData && isset($permissionData['career_all']['job_application_all']['job_application_name']) && $permissionData['career_all']['job_application_all']['job_application_name'] == 'job_application_name';
        $canViewEmail = $permissionData && isset($permissionData['career_all']['job_application_all']['job_application_email']) && $permissionData['career_all']['job_application_all']['job_application_email'] == 'job_application_email';
        $canChecked = $permissionData && isset($permissionData['career_all']['job_application_all']['job_application_checked']) && $permissionData['career_all']['job_application_all']['job_application_checked'] == 'job_application_checked';
        $canShortlisted = $permissionData && isset($permissionData['career_all']['job_application_all']['job_application_shortlisted']) && $permissionData['career_all']['job_application_all']['job_application_shortlisted'] == 'job_application_shortlisted';
        $canInterviewCall = $permissionData && isset($permissionData['career_all']['job_application_all']['job_application_interview_call']) && $permissionData['career_all']['job_application_all']['job_application_interview_call'] == 'job_application_interview_call';
        $canRejected = $permissionData && isset($permissionData['career_all']['job_application_all']['job_application_rejected']) && $permissionData['career_all']['job_application_all']['job_application_rejected'] == 'job_application_rejected';
        $canHired = $permissionData && isset($permissionData['career_all']['job_application_all']['job_application_hired']) && $permissionData['career_all']['job_application_all']['job_application_hired'] == 'job_application_hired';
        $canDetail = $permissionData && isset($permissionData['career_all']['job_application_all']['job_application_detail']) && $permissionData['career_all']['job_application_all']['job_application_detail'] == 'job_application_detail';
        $canDelete = $permissionData && isset($permissionData['career_all']['job_application_all']['job_application_delete']) && $permissionData['career_all']['job_application_all']['job_application_delete'] == 'job_application_delete';
    @endphp

    <section class="py-4">
        @if(session('message'))
            <p class="text-center text-muted mb-3">{{ session('message') }}</p>
        @endif

        <div class="applicant-card">
            <div class="applicant-toolbar">
                <div class="applicant-title-group">
                    <h4 class="applicant-title">Applicant List</h4>
                    <span class="applicant-count-badge">{{ $career_job_applications->count() }} {{ Str::plural('applicant', $career_job_applications->count()) }}</span>
                    <div class="applicant-show-select">
                        <span>Show:</span>
                        <select id="applicantPageSize">
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="all">All</option>
                        </select>
                    </div>
                </div>

                <div class="applicant-controls-group">
                    <form method="GET" action="{{ route('career-job-application.index') }}" class="d-flex align-items-center gap-2 m-0">
                        <div class="applicant-filter-select">
                            <i class="fa fa-filter"></i>
                            <select name="department_id" id="departmentFilter" onchange="this.form.submit()" aria-label="Filter by Department">
                                <option value="">All Departments</option>
                                @foreach($career_departments as $department)
                                    <option value="{{ $department->id }}" {{ (string) $selected_department === (string) $department->id ? 'selected' : '' }}>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @if(!empty($selected_department))
                            <a href="{{ route('career-job-application.index') }}" class="btn-filter-reset" title="Clear department filter">
                                <i class="fa fa-times"></i> Reset
                            </a>
                        @endif
                    </form>

                    <button type="button" id="exportApplicantCsv" class="btn-export-csv">
                        <i class="fa fa-download"></i> Export CSV
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="applicant-table" id="applicantTable">
                    <thead>
                        <tr>
                            <th></th>
                            @if($canViewName)
                                <th>Name</th>
                            @endif
                            <th>Phone</th>
                            @if($canViewEmail)
                                <th>Email</th>
                            @endif
                            <th>Department</th>
                            <th>Applied Position</th>
                            <th>Applied Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="applicantTbody">
                        @forelse($career_job_applications->sortByDesc('created_at') as $job_application)
                            <tr class="applicant-row" data-row-index="{{ $loop->index }}">
                                <td>
                                    <button type="button"
                                            class="btn-expand-row"
                                            data-target="expand-row-{{ $job_application->id }}"
                                            aria-label="Toggle status options">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </td>
                                @if($canViewName)
                                    <td class="applicant-name-cell">{{ $job_application->full_name ?: 'N/A' }}</td>
                                @endif
                                <td style="min-width: 115px; white-space: nowrap;">{{ $job_application->number ?: 'N/A' }}</td>
                                @if($canViewEmail)
                                    <td style="min-width: 180px;">{{ $job_application->email ?: 'N/A' }}</td>
                                @endif
                                <td>
                                    <span class="department-pill">
                                        {{ $job_application->career_job_post?->career_department?->name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="applied-position-text" title="Click to view full position">
                                        {{ $job_application->career_job_post?->job_title ?? 'N/A' }}
                                    </div>
                                </td>
                                <td>{{ $job_application->created_at?->setTimezone('Asia/Dhaka')->format('d M Y') }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($canDetail)
                                            <a href="{{ route('career-job-application.show', Crypt::encryptString($job_application->id)) }}"
                                               class="action-icon-btn"
                                               title="View">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        @endif
                                        @if($job_application->resume)
                                            <a href="{{ route('career-job-application.resume', ['application' => $job_application, 'download' => 1]) }}"
                                               download
                                               class="action-icon-btn"
                                               title="Download Resume">
                                                <i class="fa fa-download"></i>
                                            </a>
                                        @else
                                            <span class="action-icon-btn"
                                                  style="opacity: 0.4; cursor: not-allowed;"
                                                  title="No Resume Uploaded">
                                                <i class="fa fa-download"></i>
                                            </span>
                                        @endif
                                        @if($canDelete)
                                            <button type="button"
                                                    class="action-icon-btn delete-btn js-open-delete-modal"
                                                    title="Delete"
                                                    data-delete-url="{{ route('career-job-application.destroy', $job_application->id) }}"
                                                    data-applicant-name="{{ $job_application->full_name ?: 'this applicant' }}">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            <tr class="applicant-expand-row d-none" id="expand-row-{{ $job_application->id }}">
                                <td colspan="8">
                                    <div class="status-toggles-wrap">
                                        @if($canChecked)
                                            <div class="status-toggle-item">
                                                <span class="status-toggle-label">Checked</span>
                                                <a href="{{ route('change.status.job.application.checked', $job_application->id) }}">
                                                    <div class="main-toggle-group style1 d-flex flex-wrap">
                                                        <div class="toggle toggle-warning toggle-sm {{ $job_application->checked == 'on' ? 'on' : 'off' }}">
                                                            <span></span>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        @endif
                                        @if($canShortlisted)
                                            <div class="status-toggle-item">
                                                <span class="status-toggle-label">Shortlisted</span>
                                                <a href="{{ route('change.status.job.application.shortlisted', $job_application->id) }}">
                                                    <div class="main-toggle-group style1 d-flex flex-wrap">
                                                        <div class="toggle toggle-warning toggle-sm {{ $job_application->shortlisted == 'on' ? 'on' : 'off' }}">
                                                            <span></span>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        @endif
                                        @if($canInterviewCall)
                                            <div class="status-toggle-item">
                                                <span class="status-toggle-label">Interview Call</span>
                                                <a href="{{ route('change.status.job.application.interview-call', $job_application->id) }}">
                                                    <div class="main-toggle-group style1 d-flex flex-wrap">
                                                        <div class="toggle toggle-warning toggle-sm {{ $job_application->interview_call == 'on' ? 'on' : 'off' }}">
                                                            <span></span>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        @endif
                                        @if($canRejected)
                                            <div class="status-toggle-item">
                                                <span class="status-toggle-label">Rejected</span>
                                                <a href="{{ route('change.status.job.application.rejected', $job_application->id) }}">
                                                    <div class="main-toggle-group style1 d-flex flex-wrap">
                                                        <div class="toggle toggle-warning toggle-sm {{ $job_application->rejected == 'on' ? 'on' : 'off' }}">
                                                            <span></span>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        @endif
                                        @if($canHired)
                                            <div class="status-toggle-item">
                                                <span class="status-toggle-label">Hired</span>
                                                <a href="{{ route('change.status.job.application.hired', $job_application->id) }}">
                                                    <div class="main-toggle-group style1 d-flex flex-wrap">
                                                        <div class="toggle toggle-warning toggle-sm {{ $job_application->hired == 'on' ? 'on' : 'off' }}">
                                                            <span></span>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="applicant-empty-state">
                                    <i class="fa fa-inbox"></i>
                                    <div>No job applications found{{ !empty($selected_department) ? ' for the selected department' : '' }}.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <div class="delete-modal-backdrop" id="deleteApplicantModal" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
        <div class="delete-modal-box">
            <div class="delete-modal-icon">
                <i class="fa fa-trash"></i>
            </div>
            <h5 class="delete-modal-title" id="deleteModalTitle">Delete Application?</h5>
            <p class="delete-modal-desc">
                Are you sure you want to delete the application for <strong id="deleteApplicantName">this applicant</strong>? This action cannot be undone.
            </p>
            <div class="delete-modal-actions">
                <button type="button" class="btn-modal-cancel" id="cancelDeleteModal">Cancel</button>
                <form id="deleteApplicantForm" method="POST" action="" class="m-0">
                    @csrf
                    <button type="submit" class="btn-modal-confirm">Yes, Delete</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const deleteModal = document.getElementById('deleteApplicantModal');
            const deleteForm = document.getElementById('deleteApplicantForm');
            const deleteName = document.getElementById('deleteApplicantName');
            const cancelDeleteBtn = document.getElementById('cancelDeleteModal');

            document.querySelectorAll('.js-open-delete-modal').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    deleteForm.setAttribute('action', btn.getAttribute('data-delete-url'));
                    deleteName.textContent = btn.getAttribute('data-applicant-name');
                    deleteModal.classList.add('show');
                });
            });

            if (cancelDeleteBtn) {
                cancelDeleteBtn.addEventListener('click', function () {
                    deleteModal.classList.remove('show');
                });
            }

            if (deleteModal) {
                deleteModal.addEventListener('click', function (e) {
                    if (e.target === deleteModal) {
                        deleteModal.classList.remove('show');
                    }
                });
            }
            document.querySelectorAll('.applied-position-text').forEach(function (el) {
                el.addEventListener('click', function () {
                    el.classList.toggle('expanded');
                });
            });

            document.querySelectorAll('.btn-expand-row').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const targetId = btn.getAttribute('data-target');
                    const expandRow = document.getElementById(targetId);
                    if (!expandRow) return;

                    const isHidden = expandRow.classList.contains('d-none');
                    expandRow.classList.toggle('d-none', !isHidden);
                    btn.classList.toggle('active', isHidden);
                    btn.innerHTML = isHidden ? '<i class="fa fa-minus"></i>' : '<i class="fa fa-plus"></i>';
                });
            });

            const pageSizeSelect = document.getElementById('applicantPageSize');
            const rows = Array.from(document.querySelectorAll('#applicantTbody tr.applicant-row'));

            function applyPageSize() {
                const val = pageSizeSelect.value;
                const limit = val === 'all' ? rows.length : parseInt(val, 10);
                rows.forEach(function (row, idx) {
                    const show = idx < limit;
                    row.style.display = show ? '' : 'none';
                    const expandBtn = row.querySelector('.btn-expand-row');
                    if (expandBtn) {
                        const expandRow = document.getElementById(expandBtn.getAttribute('data-target'));
                        if (expandRow && !show) {
                            expandRow.classList.add('d-none');
                            expandBtn.classList.remove('active');
                            expandBtn.innerHTML = '<i class="fa fa-plus"></i>';
                        }
                    }
                });
            }

            if (pageSizeSelect) {
                pageSizeSelect.addEventListener('change', applyPageSize);
                applyPageSize();
            }

            const exportBtn = document.getElementById('exportApplicantCsv');
            if (exportBtn) {
                exportBtn.addEventListener('click', function () {
                    const table = document.getElementById('applicantTable');
                    const headers = Array.from(table.querySelectorAll('thead th'))
                        .slice(0, -1)
                        .map(th => '"' + th.innerText.trim().replace(/"/g, '""') + '"');

                    const csvRows = [headers.join(',')];
                    rows.forEach(function (row) {
                        if (row.style.display === 'none') return;
                        const cells = Array.from(row.querySelectorAll('td'))
                            .slice(0, -1)
                            .map(td => '"' + td.innerText.trim().replace(/"/g, '""') + '"');
                        csvRows.push(cells.join(','));
                    });

                    const blob = new Blob([csvRows.join('\n')], { type: 'text/csv;charset=utf-8;' });
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = 'applicant-list.csv';
                    a.click();
                    URL.revokeObjectURL(url);
                });
            }
        })();
    </script>

@endsection
