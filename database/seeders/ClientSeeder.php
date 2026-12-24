<?php

namespace Database\Seeders;

use App\Models\Admin\Client\Client;
use App\Models\Admin\Client\ClientCategory;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $category = ClientCategory::first() ?? (function () {
            $cat = new ClientCategory();
            $cat->name = 'General';
            $cat->save();

            return $cat;
        })();

        $clients = [
            'Astra_Biopharmaceuticals_Ltd' => 'https://astrabiopharma.com',
            'Chhuya_Agro_Products_Ltd' => 'https://chhuyaagro.com',
            'Everest_Pharmaceuticals_Ltd' => 'https://www.everestpharmabd.com',
            'Ibn_Sina_Trust' => 'https://www.ibnsinatrust.com',
            'The_IBN_SINA_Pharmaceutical_Industry_Ltd' => 'https://ibnsinapharma.com',
            'Islami_Bank_Foundation' => 'https://www.ibfbd.org',
            'Jayson_Pharmaceuticals_Ltd' => 'https://jaysonbd.com',
            'ORION_GROUP' => 'https://www.orion-group.net',
            'Pharma_&_Firm' => 'https://pf.com.bd',
            'Popular_Diagnostic_Centre_Ltd' => 'https://www.populardiagnostic.com',
            'Popular_Pharmaceuticals_Ltd' => 'https://www.popular-pharma.com',
            'Rangs_Pharmaceuticals_Ltd' => 'https://www.rangspharmaceuticalsltd.com',
            'Shombhob_Health_Ltd' => 'https://shombhob.com',
            'talukdar' => 'https://www.talukder-group.com.bd',
            'Team_Pharmaceuticals_Ltd' => 'https://www.teampharmabd.com',
            'UniMed_UniHealth_Pharmaceuticals_Ltd' => 'https://unimedunihealth.com',
        ];

        foreach ($clients as $name => $url) {
            $companyName = str_replace('_', ' ', $name);

            Client::firstOrCreate(
                ['company_name' => $companyName],
                [
                    'client_category_id' => $category->id,
                    'website_url' => $url,
                    'company_logo' => 'company/clients/'.$name.'.png',
                    'company_logo_alt' => $companyName,
                    'description' => $companyName,
                    'status' => 'active',
                ]
            );
        }
    }
}
