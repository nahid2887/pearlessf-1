<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            // Manufacturing Companies
            [
                'name' => 'SteelTech Industries',
                'house' => '123, Industrial Area',
                'city' => 'Dhaka',
                'zip_code' => '1200',
                'contact_primary' => '+880 1712345678',
                'contact_alternative' => '+880 1812345678',
                'email_primary' => 'info@steeltech.com',
                'email_alternative' => 'support@steeltech.com',
            ],
            [
                'name' => 'Bengal Electronics Ltd',
                'house' => '45, Electronics Complex',
                'city' => 'Gazipur',
                'zip_code' => '1702',
                'contact_primary' => '+880 1723456789',
                'contact_alternative' => '+880 1823456789',
                'email_primary' => 'contact@bengalelectronics.com',
                'email_alternative' => 'sales@bengalelectronics.com',
            ],
            [
                'name' => 'PharmaCare Solutions',
                'house' => '78, Pharmaceutical Zone',
                'city' => 'Chittagong',
                'zip_code' => '4000',
                'contact_primary' => '+880 1734567890',
                'contact_alternative' => '+880 1834567890',
                'email_primary' => 'info@pharmacare.com',
                'email_alternative' => 'support@pharmacare.com',
            ],

            // Textile & Garments
            [
                'name' => 'Delta Garments Ltd',
                'house' => '56, Garments Village',
                'city' => 'Savar',
                'zip_code' => '1340',
                'contact_primary' => '+880 1745678901',
                'contact_alternative' => '+880 1845678901',
                'email_primary' => 'info@deltagarments.com',
                'email_alternative' => 'orders@deltagarments.com',
            ],
            [
                'name' => 'Royal Textile Mills',
                'house' => '89, Textile Road',
                'city' => 'Narayanganj',
                'zip_code' => '1400',
                'contact_primary' => '+880 1756789012',
                'contact_alternative' => '+880 1856789012',
                'email_primary' => 'contact@royaltextile.com',
                'email_alternative' => 'export@royaltextile.com',
            ],

            // IT & Software
            [
                'name' => 'TechSoft Solutions',
                'house' => '10th Floor, IT Park',
                'city' => 'Dhaka',
                'zip_code' => '1212',
                'contact_primary' => '+880 1767890123',
                'contact_alternative' => '+880 1867890123',
                'email_primary' => 'info@techsoft.com',
                'email_alternative' => 'support@techsoft.com',
            ],
            [
                'name' => 'Innovative Systems Ltd',
                'house' => '22, Software Technology Park',
                'city' => 'Jessore',
                'zip_code' => '7400',
                'contact_primary' => '+880 1778901234',
                'contact_alternative' => '+880 1878901234',
                'email_primary' => 'contact@innovativesystems.com',
                'email_alternative' => 'hr@innovativesystems.com',
            ],

            // Construction & Real Estate
            [
                'name' => 'Modern Construction Ltd',
                'house' => '150, Real Estate Area',
                'city' => 'Dhaka',
                'zip_code' => '1215',
                'contact_primary' => '+880 1789012345',
                'contact_alternative' => '+880 1889012345',
                'email_primary' => 'info@modernconstruction.com',
                'email_alternative' => 'projects@modernconstruction.com',
            ],
            [
                'name' => 'Urban Developers',
                'house' => '34, Housing Complex',
                'city' => 'Chittagong',
                'zip_code' => '4100',
                'contact_primary' => '+880 1790123456',
                'contact_alternative' => '+880 1890123456',
                'email_primary' => 'contact@urbandevelopers.com',
                'email_alternative' => 'sales@urbandevelopers.com',
            ],

            // Trading Companies
            [
                'name' => 'Global Trade International',
                'house' => '67, Commercial Area',
                'city' => 'Dhaka',
                'zip_code' => '1229',
                'contact_primary' => '+880 1801234567',
                'contact_alternative' => '+880 1901234567',
                'email_primary' => 'info@globaltrade.com',
                'email_alternative' => 'import@globaltrade.com',
            ],
            [
                'name' => 'United Traders Ltd',
                'house' => '23, Business District',
                'city' => 'Khulna',
                'zip_code' => '9100',
                'contact_primary' => '+880 1812345678',
                'contact_alternative' => '+880 1912345678',
                'email_primary' => 'contact@unitedtraders.com',
                'email_alternative' => 'sales@unitedtraders.com',
            ],

            // Food & Beverage
            [
                'name' => 'Taste of Bengal Foods',
                'house' => '89, Food Industrial Park',
                'city' => 'Gazipur',
                'zip_code' => '1704',
                'contact_primary' => '+880 1823456789',
                'contact_alternative' => '+880 1923456789',
                'email_primary' => 'info@tasteofbengal.com',
                'email_alternative' => 'orders@tasteofbengal.com',
            ],
            [
                'name' => 'Beverage International',
                'house' => '12, Drink Zone',
                'city' => 'Dhaka',
                'zip_code' => '1213',
                'contact_primary' => '+880 1834567890',
                'contact_alternative' => '+880 1934567890',
                'email_primary' => 'contact@beverageintl.com',
                'email_alternative' => 'export@beverageintl.com',
            ],

            // Logistics & Transport
            [
                'name' => 'Express Logistics Ltd',
                'house' => '45, Cargo Village',
                'city' => 'Chittagong',
                'zip_code' => '4200',
                'contact_primary' => '+880 1845678901',
                'contact_alternative' => '+880 1945678901',
                'email_primary' => 'info@expresslogistics.com',
                'email_alternative' => 'tracking@expresslogistics.com',
            ],
            [
                'name' => 'Speed Cargo Services',
                'house' => '78, Transport Hub',
                'city' => 'Dhaka',
                'zip_code' => '1206',
                'contact_primary' => '+880 1856789012',
                'contact_alternative' => '+880 1956789012',
                'email_primary' => 'contact@speedcargo.com',
                'email_alternative' => 'dispatch@speedcargo.com',
            ],

            // Healthcare
            [
                'name' => 'MediLife Hospital',
                'house' => '34, Health City',
                'city' => 'Dhaka',
                'zip_code' => '1216',
                'contact_primary' => '+880 1867890123',
                'contact_alternative' => '+880 1967890123',
                'email_primary' => 'info@medilife.com',
                'email_alternative' => 'appointment@medilife.com',
            ],
            [
                'name' => 'HealthFirst Diagnostics',
                'house' => '56, Medical Complex',
                'city' => 'Sylhet',
                'zip_code' => '3100',
                'contact_primary' => '+880 1878901234',
                'contact_alternative' => '+880 1978901234',
                'email_primary' => 'contact@healthfirst.com',
                'email_alternative' => 'lab@healthfirst.com',
            ],

            // Education
            [
                'name' => 'FutureTech Institute',
                'house' => '101, Education City',
                'city' => 'Dhaka',
                'zip_code' => '1229',
                'contact_primary' => '+880 1889012345',
                'contact_alternative' => '+880 1989012345',
                'email_primary' => 'info@futuretech.edu',
                'email_alternative' => 'admission@futuretech.edu',
            ],
            [
                'name' => 'Skill Development Center',
                'house' => '22, Training Hub',
                'city' => 'Rajshahi',
                'zip_code' => '6000',
                'contact_primary' => '+880 1890123456',
                'contact_alternative' => '+880 1990123456',
                'email_primary' => 'contact@skillcenter.com',
                'email_alternative' => 'courses@skillcenter.com',
            ],

            // Agriculture
            [
                'name' => 'Agro Bangla Ltd',
                'house' => '67, Agricultural Zone',
                'city' => 'Bogra',
                'zip_code' => '5800',
                'contact_primary' => '+880 1901234567',
                'contact_alternative' => '+880 2001234567',
                'email_primary' => 'info@agrobangla.com',
                'email_alternative' => 'sales@agrobangla.com',
            ],
            [
                'name' => 'Green Harvest Agro',
                'house' => '45, Farm Area',
                'city' => 'Dinajpur',
                'zip_code' => '5200',
                'contact_primary' => '+880 1912345678',
                'contact_alternative' => '+880 2012345678',
                'email_primary' => 'contact@greenharvest.com',
                'email_alternative' => 'products@greenharvest.com',
            ],
        ];

        foreach ($companies as $company) {
            Company::create($company);
        }

        // Generate 50 random companies using factory
        Company::factory()->count(50)->create();
    }
}
