<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClinicGrowthDashboardRecord;
use App\Models\ClinicGrowthDashboardParty;
use App\Models\ClinicGrowthDashboardCash;
use App\Models\ClinicGrowthDashboardCrew;
use App\Models\ClinicGrowthDashboardSupply;
use App\Models\ClinicGrowthDashboardDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Riverandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8100000311',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clinic-growth-dashboard.test'],
            [
                'name' => 'Hana Sato Riverandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+81000003111',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@clinic-growth-dashboard.test'],
            [
                'name' => 'Kenji Suzuki Riverandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+81000003112',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Riverandco',
            'legal_name' => 'Riverandco Clinic Growth Dashboard',
            'tagline' => 'Clinic Growth Dashboard in Osaka',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Japan',
            'city' => 'Osaka',
            'currency' => 'JPY',
            'address' => '411 Midosuji, Osaka, Japan',
            'timezone' => 'Asia/Tokyo',
            'locale' => 'ja_JP',
            'company_phone' => '+8100000311',
            'company_email' => 'hello@clinic-growth-dashboard.test',
            'whatsapp' => '8100000311',
            'service_area' => 'Osaka, Japan',
            'tax_name' => 'Consumption tax',
            'tax_rate' => '10',
            'invoice_prefix' => 'RIVE-0311',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClinicGrowthDashboardRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Growth Dashboard record 1 · Hana Sato Riverandco · Riverandco'],
            [
                'chart_no' => 'Clinic Growth Dashboard record 1 · Hana Sato Riverandco · Riverandco',
                'clinician_name' => 'Hana Sato Riverandco',
                'fee_amount' => 1149.00,
                'owner_name' => 'Hana Sato Riverandco',
                'external_ref' => 'Osaka External reference 1',
                'renewal_on' => '2026-12-15'
            ]
        );
        ClinicGrowthDashboardRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Growth Dashboard record 2 · Kenji Suzuki Riverandco · Riverandco'],
            [
                'chart_no' => 'Clinic Growth Dashboard record 2 · Kenji Suzuki Riverandco · Riverandco',
                'clinician_name' => 'Kenji Suzuki Riverandco',
                'fee_amount' => 1173.00,
                'owner_name' => 'Kenji Suzuki Riverandco',
                'external_ref' => 'Osaka External reference 2',
                'renewal_on' => '2026-12-16'
            ]
        );
        ClinicGrowthDashboardRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Growth Dashboard record 3 · Mei Sato Riverandco · Riverandco'],
            [
                'chart_no' => 'Clinic Growth Dashboard record 3 · Mei Sato Riverandco · Riverandco',
                'clinician_name' => 'Mei Sato Riverandco',
                'fee_amount' => 1197.00,
                'owner_name' => 'Mei Sato Riverandco',
                'external_ref' => 'Osaka External reference 3',
                'renewal_on' => '2026-12-17'
            ]
        );
        ClinicGrowthDashboardRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Growth Dashboard record 4 · Sora Suzuki Riverandco · Riverandco'],
            [
                'chart_no' => 'Clinic Growth Dashboard record 4 · Sora Suzuki Riverandco · Riverandco',
                'clinician_name' => 'Sora Suzuki Riverandco',
                'fee_amount' => 1221.00,
                'owner_name' => 'Sora Suzuki Riverandco',
                'external_ref' => 'Osaka External reference 4',
                'renewal_on' => '2026-12-18'
            ]
        );
        ClinicGrowthDashboardParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Growth Dashboard party 1 · Minh Sato Riverandco · Riverandco'],
            [
                'patient_name' => 'Clinic Growth Dashboard party 1 · Minh Sato Riverandco · Riverandco',
                'chart_no' => 'Osaka Chart 1',
                'visit_count' => 43,
                'next_visit' => '2026-12-15',
                'consent_on_file' => true,
                'since_on' => '2026-12-15'
            ]
        );
        ClinicGrowthDashboardParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Growth Dashboard party 2 · Aya Suzuki Riverandco · Riverandco'],
            [
                'patient_name' => 'Clinic Growth Dashboard party 2 · Aya Suzuki Riverandco · Riverandco',
                'chart_no' => 'Osaka Chart 2',
                'visit_count' => 48,
                'next_visit' => '2026-12-16',
                'consent_on_file' => false,
                'since_on' => '2026-12-16'
            ]
        );
        ClinicGrowthDashboardParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Growth Dashboard party 3 · Wei Sato Riverandco · Riverandco'],
            [
                'patient_name' => 'Clinic Growth Dashboard party 3 · Wei Sato Riverandco · Riverandco',
                'chart_no' => 'Osaka Chart 3',
                'visit_count' => 53,
                'next_visit' => '2026-12-17',
                'consent_on_file' => true,
                'since_on' => '2026-12-17'
            ]
        );
        ClinicGrowthDashboardParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Growth Dashboard party 4 · Haruto Suzuki Riverandco · Riverandco'],
            [
                'patient_name' => 'Clinic Growth Dashboard party 4 · Haruto Suzuki Riverandco · Riverandco',
                'chart_no' => 'Osaka Chart 4',
                'visit_count' => 58,
                'next_visit' => '2026-12-18',
                'consent_on_file' => false,
                'since_on' => '2026-12-18'
            ]
        );
        ClinicGrowthDashboardCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic Growth Dashboard cash 1 · Linh Sato Riverandco · Riverandco'],
            [
                'currency_code' => 'Clinic Growth Dashboard cash 1 · Linh Sato Riverandco · Riverandco',
                'money_note' => 'Clinic Growth Dashboard cash 1 · Linh Sato Riverandco · Riverandco is a healthcare row for Riverandco in Osaka, Japan. The amount on this row is 1171.00 JPY. It belongs on the Money · Riverandco book and is not reused by another application.',
                'issued_on' => '2026-12-15',
                'net_amount' => 1171.00,
                'tax_amount' => 1171.00,
                'paid_amount' => 1171.00
            ]
        );
        ClinicGrowthDashboardCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic Growth Dashboard cash 2 · Jiwoo Suzuki Riverandco · Riverandco'],
            [
                'currency_code' => 'Clinic Growth Dashboard cash 2 · Jiwoo Suzuki Riverandco · Riverandco',
                'money_note' => 'Clinic Growth Dashboard cash 2 · Jiwoo Suzuki Riverandco · Riverandco is a healthcare row for Riverandco in Osaka, Japan. The amount on this row is 1195.00 JPY. It belongs on the Money · Riverandco book and is not reused by another application.',
                'issued_on' => '2026-12-16',
                'net_amount' => 1195.00,
                'tax_amount' => 1195.00,
                'paid_amount' => 1195.00
            ]
        );
        ClinicGrowthDashboardCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic Growth Dashboard cash 3 · An Sato Riverandco · Riverandco'],
            [
                'currency_code' => 'Clinic Growth Dashboard cash 3 · An Sato Riverandco · Riverandco',
                'money_note' => 'Clinic Growth Dashboard cash 3 · An Sato Riverandco · Riverandco is a healthcare row for Riverandco in Osaka, Japan. The amount on this row is 1219.00 JPY. It belongs on the Money · Riverandco book and is not reused by another application.',
                'issued_on' => '2026-12-17',
                'net_amount' => 1219.00,
                'tax_amount' => 1219.00,
                'paid_amount' => 1219.00
            ]
        );
        ClinicGrowthDashboardCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic Growth Dashboard cash 4 · Riku Suzuki Riverandco · Riverandco'],
            [
                'currency_code' => 'Clinic Growth Dashboard cash 4 · Riku Suzuki Riverandco · Riverandco',
                'money_note' => 'Clinic Growth Dashboard cash 4 · Riku Suzuki Riverandco · Riverandco is a healthcare row for Riverandco in Osaka, Japan. The amount on this row is 1243.00 JPY. It belongs on the Money · Riverandco book and is not reused by another application.',
                'issued_on' => '2026-12-18',
                'net_amount' => 1243.00,
                'tax_amount' => 1243.00,
                'paid_amount' => 1243.00
            ]
        );
        ClinicGrowthDashboardCrew::query()->updateOrCreate(
            ['phone_no' => 'Clinic Growth Dashboard crew 1 · Hana Sato Riverandco · Riverandco'],
            [
                'phone_no' => 'Clinic Growth Dashboard crew 1 · Hana Sato Riverandco · Riverandco',
                'hours_week' => 43,
                'station_name' => 'Hana Sato Riverandco',
                'badge_code' => 'Osaka Badge 1',
                'crew_note' => 'Clinic Growth Dashboard crew 1 · Hana Sato Riverandco · Riverandco is a healthcare row for Riverandco in Osaka, Japan. The amount on this row is 1182.00 JPY. It belongs on the Crew · Osaka book and is not reused by another application.',
                'shift_name' => 'open'
            ]
        );
        ClinicGrowthDashboardCrew::query()->updateOrCreate(
            ['phone_no' => 'Clinic Growth Dashboard crew 2 · Kenji Suzuki Riverandco · Riverandco'],
            [
                'phone_no' => 'Clinic Growth Dashboard crew 2 · Kenji Suzuki Riverandco · Riverandco',
                'hours_week' => 48,
                'station_name' => 'Kenji Suzuki Riverandco',
                'badge_code' => 'Osaka Badge 2',
                'crew_note' => 'Clinic Growth Dashboard crew 2 · Kenji Suzuki Riverandco · Riverandco is a healthcare row for Riverandco in Osaka, Japan. The amount on this row is 1206.00 JPY. It belongs on the Crew · Osaka book and is not reused by another application.',
                'shift_name' => 'mid'
            ]
        );
        ClinicGrowthDashboardCrew::query()->updateOrCreate(
            ['phone_no' => 'Clinic Growth Dashboard crew 3 · Mei Sato Riverandco · Riverandco'],
            [
                'phone_no' => 'Clinic Growth Dashboard crew 3 · Mei Sato Riverandco · Riverandco',
                'hours_week' => 53,
                'station_name' => 'Mei Sato Riverandco',
                'badge_code' => 'Osaka Badge 3',
                'crew_note' => 'Clinic Growth Dashboard crew 3 · Mei Sato Riverandco · Riverandco is a healthcare row for Riverandco in Osaka, Japan. The amount on this row is 1230.00 JPY. It belongs on the Crew · Osaka book and is not reused by another application.',
                'shift_name' => 'close'
            ]
        );
        ClinicGrowthDashboardCrew::query()->updateOrCreate(
            ['phone_no' => 'Clinic Growth Dashboard crew 4 · Sora Suzuki Riverandco · Riverandco'],
            [
                'phone_no' => 'Clinic Growth Dashboard crew 4 · Sora Suzuki Riverandco · Riverandco',
                'hours_week' => 58,
                'station_name' => 'Sora Suzuki Riverandco',
                'badge_code' => 'Osaka Badge 4',
                'crew_note' => 'Clinic Growth Dashboard crew 4 · Sora Suzuki Riverandco · Riverandco is a healthcare row for Riverandco in Osaka, Japan. The amount on this row is 1254.00 JPY. It belongs on the Crew · Osaka book and is not reused by another application.',
                'shift_name' => 'night'
            ]
        );
        ClinicGrowthDashboardSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Growth Dashboard supply 1 · Minh Sato Riverandco · Riverandco'],
            [
                'sku_code' => 'Clinic Growth Dashboard supply 1 · Minh Sato Riverandco · Riverandco',
                'last_cost' => 1193.00,
                'contact_name' => 'Minh Sato Riverandco',
                'supply_note' => 'Clinic Growth Dashboard supply 1 · Minh Sato Riverandco · Riverandco is a healthcare row for Riverandco in Osaka, Japan. The amount on this row is 1193.00 JPY. It belongs on the Suppliers · Clinic Growth Dashboard book and is not reused by another application.',
                'tax_number' => 'Osaka Tax number 1',
                'currency_code' => 'Osaka Currency 1'
            ]
        );
        ClinicGrowthDashboardSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Growth Dashboard supply 2 · Aya Suzuki Riverandco · Riverandco'],
            [
                'sku_code' => 'Clinic Growth Dashboard supply 2 · Aya Suzuki Riverandco · Riverandco',
                'last_cost' => 1217.00,
                'contact_name' => 'Aya Suzuki Riverandco',
                'supply_note' => 'Clinic Growth Dashboard supply 2 · Aya Suzuki Riverandco · Riverandco is a healthcare row for Riverandco in Osaka, Japan. The amount on this row is 1217.00 JPY. It belongs on the Suppliers · Clinic Growth Dashboard book and is not reused by another application.',
                'tax_number' => 'Osaka Tax number 2',
                'currency_code' => 'Osaka Currency 2'
            ]
        );
        ClinicGrowthDashboardSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Growth Dashboard supply 3 · Wei Sato Riverandco · Riverandco'],
            [
                'sku_code' => 'Clinic Growth Dashboard supply 3 · Wei Sato Riverandco · Riverandco',
                'last_cost' => 1241.00,
                'contact_name' => 'Wei Sato Riverandco',
                'supply_note' => 'Clinic Growth Dashboard supply 3 · Wei Sato Riverandco · Riverandco is a healthcare row for Riverandco in Osaka, Japan. The amount on this row is 1241.00 JPY. It belongs on the Suppliers · Clinic Growth Dashboard book and is not reused by another application.',
                'tax_number' => 'Osaka Tax number 3',
                'currency_code' => 'Osaka Currency 3'
            ]
        );
        ClinicGrowthDashboardSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Growth Dashboard supply 4 · Haruto Suzuki Riverandco · Riverandco'],
            [
                'sku_code' => 'Clinic Growth Dashboard supply 4 · Haruto Suzuki Riverandco · Riverandco',
                'last_cost' => 1265.00,
                'contact_name' => 'Haruto Suzuki Riverandco',
                'supply_note' => 'Clinic Growth Dashboard supply 4 · Haruto Suzuki Riverandco · Riverandco is a healthcare row for Riverandco in Osaka, Japan. The amount on this row is 1265.00 JPY. It belongs on the Suppliers · Clinic Growth Dashboard book and is not reused by another application.',
                'tax_number' => 'Osaka Tax number 4',
                'currency_code' => 'Osaka Currency 4'
            ]
        );
        ClinicGrowthDashboardDiary::query()->updateOrCreate(
            ['next_step' => 'Clinic Growth Dashboard diary 1 · Linh Sato Riverandco · Riverandco'],
            [
                'next_step' => 'Clinic Growth Dashboard diary 1 · Linh Sato Riverandco · Riverandco',
                'happened_at' => '2026-12-15 08:15:00',
                'follow_up_on' => '2026-12-15',
                'entry_body' => 'Clinic Growth Dashboard diary 1 · Linh Sato Riverandco · Riverandco is a healthcare row for Riverandco in Osaka, Japan. The amount on this row is 1204.00 JPY. It belongs on the Diary · Riverandco book and is not reused by another application.',
                'severity' => 'info',
                'public_flag' => true
            ]
        );
        ClinicGrowthDashboardDiary::query()->updateOrCreate(
            ['next_step' => 'Clinic Growth Dashboard diary 2 · Jiwoo Suzuki Riverandco · Riverandco'],
            [
                'next_step' => 'Clinic Growth Dashboard diary 2 · Jiwoo Suzuki Riverandco · Riverandco',
                'happened_at' => '2026-12-16 09:15:00',
                'follow_up_on' => '2026-12-16',
                'entry_body' => 'Clinic Growth Dashboard diary 2 · Jiwoo Suzuki Riverandco · Riverandco is a healthcare row for Riverandco in Osaka, Japan. The amount on this row is 1228.00 JPY. It belongs on the Diary · Riverandco book and is not reused by another application.',
                'severity' => 'watch',
                'public_flag' => false
            ]
        );
        ClinicGrowthDashboardDiary::query()->updateOrCreate(
            ['next_step' => 'Clinic Growth Dashboard diary 3 · An Sato Riverandco · Riverandco'],
            [
                'next_step' => 'Clinic Growth Dashboard diary 3 · An Sato Riverandco · Riverandco',
                'happened_at' => '2026-12-17 10:15:00',
                'follow_up_on' => '2026-12-17',
                'entry_body' => 'Clinic Growth Dashboard diary 3 · An Sato Riverandco · Riverandco is a healthcare row for Riverandco in Osaka, Japan. The amount on this row is 1252.00 JPY. It belongs on the Diary · Riverandco book and is not reused by another application.',
                'severity' => 'act',
                'public_flag' => true
            ]
        );
        ClinicGrowthDashboardDiary::query()->updateOrCreate(
            ['next_step' => 'Clinic Growth Dashboard diary 4 · Riku Suzuki Riverandco · Riverandco'],
            [
                'next_step' => 'Clinic Growth Dashboard diary 4 · Riku Suzuki Riverandco · Riverandco',
                'happened_at' => '2026-12-18 11:15:00',
                'follow_up_on' => '2026-12-18',
                'entry_body' => 'Clinic Growth Dashboard diary 4 · Riku Suzuki Riverandco · Riverandco is a healthcare row for Riverandco in Osaka, Japan. The amount on this row is 1276.00 JPY. It belongs on the Diary · Riverandco book and is not reused by another application.',
                'severity' => 'stop',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'clinic-growth-dashboard-open'],
            [
                'title' => 'How Riverandco opens Clinic Growth Dashboard',
                'excerpt' => 'Riverandco\'s Clinic Growth Dashboard is the healthcare record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Riverandco in Osaka runs Clinic Growth Dashboard from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'clinic-growth-dashboard-monday'],
            [
                'title' => 'Clinic Growth Dashboard Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Clinic Growth Dashboard, then Money · Riverandco, then Diary · Riverandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
