<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RestaurantReportGeneratorRecord;
use App\Models\RestaurantReportGeneratorParty;
use App\Models\RestaurantReportGeneratorCash;
use App\Models\RestaurantReportGeneratorCrew;
use App\Models\RestaurantReportGeneratorSupply;
use App\Models\RestaurantReportGeneratorDiary;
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
                'name' => 'Anchordesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8100000127',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@restaurant-report-generator.test'],
            [
                'name' => 'Hana Tran Anchordesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+81000001271',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@restaurant-report-generator.test'],
            [
                'name' => 'Kenji Nguyen Anchordesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+81000001272',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Anchordesk',
            'legal_name' => 'Anchordesk Restaurant Report Generator',
            'tagline' => 'Restaurant Report Generator in Osaka',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Japan',
            'city' => 'Osaka',
            'currency' => 'JPY',
            'address' => '227 Midosuji, Osaka, Japan',
            'timezone' => 'Asia/Tokyo',
            'locale' => 'ja_JP',
            'company_phone' => '+8100000127',
            'company_email' => 'hello@restaurant-report-generator.test',
            'whatsapp' => '8100000127',
            'service_area' => 'Osaka, Japan',
            'tax_name' => 'Consumption tax',
            'tax_rate' => '10',
            'invoice_prefix' => 'ANCH-0127',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RestaurantReportGeneratorRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Report Generator record 1 · Hana Tran Anchordesk · Anchordesk'],
            [
                'ticket_no' => 'Restaurant Report Generator record 1 · Hana Tran Anchordesk · Anchordesk',
                'table_code' => 'Osaka Table 1',
                'cover_count' => 39,
                'handler_name' => 'Hana Tran Anchordesk',
                'window_start' => '2026-12-20 08:15:00',
                'source_name' => 'Hana Tran Anchordesk'
            ]
        );
        RestaurantReportGeneratorRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Report Generator record 2 · Kenji Nguyen Anchordesk · Anchordesk'],
            [
                'ticket_no' => 'Restaurant Report Generator record 2 · Kenji Nguyen Anchordesk · Anchordesk',
                'table_code' => 'Osaka Table 2',
                'cover_count' => 44,
                'handler_name' => 'Kenji Nguyen Anchordesk',
                'window_start' => '2026-12-21 09:15:00',
                'source_name' => 'Kenji Nguyen Anchordesk'
            ]
        );
        RestaurantReportGeneratorRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Report Generator record 3 · Mei Tran Anchordesk · Anchordesk'],
            [
                'ticket_no' => 'Restaurant Report Generator record 3 · Mei Tran Anchordesk · Anchordesk',
                'table_code' => 'Osaka Table 3',
                'cover_count' => 49,
                'handler_name' => 'Mei Tran Anchordesk',
                'window_start' => '2026-12-22 10:15:00',
                'source_name' => 'Mei Tran Anchordesk'
            ]
        );
        RestaurantReportGeneratorRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Report Generator record 4 · Sora Nguyen Anchordesk · Anchordesk'],
            [
                'ticket_no' => 'Restaurant Report Generator record 4 · Sora Nguyen Anchordesk · Anchordesk',
                'table_code' => 'Osaka Table 4',
                'cover_count' => 54,
                'handler_name' => 'Sora Nguyen Anchordesk',
                'window_start' => '2026-12-23 11:15:00',
                'source_name' => 'Sora Nguyen Anchordesk'
            ]
        );
        RestaurantReportGeneratorParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Report Generator party 1 · Minh Tran Anchordesk · Anchordesk'],
            [
                'guest_name' => 'Restaurant Report Generator party 1 · Minh Tran Anchordesk · Anchordesk',
                'favourite_dish' => 'Osaka Favourite dish 1',
                'cover_count' => 39,
                'account_name' => 'Minh Tran Anchordesk',
                'open_balance' => 2464.00,
                'external_ref' => 'Osaka External reference 1'
            ]
        );
        RestaurantReportGeneratorParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Report Generator party 2 · Aya Nguyen Anchordesk · Anchordesk'],
            [
                'guest_name' => 'Restaurant Report Generator party 2 · Aya Nguyen Anchordesk · Anchordesk',
                'favourite_dish' => 'Osaka Favourite dish 2',
                'cover_count' => 44,
                'account_name' => 'Aya Nguyen Anchordesk',
                'open_balance' => 2488.00,
                'external_ref' => 'Osaka External reference 2'
            ]
        );
        RestaurantReportGeneratorParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Report Generator party 3 · Wei Tran Anchordesk · Anchordesk'],
            [
                'guest_name' => 'Restaurant Report Generator party 3 · Wei Tran Anchordesk · Anchordesk',
                'favourite_dish' => 'Osaka Favourite dish 3',
                'cover_count' => 49,
                'account_name' => 'Wei Tran Anchordesk',
                'open_balance' => 2512.00,
                'external_ref' => 'Osaka External reference 3'
            ]
        );
        RestaurantReportGeneratorParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Report Generator party 4 · Haruto Nguyen Anchordesk · Anchordesk'],
            [
                'guest_name' => 'Restaurant Report Generator party 4 · Haruto Nguyen Anchordesk · Anchordesk',
                'favourite_dish' => 'Osaka Favourite dish 4',
                'cover_count' => 54,
                'account_name' => 'Haruto Nguyen Anchordesk',
                'open_balance' => 2536.00,
                'external_ref' => 'Osaka External reference 4'
            ]
        );
        RestaurantReportGeneratorCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Report Generator cash 1 · Linh Tran Anchordesk · Anchordesk'],
            [
                'money_title' => 'Restaurant Report Generator cash 1 · Linh Tran Anchordesk · Anchordesk',
                'net_amount' => 2475.00,
                'paid_amount' => 2475.00,
                'chase_on' => '2026-12-20',
                'approved_flag' => true,
                'money_note' => 'Restaurant Report Generator cash 1 · Linh Tran Anchordesk · Anchordesk is a restaurant row for Anchordesk in Osaka, Japan. The amount on this row is 2475.00 JPY. It belongs on the Money · Anchordesk book and is not reused by another application.'
            ]
        );
        RestaurantReportGeneratorCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Report Generator cash 2 · Jiwoo Nguyen Anchordesk · Anchordesk'],
            [
                'money_title' => 'Restaurant Report Generator cash 2 · Jiwoo Nguyen Anchordesk · Anchordesk',
                'net_amount' => 2499.00,
                'paid_amount' => 2499.00,
                'chase_on' => '2026-12-21',
                'approved_flag' => false,
                'money_note' => 'Restaurant Report Generator cash 2 · Jiwoo Nguyen Anchordesk · Anchordesk is a restaurant row for Anchordesk in Osaka, Japan. The amount on this row is 2499.00 JPY. It belongs on the Money · Anchordesk book and is not reused by another application.'
            ]
        );
        RestaurantReportGeneratorCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Report Generator cash 3 · An Tran Anchordesk · Anchordesk'],
            [
                'money_title' => 'Restaurant Report Generator cash 3 · An Tran Anchordesk · Anchordesk',
                'net_amount' => 2523.00,
                'paid_amount' => 2523.00,
                'chase_on' => '2026-12-22',
                'approved_flag' => true,
                'money_note' => 'Restaurant Report Generator cash 3 · An Tran Anchordesk · Anchordesk is a restaurant row for Anchordesk in Osaka, Japan. The amount on this row is 2523.00 JPY. It belongs on the Money · Anchordesk book and is not reused by another application.'
            ]
        );
        RestaurantReportGeneratorCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Report Generator cash 4 · Riku Nguyen Anchordesk · Anchordesk'],
            [
                'money_title' => 'Restaurant Report Generator cash 4 · Riku Nguyen Anchordesk · Anchordesk',
                'net_amount' => 2547.00,
                'paid_amount' => 2547.00,
                'chase_on' => '2026-12-23',
                'approved_flag' => false,
                'money_note' => 'Restaurant Report Generator cash 4 · Riku Nguyen Anchordesk · Anchordesk is a restaurant row for Anchordesk in Osaka, Japan. The amount on this row is 2547.00 JPY. It belongs on the Money · Anchordesk book and is not reused by another application.'
            ]
        );
        RestaurantReportGeneratorCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Report Generator crew 1 · Hana Tran Anchordesk · Anchordesk'],
            [
                'crew_name' => 'Restaurant Report Generator crew 1 · Hana Tran Anchordesk · Anchordesk',
                'phone_no' => 'Osaka Phone 1',
                'review_on' => '2026-12-20',
                'crew_note' => 'Restaurant Report Generator crew 1 · Hana Tran Anchordesk · Anchordesk is a restaurant row for Anchordesk in Osaka, Japan. The amount on this row is 2486.00 JPY. It belongs on the Crew · Osaka book and is not reused by another application.',
                'emergency_name' => 'Hana Tran Anchordesk',
                'language_name' => 'Hana Tran Anchordesk'
            ]
        );
        RestaurantReportGeneratorCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Report Generator crew 2 · Kenji Nguyen Anchordesk · Anchordesk'],
            [
                'crew_name' => 'Restaurant Report Generator crew 2 · Kenji Nguyen Anchordesk · Anchordesk',
                'phone_no' => 'Osaka Phone 2',
                'review_on' => '2026-12-21',
                'crew_note' => 'Restaurant Report Generator crew 2 · Kenji Nguyen Anchordesk · Anchordesk is a restaurant row for Anchordesk in Osaka, Japan. The amount on this row is 2510.00 JPY. It belongs on the Crew · Osaka book and is not reused by another application.',
                'emergency_name' => 'Kenji Nguyen Anchordesk',
                'language_name' => 'Kenji Nguyen Anchordesk'
            ]
        );
        RestaurantReportGeneratorCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Report Generator crew 3 · Mei Tran Anchordesk · Anchordesk'],
            [
                'crew_name' => 'Restaurant Report Generator crew 3 · Mei Tran Anchordesk · Anchordesk',
                'phone_no' => 'Osaka Phone 3',
                'review_on' => '2026-12-22',
                'crew_note' => 'Restaurant Report Generator crew 3 · Mei Tran Anchordesk · Anchordesk is a restaurant row for Anchordesk in Osaka, Japan. The amount on this row is 2534.00 JPY. It belongs on the Crew · Osaka book and is not reused by another application.',
                'emergency_name' => 'Mei Tran Anchordesk',
                'language_name' => 'Mei Tran Anchordesk'
            ]
        );
        RestaurantReportGeneratorCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Report Generator crew 4 · Sora Nguyen Anchordesk · Anchordesk'],
            [
                'crew_name' => 'Restaurant Report Generator crew 4 · Sora Nguyen Anchordesk · Anchordesk',
                'phone_no' => 'Osaka Phone 4',
                'review_on' => '2026-12-23',
                'crew_note' => 'Restaurant Report Generator crew 4 · Sora Nguyen Anchordesk · Anchordesk is a restaurant row for Anchordesk in Osaka, Japan. The amount on this row is 2558.00 JPY. It belongs on the Crew · Osaka book and is not reused by another application.',
                'emergency_name' => 'Sora Nguyen Anchordesk',
                'language_name' => 'Sora Nguyen Anchordesk'
            ]
        );
        RestaurantReportGeneratorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Report Generator supply 1 · Minh Tran Anchordesk · Anchordesk'],
            [
                'supplier_name' => 'Restaurant Report Generator supply 1 · Minh Tran Anchordesk · Anchordesk',
                'lead_days' => 39,
                'preferred' => true,
                'contract_until' => '2026-12-20',
                'warehouse_name' => 'Minh Tran Anchordesk',
                'tax_number' => 'Osaka Tax number 1'
            ]
        );
        RestaurantReportGeneratorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Report Generator supply 2 · Aya Nguyen Anchordesk · Anchordesk'],
            [
                'supplier_name' => 'Restaurant Report Generator supply 2 · Aya Nguyen Anchordesk · Anchordesk',
                'lead_days' => 44,
                'preferred' => false,
                'contract_until' => '2026-12-21',
                'warehouse_name' => 'Aya Nguyen Anchordesk',
                'tax_number' => 'Osaka Tax number 2'
            ]
        );
        RestaurantReportGeneratorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Report Generator supply 3 · Wei Tran Anchordesk · Anchordesk'],
            [
                'supplier_name' => 'Restaurant Report Generator supply 3 · Wei Tran Anchordesk · Anchordesk',
                'lead_days' => 49,
                'preferred' => true,
                'contract_until' => '2026-12-22',
                'warehouse_name' => 'Wei Tran Anchordesk',
                'tax_number' => 'Osaka Tax number 3'
            ]
        );
        RestaurantReportGeneratorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Report Generator supply 4 · Haruto Nguyen Anchordesk · Anchordesk'],
            [
                'supplier_name' => 'Restaurant Report Generator supply 4 · Haruto Nguyen Anchordesk · Anchordesk',
                'lead_days' => 54,
                'preferred' => false,
                'contract_until' => '2026-12-23',
                'warehouse_name' => 'Haruto Nguyen Anchordesk',
                'tax_number' => 'Osaka Tax number 4'
            ]
        );
        RestaurantReportGeneratorDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Report Generator diary 1 · Linh Tran Anchordesk · Anchordesk'],
            [
                'entry_title' => 'Restaurant Report Generator diary 1 · Linh Tran Anchordesk · Anchordesk',
                'closed_flag' => true,
                'entry_body' => 'Restaurant Report Generator diary 1 · Linh Tran Anchordesk · Anchordesk is a restaurant row for Anchordesk in Osaka, Japan. The amount on this row is 2508.00 JPY. It belongs on the Diary · Anchordesk book and is not reused by another application.',
                'minutes_spent' => 39,
                'cost_impact' => 2508.00,
                'public_flag' => true
            ]
        );
        RestaurantReportGeneratorDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Report Generator diary 2 · Jiwoo Nguyen Anchordesk · Anchordesk'],
            [
                'entry_title' => 'Restaurant Report Generator diary 2 · Jiwoo Nguyen Anchordesk · Anchordesk',
                'closed_flag' => false,
                'entry_body' => 'Restaurant Report Generator diary 2 · Jiwoo Nguyen Anchordesk · Anchordesk is a restaurant row for Anchordesk in Osaka, Japan. The amount on this row is 2532.00 JPY. It belongs on the Diary · Anchordesk book and is not reused by another application.',
                'minutes_spent' => 44,
                'cost_impact' => 2532.00,
                'public_flag' => false
            ]
        );
        RestaurantReportGeneratorDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Report Generator diary 3 · An Tran Anchordesk · Anchordesk'],
            [
                'entry_title' => 'Restaurant Report Generator diary 3 · An Tran Anchordesk · Anchordesk',
                'closed_flag' => true,
                'entry_body' => 'Restaurant Report Generator diary 3 · An Tran Anchordesk · Anchordesk is a restaurant row for Anchordesk in Osaka, Japan. The amount on this row is 2556.00 JPY. It belongs on the Diary · Anchordesk book and is not reused by another application.',
                'minutes_spent' => 49,
                'cost_impact' => 2556.00,
                'public_flag' => true
            ]
        );
        RestaurantReportGeneratorDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Report Generator diary 4 · Riku Nguyen Anchordesk · Anchordesk'],
            [
                'entry_title' => 'Restaurant Report Generator diary 4 · Riku Nguyen Anchordesk · Anchordesk',
                'closed_flag' => false,
                'entry_body' => 'Restaurant Report Generator diary 4 · Riku Nguyen Anchordesk · Anchordesk is a restaurant row for Anchordesk in Osaka, Japan. The amount on this row is 2580.00 JPY. It belongs on the Diary · Anchordesk book and is not reused by another application.',
                'minutes_spent' => 54,
                'cost_impact' => 2580.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'restaurant-report-generator-open'],
            [
                'title' => 'How Anchordesk opens Restaurant Report Generator',
                'excerpt' => 'Anchordesk\'s Restaurant Report Generator is the restaurant record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Anchordesk in Osaka runs Restaurant Report Generator from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'restaurant-report-generator-monday'],
            [
                'title' => 'Restaurant Report Generator Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Restaurant Report Generator, then Money · Anchordesk, then Diary · Anchordesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
