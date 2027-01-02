@extends('webns.master')

@php
    $productName = $software->short_name ?? 'Steps ERP';
    $sections = $sections ?? \App\Models\Admin\Software\ProductLandingPage::defaultSections($productName);

    $hero = $sections['hero'];
    $screens = $sections['screens'] ?? [];
    $ogProductImage = $hero['banner_image']
        ?? ($screens['items'][0]['image'] ?? null)
        ?? ($software->image ?? null);
@endphp

@if(!empty($ogProductImage))
@section('og-image', asset($ogProductImage))
@endif

@section('content')
    @php
        $challenges = $sections['challenges'];
        $modulesSec = $sections['modules'];
        $workflow = $sections['workflow'];
        $sectorsSec = $sections['sectors'] ?? [];
        $benefits = $sections['benefits'];
        $implementation = $sections['implementation'] ?? [];
        $faqSec = $sections['faq'];
        $demoUrl = route('demo.request', ['product' => $productName]);
        $preview = !empty($hero['banner_image']) || !$isShowcase
            || (!empty($screens['is_active']) && !empty($screens['items']));
    @endphp

    <main @class(['pl-page', 'pl-specialty' => $isShowcase])>
        @if($parentPage)
            <nav class="container py-2" aria-label="Breadcrumb">
                <a href="{{ url($parentPage->custom_slug ?: $parentPage->default_slug) }}">{{ $parentPage->page_label }}</a>
                <span aria-current="page"> / {{ $productName }}</span>
            </nav>
        @endif
        {{-- 1. Hero Section --}}
        @if(!empty($hero['is_active']))
        <section class="pl-hero pl-product-hero">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="{{ $preview ? 'col-lg-6' : 'col-lg-12' }}">
                        @php
                            $trimmedName = trim($productName);
                            $productLabel = preg_match('/^vat\s*bangla$/i', $trimmedName)
                                ? 'VATBangla'
                                : (preg_match('/^steps/i', $trimmedName)
                                    ? preg_replace('/^steps/i', 'steps', str_replace(' ', '', $trimmedName))
                                    : $trimmedName);
                        @endphp
                        <div class="pl-product-label">
                            <strong>
                                @if(!empty($hero['icon_image']))
                                    <img src="{{ asset($hero['icon_image']) }}" alt="" width="20" height="20" style="object-fit: contain">
                                @elseif(!empty($hero['icon']))
                                    <i class="{{ $hero['icon'] }}" aria-hidden="true"></i>
                                @else
                                    <x-webns-icon name="LayoutGrid" size="15" />
                                @endif
                                {{ $productLabel }}
                            </strong>
                            @if(!empty($hero['badge']))
                                <span>{{ $hero['badge'] }}</span>
                            @endif
                        </div>
                        <h1 class="pl-product-title">{{ $hero['title'] ?? '' }}</h1>
                        <p class="pl-hero-desc">{{ $hero['subtitle'] ?? '' }}</p>
                        <div class="pl-actions">
                            <a target="_blank" rel="noopener noreferrer" href="{{ $demoUrl }}" class="pl-btn-primary">
                                <i class="fa-solid fa-calendar-check" aria-hidden="true"></i> {{ $hero['primary_btn_text'] ?? 'Request a Free Demo' }}
                            </a>
                            <a href="tel:{{ $hero['secondary_btn_phone'] ?? '+8801988000800' }}" class="pl-btn-outline">
                                <x-webns-icon name="Phone" size="17" /> {{ $hero['secondary_btn_text'] ?? 'Call 01988-000800' }}
                            </a>
                        </div>
                    </div>
                    @if($preview)
                    <div class="col-lg-6">
                        @if(!empty($hero['banner_image']))
                            <img class="pl-hero-banner" src="{{ asset($hero['banner_image']) }}" alt="{{ $productName }}" fetchpriority="high">
                        @elseif(!empty($screens['is_active']) && !empty($screens['items']))
                            @php $first = $screens['items'][0]; @endphp
                            <a href="#screens" class="pl-portal">
                                <div class="pl-portal-head">
                                    <span><i class="fa-solid fa-lock" aria-hidden="true"></i> {{ $productName }}</span>
                                    <span>{{ $first['title'] }} <i class="fa-solid fa-arrow-down"></i></span>
                                </div>
                                <img src="{{ asset($first['image']) }}" alt="{{ $first['desc'] ?? $first['title'] }}" fetchpriority="high">
                            </a>
                        @else
                            <div class="pl-dashboard-card">
                                <div class="pl-dash-header">
                                    <span class="pl-dash-title"><i class="fa-solid fa-chart-column me-2" aria-hidden="true"></i>Management Dashboard</span>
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
                                <div class="pl-dash-chart mb-3" aria-hidden="true">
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
                    @endif
                </div>
            </div>
        </section>

        {{-- Stats Strip --}}
        @if(!empty($hero['stats']))
        <section class="pl-stats-strip">
            <div class="container">
                <div class="row text-center g-2">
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

        @if($isShowcase && !empty($benefits['is_active']))
            @include('webns.pages.product_landing.highlights', ['group' => $benefits])
        @endif

        {{-- 2. Challenges / Comparison Section --}}
        @if(!empty($challenges['is_active']))
        <section class="pl-section">
            <div class="container">
                <h2 class="pl-title">{{ $challenges['title'] ?? '' }}</h2>
                <p class="pl-subtitle">{{ $challenges['subtitle'] ?? '' }}</p>
                <div class="row g-3">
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
                            <h3><i class="fa-solid fa-circle-check me-2" style="color: var(--gold);"></i>{{ $challenges['with_title'] ?? '' }}</h3>
                            <ul class="pl-compare-list">
                                @foreach($challenges['with_items'] ?? [] as $item)
                                    <li><i class="fa-solid fa-check mt-1" style="color: var(--ink);"></i><span>{{ $item }}</span></li>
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
        @php
            $labels = [
                'finance' => 'Finance & Assets',
                'supply' => 'Supply Chain & Production',
                'sales' => 'Sales & Customers',
                'people' => 'People & Operations',
            ];
            $catIcons = [
                'finance' => 'fa-solid fa-briefcase',
                'supply' => 'fa-solid fa-gear',
                'sales' => 'fa-solid fa-handshake',
                'people' => 'fa-solid fa-users',
            ];
            $moduleItems = $modulesSec['items'] ?? [];
            $categories = collect($moduleItems)->pluck('cat')->filter()->unique()->reject(fn($cat) => $cat === 'all');
            $checklistItems = $modulesSec['highlights'] ?? [
                'Pick & Customize Modules',
                'Scale Your Business',
                'Work Smarter, Not Harder',
            ];
        @endphp
        <section class="pl-section pl-modular-section" id="modules">
            <div class="container">
                <div class="pl-modular-banner">
                    {{-- Decorative geometric accents (bottom-left, wide low-profile) --}}
                    <svg class="pl-modular-geo" viewBox="0 0 480 86" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMinYMax slice" aria-hidden="true" focusable="false">
                        <defs>
                            <linearGradient id="plGeoGold1" x1="0" y1="20" x2="290" y2="86" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#ffd15c"/>
                                <stop offset="1" stop-color="#f5ae0f"/>
                            </linearGradient>
                            <linearGradient id="plGeoGold2" x1="300" y1="86" x2="430" y2="28" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#ffcf54" stop-opacity="0.92"/>
                                <stop offset="1" stop-color="#f5b301" stop-opacity="0.65"/>
                            </linearGradient>
                            <linearGradient id="plGeoSlate" x1="185" y1="86" x2="365" y2="10" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#e3eaf2" stop-opacity="0.9"/>
                                <stop offset="1" stop-color="#f8fafc" stop-opacity="0.4"/>
                            </linearGradient>
                        </defs>
                        <path d="M0 54L118 86H0V54Z" fill="#111f33"/>
                        <path d="M0 24L252 86H158L0 47V24Z" fill="url(#plGeoGold1)"/>
                        <path d="M162 86L318 14L388 86H162Z" fill="#d5dce6" fill-opacity="0.55"/>
                        <path d="M236 86L368 6L442 86H236Z" fill="url(#plGeoSlate)"/>
                        <path d="M332 86L418 26L480 86H332Z" fill="url(#plGeoGold2)"/>
                    </svg>

                    <div class="pl-modular-layout">
                        {{-- Left Column: Copy, Checklist & CTA --}}
                        <div class="pl-modular-copy">
                            <span class="pl-modular-eyebrow">
                                <span class="pl-modular-eyebrow-icon" aria-hidden="true">
                                    <i class="fa-solid fa-cube"></i>
                                </span>
                                <span>{{ $modulesSec['title'] ?? 'Modular by Design' }}</span>
                            </span>

                            <h2 class="pl-modular-heading">
                                @if(!empty($modulesSec['heading']))
                                    {{ $modulesSec['heading'] }}
                                @else
                                    Choose the modules you need, <span class="pl-modular-accent">scale as you grow</span>
                                @endif
                            </h2>

                            <p class="pl-modular-desc">
                                {{ $modulesSec['subtitle'] ?? 'A flexible and modular ERP system that adapts to your business needs.' }}
                            </p>

                            <ul class="pl-modular-checklist">
                                @foreach($checklistItems as $point)
                                    <li>
                                        <span class="pl-modular-check" aria-hidden="true">
                                            <i class="fa-solid fa-check"></i>
                                        </span>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <a target="_blank" rel="noopener noreferrer" href="{{ $demoUrl }}" class="pl-modular-cta">
                                <span>{{ $modulesSec['cta_text'] ?? 'See these modules in a demo' }}</span>
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>

                        {{-- Right Column: Filter Pills, Pager Arrows & 3-Column Module Cards --}}
                        <div class="pl-modular-right">
                            <div class="pl-modular-toolbar">
                                @if($categories->count() > 1)
                                    <div class="pl-modular-filters" id="plModuleFilters" role="group" aria-label="Filter modules">
                                        <button type="button" class="pl-filter-btn active" data-filter="all" aria-pressed="true">
                                            All ({{ count($moduleItems) }})
                                        </button>
                                        @foreach($categories as $category)
                                            <button type="button" class="pl-filter-btn" data-filter="{{ $category }}" aria-pressed="false">
                                                <i class="{{ $catIcons[$category] ?? 'fa-solid fa-layer-group' }} pl-filter-icon" aria-hidden="true"></i>
                                                <span>{{ $labels[$category] ?? ucfirst($category) }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="pl-modular-pager" id="plModulePager" aria-label="Module pages" hidden>
                                    <button type="button" class="pl-modular-pager-btn" id="plModulePrev" aria-label="Previous modules" disabled>
                                        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                                    </button>
                                    <span class="pl-modular-pager-count" id="plModulePageInfo">1/1</span>
                                    <button type="button" class="pl-modular-pager-btn" id="plModuleNext" aria-label="Next modules" disabled>
                                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="pl-modular-grid" id="plModuleGrid">
                                @foreach($moduleItems as $mod)
                                    <div class="pl-module-item" data-category="{{ $mod['cat'] ?? 'all' }}">
                                        <a target="_blank" rel="noopener noreferrer" href="{{ $demoUrl }}" class="pl-modular-card" title="{{ $mod['desc'] ?? ($mod['title'] ?? '') }}">
                                            <div class="pl-modular-card-head">
                                                <span class="pl-modular-icon" aria-hidden="true">
                                                    <i class="{{ $mod['icon'] ?? 'fa-solid fa-cube' }}"></i>
                                                </span>
                                                @if(!empty($mod['badge']))
                                                    <span class="pl-modular-tag">{{ $mod['badge'] }}</span>
                                                @endif
                                            </div>
                                            <div class="pl-modular-card-foot">
                                                <h4>{{ $mod['title'] ?? '' }}</h4>
                                                <span class="pl-modular-arrow" aria-hidden="true">
                                                    <i class="fa-solid fa-arrow-right"></i>
                                                </span>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach

                                @if(count($moduleItems) % 3 === 2)
                                    <div class="pl-module-item pl-modular-item-more" data-category="all-only">
                                        <a target="_blank" rel="noopener noreferrer" href="{{ $demoUrl }}" class="pl-modular-card pl-modular-card-more">
                                            <div class="pl-modular-card-head">
                                                <span class="pl-modular-icon" aria-hidden="true">
                                                    <i class="fa-solid fa-plus"></i>
                                                </span>
                                                <span class="pl-modular-tag">Custom</span>
                                            </div>
                                            <div class="pl-modular-card-foot">
                                                <h4>Need a custom module?</h4>
                                                <span class="pl-modular-arrow" aria-hidden="true">
                                                    <i class="fa-solid fa-arrow-right"></i>
                                                </span>
                                            </div>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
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
                    <div class="row g-3">
                        @foreach($workflow['items'] ?? [] as $idx => $flow)
                            <div class="col-6 col-md-4 col-lg-2">
                                <div class="pl-flow-node">
                                    <div class="pl-flow-circle">
                                        <i class="{{ $flow['icon'] ?? 'fa-solid fa-circle-dot' }}"></i>
                                        <span class="pl-flow-step-tag">{{ str_pad($flow['num'] ?? ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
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

        @if(isset($sections['screens']))
            @include('webns.pages.product_landing.tender')
        @endif

        @foreach(['integration', 'deployment'] as $key)
            @if(!empty($sections[$key]['is_active']))
                @include('webns.pages.product_landing.highlights', ['group' => $sections[$key]])
            @endif
        @endforeach

        {{-- 5. Sectors Section --}}
        @if(!empty($sectorsSec['is_active']))
        <section class="pl-section pl-section-alt pl-sectors-section">
            <div class="container">
                <h2 class="pl-title">{{ $sectorsSec['title'] ?? '' }}</h2>
                <p class="pl-subtitle">{{ $sectorsSec['subtitle'] ?? '' }}</p>
                @php
                    $sectorColLg = count($sectorsSec['items'] ?? []) > 4 ? 'col-lg-2' : 'col-lg-3';
                @endphp
                <div class="row g-3">
                    @foreach($sectorsSec['items'] ?? [] as $sector)
                        <div class="col-6 col-sm-4 col-md-3 {{ $sectorColLg }}">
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
        @if(!$isShowcase && !empty($benefits['is_active']))
        @php
            $benefitsTitle = trim($benefits['title'] ?? '') ?: "Why teams choose {$productName}";
            $benefitsSubtitle = trim($benefits['subtitle'] ?? '') ?: 'Designed for practical daily operations, role-based access, and long-term growth.';
            $benefitsBtnText = trim($benefits['cta_text'] ?? '') ?: 'Learn more';
            $benefitsBtnUrl = !empty($benefits['cta_url']) ? $benefits['cta_url'] : $demoUrl;
        @endphp
        <section class="pl-section pl-benefits-section">
            <div class="container">
                <div class="pl-why-banner">
                    <div class="pl-why-copy">
                        <h2 class="pl-title">{{ $benefitsTitle }}</h2>
                        <p class="pl-subtitle">{{ $benefitsSubtitle }}</p>
                        <a target="_blank" rel="noopener noreferrer" href="{{ $benefitsBtnUrl }}" class="pl-btn-primary pl-why-btn">
                            <span>{{ $benefitsBtnText }}</span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div class="pl-why-grid">
                        @foreach($benefits['items'] ?? [] as $reason)
                            @php
                                $rawTitle = $reason['title'] ?? '';
                                $titleParts = preg_split('/\s+[—–]\s+/u', $rawTitle, 2);
                                $benefitTitle = $titleParts[0] ?? $rawTitle;
                                $benefitSub = $titleParts[1] ?? null;
                            @endphp
                            <div class="pl-why-card">
                                <div class="pl-why-icon">
                                    <i class="{{ $reason['icon'] ?? 'fa-solid fa-check' }}" aria-hidden="true"></i>
                                </div>
                                <h4>{{ $benefitTitle }}</h4>
                                @if($benefitSub)
                                    <p>{{ $benefitSub }}</p>
                                @elseif(!empty($reason['desc']))
                                    <p>{{ $reason['desc'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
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
                                <div class="pl-module-badge mb-2">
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
        <section class="pl-section pl-faq-section">
            <div class="container">
                <div class="pl-faq-grid">
                    <div class="d-flex flex-column">
                        <div class="pl-faq-support-card">
                            <div class="pl-faq-support-copy">
                                <h2 class="pl-title">{{ $faqSec['title'] ?? '' }}</h2>
                                <p class="pl-subtitle">{{ $faqSec['subtitle'] ?? '' }}</p>
                                <div class="pl-faq-support-cta">
                                    <h4>{{ $faqSec['cta_title'] ?? 'Need more details?' }}</h4>
                                    <p>{{ $faqSec['cta_desc'] ?? '' }}</p>
                                    <a target="_blank" rel="noopener noreferrer" href="{{ route('contact') }}" class="pl-btn-primary pl-faq-support-btn">
                                        <span>{{ $faqSec['cta_btn'] ?? 'Contact Us' }}</span>
                                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="pl-faq-support-media" aria-hidden="true">
                                <img
                                    src="{{ asset('company/images/product_landing/faq-support-specialist.png') }}?v=2"
                                    alt="WEBNS Technology support specialist"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </div>
                        </div>
                    </div>
                    <div id="plFaqAccordion">
                        @foreach($faqSec['items'] ?? [] as $idx => $faq)
                            <div class="pl-faq-item">
                                <button class="pl-faq-btn" type="button" data-bs-toggle="collapse" data-bs-target="#plFaq{{ $idx }}" aria-controls="plFaq{{ $idx }}" aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}">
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
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var PAGE_SIZE = 9;
            var filterBtns = document.querySelectorAll('#plModuleFilters .pl-filter-btn');
            var moduleItems = Array.prototype.slice.call(document.querySelectorAll('#plModuleGrid .pl-module-item'));
            var pager = document.getElementById('plModulePager');
            var prevBtn = document.getElementById('plModulePrev');
            var nextBtn = document.getElementById('plModuleNext');
            var pageInfo = document.getElementById('plModulePageInfo');
            var currentFilter = 'all';
            var currentPage = 1;

            function getMatchingItems() {
                return moduleItems.filter(function (item) {
                    var cat = item.getAttribute('data-category');
                    return currentFilter === 'all' || cat === currentFilter;
                });
            }

            function renderPage(animate) {
                var matching = getMatchingItems();
                var totalPages = Math.max(1, Math.ceil(matching.length / PAGE_SIZE));
                if (currentPage > totalPages) currentPage = totalPages;
                if (currentPage < 1) currentPage = 1;

                var start = (currentPage - 1) * PAGE_SIZE;
                var end = start + PAGE_SIZE;

                moduleItems.forEach(function (item) {
                    item.style.display = 'none';
                });

                matching.slice(start, end).forEach(function (item, idx) {
                    item.style.display = '';
                    if (animate) {
                        item.style.animation = 'none';
                        item.offsetHeight;
                        item.style.animation = 'plModFadeIn .22s ease ' + (idx * 0.025) + 's both';
                    }
                });

                if (pager && prevBtn && nextBtn && pageInfo) {
                    var hasMore = totalPages > 1;
                    pager.hidden = !hasMore;
                    prevBtn.disabled = currentPage <= 1;
                    nextBtn.disabled = currentPage >= totalPages;
                    pageInfo.textContent = currentPage + '/' + totalPages;
                }
            }

            filterBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    filterBtns.forEach(function (b) {
                        b.classList.toggle('active', b === btn);
                        b.setAttribute('aria-pressed', String(b === btn));
                    });
                    currentFilter = btn.getAttribute('data-filter') || 'all';
                    currentPage = 1;
                    renderPage(true);
                });
            });

            if (prevBtn) {
                prevBtn.addEventListener('click', function () {
                    if (currentPage > 1) {
                        currentPage--;
                        renderPage(true);
                    }
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', function () {
                    var totalPages = Math.max(1, Math.ceil(getMatchingItems().length / PAGE_SIZE));
                    if (currentPage < totalPages) {
                        currentPage++;
                        renderPage(true);
                    }
                });
            }

            renderPage(false);
        });
    </script>
@endsection
