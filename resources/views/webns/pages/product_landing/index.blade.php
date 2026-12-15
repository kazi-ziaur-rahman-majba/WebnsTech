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

        $modules = [
            ['badge' => 'Steps AFS', 'cat' => 'finance', 'icon' => 'fa-solid fa-calculator', 'title' => 'Accounting & Finance', 'desc' => 'General ledger, payables and receivables, budgeting, financial reporting, tax and expenses.'],
            ['badge' => 'Steps FAM', 'cat' => 'finance', 'icon' => 'fa-solid fa-building-columns', 'title' => 'Fixed Assets', 'desc' => 'Asset lifecycle, depreciation, maintenance, tagging, valuation and disposal.'],
            ['badge' => 'Steps FMS', 'cat' => 'finance', 'icon' => 'fa-solid fa-hand-holding-dollar', 'title' => 'Fund Management', 'desc' => 'Fund allocation, grants, donor management, non-profit accounting and audit trails.'],
            ['badge' => 'Steps SCM', 'cat' => 'supply', 'icon' => 'fa-solid fa-truck-fast', 'title' => 'Supply Chain', 'desc' => 'Procurement, supplier management, logistics, demand planning and warehousing.'],
            ['badge' => 'Steps IMS', 'cat' => 'supply', 'icon' => 'fa-solid fa-boxes-stacked', 'title' => 'Inventory', 'desc' => 'Stock monitoring and valuation, batch/serial tracking, transfers and cycle counting.'],
            ['badge' => 'Steps PPMS', 'cat' => 'supply', 'icon' => 'fa-solid fa-industry', 'title' => 'Production', 'desc' => 'Production planning, bill of materials, work orders, quality control and batch costing.'],
            ['badge' => 'Steps SDM', 'cat' => 'sales', 'icon' => 'fa-solid fa-chart-line', 'title' => 'Sales & Distribution', 'desc' => 'Customer and product profiles, pricing, discounts, sales orders, returns and analytics.'],
            ['badge' => 'Steps DIS', 'cat' => 'supply', 'icon' => 'fa-solid fa-warehouse', 'title' => 'Depot & Dispatch', 'desc' => 'Depot operations, stock transfers, dispatch and reporting, linked to central ERP.'],
            ['badge' => 'Steps CRM', 'cat' => 'sales', 'icon' => 'fa-solid fa-headset', 'title' => 'CRM', 'desc' => 'Leads, pipeline, interaction history, support tickets, campaigns and surveys.'],
            ['badge' => 'Steps POS', 'cat' => 'sales', 'icon' => 'fa-solid fa-cash-register', 'title' => 'Point of Sale', 'desc' => 'Sales transactions, payments, loyalty, inventory sync and multi-store management.'],
            ['badge' => 'Steps HRMS', 'cat' => 'people', 'icon' => 'fa-solid fa-users', 'title' => 'HR & Payroll', 'desc' => 'Employee records, recruitment, attendance, payroll, performance, training and separation.'],
            ['badge' => 'Steps iTouch', 'cat' => 'people', 'icon' => 'fa-solid fa-mobile-screen-button', 'title' => 'Self-Service', 'desc' => 'Leave, timesheets, benefits and HR helpdesk for employees and managers.'],
            ['badge' => 'Steps VMS', 'cat' => 'people', 'icon' => 'fa-solid fa-car-side', 'title' => 'Vehicle Management', 'desc' => 'Fleet and driver profiles, requisitions, fuel, maintenance and route planning.'],
            ['badge' => 'Steps Diary', 'cat' => 'people', 'icon' => 'fa-solid fa-calendar-check', 'title' => 'Work Diary', 'desc' => 'Tasks, scheduling, documents, messages, reminders and calendar sync.'],
        ];

        $flows = [
            ['num' => 1, 'icon' => 'fa-solid fa-cart-shopping', 'title' => 'Purchase', 'desc' => 'Raise and track procurement with suppliers.'],
            ['num' => 2, 'icon' => 'fa-solid fa-cubes', 'title' => 'Inventory', 'desc' => 'Receive stock with batch or serial tracking.'],
            ['num' => 3, 'icon' => 'fa-solid fa-gears', 'title' => 'Production', 'desc' => 'Plan work orders from the bill of materials.'],
            ['num' => 4, 'icon' => 'fa-solid fa-tags', 'title' => 'Sales', 'desc' => 'Take orders with your pricing and discounts.'],
            ['num' => 5, 'icon' => 'fa-solid fa-file-invoice-dollar', 'title' => 'Accounts', 'desc' => 'Manage ledger, payables and receivables.'],
            ['num' => 6, 'icon' => 'fa-solid fa-chart-pie', 'title' => 'Reports', 'desc' => 'Review performance on dashboards.'],
        ];

        $sectors = [
            ['icon' => 'fa-solid fa-industry', 'name' => 'Manufacturing'],
            ['icon' => 'fa-solid fa-store', 'name' => 'Retail'],
            ['icon' => 'fa-solid fa-heart-pulse', 'name' => 'Healthcare'],
            ['icon' => 'fa-solid fa-hotel', 'name' => 'Hospitality'],
            ['icon' => 'fa-solid fa-truck', 'name' => 'Logistics'],
            ['icon' => 'fa-solid fa-landmark', 'name' => 'Banking'],
            ['icon' => 'fa-solid fa-building', 'name' => 'Real Estate'],
            ['icon' => 'fa-solid fa-scale-balanced', 'name' => 'Legal'],
            ['icon' => 'fa-solid fa-bolt', 'name' => 'Energy'],
            ['icon' => 'fa-solid fa-seedling', 'name' => 'Agriculture'],
            ['icon' => 'fa-solid fa-building-flag', 'name' => 'Government'],
            ['icon' => 'fa-solid fa-hand-holding-heart', 'name' => 'Non-profit'],
        ];

        $reasons = [
            ['icon' => 'fa-solid fa-cloud', 'title' => 'Flexible deployment', 'desc' => 'Run it on cloud, on your own servers, or a mix of both.'],
            ['icon' => 'fa-solid fa-user-shield', 'title' => 'Role-based access', 'desc' => 'People see and change only what their job requires.'],
            ['icon' => 'fa-solid fa-gauge-high', 'title' => 'Customizable dashboards', 'desc' => 'Put the numbers each manager watches on their first screen.'],
            ['icon' => 'fa-solid fa-mobile-screen', 'title' => 'Mobile access', 'desc' => 'Check work and self-service requests away from the desk.'],
            ['icon' => 'fa-solid fa-arrow-up-right-dots', 'title' => 'Room to scale', 'desc' => 'Add modules and users as your business grows.'],
            ['icon' => 'fa-solid fa-location-dot', 'title' => 'Local team', 'desc' => 'Our office is in Panthapath, Dhaka.'],
        ];

        $steps = [
            ['step' => 'Step 1', 'icon' => 'fa-solid fa-magnifying-glass', 'title' => 'Understand', 'desc' => 'We map your departments, workflows and reports.'],
            ['step' => 'Step 2', 'icon' => 'fa-solid fa-sliders', 'title' => 'Configure', 'desc' => 'Modules, roles and dashboards are set to your process.'],
            ['step' => 'Step 3', 'icon' => 'fa-solid fa-database', 'title' => 'Migrate', 'desc' => 'Your existing data is moved with migration tools.'],
            ['step' => 'Step 4', 'icon' => 'fa-solid fa-chalkboard-user', 'title' => 'Train', 'desc' => 'Training and onboarding sessions for your users.'],
            ['step' => 'Step 5', 'icon' => 'fa-solid fa-headset', 'title' => 'Support', 'desc' => 'Email, phone and live chat help after go-live.'],
            ['step' => 'Step 6', 'icon' => 'fa-solid fa-chart-line', 'title' => 'Scale', 'desc' => 'Add new modules, users and reports as your business grows.'],
        ];

        $faqs = [
            ['q' => "What is {$productName}?", 'a' => "{$productName} is an integrated business management suite developed by WEBNS Technology Ltd. that connects accounting, inventory, sales, production, and HR in one unified system."],
            ['q' => 'Do we have to take all the modules?', 'a' => 'No. You can start with the specific modules your team needs right now and add more modules later as your business grows.'],
            ['q' => 'Cloud or our own server?', 'a' => 'You can deploy on our managed cloud, host on your own on-premises servers, or use a hybrid setup depending on your IT policy.'],
            ['q' => 'Can we move our existing data?', 'a' => 'Yes. Our implementation team helps clean and migrate your existing ledgers, stock balances, customer records, and employee data.'],
            ['q' => 'Can we use it on mobile?', 'a' => 'Yes. Managers and employees can access dashboards, approvals, and self-service requests from mobile devices.'],
            ['q' => 'What support do we get?', 'a' => 'Our Dhaka-based support team provides dedicated onboarding, training, and ongoing assistance via phone, email, and live chat.'],
        ];
    @endphp

    <div class="pl-page">
        {{-- 1. Hero Section --}}
        <section class="pl-hero">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <div class="pl-hero-badge">
                            <i class="fa-solid fa-location-dot"></i>
                            <span>{{ $productName }} &bull; Software from Dhaka, Bangladesh</span>
                        </div>
                        <h1 class="pl-hero-title">One system for your accounts, stock, sales and people</h1>
                        <p class="pl-hero-desc">
                            {{ $productName }} connects your departments so everyone works from the same data. Choose cloud, on-premises or hybrid, and give each user the access their role needs.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="{{ route('demo.request') }}" class="pl-btn-primary">
                                <i class="fa-solid fa-calendar-check"></i> Request a Free Demo
                            </a>
                            <a href="tel:+8801988000800" class="pl-btn-outline">
                                <i class="fa-solid fa-phone"></i> Call 01988-000800
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6">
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
                    </div>
                </div>
            </div>
        </section>

        {{-- Stats Strip --}}
        <section class="pl-stats-strip">
            <div class="container">
                <div class="row text-center g-4">
                    <div class="col-6 col-md-3">
                        <div class="pl-stat-num">2005</div>
                        <div class="pl-stat-label">WEBNS established</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="pl-stat-num">14<span>+</span></div>
                        <div class="pl-stat-label">Steps modules</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="pl-stat-num">3</div>
                        <div class="pl-stat-label">Deployment options</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="pl-stat-num">12<span>+</span></div>
                        <div class="pl-stat-label">Sectors served</div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Comparison Section --}}
        <section class="pl-section">
            <div class="container">
                <h2 class="pl-title">What changes when your data sits in one place</h2>
                <p class="pl-subtitle">Separate spreadsheets and disconnected software make simple questions slow to answer.</p>
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="pl-compare-card">
                            <h3><i class="fa-solid fa-circle-xmark text-danger me-2"></i>Without a connected ERP</h3>
                            <ul class="pl-compare-list">
                                <li><i class="fa-solid fa-minus text-muted mt-1"></i><span>Each department keeps its own stock and sales figures</span></li>
                                <li><i class="fa-solid fa-minus text-muted mt-1"></i><span>Month-end closing waits on manual reconciliation</span></li>
                                <li><i class="fa-solid fa-minus text-muted mt-1"></i><span>Dues are followed up from memory and phone calls</span></li>
                                <li><i class="fa-solid fa-minus text-muted mt-1"></i><span>Management reports arrive after the decision is needed</span></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="pl-compare-card is-featured">
                            <h3><i class="fa-solid fa-circle-check me-2" style="color: var(--yellow);"></i>With {{ $productName }}</h3>
                            <ul class="pl-compare-list">
                                <li><i class="fa-solid fa-check mt-1" style="color: #b45309;"></i><span>Inventory, sales and accounts share the same records</span></li>
                                <li><i class="fa-solid fa-check mt-1" style="color: #b45309;"></i><span>Ledger, payables and receivables are kept together</span></li>
                                <li><i class="fa-solid fa-check mt-1" style="color: #b45309;"></i><span>Customer and order history is visible to your team</span></li>
                                <li><i class="fa-solid fa-check mt-1" style="color: #b45309;"></i><span>Dashboards show real-time analytics</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. 14 Modules Filterable Grid --}}
        <section class="pl-section pl-section-alt">
            <div class="container">
                <div class="d-flex flex-wrap flex-xl-nowrap align-items-center justify-content-between gap-3 mb-4">
                    <h2 class="pl-title mb-0">Modular by design</h2>

                    <div class="pl-filter-pills mb-0" id="plModuleFilters">
                        <button type="button" class="pl-filter-btn active" data-filter="all">All 14</button>
                        <button type="button" class="pl-filter-btn" data-filter="finance">Finance &amp; Assets</button>
                        <button type="button" class="pl-filter-btn" data-filter="supply">Supply Chain &amp; Production</button>
                        <button type="button" class="pl-filter-btn" data-filter="sales">Sales &amp; Customers</button>
                        <button type="button" class="pl-filter-btn" data-filter="people">People &amp; Operations</button>
                    </div>
                </div>

                <div class="row g-3 mb-4" id="plModuleGrid">
                    @foreach($modules as $mod)
                        <div class="col-sm-6 col-lg-3 pl-module-item" data-category="{{ $mod['cat'] }}">
                            <div class="pl-module-card">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="pl-module-icon"><i class="{{ $mod['icon'] }}"></i></span>
                                    <span class="pl-module-tag">{{ $mod['badge'] }}</span>
                                </div>
                                <h4>{{ $mod['title'] }}</h4>
                                <p>{{ $mod['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>
                    <a href="{{ route('demo.request') }}" class="pl-btn-primary">
                        <i class="fa-solid fa-display"></i> See these modules in a demo
                    </a>
                </div>
            </div>
        </section>

        {{-- 4. Connected Flow Section --}}
        <section class="pl-section">
            <div class="container">
                <h2 class="pl-title">From purchase to report, one connected flow</h2>
                <p class="pl-subtitle">A typical path for a manufacturing or distribution business.</p>
                <div class="pl-flow-wrapper">
                    <div class="row g-4">
                        @foreach($flows as $flow)
                            <div class="col-6 col-md-4 col-lg-2">
                                <div class="pl-flow-node">
                                    <div class="pl-flow-circle">
                                        <i class="{{ $flow['icon'] }}"></i>
                                        <span class="pl-flow-step-tag">0{{ $flow['num'] }}</span>
                                    </div>
                                    <h4>{{ $flow['title'] }}</h4>
                                    <p>{{ $flow['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- 5. Sectors Section --}}
        <section class="pl-section pl-section-alt">
            <div class="container">
                <h2 class="pl-title">Built for companies of every size</h2>
                <p class="pl-subtitle">Small companies, mid-sized businesses and large enterprises across these sectors.</p>
                <div class="row g-3">
                    @foreach($sectors as $sector)
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="pl-sector-card">
                                <div class="pl-sector-icon">
                                    <i class="{{ $sector['icon'] }}"></i>
                                </div>
                                <div class="pl-sector-name">{{ $sector['name'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 6. Why Teams Choose Section --}}
        <section class="pl-section">
            <div class="container">
                <h2 class="pl-title">Why teams choose {{ $productName }}</h2>
                <p class="pl-subtitle">Designed for practical daily operations and long-term growth.</p>
                <div class="row g-3">
                    @foreach($reasons as $reason)
                        <div class="col-sm-6 col-lg-3">
                            <div class="pl-feature-card">
                                <div class="pl-feature-icon">
                                    <i class="{{ $reason['icon'] }}"></i>
                                </div>
                                <h4>{{ $reason['title'] }}</h4>
                                <p>{{ $reason['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 7. How We Take You Live --}}
        <section class="pl-section pl-section-alt">
            <div class="container">
                <h2 class="pl-title">How we take you live</h2>
                <p class="pl-subtitle">A clear sequence, with the timeline agreed for your scope before work starts.</p>
                <div class="row g-3">
                    @foreach($steps as $st)
                        <div class="col-sm-6 col-lg-4">
                            <div class="pl-feature-card">
                                <div class="pl-module-badge mb-3">
                                    <i class="{{ $st['icon'] }}"></i>
                                    <span>{{ $st['step'] }}</span>
                                </div>
                                <h4>{{ $st['title'] }}</h4>
                                <p>{{ $st['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 8. FAQ Accordion --}}
        <section class="pl-section">
            <div class="container">
                <div class="row g-5 align-items-start">
                    <div class="col-lg-4">
                        <h2 class="pl-title">Questions buyers ask</h2>
                        <p class="pl-subtitle mb-4">Quick answers about deployment, modules, migration, and support.</p>
                        <div class="pl-feature-card p-3" style="background: #f8fafc;">
                            <h4>Need more details?</h4>
                            <p class="mb-3">Talk directly with our Dhaka team about your workflow and scope.</p>
                            <a href="{{ route('contact') }}" class="pl-btn-primary">
                                <i class="fa-solid fa-comments"></i> Contact Us
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-8" id="plFaqAccordion">
                        @foreach($faqs as $idx => $faq)
                            <div class="pl-faq-item">
                                <button class="pl-faq-btn" type="button" data-bs-toggle="collapse" data-bs-target="#plFaq{{ $idx }}" aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}">
                                    <span>{{ $faq['q'] }}</span>
                                    <span class="pl-faq-icon"><i class="fa-solid fa-chevron-down"></i></span>
                                </button>
                                <div id="plFaq{{ $idx }}" class="collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#plFaqAccordion">
                                    <div class="pl-faq-body">{{ $faq['a'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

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
