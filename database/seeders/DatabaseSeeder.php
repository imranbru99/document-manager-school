<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DocumentManagerSchoolRecord;
use App\Models\DocumentManagerSchoolParty;
use App\Models\DocumentManagerSchoolCash;
use App\Models\DocumentManagerSchoolCrew;
use App\Models\DocumentManagerSchoolSupply;
use App\Models\DocumentManagerSchoolDiary;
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
                'name' => 'Stoneroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6000000362',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@document-manager-school.test'],
            [
                'name' => 'Hana Nguyen Stoneroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+60000003621',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@document-manager-school.test'],
            [
                'name' => 'Kenji Tran Stoneroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+60000003622',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Stoneroom',
            'legal_name' => 'Stoneroom Document Manager School',
            'tagline' => 'Document Manager School in Penang',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Malaysia',
            'city' => 'Penang',
            'currency' => 'MYR',
            'address' => '462 George Town, Penang, Malaysia',
            'timezone' => 'Asia/Kuala_Lumpur',
            'locale' => 'en_MY',
            'company_phone' => '+6000000362',
            'company_email' => 'hello@document-manager-school.test',
            'whatsapp' => '6000000362',
            'service_area' => 'Penang, Malaysia',
            'tax_name' => 'SST',
            'tax_rate' => '8',
            'invoice_prefix' => 'STON-0362',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DocumentManagerSchoolRecord::query()->updateOrCreate(
            ['student_code' => 'Document Manager School record 1 · Hana Nguyen Stoneroom · Stoneroom'],
            [
                'student_code' => 'Document Manager School record 1 · Hana Nguyen Stoneroom · Stoneroom',
                'course_name' => 'Hana Nguyen Stoneroom',
                'session_on' => '2026-12-12',
                'present_flag' => true,
                'owner_name' => 'Hana Nguyen Stoneroom',
                'channel_name' => 'Hana Nguyen Stoneroom'
            ]
        );
        DocumentManagerSchoolRecord::query()->updateOrCreate(
            ['student_code' => 'Document Manager School record 2 · Kenji Tran Stoneroom · Stoneroom'],
            [
                'student_code' => 'Document Manager School record 2 · Kenji Tran Stoneroom · Stoneroom',
                'course_name' => 'Kenji Tran Stoneroom',
                'session_on' => '2026-12-13',
                'present_flag' => false,
                'owner_name' => 'Kenji Tran Stoneroom',
                'channel_name' => 'Kenji Tran Stoneroom'
            ]
        );
        DocumentManagerSchoolRecord::query()->updateOrCreate(
            ['student_code' => 'Document Manager School record 3 · Mei Nguyen Stoneroom · Stoneroom'],
            [
                'student_code' => 'Document Manager School record 3 · Mei Nguyen Stoneroom · Stoneroom',
                'course_name' => 'Mei Nguyen Stoneroom',
                'session_on' => '2026-12-14',
                'present_flag' => true,
                'owner_name' => 'Mei Nguyen Stoneroom',
                'channel_name' => 'Mei Nguyen Stoneroom'
            ]
        );
        DocumentManagerSchoolRecord::query()->updateOrCreate(
            ['student_code' => 'Document Manager School record 4 · Sora Tran Stoneroom · Stoneroom'],
            [
                'student_code' => 'Document Manager School record 4 · Sora Tran Stoneroom · Stoneroom',
                'course_name' => 'Sora Tran Stoneroom',
                'session_on' => '2026-12-15',
                'present_flag' => false,
                'owner_name' => 'Sora Tran Stoneroom',
                'channel_name' => 'Sora Tran Stoneroom'
            ]
        );
        DocumentManagerSchoolParty::query()->updateOrCreate(
            ['learner_name' => 'Document Manager School party 1 · Minh Nguyen Stoneroom · Stoneroom'],
            [
                'learner_name' => 'Document Manager School party 1 · Minh Nguyen Stoneroom · Stoneroom',
                'guardian_name' => 'Minh Nguyen Stoneroom',
                'attendance_pct' => 4,
                'enrolled_on' => '2026-12-12',
                'location_name' => 'Minh Nguyen Stoneroom',
                'window_start' => '2026-12-12 08:15:00'
            ]
        );
        DocumentManagerSchoolParty::query()->updateOrCreate(
            ['learner_name' => 'Document Manager School party 2 · Aya Tran Stoneroom · Stoneroom'],
            [
                'learner_name' => 'Document Manager School party 2 · Aya Tran Stoneroom · Stoneroom',
                'guardian_name' => 'Aya Tran Stoneroom',
                'attendance_pct' => 9,
                'enrolled_on' => '2026-12-13',
                'location_name' => 'Aya Tran Stoneroom',
                'window_start' => '2026-12-13 09:15:00'
            ]
        );
        DocumentManagerSchoolParty::query()->updateOrCreate(
            ['learner_name' => 'Document Manager School party 3 · Wei Nguyen Stoneroom · Stoneroom'],
            [
                'learner_name' => 'Document Manager School party 3 · Wei Nguyen Stoneroom · Stoneroom',
                'guardian_name' => 'Wei Nguyen Stoneroom',
                'attendance_pct' => 14,
                'enrolled_on' => '2026-12-14',
                'location_name' => 'Wei Nguyen Stoneroom',
                'window_start' => '2026-12-14 10:15:00'
            ]
        );
        DocumentManagerSchoolParty::query()->updateOrCreate(
            ['learner_name' => 'Document Manager School party 4 · Haruto Tran Stoneroom · Stoneroom'],
            [
                'learner_name' => 'Document Manager School party 4 · Haruto Tran Stoneroom · Stoneroom',
                'guardian_name' => 'Haruto Tran Stoneroom',
                'attendance_pct' => 19,
                'enrolled_on' => '2026-12-15',
                'location_name' => 'Haruto Tran Stoneroom',
                'window_start' => '2026-12-15 11:15:00'
            ]
        );
        DocumentManagerSchoolCash::query()->updateOrCreate(
            ['reference_code' => 'Document Manager School cash 1 · Linh Nguyen Stoneroom · Stoneroom'],
            [
                'reference_code' => 'Document Manager School cash 1 · Linh Nguyen Stoneroom · Stoneroom',
                'receipt_sent' => true,
                'due_on' => '2026-12-12',
                'net_amount' => 2140.00,
                'paid_amount' => 2140.00,
                'method_name' => 'cash'
            ]
        );
        DocumentManagerSchoolCash::query()->updateOrCreate(
            ['reference_code' => 'Document Manager School cash 2 · Jiwoo Tran Stoneroom · Stoneroom'],
            [
                'reference_code' => 'Document Manager School cash 2 · Jiwoo Tran Stoneroom · Stoneroom',
                'receipt_sent' => false,
                'due_on' => '2026-12-13',
                'net_amount' => 2164.00,
                'paid_amount' => 2164.00,
                'method_name' => 'card'
            ]
        );
        DocumentManagerSchoolCash::query()->updateOrCreate(
            ['reference_code' => 'Document Manager School cash 3 · An Nguyen Stoneroom · Stoneroom'],
            [
                'reference_code' => 'Document Manager School cash 3 · An Nguyen Stoneroom · Stoneroom',
                'receipt_sent' => true,
                'due_on' => '2026-12-14',
                'net_amount' => 2188.00,
                'paid_amount' => 2188.00,
                'method_name' => 'transfer'
            ]
        );
        DocumentManagerSchoolCash::query()->updateOrCreate(
            ['reference_code' => 'Document Manager School cash 4 · Riku Tran Stoneroom · Stoneroom'],
            [
                'reference_code' => 'Document Manager School cash 4 · Riku Tran Stoneroom · Stoneroom',
                'receipt_sent' => false,
                'due_on' => '2026-12-15',
                'net_amount' => 2212.00,
                'paid_amount' => 2212.00,
                'method_name' => 'credit'
            ]
        );
        DocumentManagerSchoolCrew::query()->updateOrCreate(
            ['phone_no' => 'Document Manager School crew 1 · Hana Nguyen Stoneroom · Stoneroom'],
            [
                'phone_no' => 'Document Manager School crew 1 · Hana Nguyen Stoneroom · Stoneroom',
                'active_crew' => true,
                'skill_name' => 'Hana Nguyen Stoneroom',
                'crew_note' => 'Document Manager School crew 1 · Hana Nguyen Stoneroom · Stoneroom is a education row for Stoneroom in Penang, Malaysia. The amount on this row is 2151.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'language_name' => 'Hana Nguyen Stoneroom',
                'hourly_rate' => 2151.00
            ]
        );
        DocumentManagerSchoolCrew::query()->updateOrCreate(
            ['phone_no' => 'Document Manager School crew 2 · Kenji Tran Stoneroom · Stoneroom'],
            [
                'phone_no' => 'Document Manager School crew 2 · Kenji Tran Stoneroom · Stoneroom',
                'active_crew' => false,
                'skill_name' => 'Kenji Tran Stoneroom',
                'crew_note' => 'Document Manager School crew 2 · Kenji Tran Stoneroom · Stoneroom is a education row for Stoneroom in Penang, Malaysia. The amount on this row is 2175.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'language_name' => 'Kenji Tran Stoneroom',
                'hourly_rate' => 2175.00
            ]
        );
        DocumentManagerSchoolCrew::query()->updateOrCreate(
            ['phone_no' => 'Document Manager School crew 3 · Mei Nguyen Stoneroom · Stoneroom'],
            [
                'phone_no' => 'Document Manager School crew 3 · Mei Nguyen Stoneroom · Stoneroom',
                'active_crew' => true,
                'skill_name' => 'Mei Nguyen Stoneroom',
                'crew_note' => 'Document Manager School crew 3 · Mei Nguyen Stoneroom · Stoneroom is a education row for Stoneroom in Penang, Malaysia. The amount on this row is 2199.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'language_name' => 'Mei Nguyen Stoneroom',
                'hourly_rate' => 2199.00
            ]
        );
        DocumentManagerSchoolCrew::query()->updateOrCreate(
            ['phone_no' => 'Document Manager School crew 4 · Sora Tran Stoneroom · Stoneroom'],
            [
                'phone_no' => 'Document Manager School crew 4 · Sora Tran Stoneroom · Stoneroom',
                'active_crew' => false,
                'skill_name' => 'Sora Tran Stoneroom',
                'crew_note' => 'Document Manager School crew 4 · Sora Tran Stoneroom · Stoneroom is a education row for Stoneroom in Penang, Malaysia. The amount on this row is 2223.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'language_name' => 'Sora Tran Stoneroom',
                'hourly_rate' => 2223.00
            ]
        );
        DocumentManagerSchoolSupply::query()->updateOrCreate(
            ['contact_name' => 'Document Manager School supply 1 · Minh Nguyen Stoneroom · Stoneroom'],
            [
                'contact_name' => 'Document Manager School supply 1 · Minh Nguyen Stoneroom · Stoneroom',
                'quality_ok' => true,
                'warehouse_name' => 'Minh Nguyen Stoneroom',
                'pack_qty' => 4,
                'lead_days' => 4,
                'next_delivery' => '2026-12-12'
            ]
        );
        DocumentManagerSchoolSupply::query()->updateOrCreate(
            ['contact_name' => 'Document Manager School supply 2 · Aya Tran Stoneroom · Stoneroom'],
            [
                'contact_name' => 'Document Manager School supply 2 · Aya Tran Stoneroom · Stoneroom',
                'quality_ok' => false,
                'warehouse_name' => 'Aya Tran Stoneroom',
                'pack_qty' => 9,
                'lead_days' => 9,
                'next_delivery' => '2026-12-13'
            ]
        );
        DocumentManagerSchoolSupply::query()->updateOrCreate(
            ['contact_name' => 'Document Manager School supply 3 · Wei Nguyen Stoneroom · Stoneroom'],
            [
                'contact_name' => 'Document Manager School supply 3 · Wei Nguyen Stoneroom · Stoneroom',
                'quality_ok' => true,
                'warehouse_name' => 'Wei Nguyen Stoneroom',
                'pack_qty' => 14,
                'lead_days' => 14,
                'next_delivery' => '2026-12-14'
            ]
        );
        DocumentManagerSchoolSupply::query()->updateOrCreate(
            ['contact_name' => 'Document Manager School supply 4 · Haruto Tran Stoneroom · Stoneroom'],
            [
                'contact_name' => 'Document Manager School supply 4 · Haruto Tran Stoneroom · Stoneroom',
                'quality_ok' => false,
                'warehouse_name' => 'Haruto Tran Stoneroom',
                'pack_qty' => 19,
                'lead_days' => 19,
                'next_delivery' => '2026-12-15'
            ]
        );
        DocumentManagerSchoolDiary::query()->updateOrCreate(
            ['owner_name' => 'Document Manager School diary 1 · Linh Nguyen Stoneroom · Stoneroom'],
            [
                'owner_name' => 'Document Manager School diary 1 · Linh Nguyen Stoneroom · Stoneroom',
                'follow_up_on' => '2026-12-12',
                'severity' => 'info',
                'minutes_spent' => 4,
                'next_step' => 'Penang Next step 1',
                'diary_note' => 'Document Manager School diary 1 · Linh Nguyen Stoneroom · Stoneroom is a education row for Stoneroom in Penang, Malaysia. The amount on this row is 2173.00 MYR. It belongs on the Diary · Stoneroom book and is not reused by another application.'
            ]
        );
        DocumentManagerSchoolDiary::query()->updateOrCreate(
            ['owner_name' => 'Document Manager School diary 2 · Jiwoo Tran Stoneroom · Stoneroom'],
            [
                'owner_name' => 'Document Manager School diary 2 · Jiwoo Tran Stoneroom · Stoneroom',
                'follow_up_on' => '2026-12-13',
                'severity' => 'watch',
                'minutes_spent' => 9,
                'next_step' => 'Penang Next step 2',
                'diary_note' => 'Document Manager School diary 2 · Jiwoo Tran Stoneroom · Stoneroom is a education row for Stoneroom in Penang, Malaysia. The amount on this row is 2197.00 MYR. It belongs on the Diary · Stoneroom book and is not reused by another application.'
            ]
        );
        DocumentManagerSchoolDiary::query()->updateOrCreate(
            ['owner_name' => 'Document Manager School diary 3 · An Nguyen Stoneroom · Stoneroom'],
            [
                'owner_name' => 'Document Manager School diary 3 · An Nguyen Stoneroom · Stoneroom',
                'follow_up_on' => '2026-12-14',
                'severity' => 'act',
                'minutes_spent' => 14,
                'next_step' => 'Penang Next step 3',
                'diary_note' => 'Document Manager School diary 3 · An Nguyen Stoneroom · Stoneroom is a education row for Stoneroom in Penang, Malaysia. The amount on this row is 2221.00 MYR. It belongs on the Diary · Stoneroom book and is not reused by another application.'
            ]
        );
        DocumentManagerSchoolDiary::query()->updateOrCreate(
            ['owner_name' => 'Document Manager School diary 4 · Riku Tran Stoneroom · Stoneroom'],
            [
                'owner_name' => 'Document Manager School diary 4 · Riku Tran Stoneroom · Stoneroom',
                'follow_up_on' => '2026-12-15',
                'severity' => 'stop',
                'minutes_spent' => 19,
                'next_step' => 'Penang Next step 4',
                'diary_note' => 'Document Manager School diary 4 · Riku Tran Stoneroom · Stoneroom is a education row for Stoneroom in Penang, Malaysia. The amount on this row is 2245.00 MYR. It belongs on the Diary · Stoneroom book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'document-manager-school-open'],
            [
                'title' => 'How Stoneroom opens Document Manager School',
                'excerpt' => 'In Penang, Stoneroom runs Document Manager School as the daily book of the campus, from the first quote to the paid invoice.',
                'body' => 'Stoneroom in Penang runs Document Manager School from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'document-manager-school-monday'],
            [
                'title' => 'Document Manager School Monday checklist',
                'category' => 'education',
                'body' => 'Open Document Manager School, then Money · Stoneroom, then Diary · Stoneroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
