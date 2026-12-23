@php
    $groupedMembers = isset($team_members) ? $team_members->groupBy('department') : collect();
    $activeDepartments = isset($team_departments)
        ? $team_departments->filter(fn($dept) => $groupedMembers->has($dept->name) && $groupedMembers->get($dept->name)->isNotEmpty())
        : collect();
@endphp

@if($activeDepartments->isNotEmpty())
    <style>
        .team-dept-section {
            margin-bottom: 45px;
        }
        .team-dept-section .team-area {
            overflow: visible;
            padding: 15px 0 35px;
        }
        .team-dept-section .team-item {
            position: relative;
            margin-bottom: 48px;
            transition: transform 0.25s ease;
        }
        .team-dept-section .team-item:hover {
            transform: translateY(-4px);
        }
        .team-dept-section .team-item img {
            width: 100%;
            aspect-ratio: 4 / 5;
            object-fit: cover;
            object-position: top center;
            border-radius: 10px;
            display: block;
        }
        .team-dept-section .team-item img[src$="/kazi-ziaur-rahman-majba-team-clean.webp"] {
            width: calc(100% + 16px);
            max-width: none;
            margin-inline: -8px;
            height: auto;
            aspect-ratio: 7 / 8;
            object-position: center 15%;
        }
        .team-dept-section .team-item:has(img[src$="/kazi-ziaur-rahman-majba-team-clean.webp"]) {
            padding-bottom: 20px;
            --team-label-bottom: -8px;
        }
        .dynamic-team-modal-img[src$="/kazi-ziaur-rahman-majba-team-clean.webp"] {
            height: auto;
            max-height: 65vh;
            object-fit: contain;
        }
        .team-member-card-trigger {
            background: transparent;
            border: 0;
            padding: 0;
            margin: 0;
            width: 100%;
            display: block;
            text-align: inherit;
        }
        .team-dept-section .team-content {
            position: absolute;
            left: 14px !important;
            right: 14px !important;
            bottom: var(--team-label-bottom, -24px);
            margin-bottom: 0 !important;
            padding: 10px 12px;
            border-radius: 8px;
            text-align: center;
            z-index: 2;
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.18);
        }
        .team-dept-section .team-bio h5 {
            margin: 0 0 3px;
            font-size: 16px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }
        .team-dept-section .team-bio p {
            margin: 0;
            line-height: 1.3;
        }
        .team-dept-section .team-bio span {
            font-size: 13.5px;
            font-weight: 500;
            color: #fffef5;
        }
        .team-avatar-fallback {
            width: 100%;
            aspect-ratio: 4 / 5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 56px;
            font-weight: 800;
            color: #1f2937;
            background: linear-gradient(135deg, #fff6db 0%, #f8c243 100%);
            border-radius: 10px;
        }
        .dynamic-team-modal .modal-content {
            border: 2px solid var(--yellow);
            border-radius: 16px;
            overflow: hidden;
        }
        .dynamic-team-modal-img {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
            object-position: top center;
            border-radius: 12px;
        }
    </style>

    {{-- Dynamic Department Sections --}}
    @foreach($activeDepartments as $dept)
        @php
            $members = $groupedMembers->get($dept->name);
        @endphp
        <div class="team-dept-section" data-dept-section="dept-{{ $dept->slug }}">
            <div class="container-fluid pb-3 mb-2">
                <div class="row">
                    <div class="col-md-12 p-0 text-center">
                        <div class="top-text" style="height: 100px; position: relative; overflow: hidden;">
                            <p class="fw-900 text-uppercase heading-down-style">{{ $dept->subtitle ?: 'OUR TEAM MEMBERS' }}</p>
                            <p class="fw-900 top-contact text-capitalize heading-top-style">{{ $dept->name }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="team-area py-120">
                <div class="container">
                    <div class="row justify-content-center g-4">
                        @foreach($members as $member)
                            @php
                                $memberData = [
                                    'name' => $member->name,
                                    'designation' => $member->designation,
                                    'department' => $member->department,
                                    'bio' => $member->bio,
                                    'image' => $member->image ? asset($member->image) : null,
                                ];
                            @endphp
                            <div class="col-sm-6 col-md-6 col-lg-3">
                                <div class="team-item">
                                    @if($member->image)
                                        <img class="custom-left-shadow" src="{{ asset($member->image) }}" alt="{{ $member->name }}">
                                    @else
                                        <div class="team-avatar-fallback custom-left-shadow">
                                            {{ strtoupper(substr($member->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <button type="button"
                                            class="team-member-card-trigger"
                                            data-member="{{ json_encode($memberData) }}"
                                            onclick="openTeamMemberModal(this)">
                                        <div class="team-content back-gradient-yellow">
                                            <div class="team-bio">
                                                <h5>{{ $member->name }}</h5>
                                                <p>
                                                    <span>{{ $member->designation }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    {{-- Reusable Team Member Detail Modal --}}
    <div class="modal fade dynamic-team-modal" id="dynamicTeamMemberModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <span class="badge bg-warning text-dark fw-semibold px-3 py-2" id="tmModalDepartment"></span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row align-items-center g-4">
                        <div class="col-md-5 text-center">
                            <img id="tmModalImage" src="" alt="" class="dynamic-team-modal-img shadow-sm d-none">
                            <div id="tmModalFallback" class="team-avatar-fallback shadow-sm d-none" style="max-height: 280px;"></div>
                        </div>
                        <div class="col-md-7 text-start">
                            <h3 class="fw-900 mb-1" id="tmModalName" style="color: var(--yellow);"></h3>
                            <p class="fw-700 fs-5 mb-3" id="tmModalDesignation" style="color: var(--ash);"></p>
                            <p class="mb-0 text-secondary" id="tmModalBio" style="line-height: 1.7;"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openTeamMemberModal(button) {
            var member = JSON.parse(button.getAttribute('data-member') || '{}');
            document.getElementById('tmModalName').textContent = member.name || '';
            document.getElementById('tmModalDesignation').textContent = member.designation || '';
            document.getElementById('tmModalDepartment').textContent = member.department || '';
            document.getElementById('tmModalBio').textContent = member.bio || 'Dedicated member of the WEBNS Technology Ltd. team.';

            var imgEl = document.getElementById('tmModalImage');
            var fallbackEl = document.getElementById('tmModalFallback');
            if (member.image) {
                imgEl.src = member.image;
                imgEl.alt = member.name || '';
                imgEl.classList.remove('d-none');
                fallbackEl.classList.add('d-none');
            } else {
                fallbackEl.textContent = (member.name || 'T').charAt(0).toUpperCase();
                fallbackEl.classList.remove('d-none');
                imgEl.classList.add('d-none');
            }

            if (window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('dynamicTeamMemberModal')).show();
            }
        }
    </script>
@else
    {{-- Static fallback when no database team members are active --}}
    @include('webns.pages.about.include.team.directors')
    @include('webns.pages.about.include.team.management')
    @include('webns.pages.about.include.team.business_development')
    @include('webns.pages.about.include.team.digital_marketing')
    @include('webns.pages.about.include.team.software_development')
@endif
