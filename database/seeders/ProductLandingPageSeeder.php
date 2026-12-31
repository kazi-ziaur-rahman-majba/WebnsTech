<?php

namespace Database\Seeders;

use App\Models\Admin\Software\ProductLandingPage;
use App\Models\Admin\Software\Software;
use Illuminate\Database\Seeder;

class ProductLandingPageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            'Steps ERP' => [
                'hero' => [
                    'is_active' => true,
                    'badge' => 'ERP software from Dhaka, Bangladesh',
                    'title' => 'One system for your accounts, stock, sales and people',
                    'subtitle' => 'Steps ERP connects your departments so everyone works from the same data. Choose cloud, on-premises or hybrid, and give each user the access their role needs.',
                    'primary_btn_text' => 'Request a Free Demo',
                    'secondary_btn_text' => 'Call 01988-000800',
                    'secondary_btn_phone' => '+8801988000800',
                    'banner_image' => 'company/images/product_landing/2_1798446301_6b321cdda5ded.png',
                    'stats' => [
                        0 => [
                            'value' => '2005',
                            'label' => 'WEBNS established',
                        ],
                        1 => [
                            'value' => '14',
                            'label' => 'Steps modules',
                        ],
                        2 => [
                            'value' => '3',
                            'label' => 'Deployment options',
                        ],
                        3 => [
                            'value' => '12',
                            'label' => 'Sectors served',
                        ],
                    ],
                ],
                'challenges' => [
                    'is_active' => true,
                    'title' => 'What changes when your data sits in one place',
                    'subtitle' => 'Separate spreadsheets and disconnected software make simple questions slow to answer.',
                    'without_title' => 'Without a connected ERP',
                    'without_items' => [
                        0 => 'Each department keeps its own stock and sales figures',
                        1 => 'Month-end closing waits on manual reconciliation',
                        2 => 'Dues are followed up from memory and phone calls',
                        3 => 'Management reports arrive after the decision is needed',
                    ],
                    'with_title' => 'With Steps ERP',
                    'with_items' => [
                        0 => 'Inventory, sales and accounts share the same records',
                        1 => 'Ledger, payables and receivables are kept together',
                        2 => 'Customer and order history is visible to your team',
                        3 => 'Dashboards show real-time analytics',
                    ],
                ],
                'modules' => [
                    'is_active' => true,
                    'title' => 'Modular by design',
                    'cta_text' => 'See these modules in a demo',
                    'items' => [
                        0 => [
                            'badge' => 'Steps AFS',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-calculator',
                            'title' => 'Accounting & Finance',
                            'desc' => 'General ledger, payables and receivables, budgeting, financial reporting, tax and expenses.',
                        ],
                        1 => [
                            'badge' => 'Steps FAM',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-building-columns',
                            'title' => 'Fixed Assets',
                            'desc' => 'Asset lifecycle, depreciation, maintenance, tagging, valuation and disposal.',
                        ],
                        2 => [
                            'badge' => 'Steps FMS',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-calculator',
                            'title' => 'Fund Management',
                            'desc' => 'Fund allocation, grants, donor management, non-profit accounting and audit trails.',
                        ],
                        3 => [
                            'badge' => 'Steps SCM',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-truck-fast',
                            'title' => 'Supply Chain',
                            'desc' => 'Procurement, supplier management, logistics, demand planning and warehousing.',
                        ],
                        4 => [
                            'badge' => 'Steps IMS',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-scale-balanced',
                            'title' => 'Inventory',
                            'desc' => 'Stock monitoring and valuation, batch/serial tracking, transfers and cycle counting.',
                        ],
                        5 => [
                            'badge' => 'Steps PPMS',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-layer-group',
                            'title' => 'Production',
                            'desc' => 'Production planning, bill of materials, work orders, quality control and batch costing.',
                        ],
                        6 => [
                            'badge' => 'Steps SDM',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-chart-line',
                            'title' => 'Sales & Distribution',
                            'desc' => 'Customer and product profiles, pricing, discounts, sales orders, returns and analytics.',
                        ],
                        7 => [
                            'badge' => 'Steps DIS',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-chart-column',
                            'title' => 'Depot & Dispatch',
                            'desc' => 'Depot operations, stock transfers, dispatch and reporting, linked to central ERP.',
                        ],
                        8 => [
                            'badge' => 'Steps CRM',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-headset',
                            'title' => 'CRM',
                            'desc' => 'Leads, pipeline, interaction history, support tickets, campaigns and surveys.',
                        ],
                        9 => [
                            'badge' => 'Steps POS',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-boxes-stacked',
                            'title' => 'Point of Sale',
                            'desc' => 'Sales transactions, payments, loyalty, inventory sync and multi-store management.',
                        ],
                        10 => [
                            'badge' => 'Steps HRMS',
                            'cat' => 'people',
                            'icon' => 'fa-solid fa-users',
                            'title' => 'HR & Payroll',
                            'desc' => 'Employee records, recruitment, attendance, payroll, performance, training and separation.',
                        ],
                        11 => [
                            'badge' => 'Steps iTouch',
                            'cat' => 'people',
                            'icon' => 'fa-solid fa-users',
                            'title' => 'Self-Service',
                            'desc' => 'Leave, timesheets, benefits and HR helpdesk for employees and managers.',
                        ],
                        12 => [
                            'badge' => 'Steps VMS',
                            'cat' => 'people',
                            'icon' => 'fa-solid fa-wrench',
                            'title' => 'Vehicle Management',
                            'desc' => 'Fleet and driver profiles, requisitions, fuel, maintenance and route planning.',
                        ],
                        13 => [
                            'badge' => 'Steps Diary',
                            'cat' => 'people',
                            'icon' => 'fa-solid fa-calendar-check',
                            'title' => 'Work Diary',
                            'desc' => 'Tasks, scheduling, documents, messages, reminders and calendar sync.',
                        ],
                    ],
                ],
                'workflow' => [
                    'is_active' => true,
                    'title' => 'From purchase to report, one connected flow',
                    'subtitle' => 'A typical path for a manufacturing or distribution business.',
                    'items' => [
                        0 => [
                            'num' => 1,
                            'icon' => 'fa-solid fa-cart-shopping',
                            'title' => 'Purchase',
                            'desc' => 'Raise and track procurement with suppliers.',
                        ],
                        1 => [
                            'num' => 2,
                            'icon' => 'fa-solid fa-boxes-stacked',
                            'title' => 'Inventory',
                            'desc' => 'Receive stock with batch or serial tracking.',
                        ],
                        2 => [
                            'num' => 3,
                            'icon' => 'fa-solid fa-industry',
                            'title' => 'Production',
                            'desc' => 'Plan work orders from the bill of materials.',
                        ],
                        3 => [
                            'num' => 4,
                            'icon' => 'fa-solid fa-chart-line',
                            'title' => 'Sales',
                            'desc' => 'Take orders with your pricing and discounts.',
                        ],
                        4 => [
                            'num' => 5,
                            'icon' => 'fa-solid fa-calculator',
                            'title' => 'Accounts',
                            'desc' => 'Manage ledger, payables and receivables.',
                        ],
                        5 => [
                            'num' => 6,
                            'icon' => 'fa-solid fa-chart-column',
                            'title' => 'Reports',
                            'desc' => 'Review performance on dashboards.',
                        ],
                    ],
                ],
                'sectors' => [
                    'is_active' => true,
                    'title' => 'Built for companies of every size',
                    'subtitle' => 'Small companies, mid-sized businesses and large enterprises across these sectors.',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-industry',
                            'name' => 'Manufacturing',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-store',
                            'name' => 'Retail',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-heart-pulse',
                            'name' => 'Healthcare',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-hotel',
                            'name' => 'Hospitality',
                        ],
                        4 => [
                            'icon' => 'fa-solid fa-truck',
                            'name' => 'Logistics',
                        ],
                        5 => [
                            'icon' => 'fa-solid fa-landmark',
                            'name' => 'Banking',
                        ],
                        6 => [
                            'icon' => 'fa-solid fa-building',
                            'name' => 'Real Estate',
                        ],
                        7 => [
                            'icon' => 'fa-solid fa-scale-balanced',
                            'name' => 'Legal',
                        ],
                        8 => [
                            'icon' => 'fa-solid fa-bolt',
                            'name' => 'Energy',
                        ],
                        9 => [
                            'icon' => 'fa-solid fa-seedling',
                            'name' => 'Agriculture',
                        ],
                        10 => [
                            'icon' => 'fa-solid fa-building-flag',
                            'name' => 'Government',
                        ],
                        11 => [
                            'icon' => 'fa-solid fa-hand-holding-heart',
                            'name' => 'Non-profit',
                        ],
                    ],
                ],
                'benefits' => [
                    'is_active' => true,
                    'title' => 'Why teams choose Steps ERP',
                    'subtitle' => '',
                    'cta_text' => 'Learn more',
                    'cta_url' => '',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-cloud',
                            'title' => 'Flexible deployment',
                            'desc' => 'Run it on cloud, on your own servers, or a mix of both.',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-user-shield',
                            'title' => 'Role-based access',
                            'desc' => 'People see and change only what their job requires.',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-gauge-high',
                            'title' => 'Customizable dashboards',
                            'desc' => 'Put the numbers each manager watches on their first screen.',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-mobile-screen-button',
                            'title' => 'Mobile access',
                            'desc' => 'Check work and self-service requests away from the desk.',
                        ],
                        4 => [
                            'icon' => 'fa-solid fa-arrow-up-right-dots',
                            'title' => 'Room to scale',
                            'desc' => 'Add modules and users as your business grows.',
                        ],
                        5 => [
                            'icon' => 'fa-solid fa-location-dot',
                            'title' => 'Local team',
                            'desc' => 'Our office is in Panthapath, Dhaka.',
                        ],
                    ],
                ],
                'implementation' => [
                    'is_active' => true,
                    'title' => 'How we take you live',
                    'subtitle' => 'A clear sequence, with the timeline agreed for your scope before work starts.',
                    'items' => [
                        0 => [
                            'step' => 'Step 1',
                            'icon' => 'fa-solid fa-chart-column',
                            'title' => 'Understand',
                            'desc' => 'We map your departments, workflows and reports.',
                        ],
                        1 => [
                            'step' => 'Step 2',
                            'icon' => 'fa-solid fa-user-shield',
                            'title' => 'Configure',
                            'desc' => 'Modules, roles and dashboards are set to your process.',
                        ],
                        2 => [
                            'step' => 'Step 3',
                            'icon' => 'fa-solid fa-database',
                            'title' => 'Migrate',
                            'desc' => 'Your existing data is moved with migration tools.',
                        ],
                        3 => [
                            'step' => 'Step 4',
                            'icon' => 'fa-solid fa-chalkboard-user',
                            'title' => 'Train',
                            'desc' => 'Training and onboarding sessions for your users.',
                        ],
                        4 => [
                            'step' => 'Step 5',
                            'icon' => 'fa-solid fa-headset',
                            'title' => 'Support',
                            'desc' => 'Email, phone and live chat help after go-live.',
                        ],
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
                        0 => [
                            'q' => 'What is Steps ERP?',
                            'a' => 'An ERP platform from WEBNS Technology Ltd. that brings finance, HR, supply chain, inventory, production, sales and customer work into one system.',
                        ],
                        1 => [
                            'q' => 'Do we have to take all the modules?',
                            'a' => 'Tell us which departments you want to start with. We will confirm the module scope and rollout order in your demo.',
                        ],
                        2 => [
                            'q' => 'Cloud or our own server?',
                            'a' => 'Steps ERP offers cloud, on-premises and hybrid deployment.',
                        ],
                        3 => [
                            'q' => 'Can we move our existing data?',
                            'a' => 'Data migration tools are available. Bring a sample of your current files to the demo so the team can review them.',
                        ],
                        4 => [
                            'q' => 'Can we use it on mobile?',
                            'a' => 'Yes. Steps ERP supports mobile access, with role-based permissions for each user.',
                        ],
                        5 => [
                            'q' => 'What support do we get?',
                            'a' => 'Email, phone and live chat, plus tutorials, user guides, a knowledge base, training and onboarding sessions, and customized support plans.',
                        ],
                    ],
                ],
            ],
            'Steps HRMS' => [
                'hero' => [
                    'is_active' => true,
                    'badge' => 'HR and payroll software, Dhaka',
                    'title' => 'HR and payroll in one system, from hiring to exit',
                    'subtitle' => 'Keep employee records, attendance, payroll, recruitment, performance and training together, so HR stops rebuilding the same numbers every month.',
                    'primary_btn_text' => 'Request a Free Demo',
                    'secondary_btn_text' => 'Call 01988-000800',
                    'secondary_btn_phone' => '+8801988000800',
                    'banner_image' => 'company/images/product_landing/4_1798445868_6b321b2c4b6ba.png',
                    'stats' => [
                        0 => [
                            'value' => '2005',
                            'label' => 'WEBNS established',
                        ],
                        1 => [
                            'value' => '7',
                            'label' => 'Core capabilities',
                        ],
                        2 => [
                            'value' => '3',
                            'label' => 'Deployment options',
                        ],
                        3 => [
                            'value' => '13',
                            'label' => 'Linked Steps modules',
                        ],
                    ],
                ],
                'challenges' => [
                    'is_active' => true,
                    'title' => 'What changes with Steps HRMS',
                    'subtitle' => 'The same work, without the workarounds.',
                    'without_title' => 'Without a connected system',
                    'without_items' => [
                        0 => 'Employee details are spread across files and folders',
                        1 => 'Attendance is reconciled by hand before every payroll',
                        2 => 'Leave and approvals are chased over chat and paper',
                        3 => 'Exit formalities start late and get missed',
                    ],
                    'with_title' => 'With Steps HRMS',
                    'with_items' => [
                        0 => 'One employee record from recruitment to separation',
                        1 => 'Attendance, payroll and leave sit in the same system',
                        2 => 'Training and performance history stays with the employee',
                        3 => 'HR reports come from live data, not spreadsheets',
                    ],
                ],
                'modules' => [
                    'is_active' => true,
                    'title' => 'What Steps HRMS covers',
                    'cta_text' => 'See Steps HRMS in a demo',
                    'items' => [
                        0 => [
                            'badge' => '01',
                            'cat' => 'people',
                            'icon' => 'fa-solid fa-id-card',
                            'title' => 'Employee records',
                            'desc' => 'A single profile for every employee, kept current as people join, move and leave.',
                        ],
                        1 => [
                            'badge' => '02',
                            'cat' => 'people',
                            'icon' => 'fa-solid fa-users',
                            'title' => 'Payroll',
                            'desc' => 'Run monthly payroll from the same records HR already maintains.',
                        ],
                        2 => [
                            'badge' => '03',
                            'cat' => 'people',
                            'icon' => 'fa-solid fa-clock',
                            'title' => 'Attendance',
                            'desc' => 'Track daily attendance and use it directly when salaries are processed.',
                        ],
                        3 => [
                            'badge' => '04',
                            'cat' => 'people',
                            'icon' => 'fa-solid fa-users',
                            'title' => 'Recruitment',
                            'desc' => 'Manage vacancies and candidates through to joining.',
                        ],
                        4 => [
                            'badge' => '05',
                            'cat' => 'people',
                            'icon' => 'fa-solid fa-rotate',
                            'title' => 'Performance',
                            'desc' => 'Record reviews and goals so appraisal cycles are not rebuilt each year.',
                        ],
                        5 => [
                            'badge' => '06',
                            'cat' => 'people',
                            'icon' => 'fa-solid fa-id-card',
                            'title' => 'Training',
                            'desc' => 'Plan training and keep a history against each employee.',
                        ],
                        6 => [
                            'badge' => '07',
                            'cat' => 'people',
                            'icon' => 'fa-solid fa-user-minus',
                            'title' => 'Separation',
                            'desc' => 'Handle resignations and exits as a managed process.',
                        ],
                    ],
                ],
                'workflow' => [
                    'is_active' => false,
                    'title' => '',
                    'subtitle' => '',
                    'items' => [
                    ],
                ],
                'sectors' => [
                    'is_active' => true,
                    'title' => 'Built for the people who run it every day',
                    'subtitle' => 'Role-based access for every user, with cloud, on-premises or hybrid deployment and mobile access.',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-users',
                            'name' => 'HR managers',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-money-check-dollar',
                            'name' => 'Payroll officers',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-building',
                            'name' => 'Department heads',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-id-card',
                            'name' => 'Employees (via Steps iTouch)',
                        ],
                    ],
                ],
                'benefits' => [
                    'is_active' => true,
                    'title' => 'Works with the rest of Steps ERP',
                    'subtitle' => 'Steps HRMS is one of 14 modules. Connect it to the others so data is entered once.',
                    'cta_text' => 'Learn more',
                    'cta_url' => '',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-users',
                            'title' => 'Steps iTouch — Self-Service',
                            'desc' => 'Works with Steps HRMS in the Steps suite.',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-calculator',
                            'title' => 'Steps AFS — Accounting & Finance',
                            'desc' => 'Works with Steps HRMS in the Steps suite.',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-headset',
                            'title' => 'Steps CRM — CRM',
                            'desc' => 'Works with Steps HRMS in the Steps suite.',
                        ],
                    ],
                ],
                'implementation' => [
                    'is_active' => true,
                    'title' => 'How we take you live',
                    'subtitle' => 'A clear sequence, with the timeline agreed for your scope before work starts.',
                    'items' => [
                        0 => [
                            'step' => 'Step 1',
                            'icon' => 'fa-solid fa-users',
                            'title' => 'Set up structure',
                            'desc' => 'Departments, grades, shifts and pay components are configured with your HR team.',
                        ],
                        1 => [
                            'step' => 'Step 2',
                            'icon' => 'fa-solid fa-id-card',
                            'title' => 'Import employees',
                            'desc' => 'Existing employee data is moved in with migration tools.',
                        ],
                        2 => [
                            'step' => 'Step 3',
                            'icon' => 'fa-solid fa-rotate',
                            'title' => 'Go live on attendance and payroll',
                            'desc' => 'Parallel-run a payroll cycle before you switch.',
                        ],
                        3 => [
                            'step' => 'Step 4',
                            'icon' => 'fa-solid fa-calendar-minus',
                            'title' => 'Open self-service',
                            'desc' => 'Add Steps iTouch so staff handle leave and requests themselves.',
                        ],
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
                        0 => [
                            'q' => 'Can employees apply for leave themselves?',
                            'a' => 'Yes, through Steps iTouch, the self-service module for leave, timesheets, benefits and the HR helpdesk.',
                        ],
                        1 => [
                            'q' => 'Does payroll connect to accounts?',
                            'a' => 'Steps HRMS works alongside Steps AFS. Tell us your payroll posting rules in the demo and we will show the flow.',
                        ],
                        2 => [
                            'q' => 'Can we start with attendance and payroll only?',
                            'a' => 'Yes. Pick the HR areas you need first and add the rest later.',
                        ],
                        3 => [
                            'q' => 'Can we move our current employee data?',
                            'a' => 'Data migration tools are available. Bring a sample file to the demo.',
                        ],
                        4 => [
                            'q' => 'Is it available on mobile?',
                            'a' => 'Yes, with role-based access so each person sees only what they should.',
                        ],
                    ],
                ],
            ],
            'Steps AFS' => [
                'hero' => [
                    'is_active' => true,
                    'badge' => 'Accounting software, Dhaka',
                    'title' => 'Accounts you can close faster and trust more',
                    'subtitle' => 'General ledger, payables, receivables, budgets, tax and expenses in one place, so month-end stops depending on manual reconciliation.',
                    'primary_btn_text' => 'Request a Free Demo',
                    'secondary_btn_text' => 'Call 01988-000800',
                    'secondary_btn_phone' => '+8801988000800',
                    'banner_image' => 'company/images/product_landing/5_1798446683_6b321e5bb0319.png',
                    'stats' => [
                        0 => [
                            'value' => '2005',
                            'label' => 'WEBNS established',
                        ],
                        1 => [
                            'value' => '7',
                            'label' => 'Core capabilities',
                        ],
                        2 => [
                            'value' => '3',
                            'label' => 'Deployment options',
                        ],
                        3 => [
                            'value' => '13',
                            'label' => 'Linked Steps modules',
                        ],
                    ],
                ],
                'challenges' => [
                    'is_active' => true,
                    'title' => 'What changes with Steps AFS',
                    'subtitle' => 'The same work, without the workarounds.',
                    'without_title' => 'Without a connected system',
                    'without_items' => [
                        0 => 'Month-end close waits on manual reconciliation',
                        1 => 'Budget vs actual is checked after the money is spent',
                        2 => 'Dues are followed up from memory',
                        3 => 'Expense claims pile up with no approval trail',
                    ],
                    'with_title' => 'With Steps AFS',
                    'with_items' => [
                        0 => 'One ledger shared with purchase, stock and sales',
                        1 => 'Payables and receivables visible together',
                        2 => 'Budgets tracked against actual spending',
                        3 => 'Financial reports produced from live entries',
                    ],
                ],
                'modules' => [
                    'is_active' => true,
                    'title' => 'What Steps AFS covers',
                    'cta_text' => 'See Steps AFS in a demo',
                    'items' => [
                        0 => [
                            'badge' => '01',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-calculator',
                            'title' => 'General ledger',
                            'desc' => 'The core book of accounts, fed by the other Steps modules.',
                        ],
                        1 => [
                            'badge' => '02',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-file-invoice-dollar',
                            'title' => 'Payables',
                            'desc' => 'Track what you owe suppliers and when it is due.',
                        ],
                        2 => [
                            'badge' => '03',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-hand-holding-dollar',
                            'title' => 'Receivables',
                            'desc' => 'See customer dues and follow them up on time.',
                        ],
                        3 => [
                            'badge' => '04',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-chart-pie',
                            'title' => 'Budgeting',
                            'desc' => 'Set budgets and compare them with actuals.',
                        ],
                        4 => [
                            'badge' => '05',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-chart-line',
                            'title' => 'Financial reporting',
                            'desc' => 'Produce statements and management reports from the same data.',
                        ],
                        5 => [
                            'badge' => '06',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-receipt',
                            'title' => 'Tax',
                            'desc' => 'Keep tax calculations and records with the transactions.',
                        ],
                        6 => [
                            'badge' => '07',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-money-bill-wave',
                            'title' => 'Expenses',
                            'desc' => 'Capture and approve expenses with a clear trail.',
                        ],
                    ],
                ],
                'workflow' => [
                    'is_active' => false,
                    'title' => '',
                    'subtitle' => '',
                    'items' => [
                    ],
                ],
                'sectors' => [
                    'is_active' => true,
                    'title' => 'Built for the people who run it every day',
                    'subtitle' => 'Role-based access for every user, with cloud, on-premises or hybrid deployment and mobile access.',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-calculator',
                            'name' => 'Accountants',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-calculator',
                            'name' => 'Finance managers',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-shield-halved',
                            'name' => 'Auditors',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-building',
                            'name' => 'Business owners',
                        ],
                    ],
                ],
                'benefits' => [
                    'is_active' => true,
                    'title' => 'Works with the rest of Steps ERP',
                    'subtitle' => 'Steps AFS is one of 14 modules. Connect it to the others so data is entered once.',
                    'cta_text' => 'Learn more',
                    'cta_url' => '',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-truck-fast',
                            'title' => 'Steps SCM — Supply Chain',
                            'desc' => 'Works with Steps AFS in the Steps suite.',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-boxes-stacked',
                            'title' => 'Steps IMS — Inventory',
                            'desc' => 'Works with Steps AFS in the Steps suite.',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-chart-line',
                            'title' => 'Steps SDM — Sales & Distribution',
                            'desc' => 'Works with Steps AFS in the Steps suite.',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-building-columns',
                            'title' => 'Steps FAMS — Fixed Assets',
                            'desc' => 'Works with Steps AFS in the Steps suite.',
                        ],
                        4 => [
                            'icon' => 'fa-solid fa-users',
                            'title' => 'Steps HRMS — HR & Payroll',
                            'desc' => 'Works with Steps AFS in the Steps suite.',
                        ],
                    ],
                ],
                'implementation' => [
                    'is_active' => true,
                    'title' => 'How we take you live',
                    'subtitle' => 'A clear sequence, with the timeline agreed for your scope before work starts.',
                    'items' => [
                        0 => [
                            'step' => 'Step 1',
                            'icon' => 'fa-solid fa-calculator',
                            'title' => 'Map your chart of accounts',
                            'desc' => 'We set up your ledger structure and cost centres.',
                        ],
                        1 => [
                            'step' => 'Step 2',
                            'icon' => 'fa-solid fa-book',
                            'title' => 'Bring in opening balances',
                            'desc' => 'Ledgers, customers and suppliers are migrated.',
                        ],
                        2 => [
                            'step' => 'Step 3',
                            'icon' => 'fa-solid fa-list-check',
                            'title' => 'Run in parallel',
                            'desc' => 'Close one period alongside your current process.',
                        ],
                        3 => [
                            'step' => 'Step 4',
                            'icon' => 'fa-solid fa-chart-column',
                            'title' => 'Switch over',
                            'desc' => 'Move day-to-day entries and reporting to Steps AFS.',
                        ],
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
                        0 => [
                            'q' => 'Does it handle VAT and tax?',
                            'a' => 'The module covers tax. Share your VAT requirements in the demo and we will walk through how they are handled for your business.',
                        ],
                        1 => [
                            'q' => 'Can purchases and sales post to the ledger automatically?',
                            'a' => 'Steps AFS is designed to work with the other Steps modules. We will confirm the posting flow for your scope in the demo.',
                        ],
                        2 => [
                            'q' => 'Can we track budgets by department?',
                            'a' => 'Budgeting is part of the module. Tell us your structure and we will show the setup.',
                        ],
                        3 => [
                            'q' => 'Can we move data from our old software?',
                            'a' => 'Data migration tools are available. Bring sample ledgers to the demo.',
                        ],
                        4 => [
                            'q' => 'Cloud or on-premises?',
                            'a' => 'Both, or a hybrid of the two.',
                        ],
                    ],
                ],
            ],
            'Steps SCM' => [
                'hero' => [
                    'is_active' => true,
                    'badge' => 'Supply chain software, Dhaka',
                    'title' => 'Buy on time, from the right suppliers, at the right cost',
                    'subtitle' => 'Procurement, supplier management, logistics, demand planning and warehousing connected, so purchasing decisions use real stock and demand data.',
                    'primary_btn_text' => 'Request a Free Demo',
                    'secondary_btn_text' => 'Call 01988-000800',
                    'secondary_btn_phone' => '+8801988000800',
                    'banner_image' => 'company/images/product_landing/6_1798446769_6b321eb1ef1e8.png',
                    'stats' => [
                        0 => [
                            'value' => '2005',
                            'label' => 'WEBNS established',
                        ],
                        1 => [
                            'value' => '5',
                            'label' => 'Core capabilities',
                        ],
                        2 => [
                            'value' => '3',
                            'label' => 'Deployment options',
                        ],
                        3 => [
                            'value' => '13',
                            'label' => 'Linked Steps modules',
                        ],
                    ],
                ],
                'challenges' => [
                    'is_active' => true,
                    'title' => 'What changes with Steps SCM',
                    'subtitle' => 'The same work, without the workarounds.',
                    'without_title' => 'Without a connected system',
                    'without_items' => [
                        0 => 'Purchase requests move through calls and paper',
                        1 => 'Nobody is sure what is already on order',
                        2 => 'Supplier prices and delivery history are hard to compare',
                        3 => 'Stock-outs are found after production or sales are hit',
                    ],
                    'with_title' => 'With Steps SCM',
                    'with_items' => [
                        0 => 'Purchase from request to receipt in one flow',
                        1 => 'Supplier records and history in one place',
                        2 => 'Demand planning informs what to buy next',
                        3 => 'Warehouse stock stays aligned with purchasing',
                    ],
                ],
                'modules' => [
                    'is_active' => true,
                    'title' => 'What Steps SCM covers',
                    'cta_text' => 'See Steps SCM in a demo',
                    'items' => [
                        0 => [
                            'badge' => '01',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-chart-pie',
                            'title' => 'Procurement',
                            'desc' => 'Raise, approve and track purchases against supplier and budget.',
                        ],
                        1 => [
                            'badge' => '02',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-handshake-simple',
                            'title' => 'Supplier management',
                            'desc' => 'Keep supplier profiles and transaction history together.',
                        ],
                        2 => [
                            'badge' => '03',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-truck',
                            'title' => 'Logistics',
                            'desc' => 'Follow inbound movement from order to arrival.',
                        ],
                        3 => [
                            'badge' => '04',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-cart-shopping',
                            'title' => 'Demand planning',
                            'desc' => 'Plan purchases using demand and stock position.',
                        ],
                        4 => [
                            'badge' => '05',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-warehouse',
                            'title' => 'Warehouse management',
                            'desc' => 'Control storage and receiving across locations.',
                        ],
                    ],
                ],
                'workflow' => [
                    'is_active' => false,
                    'title' => '',
                    'subtitle' => '',
                    'items' => [
                    ],
                ],
                'sectors' => [
                    'is_active' => true,
                    'title' => 'Built for the people who run it every day',
                    'subtitle' => 'Role-based access for every user, with cloud, on-premises or hybrid deployment and mobile access.',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-cart-shopping',
                            'name' => 'Procurement officers',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-store',
                            'name' => 'Store managers',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-industry',
                            'name' => 'Production planners',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-calculator',
                            'name' => 'Finance teams',
                        ],
                    ],
                ],
                'benefits' => [
                    'is_active' => true,
                    'title' => 'Works with the rest of Steps ERP',
                    'subtitle' => 'Steps SCM is one of 14 modules. Connect it to the others so data is entered once.',
                    'cta_text' => 'Learn more',
                    'cta_url' => '',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-boxes-stacked',
                            'title' => 'Steps IMS — Inventory',
                            'desc' => 'Works with Steps SCM in the Steps suite.',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-calculator',
                            'title' => 'Steps AFS — Accounting & Finance',
                            'desc' => 'Works with Steps SCM in the Steps suite.',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-industry',
                            'title' => 'Steps PPMS — Production',
                            'desc' => 'Works with Steps SCM in the Steps suite.',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-warehouse',
                            'title' => 'Steps DIS — Depot & Dispatch',
                            'desc' => 'Works with Steps SCM in the Steps suite.',
                        ],
                    ],
                ],
                'implementation' => [
                    'is_active' => true,
                    'title' => 'How we take you live',
                    'subtitle' => 'A clear sequence, with the timeline agreed for your scope before work starts.',
                    'items' => [
                        0 => [
                            'step' => 'Step 1',
                            'icon' => 'fa-solid fa-cart-shopping',
                            'title' => 'Define purchase approvals',
                            'desc' => 'Request, approval and ordering rules are set to your policy.',
                        ],
                        1 => [
                            'step' => 'Step 2',
                            'icon' => 'fa-solid fa-handshake-simple',
                            'title' => 'Load suppliers and items',
                            'desc' => 'Master data is migrated and cleaned.',
                        ],
                        2 => [
                            'step' => 'Step 3',
                            'icon' => 'fa-solid fa-warehouse',
                            'title' => 'Start with one category',
                            'desc' => 'Go live on a product group or warehouse first.',
                        ],
                        3 => [
                            'step' => 'Step 4',
                            'icon' => 'fa-solid fa-users',
                            'title' => 'Extend to all purchasing',
                            'desc' => 'Roll out to remaining teams and locations.',
                        ],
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
                        0 => [
                            'q' => 'Does it connect to inventory?',
                            'a' => 'Yes. Steps SCM works with Steps IMS so received goods update stock.',
                        ],
                        1 => [
                            'q' => 'Can we manage several warehouses?',
                            'a' => 'Warehouse management is part of the module. Share your locations in the demo.',
                        ],
                        2 => [
                            'q' => 'Does it support approval workflows?',
                            'a' => 'Role-based access is built in. We will show how purchase approvals can be arranged for your hierarchy.',
                        ],
                        3 => [
                            'q' => 'Can we import our supplier list?',
                            'a' => 'Yes, data migration tools are available.',
                        ],
                        4 => [
                            'q' => 'Can management see purchases on a dashboard?',
                            'a' => 'Customizable dashboards are available.',
                        ],
                    ],
                ],
            ],
            'Steps IMS' => [
                'hero' => [
                    'is_active' => true,
                    'badge' => 'Inventory software, Dhaka',
                    'title' => 'One stock figure everyone agrees on',
                    'subtitle' => 'Monitor stock, valuation, batches and serial numbers, transfers and counts in one system, so the number on screen matches the shelf.',
                    'primary_btn_text' => 'Request a Free Demo',
                    'secondary_btn_text' => 'Call 01988-000800',
                    'secondary_btn_phone' => '+8801988000800',
                    'banner_image' => 'company/images/product_landing/7_1798540473_6b338cb9627d5.png',
                    'stats' => [
                        0 => [
                            'value' => '2005',
                            'label' => 'WEBNS established',
                        ],
                        1 => [
                            'value' => '6',
                            'label' => 'Core capabilities',
                        ],
                        2 => [
                            'value' => '3',
                            'label' => 'Deployment options',
                        ],
                        3 => [
                            'value' => '13',
                            'label' => 'Linked Steps modules',
                        ],
                    ],
                ],
                'challenges' => [
                    'is_active' => true,
                    'title' => 'What changes with Steps IMS',
                    'subtitle' => 'The same work, without the workarounds.',
                    'without_title' => 'Without a connected system',
                    'without_items' => [
                        0 => 'The same product shows different counts in different places',
                        1 => 'Stock transfers are not recorded when goods move',
                        2 => 'Batch and expiry details live on paper',
                        3 => 'Physical counts take days and change nothing',
                    ],
                    'with_title' => 'With Steps IMS',
                    'with_items' => [
                        0 => 'Real-time view of stock across locations',
                        1 => 'Batch and serial tracking on every movement',
                        2 => 'Valuation tied to actual receipts and issues',
                        3 => 'Cycle counting without shutting operations',
                    ],
                ],
                'modules' => [
                    'is_active' => true,
                    'title' => 'What Steps IMS covers',
                    'cta_text' => 'See Steps IMS in a demo',
                    'items' => [
                        0 => [
                            'badge' => '01',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-cubes',
                            'title' => 'Stock monitoring',
                            'desc' => 'See quantities by item and location as movements happen.',
                        ],
                        1 => [
                            'badge' => '02',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-scale-balanced',
                            'title' => 'Valuation',
                            'desc' => 'Know the value of stock on hand at any time.',
                        ],
                        2 => [
                            'badge' => '03',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-layer-group',
                            'title' => 'Batch and serial tracking',
                            'desc' => 'Trace items by batch or serial number.',
                        ],
                        3 => [
                            'badge' => '04',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-cubes',
                            'title' => 'Order fulfillment',
                            'desc' => 'Issue stock against confirmed orders.',
                        ],
                        4 => [
                            'badge' => '05',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-warehouse',
                            'title' => 'Stock transfers',
                            'desc' => 'Move stock between warehouses with a record on both sides.',
                        ],
                        5 => [
                            'badge' => '06',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-rotate',
                            'title' => 'Cycle counting',
                            'desc' => 'Count a few items regularly and correct differences.',
                        ],
                    ],
                ],
                'workflow' => [
                    'is_active' => false,
                    'title' => '',
                    'subtitle' => '',
                    'items' => [
                    ],
                ],
                'sectors' => [
                    'is_active' => true,
                    'title' => 'Built for the people who run it every day',
                    'subtitle' => 'Role-based access for every user, with cloud, on-premises or hybrid deployment and mobile access.',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-store',
                            'name' => 'Store keepers',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-warehouse',
                            'name' => 'Warehouse managers',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-building',
                            'name' => 'Purchasing',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-calculator',
                            'name' => 'Finance',
                        ],
                    ],
                ],
                'benefits' => [
                    'is_active' => true,
                    'title' => 'Works with the rest of Steps ERP',
                    'subtitle' => 'Steps IMS is one of 14 modules. Connect it to the others so data is entered once.',
                    'cta_text' => 'Learn more',
                    'cta_url' => '',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-truck-fast',
                            'title' => 'Steps SCM — Supply Chain',
                            'desc' => 'Works with Steps IMS in the Steps suite.',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-industry',
                            'title' => 'Steps PPMS — Production',
                            'desc' => 'Works with Steps IMS in the Steps suite.',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-chart-line',
                            'title' => 'Steps SDM — Sales & Distribution',
                            'desc' => 'Works with Steps IMS in the Steps suite.',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-cash-register',
                            'title' => 'Steps POS — Point of Sale',
                            'desc' => 'Works with Steps IMS in the Steps suite.',
                        ],
                        4 => [
                            'icon' => 'fa-solid fa-calculator',
                            'title' => 'Steps AFS — Accounting & Finance',
                            'desc' => 'Works with Steps IMS in the Steps suite.',
                        ],
                    ],
                ],
                'implementation' => [
                    'is_active' => true,
                    'title' => 'How we take you live',
                    'subtitle' => 'A clear sequence, with the timeline agreed for your scope before work starts.',
                    'items' => [
                        0 => [
                            'step' => 'Step 1',
                            'icon' => 'fa-solid fa-warehouse',
                            'title' => 'Structure items and locations',
                            'desc' => 'Item groups, units and warehouses are set up.',
                        ],
                        1 => [
                            'step' => 'Step 2',
                            'icon' => 'fa-solid fa-cubes',
                            'title' => 'Load opening stock',
                            'desc' => 'Quantities and values are migrated.',
                        ],
                        2 => [
                            'step' => 'Step 3',
                            'icon' => 'fa-solid fa-cash-register',
                            'title' => 'Count and confirm',
                            'desc' => 'A first count confirms the starting position.',
                        ],
                        3 => [
                            'step' => 'Step 4',
                            'icon' => 'fa-solid fa-right-left',
                            'title' => 'Go live with movements',
                            'desc' => 'Receipts, issues and transfers are posted in Steps IMS.',
                        ],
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
                        0 => [
                            'q' => 'Can it track batches and serial numbers?',
                            'a' => 'Yes. Batch and serial tracking is part of the module.',
                        ],
                        1 => [
                            'q' => 'Can we move stock between branches?',
                            'a' => 'Yes, stock transfers are supported.',
                        ],
                        2 => [
                            'q' => 'How are physical counts handled?',
                            'a' => 'Through cycle counting, so you can count in small rounds instead of one big shutdown.',
                        ],
                        3 => [
                            'q' => 'Does it link to sales and purchasing?',
                            'a' => 'Yes, through Steps SDM and Steps SCM.',
                        ],
                        4 => [
                            'q' => 'Can we start with one warehouse?',
                            'a' => 'Yes. Start where the problem is biggest and add locations.',
                        ],
                    ],
                ],
            ],
            'Steps PPMS' => [
                'hero' => [
                    'is_active' => true,
                    'badge' => 'Production software, Dhaka',
                    'title' => 'Plan production and know what each batch costs',
                    'subtitle' => 'Production planning, bills of material, work orders, quality control and batch costing in one flow, from raw material to finished goods.',
                    'primary_btn_text' => 'Request a Free Demo',
                    'secondary_btn_text' => 'Call 01988-000800',
                    'secondary_btn_phone' => '+8801988000800',
                    'banner_image' => 'company/images/product_landing/steps-ppms-banner.webp',
                    'stats' => [
                        0 => [
                            'value' => '2005',
                            'label' => 'WEBNS established',
                        ],
                        1 => [
                            'value' => '6',
                            'label' => 'Core capabilities',
                        ],
                        2 => [
                            'value' => '3',
                            'label' => 'Deployment options',
                        ],
                        3 => [
                            'value' => '13',
                            'label' => 'Linked Steps modules',
                        ],
                    ],
                ],
                'challenges' => [
                    'is_active' => true,
                    'title' => 'What changes with Steps PPMS',
                    'subtitle' => 'The same work, without the workarounds.',
                    'without_title' => 'Without a connected system',
                    'without_items' => [
                        0 => 'Production plans live in spreadsheets and notebooks',
                        1 => 'Material shortages are found at the line',
                        2 => 'Batch costs are estimated, not measured',
                        3 => 'Quality results are not linked to the batch',
                    ],
                    'with_title' => 'With Steps PPMS',
                    'with_items' => [
                        0 => 'Work orders created from the bill of material',
                        1 => 'Production progress tracked against the plan',
                        2 => 'Batch costing from actual consumption',
                        3 => 'Quality checks recorded against each batch',
                    ],
                ],
                'modules' => [
                    'is_active' => true,
                    'title' => 'What Steps PPMS covers',
                    'cta_text' => 'See Steps PPMS in a demo',
                    'items' => [
                        0 => [
                            'badge' => '01',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-industry',
                            'title' => 'Production planning',
                            'desc' => 'Schedule what to make, when, and with which materials.',
                        ],
                        1 => [
                            'badge' => '02',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-list-check',
                            'title' => 'Bill of materials',
                            'desc' => 'Define each product\'s recipe or structure once and reuse it.',
                        ],
                        2 => [
                            'badge' => '03',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-gears',
                            'title' => 'Work orders',
                            'desc' => 'Issue and follow jobs from start to completion.',
                        ],
                        3 => [
                            'badge' => '04',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-industry',
                            'title' => 'Quality control',
                            'desc' => 'Record inspection results against production.',
                        ],
                        4 => [
                            'badge' => '05',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-industry',
                            'title' => 'Production tracking',
                            'desc' => 'See progress and output as the work happens.',
                        ],
                        5 => [
                            'badge' => '06',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-layer-group',
                            'title' => 'Batch costing',
                            'desc' => 'Understand the cost of each batch.',
                        ],
                    ],
                ],
                'workflow' => [
                    'is_active' => false,
                    'title' => '',
                    'subtitle' => '',
                    'items' => [
                    ],
                ],
                'sectors' => [
                    'is_active' => true,
                    'title' => 'Built for the people who run it every day',
                    'subtitle' => 'Role-based access for every user, with cloud, on-premises or hybrid deployment and mobile access.',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-industry',
                            'name' => 'Production managers',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-building',
                            'name' => 'Planners',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-user-check',
                            'name' => 'QC officers',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-calculator',
                            'name' => 'Cost accountants',
                        ],
                    ],
                ],
                'benefits' => [
                    'is_active' => true,
                    'title' => 'Works with the rest of Steps ERP',
                    'subtitle' => 'Steps PPMS is one of 14 modules. Connect it to the others so data is entered once.',
                    'cta_text' => 'Learn more',
                    'cta_url' => '',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-boxes-stacked',
                            'title' => 'Steps IMS — Inventory',
                            'desc' => 'Works with Steps PPMS in the Steps suite.',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-truck-fast',
                            'title' => 'Steps SCM — Supply Chain',
                            'desc' => 'Works with Steps PPMS in the Steps suite.',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-chart-line',
                            'title' => 'Steps SDM — Sales & Distribution',
                            'desc' => 'Works with Steps PPMS in the Steps suite.',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-calculator',
                            'title' => 'Steps AFS — Accounting & Finance',
                            'desc' => 'Works with Steps PPMS in the Steps suite.',
                        ],
                    ],
                ],
                'implementation' => [
                    'is_active' => true,
                    'title' => 'How we take you live',
                    'subtitle' => 'A clear sequence, with the timeline agreed for your scope before work starts.',
                    'items' => [
                        0 => [
                            'step' => 'Step 1',
                            'icon' => 'fa-solid fa-route',
                            'title' => 'Capture BOMs',
                            'desc' => 'Product structures and routes are entered or migrated.',
                        ],
                        1 => [
                            'step' => 'Step 2',
                            'icon' => 'fa-solid fa-cubes',
                            'title' => 'Link to stock',
                            'desc' => 'Raw material and finished-goods items connect to Steps IMS.',
                        ],
                        2 => [
                            'step' => 'Step 3',
                            'icon' => 'fa-solid fa-gears',
                            'title' => 'Pilot one product line',
                            'desc' => 'Run work orders alongside current records.',
                        ],
                        3 => [
                            'step' => 'Step 4',
                            'icon' => 'fa-solid fa-industry',
                            'title' => 'Scale to all lines',
                            'desc' => 'Extend planning and costing across production.',
                        ],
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
                        0 => [
                            'q' => 'Does it work for process and discrete manufacturing?',
                            'a' => 'Share your product type in the demo and we will show how the bill of material and work orders are set up.',
                        ],
                        1 => [
                            'q' => 'Can we see the cost per batch?',
                            'a' => 'Batch costing is part of the module.',
                        ],
                        2 => [
                            'q' => 'How does it connect to stock?',
                            'a' => 'Through Steps IMS, so material use and finished output update inventory.',
                        ],
                        3 => [
                            'q' => 'Can quality checks be recorded?',
                            'a' => 'Yes, quality control is included.',
                        ],
                        4 => [
                            'q' => 'Can we add it after buying Steps IMS?',
                            'a' => 'Yes. Modules can be added as you grow.',
                        ],
                    ],
                ],
            ],
            'Steps SDM' => [
                'hero' => [
                    'is_active' => true,
                    'badge' => 'Sales and distribution software, Dhaka',
                    'title' => 'Orders, pricing, collections and distribution in one system',
                    'subtitle' => 'From customer profiles and price lists to invoicing, returns and dues, Steps SDM gives sales and distribution teams one real-time view.',
                    'primary_btn_text' => 'Request a Free Demo',
                    'secondary_btn_text' => 'Call 01988-000800',
                    'secondary_btn_phone' => '+8801988000800',
                    'banner_image' => 'company/images/product_landing/9_1798540919_6b338e7752ba4.png',
                    'stats' => [
                        0 => [
                            'value' => '2005',
                            'label' => 'WEBNS established',
                        ],
                        1 => [
                            'value' => '9',
                            'label' => 'Core capabilities',
                        ],
                        2 => [
                            'value' => '3',
                            'label' => 'Deployment options',
                        ],
                        3 => [
                            'value' => '13',
                            'label' => 'Linked Steps modules',
                        ],
                    ],
                ],
                'challenges' => [
                    'is_active' => true,
                    'title' => 'What changes with Steps SDM',
                    'subtitle' => 'The same work, without the workarounds.',
                    'without_title' => 'Without a connected system',
                    'without_items' => [
                        0 => 'Pricing differs from one salesperson to the next',
                        1 => 'Credit limits are checked after the order is taken',
                        2 => 'Collections and ageing are tracked on the side',
                        3 => 'Returns and expiry replacements get lost in paperwork',
                    ],
                    'with_title' => 'With Steps SDM',
                    'with_items' => [
                        0 => 'Tiered, promotional and contract pricing in one place',
                        1 => 'Invoices created from confirmed orders',
                        2 => 'Credit limits and ageing analysis on every customer',
                        3 => 'Performance against targets by territory',
                    ],
                ],
                'modules' => [
                    'is_active' => true,
                    'title' => 'What Steps SDM covers',
                    'cta_text' => 'See Steps SDM in a demo',
                    'items' => [
                        0 => [
                            'badge' => '01',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-chart-line',
                            'title' => 'Customer profiles',
                            'desc' => 'Sales history and segmentation for every customer.',
                        ],
                        1 => [
                            'badge' => '02',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-tags',
                            'title' => 'Price profiles',
                            'desc' => 'Tiered, promotional and contract pricing, with price optimization.',
                        ],
                        2 => [
                            'badge' => '03',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-cubes',
                            'title' => 'Finished-goods distribution',
                            'desc' => 'Stock visibility across locations with batch tracking.',
                        ],
                        3 => [
                            'badge' => '04',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-receipt',
                            'title' => 'Invoicing',
                            'desc' => 'Automated from confirmed orders, with VAT calculated by government rules and multiple currencies.',
                        ],
                        4 => [
                            'badge' => '05',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-cubes',
                            'title' => 'Returns',
                            'desc' => 'Authorization, tracking, expiry or replacement, and restocking.',
                        ],
                        5 => [
                            'badge' => '06',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-credit-card',
                            'title' => 'Collections',
                            'desc' => 'Payment reconciliation, credit limits and aging analysis.',
                        ],
                        6 => [
                            'badge' => '07',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-chart-line',
                            'title' => 'Sales management',
                            'desc' => 'Performance against targets, territories and incentive tracking.',
                        ],
                        7 => [
                            'badge' => '08',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-gauge-high',
                            'title' => 'Real-time insights',
                            'desc' => 'Dashboards, drill-down, alerts and trend analysis.',
                        ],
                        8 => [
                            'badge' => '09',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-chart-column',
                            'title' => 'Reporting',
                            'desc' => 'Custom and scheduled reports, exported to PDF, Excel or CSV.',
                        ],
                    ],
                ],
                'workflow' => [
                    'is_active' => false,
                    'title' => '',
                    'subtitle' => '',
                    'items' => [
                    ],
                ],
                'sectors' => [
                    'is_active' => true,
                    'title' => 'Built for the people who run it every day',
                    'subtitle' => 'Role-based access for every user, with cloud, on-premises or hybrid deployment and mobile access.',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-chart-line',
                            'name' => 'Sales teams',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-user-gear',
                            'name' => 'Distribution managers',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-calculator',
                            'name' => 'Finance teams',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-user-tie',
                            'name' => 'Customer service',
                        ],
                        4 => [
                            'icon' => 'fa-solid fa-building',
                            'name' => 'Marketing',
                        ],
                        5 => [
                            'icon' => 'fa-solid fa-user-gear',
                            'name' => 'Operations managers',
                        ],
                        6 => [
                            'icon' => 'fa-solid fa-building',
                            'name' => 'Executives',
                        ],
                        7 => [
                            'icon' => 'fa-solid fa-building',
                            'name' => 'IT administrators',
                        ],
                    ],
                ],
                'benefits' => [
                    'is_active' => true,
                    'title' => 'Works with the rest of Steps ERP',
                    'subtitle' => 'Steps SDM is one of 14 modules. Connect it to the others so data is entered once.',
                    'cta_text' => 'Learn more',
                    'cta_url' => '',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-boxes-stacked',
                            'title' => 'Steps IMS — Inventory',
                            'desc' => 'Works with Steps SDM in the Steps suite.',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-warehouse',
                            'title' => 'Steps DIS — Depot & Dispatch',
                            'desc' => 'Works with Steps SDM in the Steps suite.',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-calculator',
                            'title' => 'Steps AFS — Accounting & Finance',
                            'desc' => 'Works with Steps SDM in the Steps suite.',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-headset',
                            'title' => 'Steps CRM — CRM',
                            'desc' => 'Works with Steps SDM in the Steps suite.',
                        ],
                        4 => [
                            'icon' => 'fa-solid fa-cash-register',
                            'title' => 'Steps POS — Point of Sale',
                            'desc' => 'Works with Steps SDM in the Steps suite.',
                        ],
                    ],
                ],
                'implementation' => [
                    'is_active' => true,
                    'title' => 'How we take you live',
                    'subtitle' => 'A clear sequence, with the timeline agreed for your scope before work starts.',
                    'items' => [
                        0 => [
                            'step' => 'Step 1',
                            'icon' => 'fa-solid fa-user-tie',
                            'title' => 'Load customers and prices',
                            'desc' => 'Customer profiles, price lists and credit terms are set up.',
                        ],
                        1 => [
                            'step' => 'Step 2',
                            'icon' => 'fa-solid fa-chart-line',
                            'title' => 'Define territories and targets',
                            'desc' => 'Sales structure and incentive rules are configured.',
                        ],
                        2 => [
                            'step' => 'Step 3',
                            'icon' => 'fa-solid fa-clipboard-list',
                            'title' => 'Pilot with one team',
                            'desc' => 'Orders and invoices run in Steps SDM beside current records.',
                        ],
                        3 => [
                            'step' => 'Step 4',
                            'icon' => 'fa-solid fa-chart-column',
                            'title' => 'Roll out and report',
                            'desc' => 'Extend to all teams and switch on dashboards.',
                        ],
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
                        0 => [
                            'q' => 'What modules does Steps SDM include?',
                            'a' => 'Eight: Sales Management, Distribution Management, Finance Management, Customer Service, Marketing, Operations Management, Executive Dashboard and Administration.',
                        ],
                        1 => [
                            'q' => 'Can it handle different price types?',
                            'a' => 'Yes: tiered, promotional and contract pricing.',
                        ],
                        2 => [
                            'q' => 'Is VAT handled on invoices?',
                            'a' => 'Invoicing calculates VAT according to government rules.',
                        ],
                        3 => [
                            'q' => 'Can we control credit?',
                            'a' => 'Credit limits and ageing analysis are part of collections management.',
                        ],
                        4 => [
                            'q' => 'Can management see results live?',
                            'a' => 'Yes, through real-time dashboards with drill-down and alerts.',
                        ],
                    ],
                ],
            ],
            'Steps DIS' => [
                'hero' => [
                    'is_active' => true,
                    'badge' => 'Depot management software, Dhaka',
                    'title' => 'Run every depot from the same central system',
                    'subtitle' => 'Depot operations, stock transfers and dispatch connected to your central ERP, so head office sees depot stock and movement without waiting for reports.',
                    'primary_btn_text' => 'Request a Free Demo',
                    'secondary_btn_text' => 'Call 01988-000800',
                    'secondary_btn_phone' => '+8801988000800',
                    'banner_image' => 'company/images/product_landing/10_1798540268_6b338bec76733.png',
                    'stats' => [
                        0 => [
                            'value' => '2005',
                            'label' => 'WEBNS established',
                        ],
                        1 => [
                            'value' => '5',
                            'label' => 'Core capabilities',
                        ],
                        2 => [
                            'value' => '3',
                            'label' => 'Deployment options',
                        ],
                        3 => [
                            'value' => '13',
                            'label' => 'Linked Steps modules',
                        ],
                    ],
                ],
                'challenges' => [
                    'is_active' => true,
                    'title' => 'What changes with Steps DIS',
                    'subtitle' => 'The same work, without the workarounds.',
                    'without_title' => 'Without a connected system',
                    'without_items' => [
                        0 => 'Depot stock is known only after a phone call',
                        1 => 'Transfers from factory to depot are tracked on paper',
                        2 => 'Dispatch and delivery status is not visible centrally',
                        3 => 'Depot reports arrive late and in different formats',
                    ],
                    'with_title' => 'With Steps DIS',
                    'with_items' => [
                        0 => 'Depot stock and movement visible to head office',
                        1 => 'Transfers recorded on both ends',
                        2 => 'Dispatch tracked from order to delivery',
                        3 => 'Depot reports built from the same central data',
                    ],
                ],
                'modules' => [
                    'is_active' => true,
                    'title' => 'What Steps DIS covers',
                    'cta_text' => 'See Steps DIS in a demo',
                    'items' => [
                        0 => [
                            'badge' => '01',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-cubes',
                            'title' => 'Depot operations',
                            'desc' => 'Receive, store and issue stock at each depot.',
                        ],
                        1 => [
                            'badge' => '02',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-warehouse',
                            'title' => 'Stock transfers',
                            'desc' => 'Move stock from central warehouses to depots with a clear record.',
                        ],
                        2 => [
                            'badge' => '03',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-truck-ramp-box',
                            'title' => 'Dispatch',
                            'desc' => 'Plan and record outbound deliveries.',
                        ],
                        3 => [
                            'badge' => '04',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-chart-column',
                            'title' => 'Depot reporting',
                            'desc' => 'Standard reports for each depot and a combined view.',
                        ],
                        4 => [
                            'badge' => '05',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-warehouse',
                            'title' => 'Central ERP integration',
                            'desc' => 'Depot activity flows into the central system.',
                        ],
                    ],
                ],
                'workflow' => [
                    'is_active' => false,
                    'title' => '',
                    'subtitle' => '',
                    'items' => [
                    ],
                ],
                'sectors' => [
                    'is_active' => true,
                    'title' => 'Built for the people who run it every day',
                    'subtitle' => 'Role-based access for every user, with cloud, on-premises or hybrid deployment and mobile access.',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-warehouse',
                            'name' => 'Depot managers',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-truck',
                            'name' => 'Logistics teams',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-chart-line',
                            'name' => 'Sales operations',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-calculator',
                            'name' => 'Head-office finance',
                        ],
                    ],
                ],
                'benefits' => [
                    'is_active' => true,
                    'title' => 'Works with the rest of Steps ERP',
                    'subtitle' => 'Steps DIS is one of 14 modules. Connect it to the others so data is entered once.',
                    'cta_text' => 'Learn more',
                    'cta_url' => '',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-chart-line',
                            'title' => 'Steps SDM — Sales & Distribution',
                            'desc' => 'Works with Steps DIS in the Steps suite.',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-boxes-stacked',
                            'title' => 'Steps IMS — Inventory',
                            'desc' => 'Works with Steps DIS in the Steps suite.',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-car-side',
                            'title' => 'Steps VMS — Vehicle Management',
                            'desc' => 'Works with Steps DIS in the Steps suite.',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-calculator',
                            'title' => 'Steps AFS — Accounting & Finance',
                            'desc' => 'Works with Steps DIS in the Steps suite.',
                        ],
                    ],
                ],
                'implementation' => [
                    'is_active' => true,
                    'title' => 'How we take you live',
                    'subtitle' => 'A clear sequence, with the timeline agreed for your scope before work starts.',
                    'items' => [
                        0 => [
                            'step' => 'Step 1',
                            'icon' => 'fa-solid fa-warehouse',
                            'title' => 'Map depots and routes',
                            'desc' => 'Locations, users and permissions are configured.',
                        ],
                        1 => [
                            'step' => 'Step 2',
                            'icon' => 'fa-solid fa-cubes',
                            'title' => 'Opening stock per depot',
                            'desc' => 'Depot quantities are migrated and confirmed.',
                        ],
                        2 => [
                            'step' => 'Step 3',
                            'icon' => 'fa-solid fa-right-left',
                            'title' => 'Start transfers and dispatch',
                            'desc' => 'Movements are recorded in Steps DIS.',
                        ],
                        3 => [
                            'step' => 'Step 4',
                            'icon' => 'fa-solid fa-chart-column',
                            'title' => 'Consolidate reporting',
                            'desc' => 'Head office switches to the combined depot view.',
                        ],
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
                        0 => [
                            'q' => 'How does it connect to the central ERP?',
                            'a' => 'Steps DIS is built to integrate with the central ERP so depot activity is not re-keyed.',
                        ],
                        1 => [
                            'q' => 'Can each depot only see its own data?',
                            'a' => 'Role-based access controls what each user can see and do.',
                        ],
                        2 => [
                            'q' => 'Can we track dispatch vehicles?',
                            'a' => 'Pair it with Steps VMS for fleet and route planning.',
                        ],
                        3 => [
                            'q' => 'Can depots work with poor internet?',
                            'a' => 'Tell us your depot connectivity in the demo and we will advise on the right deployment option.',
                        ],
                        4 => [
                            'q' => 'Does it link to sales orders?',
                            'a' => 'Yes, through Steps SDM.',
                        ],
                    ],
                ],
            ],
            'Steps CRM' => [
                'hero' => [
                    'is_active' => true,
                    'badge' => 'CRM software, Dhaka',
                    'title' => 'Never lose a lead or a customer conversation again',
                    'subtitle' => 'Leads, opportunities, interactions, support tickets, campaigns and surveys in one CRM, so every team sees the full customer story.',
                    'primary_btn_text' => 'Request a Free Demo',
                    'secondary_btn_text' => 'Call 01988-000800',
                    'secondary_btn_phone' => '+8801988000800',
                    'banner_image' => 'company/images/product_landing/steps-crm-banner.webp',
                    'stats' => [
                        0 => [
                            'value' => '2005',
                            'label' => 'WEBNS established',
                        ],
                        1 => [
                            'value' => '6',
                            'label' => 'Core capabilities',
                        ],
                        2 => [
                            'value' => '3',
                            'label' => 'Deployment options',
                        ],
                        3 => [
                            'value' => '13',
                            'label' => 'Linked Steps modules',
                        ],
                    ],
                ],
                'challenges' => [
                    'is_active' => true,
                    'title' => 'What changes with Steps CRM',
                    'subtitle' => 'The same work, without the workarounds.',
                    'without_title' => 'Without a connected system',
                    'without_items' => [
                        0 => 'Leads sit in personal notebooks and chat threads',
                        1 => 'Nobody knows who last spoke to the customer',
                        2 => 'Follow-ups are missed when staff are busy',
                        3 => 'Support issues and sales conversations are separate',
                    ],
                    'with_title' => 'With Steps CRM',
                    'with_items' => [
                        0 => 'Every lead and opportunity in one pipeline',
                        1 => 'Interaction history visible to the whole team',
                        2 => 'Support tickets tracked to resolution',
                        3 => 'Campaign and survey results in the same place',
                    ],
                ],
                'modules' => [
                    'is_active' => true,
                    'title' => 'What Steps CRM covers',
                    'cta_text' => 'See Steps CRM in a demo',
                    'items' => [
                        0 => [
                            'badge' => '01',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-bullseye',
                            'title' => 'Leads and opportunities',
                            'desc' => 'Capture leads and move them toward closure.',
                        ],
                        1 => [
                            'badge' => '02',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-user-tie',
                            'title' => 'Interaction tracking',
                            'desc' => 'Log calls, meetings and messages against the customer.',
                        ],
                        2 => [
                            'badge' => '03',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-filter',
                            'title' => 'Pipeline',
                            'desc' => 'See where each deal stands and what is next.',
                        ],
                        3 => [
                            'badge' => '04',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-user-tie',
                            'title' => 'Support ticketing',
                            'desc' => 'Record and resolve customer issues.',
                        ],
                        4 => [
                            'badge' => '05',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-bullhorn',
                            'title' => 'Campaigns',
                            'desc' => 'Plan outreach and see what it produces.',
                        ],
                        5 => [
                            'badge' => '06',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-user-tie',
                            'title' => 'Surveys',
                            'desc' => 'Collect customer feedback and act on it.',
                        ],
                    ],
                ],
                'workflow' => [
                    'is_active' => false,
                    'title' => '',
                    'subtitle' => '',
                    'items' => [
                    ],
                ],
                'sectors' => [
                    'is_active' => true,
                    'title' => 'Built for the people who run it every day',
                    'subtitle' => 'Role-based access for every user, with cloud, on-premises or hybrid deployment and mobile access.',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-chart-line',
                            'name' => 'Sales representatives',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-chart-line',
                            'name' => 'Sales managers',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-headset',
                            'name' => 'Support agents',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-users',
                            'name' => 'Marketing teams',
                        ],
                    ],
                ],
                'benefits' => [
                    'is_active' => true,
                    'title' => 'Works with the rest of Steps ERP',
                    'subtitle' => 'Steps CRM is one of 14 modules. Connect it to the others so data is entered once.',
                    'cta_text' => 'Learn more',
                    'cta_url' => '',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-chart-line',
                            'title' => 'Steps SDM — Sales & Distribution',
                            'desc' => 'Works with Steps CRM in the Steps suite.',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-headset',
                            'title' => 'Steps POS — Point of Sale',
                            'desc' => 'Works with Steps CRM in the Steps suite.',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-calculator',
                            'title' => 'Steps AFS — Accounting & Finance',
                            'desc' => 'Works with Steps CRM in the Steps suite.',
                        ],
                    ],
                ],
                'implementation' => [
                    'is_active' => true,
                    'title' => 'How we take you live',
                    'subtitle' => 'A clear sequence, with the timeline agreed for your scope before work starts.',
                    'items' => [
                        0 => [
                            'step' => 'Step 1',
                            'icon' => 'fa-solid fa-chart-line',
                            'title' => 'Define your pipeline stages',
                            'desc' => 'Stages and lead sources are set to your sales process.',
                        ],
                        1 => [
                            'step' => 'Step 2',
                            'icon' => 'fa-solid fa-user-tie',
                            'title' => 'Import contacts',
                            'desc' => 'Existing leads and customers are migrated.',
                        ],
                        2 => [
                            'step' => 'Step 3',
                            'icon' => 'fa-solid fa-chart-line',
                            'title' => 'Train the sales team',
                            'desc' => 'Daily logging habits are built with onboarding sessions.',
                        ],
                        3 => [
                            'step' => 'Step 4',
                            'icon' => 'fa-solid fa-ticket',
                            'title' => 'Add tickets and campaigns',
                            'desc' => 'Extend to support and marketing.',
                        ],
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
                        0 => [
                            'q' => 'Does it connect to sales and invoicing?',
                            'a' => 'Steps CRM works with Steps SDM so customer history and orders line up.',
                        ],
                        1 => [
                            'q' => 'Can support tickets be tracked?',
                            'a' => 'Yes, support ticketing is included.',
                        ],
                        2 => [
                            'q' => 'Can we run campaigns from it?',
                            'a' => 'Campaign management is included.',
                        ],
                        3 => [
                            'q' => 'Can we import our contact list?',
                            'a' => 'Yes, using data migration tools.',
                        ],
                        4 => [
                            'q' => 'Can managers see pipeline reports?',
                            'a' => 'Customizable dashboards are available.',
                        ],
                    ],
                ],
            ],
            'Steps FAMS' => [
                'hero' => [
                    'is_active' => true,
                    'badge' => 'Fixed asset software, Dhaka',
                    'title' => 'Know every asset you own, where it is and what it is worth',
                    'subtitle' => 'Track assets from purchase to disposal with tagging, depreciation, maintenance and valuation, so your register matches reality.',
                    'primary_btn_text' => 'Request a Free Demo',
                    'secondary_btn_text' => 'Call 01988-000800',
                    'secondary_btn_phone' => '+8801988000800',
                    'banner_image' => 'company/images/product_landing/steps-fams-banner.webp',
                    'stats' => [
                        0 => [
                            'value' => '2005',
                            'label' => 'WEBNS established',
                        ],
                        1 => [
                            'value' => '6',
                            'label' => 'Core capabilities',
                        ],
                        2 => [
                            'value' => '3',
                            'label' => 'Deployment options',
                        ],
                        3 => [
                            'value' => '13',
                            'label' => 'Linked Steps modules',
                        ],
                    ],
                ],
                'challenges' => [
                    'is_active' => true,
                    'title' => 'What changes with Steps FAMS',
                    'subtitle' => 'The same work, without the workarounds.',
                    'without_title' => 'Without a connected system',
                    'without_items' => [
                        0 => 'The asset register and the physical assets do not match',
                        1 => 'Depreciation is calculated in separate sheets',
                        2 => 'Maintenance dates are missed',
                        3 => 'Disposal and write-off are poorly documented',
                    ],
                    'with_title' => 'With Steps FAMS',
                    'with_items' => [
                        0 => 'One register for the whole asset lifecycle',
                        1 => 'Depreciation calculated and posted consistently',
                        2 => 'Maintenance scheduled and recorded',
                        3 => 'Disposals tracked with their valuation impact',
                    ],
                ],
                'modules' => [
                    'is_active' => true,
                    'title' => 'What Steps FAMS covers',
                    'cta_text' => 'See Steps FAMS in a demo',
                    'items' => [
                        0 => [
                            'badge' => '01',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-building-columns',
                            'title' => 'Asset lifecycle',
                            'desc' => 'Follow each asset from acquisition through use to retirement.',
                        ],
                        1 => [
                            'badge' => '02',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-arrow-trend-down',
                            'title' => 'Depreciation',
                            'desc' => 'Calculate depreciation consistently across the register.',
                        ],
                        2 => [
                            'badge' => '03',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-wrench',
                            'title' => 'Maintenance',
                            'desc' => 'Schedule and record servicing.',
                        ],
                        3 => [
                            'badge' => '04',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-building-columns',
                            'title' => 'Tagging',
                            'desc' => 'Identify physical assets with tags that match the register.',
                        ],
                        4 => [
                            'badge' => '05',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-scale-balanced',
                            'title' => 'Valuation',
                            'desc' => 'Keep current book values visible.',
                        ],
                        5 => [
                            'badge' => '06',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-trash-can',
                            'title' => 'Disposal',
                            'desc' => 'Record sale, transfer or write-off.',
                        ],
                    ],
                ],
                'workflow' => [
                    'is_active' => false,
                    'title' => '',
                    'subtitle' => '',
                    'items' => [
                    ],
                ],
                'sectors' => [
                    'is_active' => true,
                    'title' => 'Built for the people who run it every day',
                    'subtitle' => 'Role-based access for every user, with cloud, on-premises or hybrid deployment and mobile access.',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-calculator',
                            'name' => 'Finance teams',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-building-columns',
                            'name' => 'Asset managers',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-building',
                            'name' => 'Facilities',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-shield-halved',
                            'name' => 'Auditors',
                        ],
                    ],
                ],
                'benefits' => [
                    'is_active' => true,
                    'title' => 'Works with the rest of Steps ERP',
                    'subtitle' => 'Steps FAMS is one of 14 modules. Connect it to the others so data is entered once.',
                    'cta_text' => 'Learn more',
                    'cta_url' => '',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-calculator',
                            'title' => 'Steps AFS — Accounting & Finance',
                            'desc' => 'Works with Steps FAMS in the Steps suite.',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-truck-fast',
                            'title' => 'Steps SCM — Supply Chain',
                            'desc' => 'Works with Steps FAMS in the Steps suite.',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-car-side',
                            'title' => 'Steps VMS — Vehicle Management',
                            'desc' => 'Works with Steps FAMS in the Steps suite.',
                        ],
                    ],
                ],
                'implementation' => [
                    'is_active' => true,
                    'title' => 'How we take you live',
                    'subtitle' => 'A clear sequence, with the timeline agreed for your scope before work starts.',
                    'items' => [
                        0 => [
                            'step' => 'Step 1',
                            'icon' => 'fa-solid fa-building-columns',
                            'title' => 'Prepare the register',
                            'desc' => 'Existing assets are listed and categorised.',
                        ],
                        1 => [
                            'step' => 'Step 2',
                            'icon' => 'fa-solid fa-building-columns',
                            'title' => 'Tag and verify',
                            'desc' => 'Physical assets are tagged and checked against the register.',
                        ],
                        2 => [
                            'step' => 'Step 3',
                            'icon' => 'fa-solid fa-arrow-trend-down',
                            'title' => 'Set depreciation rules',
                            'desc' => 'Methods and rates are configured per category.',
                        ],
                        3 => [
                            'step' => 'Step 4',
                            'icon' => 'fa-solid fa-wrench',
                            'title' => 'Go live with maintenance',
                            'desc' => 'Schedules and disposals run in Steps FAMS.',
                        ],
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
                        0 => [
                            'q' => 'Does it connect to accounts?',
                            'a' => 'Steps FAMS is designed to work with Steps AFS. We will confirm the posting of depreciation in the demo.',
                        ],
                        1 => [
                            'q' => 'Can we tag physical assets?',
                            'a' => 'Yes, tagging is part of the module.',
                        ],
                        2 => [
                            'q' => 'Can we set different depreciation methods?',
                            'a' => 'Share your policy in the demo and we will show the setup.',
                        ],
                        3 => [
                            'q' => 'Can it track maintenance?',
                            'a' => 'Yes.',
                        ],
                        4 => [
                            'q' => 'How do we load our current asset list?',
                            'a' => 'With data migration tools. Bring a sample file to the demo.',
                        ],
                    ],
                ],
            ],
            'Steps FMS' => [
                'hero' => [
                    'is_active' => true,
                    'badge' => 'Fund management software, Dhaka',
                    'title' => 'Track every grant, donor and taka with a clear audit trail',
                    'subtitle' => 'Fund allocation, grants, donor management and non-profit accounting in one system, built for organisations that must report to funders.',
                    'primary_btn_text' => 'Request a Free Demo',
                    'secondary_btn_text' => 'Call 01988-000800',
                    'secondary_btn_phone' => '+8801988000800',
                    'banner_image' => 'company/images/product_landing/steps-fms-banner.webp',
                    'stats' => [
                        0 => [
                            'value' => '2005',
                            'label' => 'WEBNS established',
                        ],
                        1 => [
                            'value' => '5',
                            'label' => 'Core capabilities',
                        ],
                        2 => [
                            'value' => '3',
                            'label' => 'Deployment options',
                        ],
                        3 => [
                            'value' => '13',
                            'label' => 'Linked Steps modules',
                        ],
                    ],
                ],
                'challenges' => [
                    'is_active' => true,
                    'title' => 'What changes with Steps FMS',
                    'subtitle' => 'The same work, without the workarounds.',
                    'without_title' => 'Without a connected system',
                    'without_items' => [
                        0 => 'Grant money is tracked across many spreadsheets',
                        1 => 'Funder reports take weeks to assemble',
                        2 => 'It is hard to show which fund paid for what',
                        3 => 'Auditors ask for evidence that is not in one place',
                    ],
                    'with_title' => 'With Steps FMS',
                    'with_items' => [
                        0 => 'Each grant and fund tracked separately',
                        1 => 'Donor records connected to the funds they gave',
                        2 => 'Non-profit accounting aligned to fund reporting',
                        3 => 'Audit trails on every entry',
                    ],
                ],
                'modules' => [
                    'is_active' => true,
                    'title' => 'What Steps FMS covers',
                    'cta_text' => 'See Steps FMS in a demo',
                    'items' => [
                        0 => [
                            'badge' => '01',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-chart-pie',
                            'title' => 'Fund allocation',
                            'desc' => 'Assign money to projects, programmes and budget lines.',
                        ],
                        1 => [
                            'badge' => '02',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-gift',
                            'title' => 'Grants',
                            'desc' => 'Track grant agreements, receipts and spending.',
                        ],
                        2 => [
                            'badge' => '03',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-handshake',
                            'title' => 'Donor management',
                            'desc' => 'Keep donor records and contribution history.',
                        ],
                        3 => [
                            'badge' => '04',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-calculator',
                            'title' => 'Non-profit accounting',
                            'desc' => 'Account for restricted and unrestricted funds.',
                        ],
                        4 => [
                            'badge' => '05',
                            'cat' => 'finance',
                            'icon' => 'fa-solid fa-shield-halved',
                            'title' => 'Audit trails',
                            'desc' => 'Every change is recorded for review.',
                        ],
                    ],
                ],
                'workflow' => [
                    'is_active' => false,
                    'title' => '',
                    'subtitle' => '',
                    'items' => [
                    ],
                ],
                'sectors' => [
                    'is_active' => true,
                    'title' => 'Built for the people who run it every day',
                    'subtitle' => 'Role-based access for every user, with cloud, on-premises or hybrid deployment and mobile access.',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-calculator',
                            'name' => 'Finance officers',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-user-gear',
                            'name' => 'Programme managers',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-handshake',
                            'name' => 'Donor relations',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-shield-halved',
                            'name' => 'Auditors',
                        ],
                    ],
                ],
                'benefits' => [
                    'is_active' => true,
                    'title' => 'Works with the rest of Steps ERP',
                    'subtitle' => 'Steps FMS is one of 14 modules. Connect it to the others so data is entered once.',
                    'cta_text' => 'Learn more',
                    'cta_url' => '',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-calculator',
                            'title' => 'Steps AFS — Accounting & Finance',
                            'desc' => 'Works with Steps FMS in the Steps suite.',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-users',
                            'title' => 'Steps HRMS — HR & Payroll',
                            'desc' => 'Works with Steps FMS in the Steps suite.',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-building-columns',
                            'title' => 'Steps FAMS — Fixed Assets',
                            'desc' => 'Works with Steps FMS in the Steps suite.',
                        ],
                    ],
                ],
                'implementation' => [
                    'is_active' => true,
                    'title' => 'How we take you live',
                    'subtitle' => 'A clear sequence, with the timeline agreed for your scope before work starts.',
                    'items' => [
                        0 => [
                            'step' => 'Step 1',
                            'icon' => 'fa-solid fa-chart-pie',
                            'title' => 'Set up funds and projects',
                            'desc' => 'Grants, donors and budget lines are structured.',
                        ],
                        1 => [
                            'step' => 'Step 2',
                            'icon' => 'fa-solid fa-hand-holding-dollar',
                            'title' => 'Migrate balances',
                            'desc' => 'Opening fund balances and donor data are loaded.',
                        ],
                        2 => [
                            'step' => 'Step 3',
                            'icon' => 'fa-solid fa-chart-column',
                            'title' => 'Run a reporting cycle',
                            'desc' => 'Produce one funder report alongside your current process.',
                        ],
                        3 => [
                            'step' => 'Step 4',
                            'icon' => 'fa-solid fa-gift',
                            'title' => 'Extend to all grants',
                            'desc' => 'Move remaining programmes into Steps FMS.',
                        ],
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
                        0 => [
                            'q' => 'Who is Steps FMS for?',
                            'a' => 'Non-profits, NGOs and any organisation that manages grants and donor funds.',
                        ],
                        1 => [
                            'q' => 'Can it keep funds separate?',
                            'a' => 'Fund allocation and non-profit accounting are part of the module.',
                        ],
                        2 => [
                            'q' => 'Does it provide an audit trail?',
                            'a' => 'Yes.',
                        ],
                        3 => [
                            'q' => 'Does it connect to general accounting?',
                            'a' => 'Steps FMS can work with Steps AFS. Tell us your setup in the demo.',
                        ],
                        4 => [
                            'q' => 'Can we generate donor reports?',
                            'a' => 'Share your funder formats in the demo and we will show how reporting is arranged.',
                        ],
                    ],
                ],
            ],
            'Steps VMS' => [
                'hero' => [
                    'is_active' => true,
                    'badge' => 'Fleet management software, Dhaka',
                    'title' => 'Keep your fleet running and fuel spend accounted for',
                    'subtitle' => 'Fleet and driver profiles, requisitions, fuel, maintenance and route planning in one system, so you know what each vehicle costs and how well it is used.',
                    'primary_btn_text' => 'Request a Free Demo',
                    'secondary_btn_text' => 'Call 01988-000800',
                    'secondary_btn_phone' => '+8801988000800',
                    'banner_image' => 'company/images/product_landing/steps-vms-banner.webp',
                    'stats' => [
                        0 => [
                            'value' => '2005',
                            'label' => 'WEBNS established',
                        ],
                        1 => [
                            'value' => '7',
                            'label' => 'Core capabilities',
                        ],
                        2 => [
                            'value' => '3',
                            'label' => 'Deployment options',
                        ],
                        3 => [
                            'value' => '13',
                            'label' => 'Linked Steps modules',
                        ],
                    ],
                ],
                'challenges' => [
                    'is_active' => true,
                    'title' => 'What changes with Steps VMS',
                    'subtitle' => 'The same work, without the workarounds.',
                    'without_title' => 'Without a connected system',
                    'without_items' => [
                        0 => 'Vehicle requests are made by phone and forgotten',
                        1 => 'Fuel use is recorded on slips nobody reconciles',
                        2 => 'Service dates are missed until a breakdown',
                        3 => 'Nobody knows which vehicles are underused',
                    ],
                    'with_title' => 'With Steps VMS',
                    'with_items' => [
                        0 => 'Vehicle requisitions raised and approved in the system',
                        1 => 'Fuel tracked per vehicle and driver',
                        2 => 'Maintenance scheduled before breakdowns',
                        3 => 'Utilisation reports show idle vehicles',
                    ],
                ],
                'modules' => [
                    'is_active' => true,
                    'title' => 'What Steps VMS covers',
                    'cta_text' => 'See Steps VMS in a demo',
                    'items' => [
                        0 => [
                            'badge' => '01',
                            'cat' => 'people',
                            'icon' => 'fa-solid fa-car-side',
                            'title' => 'Fleet profiles',
                            'desc' => 'Records for every vehicle, including documents and history.',
                        ],
                        1 => [
                            'badge' => '02',
                            'cat' => 'people',
                            'icon' => 'fa-solid fa-id-badge',
                            'title' => 'Driver profiles',
                            'desc' => 'Keep driver details and assignments.',
                        ],
                        2 => [
                            'badge' => '03',
                            'cat' => 'people',
                            'icon' => 'fa-solid fa-car-side',
                            'title' => 'Requisitions',
                            'desc' => 'Request, approve and allocate vehicles.',
                        ],
                        3 => [
                            'badge' => '04',
                            'cat' => 'people',
                            'icon' => 'fa-solid fa-gas-pump',
                            'title' => 'Fuel tracking',
                            'desc' => 'Record fuel issued and compare with usage.',
                        ],
                        4 => [
                            'badge' => '05',
                            'cat' => 'people',
                            'icon' => 'fa-solid fa-wrench',
                            'title' => 'Maintenance',
                            'desc' => 'Schedule servicing and log repairs.',
                        ],
                        5 => [
                            'badge' => '06',
                            'cat' => 'people',
                            'icon' => 'fa-solid fa-route',
                            'title' => 'Route planning',
                            'desc' => 'Plan trips and stops.',
                        ],
                        6 => [
                            'badge' => '07',
                            'cat' => 'people',
                            'icon' => 'fa-solid fa-chart-column',
                            'title' => 'Utilization reports',
                            'desc' => 'See how much each vehicle is used.',
                        ],
                    ],
                ],
                'workflow' => [
                    'is_active' => false,
                    'title' => '',
                    'subtitle' => '',
                    'items' => [
                    ],
                ],
                'sectors' => [
                    'is_active' => true,
                    'title' => 'Built for the people who run it every day',
                    'subtitle' => 'Role-based access for every user, with cloud, on-premises or hybrid deployment and mobile access.',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-user-gear',
                            'name' => 'Transport managers',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-users',
                            'name' => 'Admin teams',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-id-badge',
                            'name' => 'Drivers',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-calculator',
                            'name' => 'Finance',
                        ],
                    ],
                ],
                'benefits' => [
                    'is_active' => true,
                    'title' => 'Works with the rest of Steps ERP',
                    'subtitle' => 'Steps VMS is one of 14 modules. Connect it to the others so data is entered once.',
                    'cta_text' => 'Learn more',
                    'cta_url' => '',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-warehouse',
                            'title' => 'Steps DIS — Depot & Dispatch',
                            'desc' => 'Works with Steps VMS in the Steps suite.',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-building-columns',
                            'title' => 'Steps FAMS — Fixed Assets',
                            'desc' => 'Works with Steps VMS in the Steps suite.',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-users',
                            'title' => 'Steps HRMS — HR & Payroll',
                            'desc' => 'Works with Steps VMS in the Steps suite.',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-calculator',
                            'title' => 'Steps AFS — Accounting & Finance',
                            'desc' => 'Works with Steps VMS in the Steps suite.',
                        ],
                    ],
                ],
                'implementation' => [
                    'is_active' => true,
                    'title' => 'How we take you live',
                    'subtitle' => 'A clear sequence, with the timeline agreed for your scope before work starts.',
                    'items' => [
                        0 => [
                            'step' => 'Step 1',
                            'icon' => 'fa-solid fa-car-side',
                            'title' => 'Register fleet and drivers',
                            'desc' => 'Vehicles and drivers are entered or migrated.',
                        ],
                        1 => [
                            'step' => 'Step 2',
                            'icon' => 'fa-solid fa-car-side',
                            'title' => 'Set approval rules',
                            'desc' => 'Who can request and approve vehicles is configured.',
                        ],
                        2 => [
                            'step' => 'Step 3',
                            'icon' => 'fa-solid fa-wrench',
                            'title' => 'Start fuel and maintenance logs',
                            'desc' => 'Records begin in Steps VMS.',
                        ],
                        3 => [
                            'step' => 'Step 4',
                            'icon' => 'fa-solid fa-chart-column',
                            'title' => 'Review utilisation',
                            'desc' => 'Reports guide fleet size and routing decisions.',
                        ],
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
                        0 => [
                            'q' => 'Can staff request vehicles in the system?',
                            'a' => 'Yes, through requisitions.',
                        ],
                        1 => [
                            'q' => 'Can we track fuel per vehicle?',
                            'a' => 'Fuel tracking is included.',
                        ],
                        2 => [
                            'q' => 'Does it help with servicing?',
                            'a' => 'Maintenance records and schedules are part of the module.',
                        ],
                        3 => [
                            'q' => 'Can we see how well vehicles are used?',
                            'a' => 'Yes, with utilization reports.',
                        ],
                        4 => [
                            'q' => 'Does it work with depot dispatch?',
                            'a' => 'Yes, alongside Steps DIS.',
                        ],
                    ],
                ],
            ],
            'Steps POS' => [
                'hero' => [
                    'is_active' => true,
                    'badge' => 'Retail POS software, Dhaka',
                    'title' => 'Fast checkout, live stock and every outlet in one view',
                    'subtitle' => 'Sales transactions, payments, loyalty and inventory connected across all your stores, so the counter and the back office use the same numbers.',
                    'primary_btn_text' => 'Request a Free Demo',
                    'secondary_btn_text' => 'Call 01988-000800',
                    'secondary_btn_phone' => '+8801988000800',
                    'banner_image' => null,
                    'stats' => [
                        0 => [
                            'value' => '2005',
                            'label' => 'WEBNS established',
                        ],
                        1 => [
                            'value' => '5',
                            'label' => 'Core capabilities',
                        ],
                        2 => [
                            'value' => '3',
                            'label' => 'Deployment options',
                        ],
                        3 => [
                            'value' => '13',
                            'label' => 'Linked Steps modules',
                        ],
                    ],
                ],
                'challenges' => [
                    'is_active' => true,
                    'title' => 'What changes with Steps POS',
                    'subtitle' => 'The same work, without the workarounds.',
                    'without_title' => 'Without a connected system',
                    'without_items' => [
                        0 => 'Stock at the outlet does not match the system',
                        1 => 'Each outlet reports sales in its own way',
                        2 => 'Discounts and loyalty are applied inconsistently',
                        3 => 'Head office sees yesterday\'s numbers tomorrow',
                    ],
                    'with_title' => 'With Steps POS',
                    'with_items' => [
                        0 => 'Every sale updates inventory straight away',
                        1 => 'All outlets visible from head office',
                        2 => 'Loyalty programmes applied the same everywhere',
                        3 => 'Cash, card and mobile payments recorded at the counter',
                    ],
                ],
                'modules' => [
                    'is_active' => true,
                    'title' => 'What Steps POS covers',
                    'cta_text' => 'See Steps POS in a demo',
                    'items' => [
                        0 => [
                            'badge' => '01',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-chart-line',
                            'title' => 'Sales transactions',
                            'desc' => 'Quick billing at the counter.',
                        ],
                        1 => [
                            'badge' => '02',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-credit-card',
                            'title' => 'Payments',
                            'desc' => 'Record cash, card and other payment methods.',
                        ],
                        2 => [
                            'badge' => '03',
                            'cat' => 'supply',
                            'icon' => 'fa-solid fa-boxes-stacked',
                            'title' => 'Inventory integration',
                            'desc' => 'Stock updates with every sale and return.',
                        ],
                        3 => [
                            'badge' => '04',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-user-tie',
                            'title' => 'Loyalty programs',
                            'desc' => 'Reward repeat customers consistently.',
                        ],
                        4 => [
                            'badge' => '05',
                            'cat' => 'sales',
                            'icon' => 'fa-solid fa-chart-column',
                            'title' => 'Multi-store management',
                            'desc' => 'Manage outlets, prices and reports from one place.',
                        ],
                    ],
                ],
                'workflow' => [
                    'is_active' => false,
                    'title' => '',
                    'subtitle' => '',
                    'items' => [
                    ],
                ],
                'sectors' => [
                    'is_active' => true,
                    'title' => 'Built for the people who run it every day',
                    'subtitle' => 'Role-based access for every user, with cloud, on-premises or hybrid deployment and mobile access.',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-building',
                            'name' => 'Cashiers',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-store',
                            'name' => 'Store managers',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-store',
                            'name' => 'Retail operations',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-calculator',
                            'name' => 'Head-office finance',
                        ],
                    ],
                ],
                'benefits' => [
                    'is_active' => true,
                    'title' => 'Works with the rest of Steps ERP',
                    'subtitle' => 'Steps POS is one of 14 modules. Connect it to the others so data is entered once.',
                    'cta_text' => 'Learn more',
                    'cta_url' => '',
                    'items' => [
                        0 => [
                            'icon' => 'fa-solid fa-boxes-stacked',
                            'title' => 'Steps IMS — Inventory',
                            'desc' => 'Works with Steps POS in the Steps suite.',
                        ],
                        1 => [
                            'icon' => 'fa-solid fa-chart-line',
                            'title' => 'Steps SDM — Sales & Distribution',
                            'desc' => 'Works with Steps POS in the Steps suite.',
                        ],
                        2 => [
                            'icon' => 'fa-solid fa-headset',
                            'title' => 'Steps CRM — CRM',
                            'desc' => 'Works with Steps POS in the Steps suite.',
                        ],
                        3 => [
                            'icon' => 'fa-solid fa-calculator',
                            'title' => 'Steps AFS — Accounting & Finance',
                            'desc' => 'Works with Steps POS in the Steps suite.',
                        ],
                    ],
                ],
                'implementation' => [
                    'is_active' => true,
                    'title' => 'How we take you live',
                    'subtitle' => 'A clear sequence, with the timeline agreed for your scope before work starts.',
                    'items' => [
                        0 => [
                            'step' => 'Step 1',
                            'icon' => 'fa-solid fa-tags',
                            'title' => 'Set up outlets and items',
                            'desc' => 'Stores, price lists, users and counters are configured.',
                        ],
                        1 => [
                            'step' => 'Step 2',
                            'icon' => 'fa-solid fa-cubes',
                            'title' => 'Load stock',
                            'desc' => 'Opening stock is migrated and verified per outlet.',
                        ],
                        2 => [
                            'step' => 'Step 3',
                            'icon' => 'fa-solid fa-store',
                            'title' => 'Pilot at one outlet',
                            'desc' => 'Staff are trained and the counter goes live.',
                        ],
                        3 => [
                            'step' => 'Step 4',
                            'icon' => 'fa-solid fa-store',
                            'title' => 'Roll out to all outlets',
                            'desc' => 'Extend once the pilot is stable.',
                        ],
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
                        0 => [
                            'q' => 'Can we manage many outlets?',
                            'a' => 'Yes, multi-store management is part of the module.',
                        ],
                        1 => [
                            'q' => 'Does stock update at each sale?',
                            'a' => 'Yes, through inventory integration.',
                        ],
                        2 => [
                            'q' => 'Can we run loyalty programmes?',
                            'a' => 'Yes.',
                        ],
                        3 => [
                            'q' => 'Which hardware is supported?',
                            'a' => 'Tell us your counters, scanners and printers in the demo and we will confirm compatibility.',
                        ],
                        4 => [
                            'q' => 'Is it connected to accounts?',
                            'a' => 'Steps POS works with the other Steps modules, including Steps AFS.',
                        ],
                    ],
                ],
            ],
        ];

        foreach ($pages as $shortName => $sections) {
            $software = Software::where('short_name', $shortName)->first();
            if (! $software) {
                $this->command?->warn("Skipped {$shortName}: software record not found.");

                continue;
            }

            $existing = ProductLandingPage::where('software_id', $software->id)->first();
            if (empty($sections['hero']['banner_image']) && $existing && ! empty($existing->sections['hero']['banner_image'])) {
                $sections['hero']['banner_image'] = $existing->sections['hero']['banner_image'];
            }

            ProductLandingPage::updateOrCreate(
                ['software_id' => $software->id],
                [
                    'page_slug_id' => $existing?->page_slug_id,
                    'is_active' => true,
                    'sections' => $sections,
                ]
            );

            $this->command?->info("Seeded landing page for {$shortName} (software_id: {$software->id})");
        }
    }
}
