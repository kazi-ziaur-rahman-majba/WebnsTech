<?php

namespace Database\Seeders;

use App\Models\Admin\Industry\IndustryClient;
use App\Models\Admin\Industry\IndustryFaq;
use App\Models\Admin\Industry\IndustryGroup;
use App\Models\Admin\Industry\IndustryPageSetting;
use App\Models\Admin\Industry\IndustrySolution;
use Illuminate\Database\Seeder;

class IndustryPageSeeder extends Seeder
{
    public function run(): void
    {
        if (IndustryPageSetting::count() === 0) {
            IndustryPageSetting::create([
                'eyebrow' => 'Our Prestigious Clients',
                'hero_title' => 'Trusted by 51 organisations across pharma, healthcare and industry',
                'hero_subtitle' => 'From leading pharmaceutical manufacturers and hospitals to industrial groups, these are the organisations that run their business on WEBNS ERP.',
                'hero_primary_cta_label' => 'See all clients',
                'hero_primary_cta_url' => '#featured',
                'hero_secondary_cta_label' => 'Request a Demo',
                'hero_secondary_cta_url' => '#demo',
                'hero_badge_top_number' => '51',
                'hero_badge_top_label' => 'organisations',
                'hero_badge_bottom_number' => '22',
                'hero_badge_bottom_label' => 'pharma companies',
                'stats' => [
                    ['number' => '51', 'label' => 'organisations in our client list'],
                    ['number' => '22', 'label' => 'pharmaceutical companies'],
                    ['number' => '7', 'label' => 'hospitals and diagnostics'],
                    ['number' => '20+', 'label' => 'years of ICT experience'],
                ],
                'featured_title' => 'Our Trusted Clients',
                'featured_subtitle' => "Bangladesh's pharmaceutical sector meets 98% of domestic medicine demand and is aiming for \$5 billion in exports. Many of the companies behind that growth run on Steps ERP.",
                'directory_title' => 'Our complete client list',
                'directory_subtitle' => 'Search by name, or filter by sector.',
                'groups_title' => 'Groups that run several companies with us',
                'groups_subtitle' => 'Many of our clients are company groups. These families have multiple entities in our client list.',
                'solutions_title' => 'Solutions built for these sectors',
                'solutions_subtitle' => 'The same team and the same platform, tuned to how each industry works.',
                'faq_title' => 'Questions buyers ask',
                'cta_title' => 'Join the companies that run on Steps ERP',
                'cta_subtitle' => 'Tell us your industry and what you want to fix. We will show you the system, and can connect you with a client in your sector.',
                'cta_phone' => '+88 01988-000800',
                'cta_email' => 'info@webnstech.net',
                'cta_address' => 'Suite #7-B, Level 7, Chandrashila Suvastu Tower, 69/1 Green Road, Panthapath, Dhaka-1205',
                'meta_title' => 'Our Prestigious Clients | WEBNS Technology Ltd. Steps ERP',
                'meta_description' => '51 organisations trust WEBNS Technology Ltd.: 22 pharmaceutical companies, 7 hospitals and diagnostics, and 22 industrial and group companies. See our client list.',
                'meta_keywords' => 'WEBNS clients, Steps ERP clients, pharmaceutical ERP Bangladesh, hospital ERP Bangladesh, industrial ERP',
            ]);
        }

        if (IndustryClient::count() === 0) {
            $img = 'company/images/clients-page/';

            $clients = [
                // Pharmaceuticals (22)
                ['name' => 'UniMed UniHealth Pharmaceuticals Ltd.', 'short_name' => 'UniMed UniHealth', 'monogram' => 'UU', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => $img.'unimed-unihealth.png', 'website_url' => 'https://www.unimedunihealth.com', 'is_featured' => true, 'is_hero_showcase' => false],
                ['name' => 'Popular Pharmaceuticals PLC', 'short_name' => 'Popular Pharma', 'monogram' => 'PP', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => $img.'popular-pharma.png', 'website_url' => 'https://popular-pharma.com', 'is_featured' => true, 'is_hero_showcase' => true],
                ['name' => 'Ibn Sina Pharmaceuticals Industries Ltd.', 'short_name' => 'Ibn Sina Pharma', 'monogram' => 'IS', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => null, 'website_url' => 'https://ibnsinapharma.com', 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Everest Pharmaceuticals Ltd.', 'short_name' => 'Everest Pharma', 'monogram' => 'EP', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => $img.'everest.png', 'website_url' => 'https://everestpharmabd.com', 'is_featured' => true, 'is_hero_showcase' => true],
                ['name' => 'Astra Bio Pharmaceuticals Ltd.', 'short_name' => 'Astra Bio', 'monogram' => 'AB', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => $img.'astra-biopharma.png', 'website_url' => 'https://astrabiopharma.com', 'is_featured' => true, 'is_hero_showcase' => true],
                ['name' => 'Orion Pharma Ltd.', 'short_name' => 'Orion Pharma', 'monogram' => 'OP', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => $img.'orion-group.png', 'website_url' => 'https://orion-group.net', 'is_featured' => false, 'is_hero_showcase' => true],
                ['name' => 'Orion Infusion Ltd.', 'short_name' => 'Orion Infusion', 'monogram' => 'OI', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Pharma & Firm (Animal Health)', 'short_name' => 'Pharma & Firm', 'monogram' => 'PF', 'sector_slug' => 'pharma', 'sector_label' => 'Animal Health', 'logo_path' => $img.'pharma-and-firm.png', 'website_url' => 'https://www.pf.com.bd', 'is_featured' => true, 'is_hero_showcase' => false],
                ['name' => 'Shinil Pharma (Animal Health)', 'short_name' => 'Shinil Pharma', 'monogram' => 'SP', 'sector_slug' => 'pharma', 'sector_label' => 'Animal Health', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Rangs Pharmaceuticals Ltd', 'short_name' => 'Rangs Pharma', 'monogram' => 'RP', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => null, 'website_url' => 'https://www.rangspharmaceuticalsltd.com', 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Essential Drugs Company Limited (EDCL)', 'short_name' => 'EDCL', 'monogram' => 'ED', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => $img.'essential-drugs.png', 'website_url' => 'https://edcl.portal.gov.bd', 'is_featured' => true, 'is_hero_showcase' => true],
                ['name' => 'Team Pharmaceuticals Ltd', 'short_name' => 'Team Pharma', 'monogram' => 'TP', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => null, 'website_url' => 'https://www.teampharmabd.com', 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Concord Pharmaceuticals Ltd.', 'short_name' => 'Concord Pharma', 'monogram' => 'CP', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Union Pharmaceuticals Ltd.', 'short_name' => 'Union Pharma', 'monogram' => 'UP', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'National Drug Co. Ltd', 'short_name' => 'National Drug', 'monogram' => 'ND', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => $img.'national-drug.png', 'website_url' => 'https://www.nationaldrugbd.com', 'is_featured' => true, 'is_hero_showcase' => true],
                ['name' => 'Ambee Pharmaceuticals PLC', 'short_name' => 'Ambee', 'monogram' => 'AP', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => $img.'ambee.png', 'website_url' => 'https://www.ambeepharma.com', 'is_featured' => true, 'is_hero_showcase' => true],
                ['name' => 'Ad-Din Pharmaceuticals Ltd.', 'short_name' => 'Ad-Din Pharma', 'monogram' => 'AP', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => $img.'ad-din.png', 'website_url' => null, 'is_featured' => true, 'is_hero_showcase' => true],
                ['name' => 'Jayson Pharmaceuticals Ltd', 'short_name' => 'Jayson Pharma', 'monogram' => 'JP', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => null, 'website_url' => 'https://jaysonbd.com', 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'White Horse Pharma', 'short_name' => 'White Horse', 'monogram' => 'WH', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Nipro JMI', 'short_name' => 'Nipro JMI', 'monogram' => 'NJ', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Kemico Pharma', 'short_name' => 'Kemico Pharma', 'monogram' => 'KP', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'NAFCO', 'short_name' => 'NAFCO', 'monogram' => 'N', 'sector_slug' => 'pharma', 'sector_label' => 'Pharmaceuticals', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],

                // Hospitals & Diagnostics (7)
                ['name' => 'Ibn Sina Hospitals & Diagnostics', 'short_name' => 'Ibn Sina', 'monogram' => 'IS', 'sector_slug' => 'hosp', 'sector_label' => 'Hospitals & Diagnostics', 'logo_path' => $img.'ibn-sina.png', 'website_url' => 'https://ibnsinatrust.com', 'is_featured' => true, 'is_hero_showcase' => true],
                ['name' => 'Popular Hospitals & Diagnostics', 'short_name' => 'Popular Diagnostic', 'monogram' => 'PH', 'sector_slug' => 'hosp', 'sector_label' => 'Hospitals & Diagnostics', 'logo_path' => $img.'popular-diagnostic.png', 'website_url' => 'https://populardiagnostic.com', 'is_featured' => true, 'is_hero_showcase' => false],
                ['name' => 'Al Manar Hospital', 'short_name' => 'Al Manar Hospital', 'monogram' => 'AM', 'sector_slug' => 'hosp', 'sector_label' => 'Hospitals & Diagnostics', 'logo_path' => $img.'al-manar-hospital.png', 'website_url' => 'https://almanarhospital.com/', 'is_featured' => true, 'is_hero_showcase' => false],
                ['name' => 'Islami Bank Hospitals & Diagnostics', 'short_name' => 'IB Hospitals', 'monogram' => 'IB', 'sector_slug' => 'hosp', 'sector_label' => 'Hospitals & Diagnostics', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Shisu Hospital', 'short_name' => 'Shisu Hospital', 'monogram' => 'SH', 'sector_slug' => 'hosp', 'sector_label' => 'Hospitals & Diagnostics', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Cumilla Trauma Center', 'short_name' => 'Cumilla Trauma', 'monogram' => 'CT', 'sector_slug' => 'hosp', 'sector_label' => 'Hospitals & Diagnostics', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => "Cumilla People's Hospital", 'short_name' => "Cumilla People's", 'monogram' => 'CP', 'sector_slug' => 'hosp', 'sector_label' => 'Hospitals & Diagnostics', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],

                // Industry & Others (22)
                ['name' => 'Jahir Group', 'short_name' => 'Jahir Group', 'monogram' => 'JG', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Talukdar Plastic Ltd.', 'short_name' => 'Talukdar Plastic', 'monogram' => 'TP', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Talukdar Furniture Ltd.', 'short_name' => 'Talukdar Furniture', 'monogram' => 'TF', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Talukdar uPVC Ltd.', 'short_name' => 'Talukdar uPVC', 'monogram' => 'TU', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Orion Infrastructure Ltd.', 'short_name' => 'Orion Infra', 'monogram' => 'OI', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Orion Oil & Shipping', 'short_name' => 'Orion Oil', 'monogram' => 'OO', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Orion Footwear Limited', 'short_name' => 'Orion Footwear', 'monogram' => 'OF', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Tradesworth Household Ltd.', 'short_name' => 'Tradesworth', 'monogram' => 'TH', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => $img.'tradesworth.png', 'website_url' => null, 'is_featured' => true, 'is_hero_showcase' => false],
                ['name' => 'Farm Green Ltd.', 'short_name' => 'Farm Green', 'monogram' => 'FG', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Everest Agrogenics Ltd', 'short_name' => 'Everest Agro', 'monogram' => 'EA', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Shombhob Health Ltd', 'short_name' => 'Shombhob Health', 'monogram' => 'SH', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => 'https://shombhob.com', 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Belhasa Accom JV Ltd.', 'short_name' => 'Belhasa Accom', 'monogram' => 'BA', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Islami Bank Foundation', 'short_name' => 'Islami Bank Found.', 'monogram' => 'IB', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => $img.'islami-bank-foundation.png', 'website_url' => null, 'is_featured' => true, 'is_hero_showcase' => false],
                ['name' => 'Islami Bank Medical College', 'short_name' => 'IB Medical College', 'monogram' => 'IB', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Islami Bank Technical Institute', 'short_name' => 'IB Technical Inst.', 'monogram' => 'IB', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Islami Bank Nursing Institute', 'short_name' => 'IB Nursing Inst.', 'monogram' => 'IB', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Genesis', 'short_name' => 'Genesis', 'monogram' => 'G', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Energon Renewables (BD) Limited', 'short_name' => 'Energon Renewables', 'monogram' => 'ER', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Orion Gas Ltd', 'short_name' => 'Orion Gas', 'monogram' => 'OG', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Orion Power Rupsha Ltd', 'short_name' => 'Orion Power Rupsha', 'monogram' => 'OP', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Orion Power Sonargaon Ltd', 'short_name' => 'Orion Power Sonargaon', 'monogram' => 'OP', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
                ['name' => 'Prestige Bengal Limited', 'short_name' => 'Prestige Bengal', 'monogram' => 'PB', 'sector_slug' => 'other', 'sector_label' => 'Industry & Others', 'logo_path' => null, 'website_url' => null, 'is_featured' => false, 'is_hero_showcase' => false],
            ];

            foreach ($clients as $index => $data) {
                IndustryClient::create(array_merge($data, [
                    'sort_order' => $index + 1,
                    'status' => 'active',
                ]));
            }
        }

        if (IndustryGroup::count() === 0) {
            $img = 'company/images/clients-page/';

            $groups = [
                [
                    'name' => 'Orion Group',
                    'subtitle' => '8 entities in our client list',
                    'logo_path' => $img.'orion-group.png',
                    'website_url' => 'https://orion-group.net',
                    'entities' => [
                        'Orion Pharma Ltd.',
                        'Orion Infusion Ltd.',
                        'Orion Infrastructure Ltd.',
                        'Orion Oil & Shipping',
                        'Orion Footwear Limited',
                        'Orion Gas Ltd',
                        'Orion Power Rupsha Ltd',
                        'Orion Power Sonargaon Ltd',
                    ],
                ],
                [
                    'name' => 'Islami Bank institutions',
                    'subtitle' => '5 entities in our client list',
                    'logo_path' => $img.'islami-bank-foundation.png',
                    'website_url' => null,
                    'entities' => [
                        'Islami Bank Hospitals & Diagnostics',
                        'Islami Bank Foundation',
                        'Islami Bank Medical College',
                        'Islami Bank Technical Institute',
                        'Islami Bank Nursing Institute',
                    ],
                ],
                [
                    'name' => 'Talukdar companies',
                    'subtitle' => '3 entities in our client list',
                    'logo_path' => $img.'talukder-group.png',
                    'website_url' => 'https://www.talukder-group.com.bd',
                    'entities' => [
                        'Talukdar Plastic Ltd.',
                        'Talukdar Furniture Ltd.',
                        'Talukdar uPVC Ltd.',
                    ],
                ],
            ];

            foreach ($groups as $index => $group) {
                IndustryGroup::create(array_merge($group, [
                    'sort_order' => $index + 1,
                    'status' => 'active',
                ]));
            }
        }

        if (IndustrySolution::count() === 0) {
            $solutions = [
                [
                    'badge' => 'Pharmaceuticals',
                    'title' => 'Steps ERP for the pharmaceutical industry',
                    'description' => 'Finance, supply chain, production, sales and HR in one system.',
                    'url' => '/steps-erp',
                ],
                [
                    'badge' => 'Pharmaceuticals',
                    'title' => 'Steps eTender',
                    'description' => 'Online vendor tendering for raw and packing material purchasing.',
                    'url' => '/steps-etender',
                ],
                [
                    'badge' => 'All VAT payers',
                    'title' => 'VATBangla',
                    'description' => 'NBR-enlisted VAT software with Mushak returns and reports.',
                    'url' => '/vatbangla',
                ],
                [
                    'badge' => 'Hospitals',
                    'title' => 'HR and accounting for hospitals',
                    'description' => 'Steps HRMS and Steps AFS for hospital teams.',
                    'url' => '/steps-hrms',
                ],
                [
                    'badge' => 'Manufacturing and sales',
                    'title' => 'Sales and distribution',
                    'description' => 'Automated business solutions for manufacturing and marketing companies.',
                    'url' => '/steps-sdm',
                ],
            ];

            foreach ($solutions as $index => $solution) {
                IndustrySolution::create(array_merge($solution, [
                    'sort_order' => $index + 1,
                    'status' => 'active',
                ]));
            }
        }

        if (IndustryFaq::count() === 0) {
            $faqs = [
                [
                    'question' => 'What kind of companies use Steps ERP?',
                    'answer' => 'Our client list spans pharmaceutical manufacturers, hospitals and diagnostic centres, and industrial and group companies, from large company groups to small industries.',
                ],
                [
                    'question' => 'Can you connect us with a client in our industry?',
                    'answer' => 'Yes. Tick the reference option in the form and tell us your industry. We will arrange a conversation with a suitable client, subject to their agreement.',
                ],
                [
                    'question' => 'Do you only work with pharmaceutical companies?',
                    'answer' => 'No. Pharmaceuticals is our largest group, but our clients also include hospitals, education and healthcare institutions, manufacturers and energy and infrastructure companies.',
                ],
                [
                    'question' => 'Do you support clients after go-live?',
                    'answer' => 'Yes. We provide instant and continuous technical support, alongside training and onboarding.',
                ],
                [
                    'question' => 'Can one group run several companies on the same system?',
                    'answer' => 'Several of our clients are groups with many companies in our list, such as the Orion Group, Islami Bank institutions and the Talukdar companies. Ask us how multi-company setups work for your group.',
                ],
            ];

            foreach ($faqs as $index => $faq) {
                IndustryFaq::create(array_merge($faq, [
                    'sort_order' => $index + 1,
                    'status' => 'active',
                ]));
            }
        }
    }
}
