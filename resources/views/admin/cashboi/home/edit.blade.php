@extends('admin.master')

@section('title')
    Edit {{ $section->title }} - CashBoi Home
@endsection

@section('content')
    <style>
        .slide-item,
        .sub-slide-item,
        .side-menu__label,
        .side-menu__item {
            color: #000000 !important;
            opacity: 1 !important;
        }
        .slide-item.active,
        .side-menu__item.active,
        .side-menu__item.active .side-menu__label {
            color: #f7941d !important;
        }
        .main-content .card-body,
        .main-content .card-body label,
        .main-content .card-body .form-label,
        .main-content .card-body .form-control,
        .main-content .card-body .form-select,
        .main-content .card-body input,
        .main-content .card-body textarea,
        .main-content .card-body select,
        .main-content .card-body h3,
        .main-content .card-body h5,
        .main-content .card-body span,
        .main-content .card-header h3,
        .main-content .card-header .card-title {
            color: #000000 !important;
            opacity: 1 !important;
        }
        .main-content .card-body .form-control::placeholder {
            color: #555555 !important;
            opacity: 1 !important;
        }
    </style>
    @php
        $defaults = \App\Models\CashboiHomeSection::defaultSections();
        $key = $section->section_key;
        $defaultContent = $defaults[$key]['content'] ?? [];
        $savedContent = $section->content ?? [];
        if ($key === 'offline') {
            unset($savedContent['visualTitle'], $savedContent['visualText']);
        }
        $c = old('content', array_merge($defaultContent, $savedContent));
        if ($key === 'know') {
            $c['benefits'] ??= $defaultContent['benefits'];
        }

        $scalarFields = [
            'eyebrow' => ['label' => 'Eyebrow', 'type' => 'text'],
            'badgeText' => ['label' => 'Badge Text', 'type' => 'text'],
            'tag' => ['label' => 'Section Tag', 'type' => 'text'],
            'headingPrefix' => ['label' => 'Heading Prefix', 'type' => 'text'],
            'headingHighlight' => ['label' => 'Heading Highlight', 'type' => 'text'],
            'title' => ['label' => 'Title', 'type' => 'text'],
            'lead' => ['label' => 'Lead / Subtitle', 'type' => 'textarea'],
            'subtitle' => ['label' => 'Subtitle', 'type' => 'textarea'],
            'intro' => ['label' => 'Intro Text', 'type' => 'textarea'],
            'text' => ['label' => 'Body Text', 'type' => 'textarea'],
            'description' => ['label' => 'Meta Description', 'type' => 'textarea'],
            'highlight' => ['label' => 'Highlight Text', 'type' => 'textarea'],
            'mobileTitle' => ['label' => 'Mobile Device Title', 'type' => 'text'],
            'mobileText' => ['label' => 'Mobile Device Text', 'type' => 'textarea'],
            'webTitle' => ['label' => 'Web Device Title', 'type' => 'text'],
            'webText' => ['label' => 'Web Device Text', 'type' => 'textarea'],
            'selfTitle' => ['label' => 'Self-Start Column Title', 'type' => 'text'],
            'selfBtnText' => ['label' => 'Self-Start Button Text', 'type' => 'text'],
            'selfBtnUrl' => ['label' => 'Self-Start Button URL', 'type' => 'text'],
            'teamTitle' => ['label' => 'Team-Start Column Title', 'type' => 'text'],
            'teamBtnText' => ['label' => 'Team-Start Button Text', 'type' => 'text'],
            'teamBtnUrl' => ['label' => 'Team-Start Button URL', 'type' => 'text'],
            'primaryBtnText' => ['label' => 'Primary Button Text', 'type' => 'text'],
            'primaryBtnUrl' => ['label' => 'Primary Button URL', 'type' => 'text'],
            'secondaryBtnText' => ['label' => 'Secondary Button Text', 'type' => 'text'],
            'secondaryBtnUrl' => ['label' => 'Secondary Button URL', 'type' => 'text'],
            'ctaText' => ['label' => 'Button Text', 'type' => 'text'],
            'ctaUrl' => ['label' => 'Button URL', 'type' => 'text'],
            'demoBtnText' => ['label' => 'Demo Button Text', 'type' => 'text'],
            'demoVideoUrl' => ['label' => 'Demo Video URL', 'type' => 'text'],
            'btnText' => ['label' => 'Button Text', 'type' => 'text'],
            'btnUrl' => ['label' => 'Button URL', 'type' => 'text'],
            'moreBtnText' => ['label' => 'More Questions Button Text', 'type' => 'text'],
            'moreBtnUrl' => ['label' => 'More Questions Button URL', 'type' => 'text'],
            'playUrl' => ['label' => 'Google Play Button URL', 'type' => 'text'],
            'playSmallText' => ['label' => 'Google Play Small Label', 'type' => 'text'],
            'playLabel' => ['label' => 'Google Play Main Label', 'type' => 'text'],
        ];

        $stringListFields = [
            'notes' => 'Hero Notes (one per line)',
            'chips' => 'Chips / Tags (one per line)',
            'bullets' => 'Bullets / Points (one per line)',
            'selfSteps' => 'Self-Start Steps (one per line)',
            'teamSteps' => 'Team-Start Steps (one per line)',
            'benefits' => 'Report Benefits (one per line)',
            'keywords' => 'SEO Keywords (one per line)',
        ];
        if ($key === 'setup') {
            $stringListFields['items'] = 'Items (one per line)';
        }

        $hasImage = in_array($key, ['hero', 'problem', 'offline', 'know', 'personal'], true);
        $hasVideo = $key === 'hero';
        $imageField = $key === 'hero' ? 'heroImage' : 'image';
        $imageAltField = $key === 'hero' ? 'heroImageAlt' : 'imageAlt';

        // Structured repeater definitions
        $repeaters = [];
        if (in_array($key, ['audience', 'know'], true)) {
            $isReport = $key === 'know';
            $cardKey = $isReport ? 'questions' : 'items';
            $icons = $isReport ? \App\Models\CashboiHomeSection::REPORT_ICONS : \App\Models\CashboiHomeSection::BUSINESS_ICONS;
            $repeaters[$cardKey] = [
                'label' => $isReport ? 'Report Cards' : 'Business Category Cards',
                'fields' => [
                    'text' => ['label' => $isReport ? 'Report text' : 'Business category', 'type' => 'text'],
                    'icon' => ['label' => 'Card icon', 'type' => 'select', 'options' => $icons],
                ],
            ];
            if ($isReport) {
                $repeaters[$cardKey]['fields']['color'] = ['label' => 'Icon color', 'type' => 'select', 'options' => \App\Models\CashboiHomeSection::REPORT_COLORS];
            }
        } elseif ($key === 'hero') {
            $repeaters['stats'] = [
                'label' => 'Hero Stats (up to 4 shown)',
                'fields' => [
                    'value' => ['label' => 'Value (e.g. ১০,০০০+)', 'type' => 'text'],
                    'label' => ['label' => 'Label', 'type' => 'text'],
                ],
            ];
        } elseif ($key === 'about') {
            $repeaters['panelItems'] = [
                'label' => 'About Panel Cards',
                'fields' => [
                    'icon' => ['label' => 'Lucide Icon Name (e.g. Receipt, BellRing, Package, Wallet)', 'type' => 'text'],
                    'title' => ['label' => 'Title', 'type' => 'text'],
                    'text' => ['label' => 'Subtitle', 'type' => 'text'],
                ],
            ];
        } elseif ($key === 'problem') {
            $repeaters['items'] = [
                'label' => 'Problem Items',
                'fields' => [
                    'icon' => ['label' => 'Lucide Icon (e.g. Wallet, Calculator, Package, BarChart3)', 'type' => 'text'],
                    'title' => ['label' => 'Problem Text', 'type' => 'text'],
                ],
            ];
        } elseif ($key === 'features') {
            $repeaters['items'] = [
                'label' => 'Feature Cards',
                'fields' => [
                    'icon' => ['label' => 'Lucide Icon (e.g. Receipt, FileText, Package, BellRing)', 'type' => 'text'],
                    'iconColor' => ['label' => 'Color (navy, green, gold)', 'type' => 'text'],
                    'title' => ['label' => 'Title', 'type' => 'text'],
                    'description' => ['label' => 'Description', 'type' => 'textarea'],
                ],
            ];
        } elseif ($key === 'offline') {
            $repeaters['points'] = [
                'label' => 'Offline Points',
                'fields' => [
                    'icon' => ['label' => 'Lucide Icon (e.g. WifiOff, RefreshCw, ShieldCheck)', 'type' => 'text'],
                    'text' => ['label' => 'Point Text', 'type' => 'text'],
                ],
            ];
        } elseif ($key === 'why') {
            $repeaters['items'] = [
                'label' => 'Why CashBoi Cards',
                'fields' => [
                    'icon' => ['label' => 'Lucide Icon (e.g. Smartphone, Lock, Headphones)', 'type' => 'text'],
                    'title' => ['label' => 'Title', 'type' => 'text'],
                    'text' => ['label' => 'Description', 'type' => 'textarea'],
                ],
            ];
        } elseif ($key === 'trust') {
            $repeaters['items'] = [
                'label' => 'Trust Items',
                'fields' => [
                    'icon' => ['label' => 'Lucide Icon (e.g. Cloud, Shield, Users, CheckCircle2)', 'type' => 'text'],
                    'text' => ['label' => 'Text', 'type' => 'text'],
                ],
            ];
        } elseif ($key === 'faq') {
            $repeaters['items'] = [
                'label' => 'FAQ Items',
                'fields' => [
                    'q' => ['label' => 'Question', 'type' => 'text'],
                    'a' => ['label' => 'Answer', 'type' => 'textarea'],
                ],
            ];
        }
    @endphp

    <div class="page-header">
        <div>
            <h1 class="page-title">Edit: {{ $section->title }}</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <a href="{{ route('admin.cashboi.home.index') }}" class="btn btn-outline-secondary me-2">
                <i class="fa fa-arrow-left me-1"></i> All Sections
            </a>
            <a href="{{ route('cashboi.home') }}" target="_blank" class="btn btn-outline-primary me-2">
                <i class="fa fa-external-link me-1"></i> View /cashBoi/home
            </a>
            <button type="submit" form="cashboi-section-form" class="btn btn-primary">
                <i class="fa fa-save me-1"></i> Save Changes
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <ul class="alert alert-danger ps-5">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    @endif
    <form id="cashboi-section-form" action="{{ route('admin.cashboi.home.update', $section->section_key) }}" method="POST" enctype="multipart/form-data" style="margin-bottom: {{ in_array($key, ['hero', 'testimonials']) ? '24px' : '80px' }};">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <h3 class="card-title mb-0">{{ $section->title }} <code class="ms-1">{{ $section->section_key }}</code></h3>
                <div class="form-check form-switch mb-0">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $section->is_active))>
                    <label class="form-check-label fw-semibold" for="is_active">Section Active (Visible on Home)</label>
                </div>
            </div>

            <div class="card-body p-4">
                <div class="row g-3">
                    @foreach($scalarFields as $fieldKey => $meta)
                        @if(array_key_exists($fieldKey, $c))
                            <div class="col-md-{{ $meta['type'] === 'textarea' ? '12' : '6' }}">
                                <label class="form-label fw-semibold small text-muted mb-1">{{ $meta['label'] }}</label>
                                @if($meta['type'] === 'textarea')
                                    <textarea name="content[{{ $fieldKey }}]" class="form-control" rows="2">{{ $c[$fieldKey] ?? '' }}</textarea>
                                @else
                                    <input type="text" name="content[{{ $fieldKey }}]" class="form-control" value="{{ $c[$fieldKey] ?? '' }}">
                                @endif
                            </div>
                        @endif
                    @endforeach

                    @if($hasImage)
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-muted mb-1">Image URL</label>
                            <input type="text" name="content[{{ $imageField }}]" class="form-control" value="{{ $c[$imageField] ?? '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-muted mb-1">Or Upload New Image (Optional)</label>
                            <input type="file" name="image_file" class="form-control" accept="image/*">
                        </div>
                        @if($hasVideo)
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted mb-1">Video URL (Optional)</label>
                                @php $videoField = 'heroVideo'; @endphp
                                <input type="text" name="content[{{ $videoField }}]" class="form-control" value="{{ $c[$videoField] ?? '' }}" placeholder="https://... or /uploads/cashboi/...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted mb-1">Or Upload Video (Optional)</label>
                                <input type="file" name="video_file" id="cashboiVideoInput" class="form-control" accept="video/*">
                                @if(!empty($c[$videoField]))
                                    <div class="mt-2">
                                        <video id="cashboiVideoPreview" src="{{ $c[$videoField] }}" controls muted playsinline style="max-height: 150px; width: 100%; border-radius: 8px; background: #000;"></video>
                                        <div class="small text-muted mt-1 text-break">Current: <code>{{ $c[$videoField] }}</code></div>
                                    </div>
                                @else
                                    <div class="mt-2 d-none" id="cashboiVideoPreviewWrap">
                                        <video id="cashboiVideoPreview" controls muted playsinline style="max-height: 150px; width: 100%; border-radius: 8px; background: #000;"></video>
                                    </div>
                                @endif
                            </div>
                        @endif
                        <div class="col-md-12">
                            <label class="form-label fw-semibold small text-muted mb-1">Image Alt Text</label>
                            <input type="text" name="content[{{ $imageAltField }}]" class="form-control" value="{{ $c[$imageAltField] ?? '' }}">
                        </div>
                    @endif

                    @foreach($stringListFields as $listKey => $listLabel)
                        @if(array_key_exists($listKey, $c))
                            <div class="col-md-12">
                                <label class="form-label fw-semibold small text-muted mb-1">{{ $listLabel }}</label>
                                <textarea name="content[{{ $listKey }}]" class="form-control" rows="4">{{ is_array($c[$listKey] ?? null) ? implode("\n", $c[$listKey]) : ($c[$listKey] ?? '') }}</textarea>
                            </div>
                        @endif
                    @endforeach
                </div>

                @foreach($repeaters as $repKey => $repConfig)
                    @php $rows = is_array($c[$repKey] ?? null) ? $c[$repKey] : []; @endphp
                    <div class="d-flex justify-content-between align-items-center bg-light border rounded px-3 py-2 mt-4 mb-3">
                        <h5 class="mb-0 fw-semibold">{{ $repConfig['label'] }}</h5>
                        <button type="button" class="btn btn-sm btn-primary add-repeater-row" data-target="repeater-{{ $repKey }}" data-key="{{ $repKey }}">
                            <i class="fa fa-plus me-1"></i> Add Item
                        </button>
                    </div>

                    <div id="repeater-{{ $repKey }}" class="repeater-container" data-next-index="{{ count($rows) }}">
                        @foreach(array_values($rows) as $idx => $row)
                            @include('admin.cashboi.home.card-row', ['row' => is_string($row) ? ['text' => $row] : $row, 'rowLabel' => 'Item #' . ($idx + 1)])
                        @endforeach
                    </div>
                    <template id="template-{{ $repKey }}">
                        @include('admin.cashboi.home.card-row', ['idx' => '__index__', 'row' => [], 'rowLabel' => 'New Item'])
                    </template>
                @endforeach
                @if($key !== 'seo')
                    <hr class="my-4">
                    <h5 class="mb-3 fw-semibold">SEO</h5>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Meta Title</label>
                            <input type="text"
                                   name="content[meta_title]"
                                   class="form-control"
                                   value="{{ old('content.meta_title', $c['meta_title'] ?? '') }}"
                                   placeholder="Enter meta title">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Meta Description</label>
                            <textarea name="content[meta_description]"
                                      rows="3"
                                      class="form-control"
                                      placeholder="Enter meta description">{{ old('content.meta_description', $c['meta_description'] ?? '') }}</textarea>
                        </div>
                    </div>
                @endif
            </div>

            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save me-1"></i> Save Changes
                </button>
            </div>
        </div>
    </form>

    @if($key === 'hero')
        @php $heroSlides = is_array($c['slides'] ?? null) ? array_values($c['slides']) : []; @endphp
        <div class="card" style="margin-bottom: 90px;">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Hero Slides ({{ count($heroSlides) }})</h3>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addSlideModal">
                    <i class="fa fa-plus me-1"></i> Add New Slide
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 60px;">#</th>
                                <th>Slide Title</th>
                                <th>Subtitle</th>
                                <th style="width: 170px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($heroSlides as $sIdx => $slideItem)
                                <tr>
                                    <td>{{ $sIdx + 1 }}</td>
                                    <td>{!! strip_tags($slideItem['title'] ?? '', '<em><strong><br>') !!}</td>
                                    <td>{{ $slideItem['subtitle'] ?? '' }}</td>
                                    <td>
                                        <button type="button"
                                                class="btn btn-sm btn-info me-1 edit-slide-btn"
                                                data-index="{{ $sIdx }}"
                                                data-title="{{ $slideItem['title'] ?? '' }}"
                                                data-subtitle="{{ $slideItem['subtitle'] ?? '' }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editSlideModal">
                                            <i class="fa fa-edit"></i> Edit
                                        </button>
                                        <form action="{{ route('admin.cashboi.home.slides.destroy', $sIdx) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this slide?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fa fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No slides added yet. Click "Add New Slide" to create one.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Add Slide Modal -->
        <div class="modal fade" data-bs-backdrop="false" id="addSlideModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form action="{{ route('admin.cashboi.home.slides.store') }}" method="POST" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Hero Slide</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Slide Title <small class="text-muted">(supports &lt;em&gt;, &lt;strong&gt;, &lt;br&gt;)</small></label>
                            <input type="text" name="title" class="form-control" required placeholder="e.g. ব্যবসার <em>হিসাব, স্টক ও বাকি</em> — সব এক অ্যাপে">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Slide Subtitle</label>
                            <textarea name="subtitle" class="form-control" rows="3" placeholder="Slide subtitle text..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save me-1"></i> Save Slide</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Slide Modal -->
        <div class="modal fade" data-bs-backdrop="false" id="editSlideModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form id="editSlideForm" action="" method="POST" class="modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Hero Slide</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Slide Title <small class="text-muted">(supports &lt;em&gt;, &lt;strong&gt;, &lt;br&gt;)</small></label>
                            <input type="text" id="editSlideTitle" name="title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Slide Subtitle</label>
                            <textarea id="editSlideSubtitle" name="subtitle" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save me-1"></i> Update Slide</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if($key === 'testimonials')
        @php $tItems = is_array($c['items'] ?? null) ? array_values($c['items']) : []; @endphp
        <div class="card" style="margin-bottom: 90px;">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Testimonials ({{ count($tItems) }})</h3>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addTestimonialModal">
                    <i class="fa fa-plus me-1"></i> Add New Testimonial
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th style="width: 70px;">Photo</th>
                                <th>Name</th>
                                <th>Role / Business</th>
                                <th style="width: 90px;">Rating</th>
                                <th>Quote</th>
                                <th style="width: 170px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tItems as $tIdx => $tItem)
                                <tr>
                                    <td>{{ $tIdx + 1 }}</td>
                                    <td>
                                        @if(!empty($tItem['avatarUrl']))
                                            <img src="{{ $tItem['avatarUrl'] }}" alt="{{ $tItem['name'] ?? '' }}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%;">
                                        @else
                                            <span class="badge bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-size: 15px;">
                                                {{ $tItem['avatarInitials'] ?? mb_substr($tItem['name'] ?? 'U', 0, 1) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td><strong>{{ $tItem['name'] ?? '' }}</strong></td>
                                    <td>{{ $tItem['role'] ?? '' }}</td>
                                    <td>{{ str_repeat('★', (int) ($tItem['rating'] ?? 5)) }}</td>
                                    <td style="max-width: 280px; white-space: normal;">{{ $tItem['text'] ?? '' }}</td>
                                    <td>
                                        <button type="button"
                                                class="btn btn-sm btn-info me-1 edit-testimonial-btn"
                                                data-index="{{ $tIdx }}"
                                                data-name="{{ $tItem['name'] ?? '' }}"
                                                data-role="{{ $tItem['role'] ?? '' }}"
                                                data-text="{{ $tItem['text'] ?? '' }}"
                                                data-rating="{{ $tItem['rating'] ?? 5 }}"
                                                data-initials="{{ $tItem['avatarInitials'] ?? '' }}"
                                                data-avatar="{{ $tItem['avatarUrl'] ?? '' }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editTestimonialModal">
                                            <i class="fa fa-edit"></i> Edit
                                        </button>
                                        <form action="{{ route('admin.cashboi.home.testimonials.destroy', $tIdx) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this testimonial?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fa fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No testimonials added yet. Click "Add New Testimonial" to create one.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Add Testimonial Modal -->
        <div class="modal fade" data-bs-backdrop="false" id="addTestimonialModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form action="{{ route('admin.cashboi.home.testimonials.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Testimonial</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Customer Name *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Role / Business</label>
                                <input type="text" name="role" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Rating (1-5)</label>
                                <input type="number" name="rating" class="form-control" min="1" max="5" value="5">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Avatar Initials (if no photo)</label>
                                <input type="text" name="avatarInitials" class="form-control" maxlength="5">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Upload Photo</label>
                                <input type="file" name="avatar_file" class="form-control" accept="image/*">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-semibold">Or Photo URL (optional)</label>
                                <input type="text" name="avatarUrl" class="form-control" placeholder="/uploads/...">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-semibold">Quote / Review *</label>
                                <textarea name="text" class="form-control" rows="3" required></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save me-1"></i> Save Testimonial</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Testimonial Modal -->
        <div class="modal fade" data-bs-backdrop="false" id="editTestimonialModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form id="editTestimonialForm" action="" method="POST" enctype="multipart/form-data" class="modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Testimonial</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Customer Name *</label>
                                <input type="text" id="editTName" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Role / Business</label>
                                <input type="text" id="editTRole" name="role" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Rating (1-5)</label>
                                <input type="number" id="editTRating" name="rating" class="form-control" min="1" max="5" value="5">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Avatar Initials</label>
                                <input type="text" id="editTInitials" name="avatarInitials" class="form-control" maxlength="5">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Upload New Photo</label>
                                <input type="file" name="avatar_file" class="form-control" accept="image/*">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-semibold">Or Photo URL</label>
                                <input type="text" id="editTAvatar" name="avatarUrl" class="form-control">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-semibold">Quote / Review *</label>
                                <textarea id="editTText" name="text" class="form-control" rows="3" required></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save me-1"></i> Update Testimonial</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
<script>
document.getElementById('cashboi-section-form').addEventListener('click', function (event) {
    const add = event.target.closest('.add-repeater-row');
    if (add) {
        const container = document.getElementById(add.dataset.target);
        const index = Number(container.dataset.nextIndex);
        const row = document.getElementById('template-' + add.dataset.key).content.cloneNode(true);
        row.querySelectorAll('[name]').forEach(field => {
            field.name = field.name.replace('[__index__]', '[' + index + ']');
        });
        container.dataset.nextIndex = index + 1;
        container.appendChild(row);
    }
    event.target.closest('.remove-repeater-row')?.closest('.repeater-row')?.remove();
});

document.addEventListener('click', function (event) {
    const editBtn = event.target.closest('.edit-slide-btn');
    if (editBtn) {
        const idx = editBtn.dataset.index;
        document.getElementById('editSlideForm').action = "{{ url('admin/cashboi/home/hero/slides') }}/" + idx;
        document.getElementById('editSlideTitle').value = editBtn.dataset.title || '';
        document.getElementById('editSlideSubtitle').value = editBtn.dataset.subtitle || '';
    }
    const editTBtn = event.target.closest('.edit-testimonial-btn');
    if (editTBtn) {
        const idx = editTBtn.dataset.index;
        document.getElementById('editTestimonialForm').action = "{{ url('admin/cashboi/home/testimonials/items') }}/" + idx;
        document.getElementById('editTName').value = editTBtn.dataset.name || '';
        document.getElementById('editTRole').value = editTBtn.dataset.role || '';
        document.getElementById('editTRating').value = editTBtn.dataset.rating || 5;
        document.getElementById('editTInitials').value = editTBtn.dataset.initials || '';
        document.getElementById('editTAvatar').value = editTBtn.dataset.avatar || '';
        document.getElementById('editTText').value = editTBtn.dataset.text || '';
    }
});

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('#addSlideModal, #editSlideModal, #addTestimonialModal, #editTestimonialModal').forEach(function (modal) {
        document.body.appendChild(modal);
    });

    const videoInput = document.getElementById('cashboiVideoInput');
    if (videoInput) {
        videoInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            const preview = document.getElementById('cashboiVideoPreview');
            const wrap = document.getElementById('cashboiVideoPreviewWrap');
            if (file && preview) {
                preview.src = URL.createObjectURL(file);
                if (wrap) wrap.classList.remove('d-none');
            }
        });
    }
});
</script>
@endsection
