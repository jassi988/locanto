<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = [
            ['name' => 'Afghanistan', 'iso_code' => 'AF', 'dial_code' => '+93', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Albania', 'iso_code' => 'AL', 'dial_code' => '+355', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Algeria', 'iso_code' => 'DZ', 'dial_code' => '+213', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Andorra', 'iso_code' => 'AD', 'dial_code' => '+376', 'digit_count' => 6, 'status' => 'active'],
            ['name' => 'Angola', 'iso_code' => 'AO', 'dial_code' => '+244', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Argentina', 'iso_code' => 'AR', 'dial_code' => '+54', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Armenia', 'iso_code' => 'AM', 'dial_code' => '+374', 'digit_count' => 8, 'status' => 'active'],
            ['name' => 'Australia', 'iso_code' => 'AU', 'dial_code' => '+61', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Austria', 'iso_code' => 'AT', 'dial_code' => '+43', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Azerbaijan', 'iso_code' => 'AZ', 'dial_code' => '+994', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Bahamas', 'iso_code' => 'BS', 'dial_code' => '+1242', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Bahrain', 'iso_code' => 'BH', 'dial_code' => '+973', 'digit_count' => 8, 'status' => 'active'],
            ['name' => 'Bangladesh', 'iso_code' => 'BD', 'dial_code' => '+880', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Belarus', 'iso_code' => 'BY', 'dial_code' => '+375', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Belgium', 'iso_code' => 'BE', 'dial_code' => '+32', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Brazil', 'iso_code' => 'BR', 'dial_code' => '+55', 'digit_count' => 11, 'status' => 'active'],
            ['name' => 'Canada', 'iso_code' => 'CA', 'dial_code' => '+1', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'China', 'iso_code' => 'CN', 'dial_code' => '+86', 'digit_count' => 11, 'status' => 'active'],
            ['name' => 'Denmark', 'iso_code' => 'DK', 'dial_code' => '+45', 'digit_count' => 8, 'status' => 'active'],
            ['name' => 'Egypt', 'iso_code' => 'EG', 'dial_code' => '+20', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'France', 'iso_code' => 'FR', 'dial_code' => '+33', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Germany', 'iso_code' => 'DE', 'dial_code' => '+49', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Greece', 'iso_code' => 'GR', 'dial_code' => '+30', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'India', 'iso_code' => 'IN', 'dial_code' => '+91', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Indonesia', 'iso_code' => 'ID', 'dial_code' => '+62', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Iran', 'iso_code' => 'IR', 'dial_code' => '+98', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Iraq', 'iso_code' => 'IQ', 'dial_code' => '+964', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Ireland', 'iso_code' => 'IE', 'dial_code' => '+353', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Israel', 'iso_code' => 'IL', 'dial_code' => '+972', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Italy', 'iso_code' => 'IT', 'dial_code' => '+39', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Japan', 'iso_code' => 'JP', 'dial_code' => '+81', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Jordan', 'iso_code' => 'JO', 'dial_code' => '+962', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Kenya', 'iso_code' => 'KE', 'dial_code' => '+254', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Kuwait', 'iso_code' => 'KW', 'dial_code' => '+965', 'digit_count' => 8, 'status' => 'active'],
            ['name' => 'Malaysia', 'iso_code' => 'MY', 'dial_code' => '+60', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Mexico', 'iso_code' => 'MX', 'dial_code' => '+52', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Netherlands', 'iso_code' => 'NL', 'dial_code' => '+31', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'New Zealand', 'iso_code' => 'NZ', 'dial_code' => '+64', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Nigeria', 'iso_code' => 'NG', 'dial_code' => '+234', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Norway', 'iso_code' => 'NO', 'dial_code' => '+47', 'digit_count' => 8, 'status' => 'active'],
            ['name' => 'Pakistan', 'iso_code' => 'PK', 'dial_code' => '+92', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Philippines', 'iso_code' => 'PH', 'dial_code' => '+63', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Poland', 'iso_code' => 'PL', 'dial_code' => '+48', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Portugal', 'iso_code' => 'PT', 'dial_code' => '+351', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Qatar', 'iso_code' => 'QA', 'dial_code' => '+974', 'digit_count' => 8, 'status' => 'active'],
            ['name' => 'Romania', 'iso_code' => 'RO', 'dial_code' => '+40', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Russia', 'iso_code' => 'RU', 'dial_code' => '+7', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Saudi Arabia', 'iso_code' => 'SA', 'dial_code' => '+966', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Singapore', 'iso_code' => 'SG', 'dial_code' => '+65', 'digit_count' => 8, 'status' => 'active'],
            ['name' => 'South Africa', 'iso_code' => 'ZA', 'dial_code' => '+27', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'South Korea', 'iso_code' => 'KR', 'dial_code' => '+82', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Spain', 'iso_code' => 'ES', 'dial_code' => '+34', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Sri Lanka', 'iso_code' => 'LK', 'dial_code' => '+94', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Sweden', 'iso_code' => 'SE', 'dial_code' => '+46', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Switzerland', 'iso_code' => 'CH', 'dial_code' => '+41', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Taiwan', 'iso_code' => 'TW', 'dial_code' => '+886', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Thailand', 'iso_code' => 'TH', 'dial_code' => '+66', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'Turkey', 'iso_code' => 'TR', 'dial_code' => '+90', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Ukraine', 'iso_code' => 'UA', 'dial_code' => '+380', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'United Arab Emirates', 'iso_code' => 'AE', 'dial_code' => '+971', 'digit_count' => 9, 'status' => 'active'],
            ['name' => 'United Kingdom', 'iso_code' => 'GB', 'dial_code' => '+44', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'United States', 'iso_code' => 'US', 'dial_code' => '+1', 'digit_count' => 10, 'status' => 'active'],
            ['name' => 'Vietnam', 'iso_code' => 'VN', 'dial_code' => '+84', 'digit_count' => 10, 'status' => 'active'],
        ];

        foreach ($countries as $data) {
            Country::updateOrCreate(['iso_code' => $data['iso_code']], $data);
        }
    }
}
