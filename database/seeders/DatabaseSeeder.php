<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ConvenienceStoreOpsRecord;
use App\Models\ConvenienceStoreOpsParty;
use App\Models\ConvenienceStoreOpsCash;
use App\Models\ConvenienceStoreOpsCrew;
use App\Models\ConvenienceStoreOpsSupply;
use App\Models\ConvenienceStoreOpsDiary;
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
                'name' => 'Nimbushall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3300000890',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@convenience-store-ops.test'],
            [
                'name' => 'Elena Horvat Nimbushall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+33000008901',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@convenience-store-ops.test'],
            [
                'name' => 'Jonas Silva Nimbushall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+33000008902',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nimbushall',
            'legal_name' => 'Nimbushall Convenience Store',
            'tagline' => 'Convenience Store in Paris',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'France',
            'city' => 'Paris',
            'currency' => 'EUR',
            'address' => '990 Rue de Rivoli, Paris, France',
            'timezone' => 'Europe/Paris',
            'locale' => 'fr_FR',
            'company_phone' => '+3300000890',
            'company_email' => 'hello@convenience-store-ops.test',
            'whatsapp' => '3300000890',
            'service_area' => 'Paris, France',
            'tax_name' => 'TVA',
            'tax_rate' => '20',
            'invoice_prefix' => 'NIMB-0890',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ConvenienceStoreOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Convenience Store record 1 · Elena Horvat Nimbushall · Nimbushall'],
            [
                'job_title' => 'Convenience Store record 1 · Elena Horvat Nimbushall · Nimbushall',
                'booked_for' => '2026-12-27 08:15:00',
                'charge_amt' => 2550.00,
                'reference_code' => 'Paris Reference 1',
                'window_end' => '2026-12-27 08:15:00',
                'condition_note' => 'Convenience Store record 1 · Elena Horvat Nimbushall · Nimbushall is a local business row for Nimbushall in Paris, France. The amount on this row is 2550.00 EUR. It belongs on the Convenience Store book and is not reused by another application.'
            ]
        );
        ConvenienceStoreOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Convenience Store record 2 · Jonas Silva Nimbushall · Nimbushall'],
            [
                'job_title' => 'Convenience Store record 2 · Jonas Silva Nimbushall · Nimbushall',
                'booked_for' => '2026-12-01 09:15:00',
                'charge_amt' => 2574.00,
                'reference_code' => 'Paris Reference 2',
                'window_end' => '2026-12-01 09:15:00',
                'condition_note' => 'Convenience Store record 2 · Jonas Silva Nimbushall · Nimbushall is a local business row for Nimbushall in Paris, France. The amount on this row is 2574.00 EUR. It belongs on the Convenience Store book and is not reused by another application.'
            ]
        );
        ConvenienceStoreOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Convenience Store record 3 · Ines Horvat Nimbushall · Nimbushall'],
            [
                'job_title' => 'Convenience Store record 3 · Ines Horvat Nimbushall · Nimbushall',
                'booked_for' => '2026-12-02 10:15:00',
                'charge_amt' => 2598.00,
                'reference_code' => 'Paris Reference 3',
                'window_end' => '2026-12-02 10:15:00',
                'condition_note' => 'Convenience Store record 3 · Ines Horvat Nimbushall · Nimbushall is a local business row for Nimbushall in Paris, France. The amount on this row is 2598.00 EUR. It belongs on the Convenience Store book and is not reused by another application.'
            ]
        );
        ConvenienceStoreOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Convenience Store record 4 · Hugo Silva Nimbushall · Nimbushall'],
            [
                'job_title' => 'Convenience Store record 4 · Hugo Silva Nimbushall · Nimbushall',
                'booked_for' => '2026-12-03 11:15:00',
                'charge_amt' => 2622.00,
                'reference_code' => 'Paris Reference 4',
                'window_end' => '2026-12-03 11:15:00',
                'condition_note' => 'Convenience Store record 4 · Hugo Silva Nimbushall · Nimbushall is a local business row for Nimbushall in Paris, France. The amount on this row is 2622.00 EUR. It belongs on the Convenience Store book and is not reused by another application.'
            ]
        );
        ConvenienceStoreOpsParty::query()->updateOrCreate(
            ['account_name' => 'Convenience Store party 1 · Greta Horvat Nimbushall · Nimbushall'],
            [
                'account_name' => 'Convenience Store party 1 · Greta Horvat Nimbushall · Nimbushall',
                'phone_no' => 'Paris Phone 1',
                'city_name' => 'Greta Horvat Nimbushall',
                'since_on' => '2026-12-27',
                'reference_code' => 'Paris Reference 1',
                'owner_name' => 'Greta Horvat Nimbushall'
            ]
        );
        ConvenienceStoreOpsParty::query()->updateOrCreate(
            ['account_name' => 'Convenience Store party 2 · Luca Silva Nimbushall · Nimbushall'],
            [
                'account_name' => 'Convenience Store party 2 · Luca Silva Nimbushall · Nimbushall',
                'phone_no' => 'Paris Phone 2',
                'city_name' => 'Luca Silva Nimbushall',
                'since_on' => '2026-12-01',
                'reference_code' => 'Paris Reference 2',
                'owner_name' => 'Luca Silva Nimbushall'
            ]
        );
        ConvenienceStoreOpsParty::query()->updateOrCreate(
            ['account_name' => 'Convenience Store party 3 · Freya Horvat Nimbushall · Nimbushall'],
            [
                'account_name' => 'Convenience Store party 3 · Freya Horvat Nimbushall · Nimbushall',
                'phone_no' => 'Paris Phone 3',
                'city_name' => 'Freya Horvat Nimbushall',
                'since_on' => '2026-12-02',
                'reference_code' => 'Paris Reference 3',
                'owner_name' => 'Freya Horvat Nimbushall'
            ]
        );
        ConvenienceStoreOpsParty::query()->updateOrCreate(
            ['account_name' => 'Convenience Store party 4 · Mateo Silva Nimbushall · Nimbushall'],
            [
                'account_name' => 'Convenience Store party 4 · Mateo Silva Nimbushall · Nimbushall',
                'phone_no' => 'Paris Phone 4',
                'city_name' => 'Mateo Silva Nimbushall',
                'since_on' => '2026-12-03',
                'reference_code' => 'Paris Reference 4',
                'owner_name' => 'Mateo Silva Nimbushall'
            ]
        );
        ConvenienceStoreOpsCash::query()->updateOrCreate(
            ['currency_code' => 'Convenience Store cash 1 · Clara Horvat Nimbushall · Nimbushall'],
            [
                'currency_code' => 'Convenience Store cash 1 · Clara Horvat Nimbushall · Nimbushall',
                'late_fee' => 2572.00,
                'approved_flag' => true,
                'net_amount' => 2572.00,
                'paid_amount' => 2572.00,
                'money_state' => 'draft'
            ]
        );
        ConvenienceStoreOpsCash::query()->updateOrCreate(
            ['currency_code' => 'Convenience Store cash 2 · Soren Silva Nimbushall · Nimbushall'],
            [
                'currency_code' => 'Convenience Store cash 2 · Soren Silva Nimbushall · Nimbushall',
                'late_fee' => 2596.00,
                'approved_flag' => false,
                'net_amount' => 2596.00,
                'paid_amount' => 2596.00,
                'money_state' => 'sent'
            ]
        );
        ConvenienceStoreOpsCash::query()->updateOrCreate(
            ['currency_code' => 'Convenience Store cash 3 · Petra Horvat Nimbushall · Nimbushall'],
            [
                'currency_code' => 'Convenience Store cash 3 · Petra Horvat Nimbushall · Nimbushall',
                'late_fee' => 2620.00,
                'approved_flag' => true,
                'net_amount' => 2620.00,
                'paid_amount' => 2620.00,
                'money_state' => 'partial'
            ]
        );
        ConvenienceStoreOpsCash::query()->updateOrCreate(
            ['currency_code' => 'Convenience Store cash 4 · Nolan Silva Nimbushall · Nimbushall'],
            [
                'currency_code' => 'Convenience Store cash 4 · Nolan Silva Nimbushall · Nimbushall',
                'late_fee' => 2644.00,
                'approved_flag' => false,
                'net_amount' => 2644.00,
                'paid_amount' => 2644.00,
                'money_state' => 'paid'
            ]
        );
        ConvenienceStoreOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Convenience Store crew 1 · Elena Horvat Nimbushall · Nimbushall'],
            [
                'phone_no' => 'Convenience Store crew 1 · Elena Horvat Nimbushall · Nimbushall',
                'station_name' => 'Elena Horvat Nimbushall',
                'skill_name' => 'Elena Horvat Nimbushall',
                'review_on' => '2026-12-27',
                'crew_note' => 'Convenience Store crew 1 · Elena Horvat Nimbushall · Nimbushall is a local business row for Nimbushall in Paris, France. The amount on this row is 2583.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'language_name' => 'Elena Horvat Nimbushall'
            ]
        );
        ConvenienceStoreOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Convenience Store crew 2 · Jonas Silva Nimbushall · Nimbushall'],
            [
                'phone_no' => 'Convenience Store crew 2 · Jonas Silva Nimbushall · Nimbushall',
                'station_name' => 'Jonas Silva Nimbushall',
                'skill_name' => 'Jonas Silva Nimbushall',
                'review_on' => '2026-12-01',
                'crew_note' => 'Convenience Store crew 2 · Jonas Silva Nimbushall · Nimbushall is a local business row for Nimbushall in Paris, France. The amount on this row is 2607.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'language_name' => 'Jonas Silva Nimbushall'
            ]
        );
        ConvenienceStoreOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Convenience Store crew 3 · Ines Horvat Nimbushall · Nimbushall'],
            [
                'phone_no' => 'Convenience Store crew 3 · Ines Horvat Nimbushall · Nimbushall',
                'station_name' => 'Ines Horvat Nimbushall',
                'skill_name' => 'Ines Horvat Nimbushall',
                'review_on' => '2026-12-02',
                'crew_note' => 'Convenience Store crew 3 · Ines Horvat Nimbushall · Nimbushall is a local business row for Nimbushall in Paris, France. The amount on this row is 2631.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'language_name' => 'Ines Horvat Nimbushall'
            ]
        );
        ConvenienceStoreOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Convenience Store crew 4 · Hugo Silva Nimbushall · Nimbushall'],
            [
                'phone_no' => 'Convenience Store crew 4 · Hugo Silva Nimbushall · Nimbushall',
                'station_name' => 'Hugo Silva Nimbushall',
                'skill_name' => 'Hugo Silva Nimbushall',
                'review_on' => '2026-12-03',
                'crew_note' => 'Convenience Store crew 4 · Hugo Silva Nimbushall · Nimbushall is a local business row for Nimbushall in Paris, France. The amount on this row is 2655.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'language_name' => 'Hugo Silva Nimbushall'
            ]
        );
        ConvenienceStoreOpsSupply::query()->updateOrCreate(
            ['contact_name' => 'Convenience Store supply 1 · Greta Horvat Nimbushall · Nimbushall'],
            [
                'contact_name' => 'Convenience Store supply 1 · Greta Horvat Nimbushall · Nimbushall',
                'quality_ok' => true,
                'warehouse_name' => 'Greta Horvat Nimbushall',
                'currency_code' => 'Paris Currency 1',
                'lead_days' => 82,
                'next_delivery' => '2026-12-27'
            ]
        );
        ConvenienceStoreOpsSupply::query()->updateOrCreate(
            ['contact_name' => 'Convenience Store supply 2 · Luca Silva Nimbushall · Nimbushall'],
            [
                'contact_name' => 'Convenience Store supply 2 · Luca Silva Nimbushall · Nimbushall',
                'quality_ok' => false,
                'warehouse_name' => 'Luca Silva Nimbushall',
                'currency_code' => 'Paris Currency 2',
                'lead_days' => 87,
                'next_delivery' => '2026-12-01'
            ]
        );
        ConvenienceStoreOpsSupply::query()->updateOrCreate(
            ['contact_name' => 'Convenience Store supply 3 · Freya Horvat Nimbushall · Nimbushall'],
            [
                'contact_name' => 'Convenience Store supply 3 · Freya Horvat Nimbushall · Nimbushall',
                'quality_ok' => true,
                'warehouse_name' => 'Freya Horvat Nimbushall',
                'currency_code' => 'Paris Currency 3',
                'lead_days' => 2,
                'next_delivery' => '2026-12-02'
            ]
        );
        ConvenienceStoreOpsSupply::query()->updateOrCreate(
            ['contact_name' => 'Convenience Store supply 4 · Mateo Silva Nimbushall · Nimbushall'],
            [
                'contact_name' => 'Convenience Store supply 4 · Mateo Silva Nimbushall · Nimbushall',
                'quality_ok' => false,
                'warehouse_name' => 'Mateo Silva Nimbushall',
                'currency_code' => 'Paris Currency 4',
                'lead_days' => 7,
                'next_delivery' => '2026-12-03'
            ]
        );
        ConvenienceStoreOpsDiary::query()->updateOrCreate(
            ['witness_name' => 'Convenience Store diary 1 · Clara Horvat Nimbushall · Nimbushall'],
            [
                'witness_name' => 'Convenience Store diary 1 · Clara Horvat Nimbushall · Nimbushall',
                'cost_impact' => 2605.00,
                'next_step' => 'Paris Next step 1',
                'diary_note' => 'Convenience Store diary 1 · Clara Horvat Nimbushall · Nimbushall is a local business row for Nimbushall in Paris, France. The amount on this row is 2605.00 EUR. It belongs on the Diary · Nimbushall book and is not reused by another application.',
                'follow_up_on' => '2026-12-27',
                'severity' => 'info'
            ]
        );
        ConvenienceStoreOpsDiary::query()->updateOrCreate(
            ['witness_name' => 'Convenience Store diary 2 · Soren Silva Nimbushall · Nimbushall'],
            [
                'witness_name' => 'Convenience Store diary 2 · Soren Silva Nimbushall · Nimbushall',
                'cost_impact' => 2629.00,
                'next_step' => 'Paris Next step 2',
                'diary_note' => 'Convenience Store diary 2 · Soren Silva Nimbushall · Nimbushall is a local business row for Nimbushall in Paris, France. The amount on this row is 2629.00 EUR. It belongs on the Diary · Nimbushall book and is not reused by another application.',
                'follow_up_on' => '2026-12-01',
                'severity' => 'watch'
            ]
        );
        ConvenienceStoreOpsDiary::query()->updateOrCreate(
            ['witness_name' => 'Convenience Store diary 3 · Petra Horvat Nimbushall · Nimbushall'],
            [
                'witness_name' => 'Convenience Store diary 3 · Petra Horvat Nimbushall · Nimbushall',
                'cost_impact' => 2653.00,
                'next_step' => 'Paris Next step 3',
                'diary_note' => 'Convenience Store diary 3 · Petra Horvat Nimbushall · Nimbushall is a local business row for Nimbushall in Paris, France. The amount on this row is 2653.00 EUR. It belongs on the Diary · Nimbushall book and is not reused by another application.',
                'follow_up_on' => '2026-12-02',
                'severity' => 'act'
            ]
        );
        ConvenienceStoreOpsDiary::query()->updateOrCreate(
            ['witness_name' => 'Convenience Store diary 4 · Nolan Silva Nimbushall · Nimbushall'],
            [
                'witness_name' => 'Convenience Store diary 4 · Nolan Silva Nimbushall · Nimbushall',
                'cost_impact' => 2677.00,
                'next_step' => 'Paris Next step 4',
                'diary_note' => 'Convenience Store diary 4 · Nolan Silva Nimbushall · Nimbushall is a local business row for Nimbushall in Paris, France. The amount on this row is 2677.00 EUR. It belongs on the Diary · Nimbushall book and is not reused by another application.',
                'follow_up_on' => '2026-12-03',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'convenience-store-ops-open'],
            [
                'title' => 'How Nimbushall opens Convenience Store',
                'excerpt' => 'In Paris, Nimbushall runs Convenience Store as the daily book of the desk, from the first quote to the paid invoice.',
                'body' => 'Nimbushall in Paris runs Convenience Store from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'convenience-store-ops-monday'],
            [
                'title' => 'Convenience Store Monday checklist',
                'category' => 'local business',
                'body' => 'Open Convenience Store, then Money · Nimbushall, then Diary · Nimbushall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
