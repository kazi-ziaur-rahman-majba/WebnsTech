<?php

namespace App\Models\Admin\Software;

use App\Models\Admin\PageSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductLandingPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'software_id',
        'page_slug_id',
        'is_active',
        'sections',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sections' => 'array',
    ];

    public function software()
    {
        return $this->belongsTo(Software::class, 'software_id');
    }

    public function pageSlug()
    {
        return $this->belongsTo(PageSlug::class, 'page_slug_id');
    }

    public static function sectionLabels(): array
    {
        return [
            'hero' => 'Hero & Dashboard',
            'challenges' => 'Challenges (Comparison)',
            'modules' => 'Modules',
            'workflow' => 'Connected Workflow',
            'sectors' => 'Sectors',
            'benefits' => 'Benefits (Why Choose)',
            'implementation' => 'Implementation Steps',
            'faq' => 'FAQ',
        ];
    }

    public static function defaultSections(string $productName = 'Steps ERP'): array
    {
        return [
            'hero' => [
                'is_active' => true,
                'badge' => "{$productName} • Software from Dhaka, Bangladesh",
                'title' => 'One system for your accounts, stock, sales and people',
                'subtitle' => "{$productName} connects your departments so everyone works from the same data. Choose cloud, on-premises or hybrid, and give each user the access their role needs.",
                'primary_btn_text' => 'Request a Free Demo',
                'secondary_btn_text' => 'Call 01988-000800',
                'secondary_btn_phone' => '+8801988000800',
                'banner_image' => null,
                'stats' => [
                    ['value' => '2005', 'label' => 'WEBNS established'],
                    ['value' => '14+', 'label' => 'Steps modules'],
                    ['value' => '3', 'label' => 'Deployment options'],
                    ['value' => '12+', 'label' => 'Sectors served'],
                ],
            ],
            'challenges' => [
                'is_active' => true,
                'title' => 'What changes when your data sits in one place',
                'subtitle' => 'Separate spreadsheets and disconnected software make simple questions slow to answer.',
                'without_title' => 'Without a connected ERP',
                'without_items' => [
                    'Each department keeps its own stock and sales figures',
                    'Month-end closing waits on manual reconciliation',
                    'Dues are followed up from memory and phone calls',
                    'Management reports arrive after the decision is needed',
                ],
                'with_title' => "With {$productName}",
                'with_items' => [
                    'Inventory, sales and accounts share the same records',
                    'Ledger, payables and receivables are kept together',
                    'Customer and order history is visible to your team',
                    'Dashboards show real-time analytics',
                ],
            ],
            'modules' => [
                'is_active' => true,
                'title' => 'Modular by design',
                'cta_text' => 'See these modules in a demo',
                'items' => [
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
                ],
            ],
            'workflow' => [
                'is_active' => true,
                'title' => 'From purchase to report, one connected flow',
                'subtitle' => 'A typical path for a manufacturing or distribution business.',
                'items' => [
                    ['num' => 1, 'icon' => 'fa-solid fa-cart-shopping', 'title' => 'Purchase', 'desc' => 'Raise and track procurement with suppliers.'],
                    ['num' => 2, 'icon' => 'fa-solid fa-cubes', 'title' => 'Inventory', 'desc' => 'Receive stock with batch or serial tracking.'],
                    ['num' => 3, 'icon' => 'fa-solid fa-gears', 'title' => 'Production', 'desc' => 'Plan work orders from the bill of materials.'],
                    ['num' => 4, 'icon' => 'fa-solid fa-tags', 'title' => 'Sales', 'desc' => 'Take orders with your pricing and discounts.'],
                    ['num' => 5, 'icon' => 'fa-solid fa-file-invoice-dollar', 'title' => 'Accounts', 'desc' => 'Manage ledger, payables and receivables.'],
                    ['num' => 6, 'icon' => 'fa-solid fa-chart-pie', 'title' => 'Reports', 'desc' => 'Review performance on dashboards.'],
                ],
            ],
            'sectors' => [
                'is_active' => true,
                'title' => 'Built for companies of every size',
                'subtitle' => 'Small companies, mid-sized businesses and large enterprises across these sectors.',
                'items' => [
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
                ],
            ],
            'benefits' => [
                'is_active' => true,
                'title' => "Why teams choose {$productName}",
                'subtitle' => 'Designed for practical daily operations and long-term growth.',
                'cta_text' => 'Learn more',
                'cta_url' => '',
                'items' => [
                    ['icon' => 'fa-solid fa-cloud', 'title' => 'Flexible deployment', 'desc' => 'Run it on cloud, on your own servers, or a mix of both.'],
                    ['icon' => 'fa-solid fa-user-shield', 'title' => 'Role-based access', 'desc' => 'People see and change only what their job requires.'],
                    ['icon' => 'fa-solid fa-gauge-high', 'title' => 'Customizable dashboards', 'desc' => 'Put the numbers each manager watches on their first screen.'],
                    ['icon' => 'fa-solid fa-mobile-screen', 'title' => 'Mobile access', 'desc' => 'Check work and self-service requests away from the desk.'],
                    ['icon' => 'fa-solid fa-arrow-up-right-dots', 'title' => 'Room to scale', 'desc' => 'Add modules and users as your business grows.'],
                    ['icon' => 'fa-solid fa-location-dot', 'title' => 'Local team', 'desc' => 'Our office is in Panthapath, Dhaka.'],
                ],
            ],
            'implementation' => [
                'is_active' => true,
                'title' => 'How we take you live',
                'subtitle' => 'A clear sequence, with the timeline agreed for your scope before work starts.',
                'items' => [
                    ['step' => 'Step 1', 'icon' => 'fa-solid fa-magnifying-glass', 'title' => 'Understand', 'desc' => 'We map your departments, workflows and reports.'],
                    ['step' => 'Step 2', 'icon' => 'fa-solid fa-sliders', 'title' => 'Configure', 'desc' => 'Modules, roles and dashboards are set to your process.'],
                    ['step' => 'Step 3', 'icon' => 'fa-solid fa-database', 'title' => 'Migrate', 'desc' => 'Your existing data is moved with migration tools.'],
                    ['step' => 'Step 4', 'icon' => 'fa-solid fa-chalkboard-user', 'title' => 'Train', 'desc' => 'Training and onboarding sessions for your users.'],
                    ['step' => 'Step 5', 'icon' => 'fa-solid fa-headset', 'title' => 'Support', 'desc' => 'Email, phone and live chat help after go-live.'],
                    ['step' => 'Step 6', 'icon' => 'fa-solid fa-chart-line', 'title' => 'Scale', 'desc' => 'Add new modules, users and reports as your business grows.'],
                ],
            ],
            'faq' => [
                'is_active' => true,
                'title' => 'Questions buyers ask',
                'subtitle' => 'Quick answers about deployment, modules, migration, and support.',
                'cta_title' => 'Need more details?',
                'cta_desc' => 'Talk directly with our Dhaka team about your workflow and scope.',
                'cta_btn' => 'Contact Us',
                'items' => [
                    ['q' => "What is {$productName}?", 'a' => "{$productName} is an integrated business management suite developed by WEBNS Technology Ltd. that connects accounting, inventory, sales, production, and HR in one unified system."],
                    ['q' => 'Do we have to take all the modules?', 'a' => 'No. You can start with the specific modules your team needs right now and add more modules later as your business grows.'],
                    ['q' => 'Cloud or our own server?', 'a' => 'You can deploy on our managed cloud, host on your own on-premises servers, or use a hybrid setup depending on your IT policy.'],
                    ['q' => 'Can we move our existing data?', 'a' => 'Yes. Our implementation team helps clean and migrate your existing ledgers, stock balances, customer records, and employee data.'],
                    ['q' => 'Can we use it on mobile?', 'a' => 'Yes. Managers and employees can access dashboards, approvals, and self-service requests from mobile devices.'],
                    ['q' => 'What support do we get?', 'a' => 'Our Dhaka-based support team provides dedicated onboarding, training, and ongoing assistance via phone, email, and live chat.'],
                ],
            ],
        ];
    }

    public function isShowcase(): bool
    {
        return isset($this->sections['screens']) || isset($this->sections['integration']);
    }

    public function resolvedSections(string $productName): array
    {
        $saved = $this->sections ?? [];
        // Product-specific pages contain their complete section set, without ERP defaults.
        if ($this->isShowcase()) {
            return ProductShowcase::editableSections($saved);
        }

        $defaults = static::defaultSections($productName);

        $merged = [];
        foreach ($defaults as $key => $def) {
            $sec = $saved[$key] ?? [];
            $merged[$key] = array_merge($def, $sec);
            $merged[$key]['is_active'] = isset($sec['is_active']) ? (bool) $sec['is_active'] : (bool) $def['is_active'];
        }

        return $merged;
    }
}
