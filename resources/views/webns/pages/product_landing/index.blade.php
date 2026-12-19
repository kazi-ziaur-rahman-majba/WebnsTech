@extends('webns.master')

@section('meta-info')
    <meta name="title" content="{{ $software->short_name }} | WEBNS Technology Ltd.">
    <meta name="description" content="{{ $software->short_description ?? ($software->short_name . ' - Connected business software from WEBNS Technology Ltd., Dhaka, Bangladesh.') }}">
    <meta name="author" content="WEBNS Technology Ltd.">
@endsection

@section('title')
    {{ $software->short_name }} | WEBNS Technology Ltd.
@endsection

@section('content')
    <link rel="stylesheet" href="{{ asset('company/css/product-landing.css') }}?v=2.2">
    @php
        $productName = $software->short_name ?? 'Steps ERP';
        $sections = $sections ?? \App\Models\Admin\Software\ProductLandingPage::defaultSections($productName);

        $hero = $sections['hero'];
        $challenges = $sections['challenges'];
        $modulesSec = $sections['modules'];
        $workflow = $sections['workflow'];
        $sectorsSec = $sections['sectors'];
        $benefits = $sections['benefits'];
        $implementation = $sections['implementation'];
        $faqSec = $sections['faq'];
    @endphp

    <div class="pl-page">
        {{-- 1. Hero Section --}}
        @if(!empty($hero['is_active']))
        <section class="pl-hero">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <div class="pl-hero-badge">
                            <i class="fa-solid fa-location-dot"></i>
                            <span>{{ $hero['badge'] ?? '' }}</span>
                        </div>
                        <h1 class="pl-hero-title">{{ $hero['title'] ?? '' }}</h1>
                        <p class="pl-hero-desc">{{ $hero['subtitle'] ?? '' }}</p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="{{ route('demo.request') }}" class="pl-btn-primary">
                                <i class="fa-solid fa-calendar-check"></i> {{ $hero['primary_btn_text'] ?? 'Request a Free Demo' }}
                            </a>
                            <a href="tel:{{ $hero['secondary_btn_phone'] ?? '+8801988000800' }}" class="pl-btn-outline">
                                <i class="fa-solid fa-phone"></i> {{ $hero['secondary_btn_text'] ?? 'Call 01988-000800' }}
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        @if(!empty($hero['banner_image']))
                            <img src="{{ asset($hero['banner_image']) }}" alt="{{ $productName }}" class="img-fluid rounded-4 shadow-sm w-100" style="border: 1px solid #e2e8f0;">
                        @else
                        <div class="pl-dashboard-card">
                            <div class="pl-dash-header">
                                <span class="pl-dash-title"><i class="fa-solid fa-chart-column me-2" style="color: var(--yellow);"></i>Management Dashboard</span>
                                <span class="pl-dash-note">Sample data, for illustration</span>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-4">
                                    <div class="pl-dash-kpi">
                                        <div class="pl-dash-kpi-label">Sales (month)</div>
                                        <div class="pl-dash-kpi-val">&#2547; 1.20 Cr</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="pl-dash-kpi">
                                        <div class="pl-dash-kpi-label">Receivables</div>
                                        <div class="pl-dash-kpi-val">&#2547; 34 L</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="pl-dash-kpi">
                                        <div class="pl-dash-kpi-label">Stock value</div>
                                        <div class="pl-dash-kpi-val">&#2547; 78 L</div>
                                    </div>
                                </div>
                            </div>
                            <div class="pl-dash-chart mb-3">
                                <div class="pl-dash-bar" style="height: 40%;"></div>
                                <div class="pl-dash-bar" style="height: 55%;"></div>
                                <div class="pl-dash-bar" style="height: 48%;"></div>
                                <div class="pl-dash-bar" style="height: 70%;"></div>
                                <div class="pl-dash-bar" style="height: 64%;"></div>
                                <div class="pl-dash-bar" style="height: 82%;"></div>
                                <div class="pl-dash-bar is-highlight" style="height: 98%;"></div>
                            </div>
                            <div class="row g-2">
                                <div class="col-4">
                                    <div class="pl-dash-kpi">
                                        <div class="pl-dash-kpi-label">Pending approvals</div>
                                        <div class="pl-dash-kpi-val">12</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="pl-dash-kpi">
                                        <div class="pl-dash-kpi-label">Open work orders</div>
                                        <div class="pl-dash-kpi-val">8</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="pl-dash-kpi">
                                        <div class="pl-dash-kpi-label">Low stock items</div>
                                        <div class="pl-dash-kpi-val">5</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- Stats Strip --}}
        @if(!empty($hero['stats']))
        <section class="pl-stats-strip">
            <div class="container">
                <div class="row text-center g-4">
                    @foreach($hero['stats'] as $stat)
                        <div class="col-6 col-md-3">
                            <div class="pl-stat-num">{{ $stat['value'] ?? '' }}</div>
                            <div class="pl-stat-label">{{ $stat['label'] ?? '' }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif
        @endif

        {{-- 2. Challenges / Comparison Section --}}
        @if(!empty($challenges['is_active']))
        <section class="pl-section">
            <div class="container">
                <h2 class="pl-title">{{ $challenges['title'] ?? '' }}</h2>
                <p class="pl-subtitle">{{ $challenges['subtitle'] ?? '' }}</p>
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="pl-compare-card">
                            <h3><i class="fa-solid fa-circle-xmark text-danger me-2"></i>{{ $challenges['without_title'] ?? '' }}</h3>
                            <ul class="pl-compare-list">
                                @foreach($challenges['without_items'] ?? [] as $item)
                                    <li><i class="fa-solid fa-minus text-muted mt-1"></i><span>{{ $item }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="pl-compare-card is-featured">
                            <h3><i class="fa-solid fa-circle-check me-2" style="color: var(--yellow);"></i>{{ $challenges['with_title'] ?? '' }}</h3>
                            <ul class="pl-compare-list">
                                @foreach($challenges['with_items'] ?? [] as $item)
                                    <li><i class="fa-solid fa-check mt-1" style="color: #b45309;"></i><span>{{ $item }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif

        {{-- 3. Modules Filterable Grid --}}
        @if(!empty($modulesSec['is_active']))
        <section class="pl-section pl-section-alt">
            <div class="container">
                <div class="d-flex flex-wrap flex-xl-nowrap align-items-center justify-content-between gap-3 mb-4">
                    <h2 class="pl-title mb-0">{{ $modulesSec['title'] ?? 'Modular by design' }}</h2>

                    <div class="pl-filter-pills mb-0" id="plModuleFilters">
                        <button type="button" class="pl-filter-btn active" data-filter="all">All {{ count($modulesSec['items'] ?? []) }}</button>
                        <button type="button" class="pl-filter-btn" data-filter="finance">Finance &amp; Assets</button>
                        <button type="button" class="pl-filter-btn" data-filter="supply">Supply Chain &amp; Production</button>
                        <button type="button" class="pl-filter-btn" data-filter="sales">Sales &amp; Customers</button>
                        <button type="button" class="pl-filter-btn" data-filter="people">People &amp; Operations</button>
                    </div>
                </div>

                <div class="row g-3 mb-4" id="plModuleGrid">
                    @foreach($modulesSec['items'] ?? [] as $mod)
                        <div class="col-sm-6 col-lg-3 pl-module-item" data-category="{{ $mod['cat'] ?? 'all' }}">
                            <div class="pl-module-card">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="pl-module-icon"><i class="{{ $mod['icon'] ?? 'fa-solid fa-cube' }}"></i></span>
                                    <span class="pl-module-tag">{{ $mod['badge'] ?? '' }}</span>
                                </div>
                                <h4>{{ $mod['title'] ?? '' }}</h4>
                                <p>{{ $mod['desc'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>
                    <a href="{{ route('demo.request') }}" class="pl-btn-primary">
                        <i class="fa-solid fa-display"></i> {{ $modulesSec['cta_text'] ?? 'See these modules in a demo' }}
                    </a>
                </div>
            </div>
        </section>
        @endif

        {{-- 4. Connected Workflow Section --}}
        @if(!empty($workflow['is_active']))
        <section class="pl-section">
            <div class="container">
                <h2 class="pl-title">{{ $workflow['title'] ?? '' }}</h2>
                <p class="pl-subtitle">{{ $workflow['subtitle'] ?? '' }}</p>
                <div class="pl-flow-wrapper">
                    <div class="row g-4">
                        @foreach($workflow['items'] ?? [] as $idx => $flow)
                            <div class="col-6 col-md-4 col-lg-2">
                                <div class="pl-flow-node">
                                    <div class="pl-flow-circle">
                                        <i class="{{ $flow['icon'] ?? 'fa-solid fa-circle-dot' }}"></i>
                                        <span class="pl-flow-step-tag">0{{ $flow['num'] ?? ($idx + 1) }}</span>
                                    </div>
                                    <h4>{{ $flow['title'] ?? '' }}</h4>
                                    <p>{{ $flow['desc'] ?? '' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        @endif

        {{-- 5. Sectors Section --}}
        @if(!empty($sectorsSec['is_active']))
        <section class="pl-section pl-section-alt">
            <div class="container">
                <h2 class="pl-title">{{ $sectorsSec['title'] ?? '' }}</h2>
                <p class="pl-subtitle">{{ $sectorsSec['subtitle'] ?? '' }}</p>
                <div class="row g-3">
                    @foreach($sectorsSec['items'] ?? [] as $sector)
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="pl-sector-card">
                                <div class="pl-sector-icon">
                                    <i class="{{ $sector['icon'] ?? 'fa-solid fa-building' }}"></i>
                                </div>
                                <div class="pl-sector-name">{{ $sector['name'] ?? '' }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        {{-- 6. Benefits / Why Teams Choose Section --}}
        @if(!empty($benefits['is_active']))
        <section class="pl-section">
            <div class="container">
                <h2 class="pl-title">{{ $benefits['title'] ?? '' }}</h2>
                <p class="pl-subtitle">{{ $benefits['subtitle'] ?? '' }}</p>
                <div class="row g-3">
                    @foreach($benefits['items'] ?? [] as $reason)
                        <div class="col-sm-6 col-lg-3">
                            <div class="pl-feature-card">
                                <div class="pl-feature-icon">
                                    <i class="{{ $reason['icon'] ?? 'fa-solid fa-check' }}"></i>
                                </div>
                                <h4>{{ $reason['title'] ?? '' }}</h4>
                                <p>{{ $reason['desc'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        {{-- 7. Implementation Steps --}}
        @if(!empty($implementation['is_active']))
        <section class="pl-section pl-section-alt">
            <div class="container">
                <h2 class="pl-title">{{ $implementation['title'] ?? '' }}</h2>
                <p class="pl-subtitle">{{ $implementation['subtitle'] ?? '' }}</p>
                <div class="row g-3">
                    @foreach($implementation['items'] ?? [] as $st)
                        <div class="col-sm-6 col-lg-4">
                            <div class="pl-feature-card">
                                <div class="pl-module-badge mb-3">
                                    <i class="{{ $st['icon'] ?? 'fa-solid fa-list-check' }}"></i>
                                    <span>{{ $st['step'] ?? '' }}</span>
                                </div>
                                <h4>{{ $st['title'] ?? '' }}</h4>
                                <p>{{ $st['desc'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        {{-- 8. FAQ Accordion --}}
        @if(!empty($faqSec['is_active']))
        <section class="pl-section">
            <div class="container">
                <div class="row g-5 align-items-start">
                    <div class="col-lg-4">
                        <h2 class="pl-title">{{ $faqSec['title'] ?? '' }}</h2>
                        <p class="pl-subtitle mb-4">{{ $faqSec['subtitle'] ?? '' }}</p>
                        <div class="pl-feature-card p-3" style="background: #f8fafc;">
                            <h4>{{ $faqSec['cta_title'] ?? 'Need more details?' }}</h4>
                            <p class="mb-3">{{ $faqSec['cta_desc'] ?? '' }}</p>
                            <a href="{{ route('contact') }}" class="pl-btn-primary">
                                <i class="fa-solid fa-comments"></i> {{ $faqSec['cta_btn'] ?? 'Contact Us' }}
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-8" id="plFaqAccordion">
                        @foreach($faqSec['items'] ?? [] as $idx => $faq)
                            <div class="pl-faq-item">
                                <button class="pl-faq-btn" type="button" data-bs-toggle="collapse" data-bs-target="#plFaq{{ $idx }}" aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}">
                                    <span>{{ $faq['q'] ?? '' }}</span>
                                    <span class="pl-faq-icon"><i class="fa-solid fa-chevron-down"></i></span>
                                </button>
                                <div id="plFaq{{ $idx }}" class="collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#plFaqAccordion">
                                    <div class="pl-faq-body">{{ $faq['a'] ?? '' }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var filterBtns = document.querySelectorAll('#plModuleFilters .pl-filter-btn');
            var moduleItems = document.querySelectorAll('#plModuleGrid .pl-module-item');

            filterBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    filterBtns.forEach(function (b) { b.classList.remove('active'); });
                    btn.classList.add('active');

                    var filter = btn.getAttribute('data-filter');
                    moduleItems.forEach(function (item) {
                        if (filter === 'all' || item.getAttribute('data-category') === filter) {
                            item.style.display = '';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>
@endsection
