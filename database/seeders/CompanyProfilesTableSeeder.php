<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CompanyProfile;

class CompanyProfilesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CompanyProfile::create([
            'company_name'     => 'Aamrapali Sweets & Restaurants',
            'company_email'    => 'aamrapali@gmail.com',
            'company_contact'  => '9800000000',
            'company_whatsapp'  => '1234567890',
            'company_address'  => 'A/1398, Sector-1, Gomti Nagar, Lucknow, 206016',
            'company_logo'     => '',
            'company_favicon'  => '',
            'facebook_link'    => '',
            'twitter_link'     => '',
            'linkedin_link'    => '',
            'instagram_link'   => '',
            'youtube_link'     => '',
        ]);
    }
}
