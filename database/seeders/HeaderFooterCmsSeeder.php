<?php

namespace Database\Seeders;

use App\Models\Admin\HeaderFooterCms;
use Illuminate\Database\Seeder;

class HeaderFooterCmsSeeder extends Seeder
{
    public function run(): void
    {
        HeaderFooterCms::updateOrCreate(
            ['id' => 1],
            [
                'header_phone'              => '+88 01988-000800-01',
                'header_email'              => 'info@webnstech.net',
                'header_logo'               => 'company/images/header/webns-logo.png',
                'header_button_text'        => 'Book a Demo',
                'header_button_url'         => null,
                'linkedin_url'              => 'https://www.linkedin.com/company/webns-tech/mycompany/',
                'facebook_url'              => 'https://www.facebook.com/WebnsTechnologyLtd',
                'youtube_url'               => 'https://www.youtube.com/@webnstechnologyltd',
                'pinterest_url'             => 'https://www.pinterest.com/webnstechnologyltd',
                'twitter_url'               => 'https://twitter.com/WEBNSTechnology',
                'quora_url'                 => 'https://webnstechnologyltdsspace.quora.com',
                'footer_logo'               => 'company/images/footer/images/webns-logo.png',
                'footer_contact_title'      => 'Contact Us',
                'footer_phone'              => '+88 01988-000800-01',
                'footer_address'            => '69/1, Chandrashila Suvastu Tower, Suite #7-B, Panthapath, Dhaka-1205.',
                'footer_subscribe_title'    => 'Subscribe',
                'footer_subscribe_subtitle' => '<strong>Subscribe</strong> to our newsletter for essential news, exclusive offers, and insider insights!',
                'footer_nbr_logo'           => 'company/images/footer/images/national_board_of_revenue_bangladesh_webns_technology_ltd.png',
                'footer_nbr_url'            => 'https://nbr.gov.bd/nbr-enlisted/eng',
                'footer_basis_logo'         => 'company/images/footer/images/Basis.png',
                'footer_basis_url'          => 'https://basis.org.bd/company-profile/19-05-1023',
                'footer_copyright'          => '&copy; 2024 All Rights Reserved by <br> WEBNS Technology Ltd.',
            ]
        );

        HeaderFooterCms::clearCache();
    }
}
