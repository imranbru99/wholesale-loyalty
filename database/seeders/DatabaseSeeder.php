<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WholesaleLoyaltyRecord;
use App\Models\WholesaleLoyaltyParty;
use App\Models\WholesaleLoyaltyCash;
use App\Models\WholesaleLoyaltyCrew;
use App\Models\WholesaleLoyaltySupply;
use App\Models\WholesaleLoyaltyDiary;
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
                'name' => 'Pioneerdock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+88600000820',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@wholesale-loyalty.test'],
            [
                'name' => 'Hana Pham Pioneerdock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+886000008201',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@wholesale-loyalty.test'],
            [
                'name' => 'Kenji Tan Pioneerdock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+886000008202',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pioneerdock',
            'legal_name' => 'Pioneerdock Wholesale Loyalty',
            'tagline' => 'Wholesale Loyalty in Taipei',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Taiwan',
            'city' => 'Taipei',
            'currency' => 'TWD',
            'address' => '920 Zhongxiao East Road, Taipei, Taiwan',
            'timezone' => 'Asia/Taipei',
            'locale' => 'zh_TW',
            'company_phone' => '+88600000820',
            'company_email' => 'hello@wholesale-loyalty.test',
            'whatsapp' => '88600000820',
            'service_area' => 'Taipei, Taiwan',
            'tax_name' => 'VAT',
            'tax_rate' => '5',
            'invoice_prefix' => 'PION-0820',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WholesaleLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'Wholesale Loyalty record 1 · Hana Pham Pioneerdock · Pioneerdock'],
            [
                'member_code' => 'Wholesale Loyalty record 1 · Hana Pham Pioneerdock · Pioneerdock',
                'points_balance' => 12,
                'last_visit_on' => '2026-12-11',
                'reference_code' => 'Taipei Reference 1',
                'balance_due' => 1220.00,
                'condition_note' => 'Wholesale Loyalty record 1 · Hana Pham Pioneerdock · Pioneerdock is a wholesale row for Pioneerdock in Taipei, Taiwan. The amount on this row is 1220.00 TWD. It belongs on the Wholesale Loyalty book and is not reused by another application.'
            ]
        );
        WholesaleLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'Wholesale Loyalty record 2 · Kenji Tan Pioneerdock · Pioneerdock'],
            [
                'member_code' => 'Wholesale Loyalty record 2 · Kenji Tan Pioneerdock · Pioneerdock',
                'points_balance' => 17,
                'last_visit_on' => '2026-12-12',
                'reference_code' => 'Taipei Reference 2',
                'balance_due' => 1244.00,
                'condition_note' => 'Wholesale Loyalty record 2 · Kenji Tan Pioneerdock · Pioneerdock is a wholesale row for Pioneerdock in Taipei, Taiwan. The amount on this row is 1244.00 TWD. It belongs on the Wholesale Loyalty book and is not reused by another application.'
            ]
        );
        WholesaleLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'Wholesale Loyalty record 3 · Mei Pham Pioneerdock · Pioneerdock'],
            [
                'member_code' => 'Wholesale Loyalty record 3 · Mei Pham Pioneerdock · Pioneerdock',
                'points_balance' => 22,
                'last_visit_on' => '2026-12-13',
                'reference_code' => 'Taipei Reference 3',
                'balance_due' => 1268.00,
                'condition_note' => 'Wholesale Loyalty record 3 · Mei Pham Pioneerdock · Pioneerdock is a wholesale row for Pioneerdock in Taipei, Taiwan. The amount on this row is 1268.00 TWD. It belongs on the Wholesale Loyalty book and is not reused by another application.'
            ]
        );
        WholesaleLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'Wholesale Loyalty record 4 · Sora Tan Pioneerdock · Pioneerdock'],
            [
                'member_code' => 'Wholesale Loyalty record 4 · Sora Tan Pioneerdock · Pioneerdock',
                'points_balance' => 27,
                'last_visit_on' => '2026-12-14',
                'reference_code' => 'Taipei Reference 4',
                'balance_due' => 1292.00,
                'condition_note' => 'Wholesale Loyalty record 4 · Sora Tan Pioneerdock · Pioneerdock is a wholesale row for Pioneerdock in Taipei, Taiwan. The amount on this row is 1292.00 TWD. It belongs on the Wholesale Loyalty book and is not reused by another application.'
            ]
        );
        WholesaleLoyaltyParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Loyalty party 1 · Minh Pham Pioneerdock · Pioneerdock'],
            [
                'account_name' => 'Wholesale Loyalty party 1 · Minh Pham Pioneerdock · Pioneerdock',
                'contact_name' => 'Minh Pham Pioneerdock',
                'location_name' => 'Minh Pham Pioneerdock',
                'money_amount' => 1231.00,
                'balance_due' => 1231.00,
                'sequence_no' => 12
            ]
        );
        WholesaleLoyaltyParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Loyalty party 2 · Aya Tan Pioneerdock · Pioneerdock'],
            [
                'account_name' => 'Wholesale Loyalty party 2 · Aya Tan Pioneerdock · Pioneerdock',
                'contact_name' => 'Aya Tan Pioneerdock',
                'location_name' => 'Aya Tan Pioneerdock',
                'money_amount' => 1255.00,
                'balance_due' => 1255.00,
                'sequence_no' => 17
            ]
        );
        WholesaleLoyaltyParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Loyalty party 3 · Wei Pham Pioneerdock · Pioneerdock'],
            [
                'account_name' => 'Wholesale Loyalty party 3 · Wei Pham Pioneerdock · Pioneerdock',
                'contact_name' => 'Wei Pham Pioneerdock',
                'location_name' => 'Wei Pham Pioneerdock',
                'money_amount' => 1279.00,
                'balance_due' => 1279.00,
                'sequence_no' => 22
            ]
        );
        WholesaleLoyaltyParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Loyalty party 4 · Haruto Tan Pioneerdock · Pioneerdock'],
            [
                'account_name' => 'Wholesale Loyalty party 4 · Haruto Tan Pioneerdock · Pioneerdock',
                'contact_name' => 'Haruto Tan Pioneerdock',
                'location_name' => 'Haruto Tan Pioneerdock',
                'money_amount' => 1303.00,
                'balance_due' => 1303.00,
                'sequence_no' => 27
            ]
        );
        WholesaleLoyaltyCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Loyalty cash 1 · Linh Pham Pioneerdock · Pioneerdock'],
            [
                'reference_code' => 'Wholesale Loyalty cash 1 · Linh Pham Pioneerdock · Pioneerdock',
                'currency_code' => 'Taipei Currency 1',
                'money_note' => 'Wholesale Loyalty cash 1 · Linh Pham Pioneerdock · Pioneerdock is a wholesale row for Pioneerdock in Taipei, Taiwan. The amount on this row is 1242.00 TWD. It belongs on the Money · Pioneerdock book and is not reused by another application.',
                'issued_on' => '2026-12-11',
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        WholesaleLoyaltyCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Loyalty cash 2 · Jiwoo Tan Pioneerdock · Pioneerdock'],
            [
                'reference_code' => 'Wholesale Loyalty cash 2 · Jiwoo Tan Pioneerdock · Pioneerdock',
                'currency_code' => 'Taipei Currency 2',
                'money_note' => 'Wholesale Loyalty cash 2 · Jiwoo Tan Pioneerdock · Pioneerdock is a wholesale row for Pioneerdock in Taipei, Taiwan. The amount on this row is 1266.00 TWD. It belongs on the Money · Pioneerdock book and is not reused by another application.',
                'issued_on' => '2026-12-12',
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        WholesaleLoyaltyCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Loyalty cash 3 · An Pham Pioneerdock · Pioneerdock'],
            [
                'reference_code' => 'Wholesale Loyalty cash 3 · An Pham Pioneerdock · Pioneerdock',
                'currency_code' => 'Taipei Currency 3',
                'money_note' => 'Wholesale Loyalty cash 3 · An Pham Pioneerdock · Pioneerdock is a wholesale row for Pioneerdock in Taipei, Taiwan. The amount on this row is 1290.00 TWD. It belongs on the Money · Pioneerdock book and is not reused by another application.',
                'issued_on' => '2026-12-13',
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        WholesaleLoyaltyCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Loyalty cash 4 · Riku Tan Pioneerdock · Pioneerdock'],
            [
                'reference_code' => 'Wholesale Loyalty cash 4 · Riku Tan Pioneerdock · Pioneerdock',
                'currency_code' => 'Taipei Currency 4',
                'money_note' => 'Wholesale Loyalty cash 4 · Riku Tan Pioneerdock · Pioneerdock is a wholesale row for Pioneerdock in Taipei, Taiwan. The amount on this row is 1314.00 TWD. It belongs on the Money · Pioneerdock book and is not reused by another application.',
                'issued_on' => '2026-12-14',
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        WholesaleLoyaltyCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Loyalty crew 1 · Hana Pham Pioneerdock · Pioneerdock'],
            [
                'phone_no' => 'Wholesale Loyalty crew 1 · Hana Pham Pioneerdock · Pioneerdock',
                'hired_on' => '2026-12-11',
                'hours_week' => 12,
                'skill_name' => 'Hana Pham Pioneerdock',
                'overtime_ok' => true,
                'hourly_rate' => 1253.00
            ]
        );
        WholesaleLoyaltyCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Loyalty crew 2 · Kenji Tan Pioneerdock · Pioneerdock'],
            [
                'phone_no' => 'Wholesale Loyalty crew 2 · Kenji Tan Pioneerdock · Pioneerdock',
                'hired_on' => '2026-12-12',
                'hours_week' => 17,
                'skill_name' => 'Kenji Tan Pioneerdock',
                'overtime_ok' => false,
                'hourly_rate' => 1277.00
            ]
        );
        WholesaleLoyaltyCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Loyalty crew 3 · Mei Pham Pioneerdock · Pioneerdock'],
            [
                'phone_no' => 'Wholesale Loyalty crew 3 · Mei Pham Pioneerdock · Pioneerdock',
                'hired_on' => '2026-12-13',
                'hours_week' => 22,
                'skill_name' => 'Mei Pham Pioneerdock',
                'overtime_ok' => true,
                'hourly_rate' => 1301.00
            ]
        );
        WholesaleLoyaltyCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Loyalty crew 4 · Sora Tan Pioneerdock · Pioneerdock'],
            [
                'phone_no' => 'Wholesale Loyalty crew 4 · Sora Tan Pioneerdock · Pioneerdock',
                'hired_on' => '2026-12-14',
                'hours_week' => 27,
                'skill_name' => 'Sora Tan Pioneerdock',
                'overtime_ok' => false,
                'hourly_rate' => 1325.00
            ]
        );
        WholesaleLoyaltySupply::query()->updateOrCreate(
            ['tax_number' => 'Wholesale Loyalty supply 1 · Minh Pham Pioneerdock · Pioneerdock'],
            [
                'tax_number' => 'Wholesale Loyalty supply 1 · Minh Pham Pioneerdock · Pioneerdock',
                'currency_code' => 'Taipei Currency 1',
                'pack_qty' => 12,
                'last_cost' => 1264.00,
                'next_delivery' => '2026-12-11',
                'preferred' => true
            ]
        );
        WholesaleLoyaltySupply::query()->updateOrCreate(
            ['tax_number' => 'Wholesale Loyalty supply 2 · Aya Tan Pioneerdock · Pioneerdock'],
            [
                'tax_number' => 'Wholesale Loyalty supply 2 · Aya Tan Pioneerdock · Pioneerdock',
                'currency_code' => 'Taipei Currency 2',
                'pack_qty' => 17,
                'last_cost' => 1288.00,
                'next_delivery' => '2026-12-12',
                'preferred' => false
            ]
        );
        WholesaleLoyaltySupply::query()->updateOrCreate(
            ['tax_number' => 'Wholesale Loyalty supply 3 · Wei Pham Pioneerdock · Pioneerdock'],
            [
                'tax_number' => 'Wholesale Loyalty supply 3 · Wei Pham Pioneerdock · Pioneerdock',
                'currency_code' => 'Taipei Currency 3',
                'pack_qty' => 22,
                'last_cost' => 1312.00,
                'next_delivery' => '2026-12-13',
                'preferred' => true
            ]
        );
        WholesaleLoyaltySupply::query()->updateOrCreate(
            ['tax_number' => 'Wholesale Loyalty supply 4 · Haruto Tan Pioneerdock · Pioneerdock'],
            [
                'tax_number' => 'Wholesale Loyalty supply 4 · Haruto Tan Pioneerdock · Pioneerdock',
                'currency_code' => 'Taipei Currency 4',
                'pack_qty' => 27,
                'last_cost' => 1336.00,
                'next_delivery' => '2026-12-14',
                'preferred' => false
            ]
        );
        WholesaleLoyaltyDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Loyalty diary 1 · Linh Pham Pioneerdock · Pioneerdock'],
            [
                'owner_name' => 'Wholesale Loyalty diary 1 · Linh Pham Pioneerdock · Pioneerdock',
                'location_name' => 'Linh Pham Pioneerdock',
                'severity' => 'info',
                'attachment_ref' => 'Taipei File reference 1',
                'minutes_spent' => 12,
                'diary_note' => 'Wholesale Loyalty diary 1 · Linh Pham Pioneerdock · Pioneerdock is a wholesale row for Pioneerdock in Taipei, Taiwan. The amount on this row is 1275.00 TWD. It belongs on the Diary · Pioneerdock book and is not reused by another application.'
            ]
        );
        WholesaleLoyaltyDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Loyalty diary 2 · Jiwoo Tan Pioneerdock · Pioneerdock'],
            [
                'owner_name' => 'Wholesale Loyalty diary 2 · Jiwoo Tan Pioneerdock · Pioneerdock',
                'location_name' => 'Jiwoo Tan Pioneerdock',
                'severity' => 'watch',
                'attachment_ref' => 'Taipei File reference 2',
                'minutes_spent' => 17,
                'diary_note' => 'Wholesale Loyalty diary 2 · Jiwoo Tan Pioneerdock · Pioneerdock is a wholesale row for Pioneerdock in Taipei, Taiwan. The amount on this row is 1299.00 TWD. It belongs on the Diary · Pioneerdock book and is not reused by another application.'
            ]
        );
        WholesaleLoyaltyDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Loyalty diary 3 · An Pham Pioneerdock · Pioneerdock'],
            [
                'owner_name' => 'Wholesale Loyalty diary 3 · An Pham Pioneerdock · Pioneerdock',
                'location_name' => 'An Pham Pioneerdock',
                'severity' => 'act',
                'attachment_ref' => 'Taipei File reference 3',
                'minutes_spent' => 22,
                'diary_note' => 'Wholesale Loyalty diary 3 · An Pham Pioneerdock · Pioneerdock is a wholesale row for Pioneerdock in Taipei, Taiwan. The amount on this row is 1323.00 TWD. It belongs on the Diary · Pioneerdock book and is not reused by another application.'
            ]
        );
        WholesaleLoyaltyDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Loyalty diary 4 · Riku Tan Pioneerdock · Pioneerdock'],
            [
                'owner_name' => 'Wholesale Loyalty diary 4 · Riku Tan Pioneerdock · Pioneerdock',
                'location_name' => 'Riku Tan Pioneerdock',
                'severity' => 'stop',
                'attachment_ref' => 'Taipei File reference 4',
                'minutes_spent' => 27,
                'diary_note' => 'Wholesale Loyalty diary 4 · Riku Tan Pioneerdock · Pioneerdock is a wholesale row for Pioneerdock in Taipei, Taiwan. The amount on this row is 1347.00 TWD. It belongs on the Diary · Pioneerdock book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'wholesale-loyalty-open'],
            [
                'title' => 'How Pioneerdock opens Wholesale Loyalty',
                'excerpt' => 'Wholesale Loyalty at Pioneerdock is how a Taipei warehouse opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Pioneerdock in Taipei runs Wholesale Loyalty from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'wholesale-loyalty-monday'],
            [
                'title' => 'Wholesale Loyalty Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Wholesale Loyalty, then Money · Pioneerdock, then Diary · Pioneerdock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
