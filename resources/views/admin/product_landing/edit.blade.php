@extends('admin.master')

@section('title', 'Edit ' . $software->short_name . ' Landing Page')

@section('content')
<div class="main-container container-fluid">
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $software->short_name }} — Landing Page</h1>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.product-landing.index') }}">Product Landing Pages</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $software->short_name }}</li>
            </ol>
        </div>
        <div class="ms-auto">
            @if($software->software_slug)
                <a href="{{ route('home.product.landing', $software->software_slug) }}" target="_blank" class="btn btn-outline-primary">
                    <i class="fe fe-external-link"></i> Preview Page
                </a>
            @endif
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.product-landing.update', $software->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- General Connection Settings --}}
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title mb-0">Page Connection &amp; Status</h3>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Product</label>
                        <input type="text" class="form-control" value="{{ $software->short_name }} (/{{ $software->software_slug }})" disabled>
                    </div>
                    <div class="col-md-4">
                        <label for="page_slug_id" class="form-label fw-semibold">Parent page for breadcrumb (optional)</label>
                        <select name="page_slug_id" id="page_slug_id" class="form-select">
                            <option value="">-- No parent page --</option>
                            @foreach($pageSlugs as $ps)
                                <option value="{{ $ps->id }}" {{ old('page_slug_id', optional($landing)->page_slug_id) == $ps->id ? 'selected' : '' }}>
                                    {{ $ps->page_label }} ({{ $ps->custom_slug ?: $ps->default_slug }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="form-check form-switch mb-2">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" role="switch" id="landingIsActive" name="is_active" value="1"
                                {{ old('is_active', $landing ? $landing->is_active : true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="landingIsActive">Landing Page Active</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section-wise Editor --}}
        <style>
            #plSectionTabs .nav-link {
                color: #334155 !important;
                background-color: #f8fafc !important;
                border: 1px solid #e2e8f0 !important;
                border-radius: 6px !important;
                margin: 2px 3px !important;
                padding: 6px 12px !important;
                font-size: 13px !important;
                font-weight: 500;
            }
            #plSectionTabs .nav-link:hover {
                color: #0f172a !important;
                background-color: #e2e8f0 !important;
            }
            #plSectionTabs .nav-link.active {
                color: #ffffff !important;
                background-color: #0d6efd !important;
                border-color: #0d6efd !important;
            }
        </style>
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs flex-wrap" id="plSectionTabs" role="tablist">
                    @foreach($sectionLabels as $key => $label)
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $loop->first ? 'active' : '' }}"
                                    id="tab-{{ $key }}"
                                    data-bs-toggle="tab"
                                    data-bs-target="#pane-{{ $key }}"
                                    type="button"
                                    role="tab">
                                {{ $label }}
                                <span class="badge ms-1 {{ !empty($sections[$key]['is_active']) ? 'bg-success' : 'bg-secondary' }}">
                                    {{ !empty($sections[$key]['is_active']) ? 'On' : 'Off' }}
                                </span>
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    @if($landing?->isShowcase())
                        @include('admin.product_landing.showcase')
                    @else

                    {{-- 1. HERO SECTION --}}
                    @php $hero = $sections['hero']; @endphp
                    <div class="tab-pane fade show active" id="pane-hero" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                            <h5 class="mb-0 fw-semibold">Hero &amp; Stats Section</h5>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="secActive_hero" name="sections[hero][is_active]" value="1" {{ !empty($hero['is_active']) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="secActive_hero">Show on Frontend</label>
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Top Badge</label>
                                <input type="text" name="sections[hero][badge]" value="{{ $hero['badge'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Main Title</label>
                                <input type="text" name="sections[hero][title]" value="{{ $hero['title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Subtitle / Description</label>
                                <textarea name="sections[hero][subtitle]" rows="2" class="form-control">{{ $hero['subtitle'] ?? '' }}</textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Primary Button Text</label>
                                <input type="text" name="sections[hero][primary_btn_text]" value="{{ $hero['primary_btn_text'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Secondary Button Text</label>
                                <input type="text" name="sections[hero][secondary_btn_text]" value="{{ $hero['secondary_btn_text'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Secondary Phone Number</label>
                                <input type="text" name="sections[hero][secondary_btn_phone]" value="{{ $hero['secondary_btn_phone'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Hero Banner Image (Optional — replaces Management Dashboard card)</label>
                                <input type="file" name="hero_banner_image" accept="image/*" class="form-control">
                                @if(!empty($hero['banner_image']))
                                    <div class="mt-2 d-flex align-items-center gap-3">
                                        <img src="{{ asset($hero['banner_image']) }}" alt="Hero Banner" style="height: 64px; border-radius: 6px; border: 1px solid #e2e8f0;">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remove_hero_banner_image" value="1" id="removeHeroBanner">
                                            <label class="form-check-label text-danger" for="removeHeroBanner">Remove current banner</label>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-semibold mb-0">Bottom Stats Strip</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary pl-add-row" data-target="hero-stats-list" data-template="tpl-hero-stat">
                                <i class="fe fe-plus"></i> Add Stat
                            </button>
                        </div>
                        <div id="hero-stats-list">
                            @foreach($hero['stats'] ?? [] as $i => $st)
                                <div class="row g-2 mb-2 align-items-center pl-repeater-row">
                                    <div class="col-md-4">
                                        <input type="text" name="sections[hero][stats][{{ $i }}][value]" value="{{ $st['value'] ?? '' }}" class="form-control" placeholder="Value (e.g. 2005)">
                                    </div>
                                    <div class="col-md-7">
                                        <input type="text" name="sections[hero][stats][{{ $i }}][label]" value="{{ $st['label'] ?? '' }}" class="form-control" placeholder="Label (e.g. WEBNS established)">
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger pl-remove-row"><i class="fe fe-trash-2"></i></button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- 2. CHALLENGES SECTION --}}
                    @php $chal = $sections['challenges']; @endphp
                    <div class="tab-pane fade" id="pane-challenges" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                            <h5 class="mb-0 fw-semibold">Challenges (Comparison) Section</h5>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="secActive_challenges" name="sections[challenges][is_active]" value="1" {{ !empty($chal['is_active']) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="secActive_challenges">Show on Frontend</label>
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Section Title</label>
                                <input type="text" name="sections[challenges][title]" value="{{ $chal['title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Section Subtitle</label>
                                <input type="text" name="sections[challenges][subtitle]" value="{{ $chal['subtitle'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Left Card Title (Without)</label>
                                <input type="text" name="sections[challenges][without_title]" value="{{ $chal['without_title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Right Card Title (With Product)</label>
                                <input type="text" name="sections[challenges][with_title]" value="{{ $chal['with_title'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-semibold mb-0">Without ERP Points</h6>
                                    <button type="button" class="btn btn-sm btn-outline-primary pl-add-row" data-target="chal-without-list" data-template="tpl-chal-without">
                                        <i class="fe fe-plus"></i> Add Point
                                    </button>
                                </div>
                                <div id="chal-without-list">
                                    @foreach($chal['without_items'] ?? [] as $item)
                                        <div class="input-group mb-2 pl-repeater-row">
                                            <input type="text" name="sections[challenges][without_items][]" value="{{ $item }}" class="form-control">
                                            <button type="button" class="btn btn-outline-danger pl-remove-row"><i class="fe fe-trash-2"></i></button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-semibold mb-0">With Product Points</h6>
                                    <button type="button" class="btn btn-sm btn-outline-primary pl-add-row" data-target="chal-with-list" data-template="tpl-chal-with">
                                        <i class="fe fe-plus"></i> Add Point
                                    </button>
                                </div>
                                <div id="chal-with-list">
                                    @foreach($chal['with_items'] ?? [] as $item)
                                        <div class="input-group mb-2 pl-repeater-row">
                                            <input type="text" name="sections[challenges][with_items][]" value="{{ $item }}" class="form-control">
                                            <button type="button" class="btn btn-outline-danger pl-remove-row"><i class="fe fe-trash-2"></i></button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3. MODULES SECTION --}}
                    @php $modSec = $sections['modules']; @endphp
                    <div class="tab-pane fade" id="pane-modules" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                            <h5 class="mb-0 fw-semibold">Modules Section</h5>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="secActive_modules" name="sections[modules][is_active]" value="1" {{ !empty($modSec['is_active']) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="secActive_modules">Show on Frontend</label>
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Section Title</label>
                                <input type="text" name="sections[modules][title]" value="{{ $modSec['title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Bottom CTA Button Text</label>
                                <input type="text" name="sections[modules][cta_text]" value="{{ $modSec['cta_text'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-semibold mb-0">Module Cards</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary pl-add-row" data-target="modules-list" data-template="tpl-module">
                                <i class="fe fe-plus"></i> Add Module
                            </button>
                        </div>
                        <div id="modules-list">
                            @foreach($modSec['items'] ?? [] as $i => $m)
                                <div class="border rounded p-2 mb-2 bg-light pl-repeater-row">
                                    <div class="row g-2 align-items-center">
                                        <div class="col-md-2">
                                            <input type="text" name="sections[modules][items][{{ $i }}][badge]" value="{{ $m['badge'] ?? '' }}" class="form-control form-control-sm" placeholder="Badge (e.g. Steps AFS)">
                                        </div>
                                        <div class="col-md-2">
                                            <select name="sections[modules][items][{{ $i }}][cat]" class="form-select form-select-sm">
                                                <option value="finance" {{ ($m['cat'] ?? '') === 'finance' ? 'selected' : '' }}>Finance &amp; Assets</option>
                                                <option value="supply" {{ ($m['cat'] ?? '') === 'supply' ? 'selected' : '' }}>Supply Chain &amp; Prod</option>
                                                <option value="sales" {{ ($m['cat'] ?? '') === 'sales' ? 'selected' : '' }}>Sales &amp; Customers</option>
                                                <option value="people" {{ ($m['cat'] ?? '') === 'people' ? 'selected' : '' }}>People &amp; Operations</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <input type="text" name="sections[modules][items][{{ $i }}][icon]" value="{{ $m['icon'] ?? '' }}" class="form-control form-control-sm" placeholder="Icon (fa-solid fa-...)">
                                        </div>
                                        <div class="col-md-2">
                                            <input type="text" name="sections[modules][items][{{ $i }}][title]" value="{{ $m['title'] ?? '' }}" class="form-control form-control-sm" placeholder="Module Title">
                                        </div>
                                        <div class="col-md-3">
                                            <input type="text" name="sections[modules][items][{{ $i }}][desc]" value="{{ $m['desc'] ?? '' }}" class="form-control form-control-sm" placeholder="Short description">
                                        </div>
                                        <div class="col-md-1 text-end">
                                            <button type="button" class="btn btn-sm btn-outline-danger pl-remove-row"><i class="fe fe-trash-2"></i></button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- 4. WORKFLOW SECTION --}}
                    @php $wf = $sections['workflow']; @endphp
                    <div class="tab-pane fade" id="pane-workflow" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                            <h5 class="mb-0 fw-semibold">Connected Workflow Section</h5>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="secActive_workflow" name="sections[workflow][is_active]" value="1" {{ !empty($wf['is_active']) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="secActive_workflow">Show on Frontend</label>
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Section Title</label>
                                <input type="text" name="sections[workflow][title]" value="{{ $wf['title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Section Subtitle</label>
                                <input type="text" name="sections[workflow][subtitle]" value="{{ $wf['subtitle'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-semibold mb-0">Workflow Steps</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary pl-add-row" data-target="workflow-list" data-template="tpl-workflow">
                                <i class="fe fe-plus"></i> Add Step
                            </button>
                        </div>
                        <div id="workflow-list">
                            @foreach($wf['items'] ?? [] as $i => $w)
                                <div class="row g-2 mb-2 align-items-center pl-repeater-row">
                                    <div class="col-md-1">
                                        <input type="number" name="sections[workflow][items][{{ $i }}][num]" value="{{ $w['num'] ?? ($i + 1) }}" class="form-control form-control-sm" placeholder="#">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="sections[workflow][items][{{ $i }}][icon]" value="{{ $w['icon'] ?? '' }}" class="form-control form-control-sm" placeholder="Icon class">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="sections[workflow][items][{{ $i }}][title]" value="{{ $w['title'] ?? '' }}" class="form-control form-control-sm" placeholder="Step Title">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="sections[workflow][items][{{ $i }}][desc]" value="{{ $w['desc'] ?? '' }}" class="form-control form-control-sm" placeholder="Description">
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger pl-remove-row"><i class="fe fe-trash-2"></i></button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- 5. SECTORS SECTION --}}
                    @php $secSec = $sections['sectors']; @endphp
                    <div class="tab-pane fade" id="pane-sectors" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                            <h5 class="mb-0 fw-semibold">Sectors Section</h5>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="secActive_sectors" name="sections[sectors][is_active]" value="1" {{ !empty($secSec['is_active']) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="secActive_sectors">Show on Frontend</label>
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Section Title</label>
                                <input type="text" name="sections[sectors][title]" value="{{ $secSec['title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Section Subtitle</label>
                                <input type="text" name="sections[sectors][subtitle]" value="{{ $secSec['subtitle'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-semibold mb-0">Sector Cards</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary pl-add-row" data-target="sectors-list" data-template="tpl-sector">
                                <i class="fe fe-plus"></i> Add Sector
                            </button>
                        </div>
                        <div id="sectors-list">
                            @foreach($secSec['items'] ?? [] as $i => $s)
                                <div class="row g-2 mb-2 align-items-center pl-repeater-row">
                                    <div class="col-md-5">
                                        <input type="text" name="sections[sectors][items][{{ $i }}][icon]" value="{{ $s['icon'] ?? '' }}" class="form-control form-control-sm" placeholder="Icon class (e.g. fa-solid fa-industry)">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="sections[sectors][items][{{ $i }}][name]" value="{{ $s['name'] ?? '' }}" class="form-control form-control-sm" placeholder="Sector Name">
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger pl-remove-row"><i class="fe fe-trash-2"></i></button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- 6. BENEFITS SECTION --}}
                    @php $ben = $sections['benefits']; @endphp
                    <div class="tab-pane fade" id="pane-benefits" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                            <h5 class="mb-0 fw-semibold">Benefits (Why Choose) Section</h5>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="secActive_benefits" name="sections[benefits][is_active]" value="1" {{ !empty($ben['is_active']) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="secActive_benefits">Show on Frontend</label>
                            </div>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Section Title</label>
                                <input type="text" name="sections[benefits][title]" value="{{ $ben['title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Section Subtitle / Description</label>
                                <input type="text" name="sections[benefits][subtitle]" value="{{ $ben['subtitle'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Button Text</label>
                                <input type="text" name="sections[benefits][cta_text]" value="{{ $ben['cta_text'] ?? 'Learn more' }}" class="form-control" placeholder="Learn more">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Button URL <span class="text-muted fw-normal">(Optional — defaults to Demo Request)</span></label>
                                <input type="text" name="sections[benefits][cta_url]" value="{{ $ben['cta_url'] ?? '' }}" class="form-control" placeholder="Leave blank for Demo Request link">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-semibold mb-0">Benefit Cards</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary pl-add-row" data-target="benefits-list" data-template="tpl-benefit">
                                <i class="fe fe-plus"></i> Add Benefit
                            </button>
                        </div>
                        <div id="benefits-list">
                            @foreach($ben['items'] ?? [] as $i => $b)
                                <div class="row g-2 mb-2 align-items-center pl-repeater-row">
                                    <div class="col-md-3">
                                        <input type="text" name="sections[benefits][items][{{ $i }}][icon]" value="{{ $b['icon'] ?? '' }}" class="form-control form-control-sm" placeholder="Icon class">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="sections[benefits][items][{{ $i }}][title]" value="{{ $b['title'] ?? '' }}" class="form-control form-control-sm" placeholder="Title">
                                    </div>
                                    <div class="col-md-5">
                                        <input type="text" name="sections[benefits][items][{{ $i }}][desc]" value="{{ $b['desc'] ?? '' }}" class="form-control form-control-sm" placeholder="Description">
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger pl-remove-row"><i class="fe fe-trash-2"></i></button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- 7. IMPLEMENTATION SECTION --}}
                    @php $imp = $sections['implementation']; @endphp
                    <div class="tab-pane fade" id="pane-implementation" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                            <h5 class="mb-0 fw-semibold">Implementation Steps Section</h5>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="secActive_implementation" name="sections[implementation][is_active]" value="1" {{ !empty($imp['is_active']) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="secActive_implementation">Show on Frontend</label>
                            </div>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Section Title</label>
                                <input type="text" name="sections[implementation][title]" value="{{ $imp['title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Section Subtitle</label>
                                <input type="text" name="sections[implementation][subtitle]" value="{{ $imp['subtitle'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-semibold mb-0">Implementation Steps</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary pl-add-row" data-target="imp-list" data-template="tpl-imp">
                                <i class="fe fe-plus"></i> Add Step
                            </button>
                        </div>
                        <div id="imp-list">
                            @foreach($imp['items'] ?? [] as $i => $st)
                                <div class="row g-2 mb-2 align-items-center pl-repeater-row">
                                    <div class="col-md-2">
                                        <input type="text" name="sections[implementation][items][{{ $i }}][step]" value="{{ $st['step'] ?? '' }}" class="form-control form-control-sm" placeholder="Step 1">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="text" name="sections[implementation][items][{{ $i }}][icon]" value="{{ $st['icon'] ?? '' }}" class="form-control form-control-sm" placeholder="Icon class">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="sections[implementation][items][{{ $i }}][title]" value="{{ $st['title'] ?? '' }}" class="form-control form-control-sm" placeholder="Title">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="sections[implementation][items][{{ $i }}][desc]" value="{{ $st['desc'] ?? '' }}" class="form-control form-control-sm" placeholder="Description">
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger pl-remove-row"><i class="fe fe-trash-2"></i></button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- 8. FAQ SECTION --}}
                    @php $faq = $sections['faq']; @endphp
                    <div class="tab-pane fade" id="pane-faq" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                            <h5 class="mb-0 fw-semibold">FAQ Section</h5>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="secActive_faq" name="sections[faq][is_active]" value="1" {{ !empty($faq['is_active']) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="secActive_faq">Show on Frontend</label>
                            </div>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Section Title</label>
                                <input type="text" name="sections[faq][title]" value="{{ $faq['title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Section Subtitle</label>
                                <input type="text" name="sections[faq][subtitle]" value="{{ $faq['subtitle'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Side Card Title</label>
                                <input type="text" name="sections[faq][cta_title]" value="{{ $faq['cta_title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Side Card Description</label>
                                <input type="text" name="sections[faq][cta_desc]" value="{{ $faq['cta_desc'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Side Card Button Text</label>
                                <input type="text" name="sections[faq][cta_btn]" value="{{ $faq['cta_btn'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-semibold mb-0">Questions &amp; Answers</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary pl-add-row" data-target="faq-list" data-template="tpl-faq">
                                <i class="fe fe-plus"></i> Add FAQ
                            </button>
                        </div>
                        <div id="faq-list">
                            @foreach($faq['items'] ?? [] as $i => $f)
                                <div class="border rounded p-3 mb-2 bg-light pl-repeater-row">
                                    <div class="row g-2 align-items-start">
                                        <div class="col-md-4">
                                            <input type="text" name="sections[faq][items][{{ $i }}][q]" value="{{ $f['q'] ?? '' }}" class="form-control form-control-sm" placeholder="Question">
                                        </div>
                                        <div class="col-md-7">
                                            <textarea name="sections[faq][items][{{ $i }}][a]" rows="2" class="form-control form-control-sm" placeholder="Answer">{{ $f['a'] ?? '' }}</textarea>
                                        </div>
                                        <div class="col-md-1 text-end">
                                            <button type="button" class="btn btn-sm btn-outline-danger pl-remove-row"><i class="fe fe-trash-2"></i></button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @endif
                </div>
            </div>
            <div class="card-footer text-end">
                <a href="{{ route('admin.product-landing.index') }}" class="btn btn-outline-secondary me-2">Back</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fe fe-save"></i> Save {{ $software->short_name }} Landing Page
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Repeater Templates --}}
<template id="tpl-hero-stat">
    <div class="row g-2 mb-2 align-items-center pl-repeater-row">
        <div class="col-md-4"><input type="text" name="sections[hero][stats][__IDX__][value]" class="form-control" placeholder="Value"></div>
        <div class="col-md-7"><input type="text" name="sections[hero][stats][__IDX__][label]" class="form-control" placeholder="Label"></div>
        <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger pl-remove-row"><i class="fe fe-trash-2"></i></button></div>
    </div>
</template>
<template id="tpl-chal-without">
    <div class="input-group mb-2 pl-repeater-row">
        <input type="text" name="sections[challenges][without_items][]" class="form-control" placeholder="Point">
        <button type="button" class="btn btn-outline-danger pl-remove-row"><i class="fe fe-trash-2"></i></button>
    </div>
</template>
<template id="tpl-chal-with">
    <div class="input-group mb-2 pl-repeater-row">
        <input type="text" name="sections[challenges][with_items][]" class="form-control" placeholder="Point">
        <button type="button" class="btn btn-outline-danger pl-remove-row"><i class="fe fe-trash-2"></i></button>
    </div>
</template>
<template id="tpl-module">
    <div class="border rounded p-3 mb-2 bg-light pl-repeater-row">
        <div class="row g-2 align-items-center">
            <div class="col-md-2"><input type="text" name="sections[modules][items][__IDX__][badge]" class="form-control form-control-sm" placeholder="Badge"></div>
            <div class="col-md-2">
                <select name="sections[modules][items][__IDX__][cat]" class="form-select form-select-sm">
                    <option value="finance">Finance &amp; Assets</option>
                    <option value="supply">Supply Chain &amp; Prod</option>
                    <option value="sales">Sales &amp; Customers</option>
                    <option value="people">People &amp; Operations</option>
                </select>
            </div>
            <div class="col-md-2"><input type="text" name="sections[modules][items][__IDX__][icon]" value="fa-solid fa-cube" class="form-control form-control-sm" placeholder="Icon"></div>
            <div class="col-md-2"><input type="text" name="sections[modules][items][__IDX__][title]" class="form-control form-control-sm" placeholder="Title"></div>
            <div class="col-md-3"><input type="text" name="sections[modules][items][__IDX__][desc]" class="form-control form-control-sm" placeholder="Description"></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger pl-remove-row"><i class="fe fe-trash-2"></i></button></div>
        </div>
    </div>
</template>
<template id="tpl-workflow">
    <div class="row g-2 mb-2 align-items-center pl-repeater-row">
        <div class="col-md-1"><input type="number" name="sections[workflow][items][__IDX__][num]" class="form-control form-control-sm" placeholder="#"></div>
        <div class="col-md-3"><input type="text" name="sections[workflow][items][__IDX__][icon]" value="fa-solid fa-circle-dot" class="form-control form-control-sm" placeholder="Icon"></div>
        <div class="col-md-3"><input type="text" name="sections[workflow][items][__IDX__][title]" class="form-control form-control-sm" placeholder="Title"></div>
        <div class="col-md-4"><input type="text" name="sections[workflow][items][__IDX__][desc]" class="form-control form-control-sm" placeholder="Description"></div>
        <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger pl-remove-row"><i class="fe fe-trash-2"></i></button></div>
    </div>
</template>
<template id="tpl-sector">
    <div class="row g-2 mb-2 align-items-center pl-repeater-row">
        <div class="col-md-5"><input type="text" name="sections[sectors][items][__IDX__][icon]" value="fa-solid fa-building" class="form-control form-control-sm" placeholder="Icon"></div>
        <div class="col-md-6"><input type="text" name="sections[sectors][items][__IDX__][name]" class="form-control form-control-sm" placeholder="Sector Name"></div>
        <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger pl-remove-row"><i class="fe fe-trash-2"></i></button></div>
    </div>
</template>
<template id="tpl-benefit">
    <div class="row g-2 mb-2 align-items-center pl-repeater-row">
        <div class="col-md-3"><input type="text" name="sections[benefits][items][__IDX__][icon]" value="fa-solid fa-check" class="form-control form-control-sm" placeholder="Icon"></div>
        <div class="col-md-3"><input type="text" name="sections[benefits][items][__IDX__][title]" class="form-control form-control-sm" placeholder="Title"></div>
        <div class="col-md-5"><input type="text" name="sections[benefits][items][__IDX__][desc]" class="form-control form-control-sm" placeholder="Description"></div>
        <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger pl-remove-row"><i class="fe fe-trash-2"></i></button></div>
    </div>
</template>
<template id="tpl-imp">
    <div class="row g-2 mb-2 align-items-center pl-repeater-row">
        <div class="col-md-2"><input type="text" name="sections[implementation][items][__IDX__][step]" class="form-control form-control-sm" placeholder="Step"></div>
        <div class="col-md-2"><input type="text" name="sections[implementation][items][__IDX__][icon]" value="fa-solid fa-list-check" class="form-control form-control-sm" placeholder="Icon"></div>
        <div class="col-md-3"><input type="text" name="sections[implementation][items][__IDX__][title]" class="form-control form-control-sm" placeholder="Title"></div>
        <div class="col-md-4"><input type="text" name="sections[implementation][items][__IDX__][desc]" class="form-control form-control-sm" placeholder="Description"></div>
        <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger pl-remove-row"><i class="fe fe-trash-2"></i></button></div>
    </div>
</template>
<template id="tpl-faq">
    <div class="border rounded p-3 mb-2 bg-light pl-repeater-row">
        <div class="row g-2 align-items-start">
            <div class="col-md-4"><input type="text" name="sections[faq][items][__IDX__][q]" class="form-control form-control-sm" placeholder="Question"></div>
            <div class="col-md-7"><textarea name="sections[faq][items][__IDX__][a]" rows="2" class="form-control form-control-sm" placeholder="Answer"></textarea></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger pl-remove-row"><i class="fe fe-trash-2"></i></button></div>
        </div>
    </div>
</template>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.pl-add-row').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = document.getElementById(btn.getAttribute('data-target'));
                var tpl = document.getElementById(btn.getAttribute('data-template'));
                if (!target || !tpl) return;
                var idx = Date.now();
                var html = tpl.innerHTML.replace(/__IDX__/g, idx);
                target.insertAdjacentHTML('beforeend', html);
            });
        });

        document.addEventListener('click', function (e) {
            const move = e.target.closest('[data-move]');
            if (move) {
                const row = move.closest('.pl-repeater-row');
                if (move.dataset.move === 'up') row.previousElementSibling?.before(row);
                else row.nextElementSibling?.after(row);
            }
            var removeBtn = e.target.closest('.pl-remove-row');
            if (removeBtn) {
                var row = removeBtn.closest('.pl-repeater-row');
                if (row) row.remove();
            }
        });
    });
</script>
@endsection
