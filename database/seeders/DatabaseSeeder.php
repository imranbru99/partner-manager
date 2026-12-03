<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PartnerManagerRecord;
use App\Models\PartnerManagerParty;
use App\Models\PartnerManagerCash;
use App\Models\PartnerManagerCrew;
use App\Models\PartnerManagerSupply;
use App\Models\PartnerManagerDiary;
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
                'name' => 'Quietwest Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6100000965',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@partner-manager.test'],
            [
                'name' => 'Elena Silva Quietwest',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+61000009651',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@partner-manager.test'],
            [
                'name' => 'Jonas Horvat Quietwest',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+61000009652',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quietwest',
            'legal_name' => 'Quietwest Partner Manager',
            'tagline' => 'Partner Manager in Sydney',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Australia',
            'city' => 'Sydney',
            'currency' => 'AUD',
            'address' => '1065 George Street, Sydney, Australia',
            'timezone' => 'Australia/Sydney',
            'locale' => 'en_AU',
            'company_phone' => '+6100000965',
            'company_email' => 'hello@partner-manager.test',
            'whatsapp' => '6100000965',
            'service_area' => 'Sydney, Australia',
            'tax_name' => 'GST',
            'tax_rate' => '10',
            'invoice_prefix' => 'QUIE-0965',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PartnerManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Partner Manager record 1 · Elena Silva Quietwest · Quietwest'],
            [
                'job_title' => 'Partner Manager record 1 · Elena Silva Quietwest · Quietwest',
                'booked_for' => '2026-12-21 08:15:00',
                'due_on' => '2026-12-21',
                'reference_code' => 'Sydney Reference 1',
                'location_name' => 'Elena Silva Quietwest',
                'window_end' => '2026-12-21 08:15:00'
            ]
        );
        PartnerManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Partner Manager record 2 · Jonas Horvat Quietwest · Quietwest'],
            [
                'job_title' => 'Partner Manager record 2 · Jonas Horvat Quietwest · Quietwest',
                'booked_for' => '2026-12-22 09:15:00',
                'due_on' => '2026-12-22',
                'reference_code' => 'Sydney Reference 2',
                'location_name' => 'Jonas Horvat Quietwest',
                'window_end' => '2026-12-22 09:15:00'
            ]
        );
        PartnerManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Partner Manager record 3 · Ines Silva Quietwest · Quietwest'],
            [
                'job_title' => 'Partner Manager record 3 · Ines Silva Quietwest · Quietwest',
                'booked_for' => '2026-12-23 10:15:00',
                'due_on' => '2026-12-23',
                'reference_code' => 'Sydney Reference 3',
                'location_name' => 'Ines Silva Quietwest',
                'window_end' => '2026-12-23 10:15:00'
            ]
        );
        PartnerManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Partner Manager record 4 · Hugo Horvat Quietwest · Quietwest'],
            [
                'job_title' => 'Partner Manager record 4 · Hugo Horvat Quietwest · Quietwest',
                'booked_for' => '2026-12-24 11:15:00',
                'due_on' => '2026-12-24',
                'reference_code' => 'Sydney Reference 4',
                'location_name' => 'Hugo Horvat Quietwest',
                'window_end' => '2026-12-24 11:15:00'
            ]
        );
        PartnerManagerParty::query()->updateOrCreate(
            ['account_name' => 'Partner Manager party 1 · Greta Silva Quietwest · Quietwest'],
            [
                'account_name' => 'Partner Manager party 1 · Greta Silva Quietwest · Quietwest',
                'phone_no' => 'Sydney Phone 1',
                'city_name' => 'Greta Silva Quietwest',
                'channel_name' => 'Greta Silva Quietwest',
                'location_name' => 'Greta Silva Quietwest',
                'quantity_count' => 67
            ]
        );
        PartnerManagerParty::query()->updateOrCreate(
            ['account_name' => 'Partner Manager party 2 · Luca Horvat Quietwest · Quietwest'],
            [
                'account_name' => 'Partner Manager party 2 · Luca Horvat Quietwest · Quietwest',
                'phone_no' => 'Sydney Phone 2',
                'city_name' => 'Luca Horvat Quietwest',
                'channel_name' => 'Luca Horvat Quietwest',
                'location_name' => 'Luca Horvat Quietwest',
                'quantity_count' => 72
            ]
        );
        PartnerManagerParty::query()->updateOrCreate(
            ['account_name' => 'Partner Manager party 3 · Freya Silva Quietwest · Quietwest'],
            [
                'account_name' => 'Partner Manager party 3 · Freya Silva Quietwest · Quietwest',
                'phone_no' => 'Sydney Phone 3',
                'city_name' => 'Freya Silva Quietwest',
                'channel_name' => 'Freya Silva Quietwest',
                'location_name' => 'Freya Silva Quietwest',
                'quantity_count' => 77
            ]
        );
        PartnerManagerParty::query()->updateOrCreate(
            ['account_name' => 'Partner Manager party 4 · Mateo Horvat Quietwest · Quietwest'],
            [
                'account_name' => 'Partner Manager party 4 · Mateo Horvat Quietwest · Quietwest',
                'phone_no' => 'Sydney Phone 4',
                'city_name' => 'Mateo Horvat Quietwest',
                'channel_name' => 'Mateo Horvat Quietwest',
                'location_name' => 'Mateo Horvat Quietwest',
                'quantity_count' => 82
            ]
        );
        PartnerManagerCash::query()->updateOrCreate(
            ['money_title' => 'Partner Manager cash 1 · Clara Silva Quietwest · Quietwest'],
            [
                'money_title' => 'Partner Manager cash 1 · Clara Silva Quietwest · Quietwest',
                'payer_name' => 'Clara Silva Quietwest',
                'net_amount' => 3997.00,
                'money_state' => 'draft',
                'late_fee' => 3997.00,
                'money_note' => 'Partner Manager cash 1 · Clara Silva Quietwest · Quietwest is a local business row for Quietwest in Sydney, Australia. The amount on this row is 3997.00 AUD. It belongs on the Money · Quietwest book and is not reused by another application.'
            ]
        );
        PartnerManagerCash::query()->updateOrCreate(
            ['money_title' => 'Partner Manager cash 2 · Soren Horvat Quietwest · Quietwest'],
            [
                'money_title' => 'Partner Manager cash 2 · Soren Horvat Quietwest · Quietwest',
                'payer_name' => 'Soren Horvat Quietwest',
                'net_amount' => 4021.00,
                'money_state' => 'sent',
                'late_fee' => 4021.00,
                'money_note' => 'Partner Manager cash 2 · Soren Horvat Quietwest · Quietwest is a local business row for Quietwest in Sydney, Australia. The amount on this row is 4021.00 AUD. It belongs on the Money · Quietwest book and is not reused by another application.'
            ]
        );
        PartnerManagerCash::query()->updateOrCreate(
            ['money_title' => 'Partner Manager cash 3 · Petra Silva Quietwest · Quietwest'],
            [
                'money_title' => 'Partner Manager cash 3 · Petra Silva Quietwest · Quietwest',
                'payer_name' => 'Petra Silva Quietwest',
                'net_amount' => 4045.00,
                'money_state' => 'partial',
                'late_fee' => 4045.00,
                'money_note' => 'Partner Manager cash 3 · Petra Silva Quietwest · Quietwest is a local business row for Quietwest in Sydney, Australia. The amount on this row is 4045.00 AUD. It belongs on the Money · Quietwest book and is not reused by another application.'
            ]
        );
        PartnerManagerCash::query()->updateOrCreate(
            ['money_title' => 'Partner Manager cash 4 · Nolan Horvat Quietwest · Quietwest'],
            [
                'money_title' => 'Partner Manager cash 4 · Nolan Horvat Quietwest · Quietwest',
                'payer_name' => 'Nolan Horvat Quietwest',
                'net_amount' => 4069.00,
                'money_state' => 'paid',
                'late_fee' => 4069.00,
                'money_note' => 'Partner Manager cash 4 · Nolan Horvat Quietwest · Quietwest is a local business row for Quietwest in Sydney, Australia. The amount on this row is 4069.00 AUD. It belongs on the Money · Quietwest book and is not reused by another application.'
            ]
        );
        PartnerManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Partner Manager crew 1 · Elena Silva Quietwest · Quietwest'],
            [
                'crew_name' => 'Partner Manager crew 1 · Elena Silva Quietwest · Quietwest',
                'role_title' => 'Sydney Role title 1',
                'hired_on' => '2026-12-21',
                'skill_name' => 'Elena Silva Quietwest',
                'badge_code' => 'Sydney Badge 1',
                'crew_note' => 'Partner Manager crew 1 · Elena Silva Quietwest · Quietwest is a local business row for Quietwest in Sydney, Australia. The amount on this row is 4008.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.'
            ]
        );
        PartnerManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Partner Manager crew 2 · Jonas Horvat Quietwest · Quietwest'],
            [
                'crew_name' => 'Partner Manager crew 2 · Jonas Horvat Quietwest · Quietwest',
                'role_title' => 'Sydney Role title 2',
                'hired_on' => '2026-12-22',
                'skill_name' => 'Jonas Horvat Quietwest',
                'badge_code' => 'Sydney Badge 2',
                'crew_note' => 'Partner Manager crew 2 · Jonas Horvat Quietwest · Quietwest is a local business row for Quietwest in Sydney, Australia. The amount on this row is 4032.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.'
            ]
        );
        PartnerManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Partner Manager crew 3 · Ines Silva Quietwest · Quietwest'],
            [
                'crew_name' => 'Partner Manager crew 3 · Ines Silva Quietwest · Quietwest',
                'role_title' => 'Sydney Role title 3',
                'hired_on' => '2026-12-23',
                'skill_name' => 'Ines Silva Quietwest',
                'badge_code' => 'Sydney Badge 3',
                'crew_note' => 'Partner Manager crew 3 · Ines Silva Quietwest · Quietwest is a local business row for Quietwest in Sydney, Australia. The amount on this row is 4056.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.'
            ]
        );
        PartnerManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Partner Manager crew 4 · Hugo Horvat Quietwest · Quietwest'],
            [
                'crew_name' => 'Partner Manager crew 4 · Hugo Horvat Quietwest · Quietwest',
                'role_title' => 'Sydney Role title 4',
                'hired_on' => '2026-12-24',
                'skill_name' => 'Hugo Horvat Quietwest',
                'badge_code' => 'Sydney Badge 4',
                'crew_note' => 'Partner Manager crew 4 · Hugo Horvat Quietwest · Quietwest is a local business row for Quietwest in Sydney, Australia. The amount on this row is 4080.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.'
            ]
        );
        PartnerManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Partner Manager supply 1 · Greta Silva Quietwest · Quietwest'],
            [
                'supplier_name' => 'Partner Manager supply 1 · Greta Silva Quietwest · Quietwest',
                'item_name' => 'Greta Silva Quietwest',
                'preferred' => true,
                'min_order' => 67,
                'contract_until' => '2026-12-21',
                'quality_ok' => true
            ]
        );
        PartnerManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Partner Manager supply 2 · Luca Horvat Quietwest · Quietwest'],
            [
                'supplier_name' => 'Partner Manager supply 2 · Luca Horvat Quietwest · Quietwest',
                'item_name' => 'Luca Horvat Quietwest',
                'preferred' => false,
                'min_order' => 72,
                'contract_until' => '2026-12-22',
                'quality_ok' => false
            ]
        );
        PartnerManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Partner Manager supply 3 · Freya Silva Quietwest · Quietwest'],
            [
                'supplier_name' => 'Partner Manager supply 3 · Freya Silva Quietwest · Quietwest',
                'item_name' => 'Freya Silva Quietwest',
                'preferred' => true,
                'min_order' => 77,
                'contract_until' => '2026-12-23',
                'quality_ok' => true
            ]
        );
        PartnerManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Partner Manager supply 4 · Mateo Horvat Quietwest · Quietwest'],
            [
                'supplier_name' => 'Partner Manager supply 4 · Mateo Horvat Quietwest · Quietwest',
                'item_name' => 'Mateo Horvat Quietwest',
                'preferred' => false,
                'min_order' => 82,
                'contract_until' => '2026-12-24',
                'quality_ok' => false
            ]
        );
        PartnerManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Partner Manager diary 1 · Clara Silva Quietwest · Quietwest'],
            [
                'entry_title' => 'Partner Manager diary 1 · Clara Silva Quietwest · Quietwest',
                'happened_at' => '2026-12-21 08:15:00',
                'owner_name' => 'Clara Silva Quietwest',
                'location_name' => 'Clara Silva Quietwest',
                'entry_body' => 'Partner Manager diary 1 · Clara Silva Quietwest · Quietwest is a local business row for Quietwest in Sydney, Australia. The amount on this row is 4030.00 AUD. It belongs on the Diary · Quietwest book and is not reused by another application.',
                'diary_note' => 'Partner Manager diary 1 · Clara Silva Quietwest · Quietwest is a local business row for Quietwest in Sydney, Australia. The amount on this row is 4030.00 AUD. It belongs on the Diary · Quietwest book and is not reused by another application.'
            ]
        );
        PartnerManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Partner Manager diary 2 · Soren Horvat Quietwest · Quietwest'],
            [
                'entry_title' => 'Partner Manager diary 2 · Soren Horvat Quietwest · Quietwest',
                'happened_at' => '2026-12-22 09:15:00',
                'owner_name' => 'Soren Horvat Quietwest',
                'location_name' => 'Soren Horvat Quietwest',
                'entry_body' => 'Partner Manager diary 2 · Soren Horvat Quietwest · Quietwest is a local business row for Quietwest in Sydney, Australia. The amount on this row is 4054.00 AUD. It belongs on the Diary · Quietwest book and is not reused by another application.',
                'diary_note' => 'Partner Manager diary 2 · Soren Horvat Quietwest · Quietwest is a local business row for Quietwest in Sydney, Australia. The amount on this row is 4054.00 AUD. It belongs on the Diary · Quietwest book and is not reused by another application.'
            ]
        );
        PartnerManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Partner Manager diary 3 · Petra Silva Quietwest · Quietwest'],
            [
                'entry_title' => 'Partner Manager diary 3 · Petra Silva Quietwest · Quietwest',
                'happened_at' => '2026-12-23 10:15:00',
                'owner_name' => 'Petra Silva Quietwest',
                'location_name' => 'Petra Silva Quietwest',
                'entry_body' => 'Partner Manager diary 3 · Petra Silva Quietwest · Quietwest is a local business row for Quietwest in Sydney, Australia. The amount on this row is 4078.00 AUD. It belongs on the Diary · Quietwest book and is not reused by another application.',
                'diary_note' => 'Partner Manager diary 3 · Petra Silva Quietwest · Quietwest is a local business row for Quietwest in Sydney, Australia. The amount on this row is 4078.00 AUD. It belongs on the Diary · Quietwest book and is not reused by another application.'
            ]
        );
        PartnerManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Partner Manager diary 4 · Nolan Horvat Quietwest · Quietwest'],
            [
                'entry_title' => 'Partner Manager diary 4 · Nolan Horvat Quietwest · Quietwest',
                'happened_at' => '2026-12-24 11:15:00',
                'owner_name' => 'Nolan Horvat Quietwest',
                'location_name' => 'Nolan Horvat Quietwest',
                'entry_body' => 'Partner Manager diary 4 · Nolan Horvat Quietwest · Quietwest is a local business row for Quietwest in Sydney, Australia. The amount on this row is 4102.00 AUD. It belongs on the Diary · Quietwest book and is not reused by another application.',
                'diary_note' => 'Partner Manager diary 4 · Nolan Horvat Quietwest · Quietwest is a local business row for Quietwest in Sydney, Australia. The amount on this row is 4102.00 AUD. It belongs on the Diary · Quietwest book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'partner-manager-open'],
            [
                'title' => 'How Quietwest opens Partner Manager',
                'excerpt' => 'Open Quietwest when the desk in Sydney needs Partner Manager handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Quietwest in Sydney runs Partner Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'partner-manager-monday'],
            [
                'title' => 'Partner Manager Monday checklist',
                'category' => 'local business',
                'body' => 'Open Partner Manager, then Money · Quietwest, then Diary · Quietwest. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
