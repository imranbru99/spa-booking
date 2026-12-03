<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SpaBookingRecord;
use App\Models\SpaBookingParty;
use App\Models\SpaBookingCash;
use App\Models\SpaBookingCrew;
use App\Models\SpaBookingSupply;
use App\Models\SpaBookingDiary;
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
                'name' => 'Willowmill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+88000000599',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@spa-booking.test'],
            [
                'name' => 'Amina Begum Willowmill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+880000005991',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@spa-booking.test'],
            [
                'name' => 'Yusuf Islam Willowmill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+880000005992',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Willowmill',
            'legal_name' => 'Willowmill Spa Booking',
            'tagline' => 'Spa Booking in Dhaka',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Bangladesh',
            'city' => 'Dhaka',
            'currency' => 'BDT',
            'address' => '699 Gulshan Avenue, Dhaka, Bangladesh',
            'timezone' => 'Asia/Dhaka',
            'locale' => 'bn_BD',
            'company_phone' => '+88000000599',
            'company_email' => 'hello@spa-booking.test',
            'whatsapp' => '88000000599',
            'service_area' => 'Dhaka, Bangladesh',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'WILL-0599',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SpaBookingRecord::query()->updateOrCreate(
            ['folio_no' => 'Spa Booking record 1 · Amina Begum Willowmill · Willowmill'],
            [
                'folio_no' => 'Spa Booking record 1 · Amina Begum Willowmill · Willowmill',
                'room_code' => 'Dhaka Room 1',
                'reference_code' => 'Dhaka Reference 1',
                'owner_name' => 'Amina Begum Willowmill',
                'channel_name' => 'Amina Begum Willowmill',
                'sequence_no' => 61
            ]
        );
        SpaBookingRecord::query()->updateOrCreate(
            ['folio_no' => 'Spa Booking record 2 · Yusuf Islam Willowmill · Willowmill'],
            [
                'folio_no' => 'Spa Booking record 2 · Yusuf Islam Willowmill · Willowmill',
                'room_code' => 'Dhaka Room 2',
                'reference_code' => 'Dhaka Reference 2',
                'owner_name' => 'Yusuf Islam Willowmill',
                'channel_name' => 'Yusuf Islam Willowmill',
                'sequence_no' => 66
            ]
        );
        SpaBookingRecord::query()->updateOrCreate(
            ['folio_no' => 'Spa Booking record 3 · Noor Begum Willowmill · Willowmill'],
            [
                'folio_no' => 'Spa Booking record 3 · Noor Begum Willowmill · Willowmill',
                'room_code' => 'Dhaka Room 3',
                'reference_code' => 'Dhaka Reference 3',
                'owner_name' => 'Noor Begum Willowmill',
                'channel_name' => 'Noor Begum Willowmill',
                'sequence_no' => 71
            ]
        );
        SpaBookingRecord::query()->updateOrCreate(
            ['folio_no' => 'Spa Booking record 4 · Farid Islam Willowmill · Willowmill'],
            [
                'folio_no' => 'Spa Booking record 4 · Farid Islam Willowmill · Willowmill',
                'room_code' => 'Dhaka Room 4',
                'reference_code' => 'Dhaka Reference 4',
                'owner_name' => 'Farid Islam Willowmill',
                'channel_name' => 'Farid Islam Willowmill',
                'sequence_no' => 76
            ]
        );
        SpaBookingParty::query()->updateOrCreate(
            ['guest_name' => 'Spa Booking party 1 · Hana Begum Willowmill · Willowmill'],
            [
                'guest_name' => 'Spa Booking party 1 · Hana Begum Willowmill · Willowmill',
                'folio_no' => 'Dhaka Folio 1',
                'nights' => 61,
                'window_start' => '2026-12-06 08:15:00',
                'window_end' => '2026-12-06 08:15:00',
                'balance_due' => 1832.00
            ]
        );
        SpaBookingParty::query()->updateOrCreate(
            ['guest_name' => 'Spa Booking party 2 · Imran Islam Willowmill · Willowmill'],
            [
                'guest_name' => 'Spa Booking party 2 · Imran Islam Willowmill · Willowmill',
                'folio_no' => 'Dhaka Folio 2',
                'nights' => 66,
                'window_start' => '2026-12-07 09:15:00',
                'window_end' => '2026-12-07 09:15:00',
                'balance_due' => 1856.00
            ]
        );
        SpaBookingParty::query()->updateOrCreate(
            ['guest_name' => 'Spa Booking party 3 · Sadia Begum Willowmill · Willowmill'],
            [
                'guest_name' => 'Spa Booking party 3 · Sadia Begum Willowmill · Willowmill',
                'folio_no' => 'Dhaka Folio 3',
                'nights' => 71,
                'window_start' => '2026-12-08 10:15:00',
                'window_end' => '2026-12-08 10:15:00',
                'balance_due' => 1880.00
            ]
        );
        SpaBookingParty::query()->updateOrCreate(
            ['guest_name' => 'Spa Booking party 4 · Rahim Islam Willowmill · Willowmill'],
            [
                'guest_name' => 'Spa Booking party 4 · Rahim Islam Willowmill · Willowmill',
                'folio_no' => 'Dhaka Folio 4',
                'nights' => 76,
                'window_start' => '2026-12-09 11:15:00',
                'window_end' => '2026-12-09 11:15:00',
                'balance_due' => 1904.00
            ]
        );
        SpaBookingCash::query()->updateOrCreate(
            ['money_title' => 'Spa Booking cash 1 · Lamia Begum Willowmill · Willowmill'],
            [
                'money_title' => 'Spa Booking cash 1 · Lamia Begum Willowmill · Willowmill',
                'net_amount' => 1843.00,
                'method_name' => 'cash',
                'money_state' => 'draft',
                'reference_code' => 'Dhaka Reference 1',
                'money_note' => 'Spa Booking cash 1 · Lamia Begum Willowmill · Willowmill is a hospitality row for Willowmill in Dhaka, Bangladesh. The amount on this row is 1843.00 BDT. It belongs on the Money · Willowmill book and is not reused by another application.'
            ]
        );
        SpaBookingCash::query()->updateOrCreate(
            ['money_title' => 'Spa Booking cash 2 · Kabir Islam Willowmill · Willowmill'],
            [
                'money_title' => 'Spa Booking cash 2 · Kabir Islam Willowmill · Willowmill',
                'net_amount' => 1867.00,
                'method_name' => 'card',
                'money_state' => 'sent',
                'reference_code' => 'Dhaka Reference 2',
                'money_note' => 'Spa Booking cash 2 · Kabir Islam Willowmill · Willowmill is a hospitality row for Willowmill in Dhaka, Bangladesh. The amount on this row is 1867.00 BDT. It belongs on the Money · Willowmill book and is not reused by another application.'
            ]
        );
        SpaBookingCash::query()->updateOrCreate(
            ['money_title' => 'Spa Booking cash 3 · Nusrat Begum Willowmill · Willowmill'],
            [
                'money_title' => 'Spa Booking cash 3 · Nusrat Begum Willowmill · Willowmill',
                'net_amount' => 1891.00,
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'reference_code' => 'Dhaka Reference 3',
                'money_note' => 'Spa Booking cash 3 · Nusrat Begum Willowmill · Willowmill is a hospitality row for Willowmill in Dhaka, Bangladesh. The amount on this row is 1891.00 BDT. It belongs on the Money · Willowmill book and is not reused by another application.'
            ]
        );
        SpaBookingCash::query()->updateOrCreate(
            ['money_title' => 'Spa Booking cash 4 · Tariq Islam Willowmill · Willowmill'],
            [
                'money_title' => 'Spa Booking cash 4 · Tariq Islam Willowmill · Willowmill',
                'net_amount' => 1915.00,
                'method_name' => 'credit',
                'money_state' => 'paid',
                'reference_code' => 'Dhaka Reference 4',
                'money_note' => 'Spa Booking cash 4 · Tariq Islam Willowmill · Willowmill is a hospitality row for Willowmill in Dhaka, Bangladesh. The amount on this row is 1915.00 BDT. It belongs on the Money · Willowmill book and is not reused by another application.'
            ]
        );
        SpaBookingCrew::query()->updateOrCreate(
            ['crew_name' => 'Spa Booking crew 1 · Amina Begum Willowmill · Willowmill'],
            [
                'crew_name' => 'Spa Booking crew 1 · Amina Begum Willowmill · Willowmill',
                'hired_on' => '2026-12-06',
                'hours_week' => 61,
                'active_crew' => true,
                'skill_name' => 'Amina Begum Willowmill',
                'crew_note' => 'Spa Booking crew 1 · Amina Begum Willowmill · Willowmill is a hospitality row for Willowmill in Dhaka, Bangladesh. The amount on this row is 1854.00 BDT. It belongs on the Crew · Dhaka book and is not reused by another application.'
            ]
        );
        SpaBookingCrew::query()->updateOrCreate(
            ['crew_name' => 'Spa Booking crew 2 · Yusuf Islam Willowmill · Willowmill'],
            [
                'crew_name' => 'Spa Booking crew 2 · Yusuf Islam Willowmill · Willowmill',
                'hired_on' => '2026-12-07',
                'hours_week' => 66,
                'active_crew' => false,
                'skill_name' => 'Yusuf Islam Willowmill',
                'crew_note' => 'Spa Booking crew 2 · Yusuf Islam Willowmill · Willowmill is a hospitality row for Willowmill in Dhaka, Bangladesh. The amount on this row is 1878.00 BDT. It belongs on the Crew · Dhaka book and is not reused by another application.'
            ]
        );
        SpaBookingCrew::query()->updateOrCreate(
            ['crew_name' => 'Spa Booking crew 3 · Noor Begum Willowmill · Willowmill'],
            [
                'crew_name' => 'Spa Booking crew 3 · Noor Begum Willowmill · Willowmill',
                'hired_on' => '2026-12-08',
                'hours_week' => 71,
                'active_crew' => true,
                'skill_name' => 'Noor Begum Willowmill',
                'crew_note' => 'Spa Booking crew 3 · Noor Begum Willowmill · Willowmill is a hospitality row for Willowmill in Dhaka, Bangladesh. The amount on this row is 1902.00 BDT. It belongs on the Crew · Dhaka book and is not reused by another application.'
            ]
        );
        SpaBookingCrew::query()->updateOrCreate(
            ['crew_name' => 'Spa Booking crew 4 · Farid Islam Willowmill · Willowmill'],
            [
                'crew_name' => 'Spa Booking crew 4 · Farid Islam Willowmill · Willowmill',
                'hired_on' => '2026-12-09',
                'hours_week' => 76,
                'active_crew' => false,
                'skill_name' => 'Farid Islam Willowmill',
                'crew_note' => 'Spa Booking crew 4 · Farid Islam Willowmill · Willowmill is a hospitality row for Willowmill in Dhaka, Bangladesh. The amount on this row is 1926.00 BDT. It belongs on the Crew · Dhaka book and is not reused by another application.'
            ]
        );
        SpaBookingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Spa Booking supply 1 · Hana Begum Willowmill · Willowmill'],
            [
                'supplier_name' => 'Spa Booking supply 1 · Hana Begum Willowmill · Willowmill',
                'lead_days' => 61,
                'contact_name' => 'Hana Begum Willowmill',
                'min_order' => 61,
                'contract_until' => '2026-12-06',
                'warehouse_name' => 'Hana Begum Willowmill'
            ]
        );
        SpaBookingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Spa Booking supply 2 · Imran Islam Willowmill · Willowmill'],
            [
                'supplier_name' => 'Spa Booking supply 2 · Imran Islam Willowmill · Willowmill',
                'lead_days' => 66,
                'contact_name' => 'Imran Islam Willowmill',
                'min_order' => 66,
                'contract_until' => '2026-12-07',
                'warehouse_name' => 'Imran Islam Willowmill'
            ]
        );
        SpaBookingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Spa Booking supply 3 · Sadia Begum Willowmill · Willowmill'],
            [
                'supplier_name' => 'Spa Booking supply 3 · Sadia Begum Willowmill · Willowmill',
                'lead_days' => 71,
                'contact_name' => 'Sadia Begum Willowmill',
                'min_order' => 71,
                'contract_until' => '2026-12-08',
                'warehouse_name' => 'Sadia Begum Willowmill'
            ]
        );
        SpaBookingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Spa Booking supply 4 · Rahim Islam Willowmill · Willowmill'],
            [
                'supplier_name' => 'Spa Booking supply 4 · Rahim Islam Willowmill · Willowmill',
                'lead_days' => 76,
                'contact_name' => 'Rahim Islam Willowmill',
                'min_order' => 76,
                'contract_until' => '2026-12-09',
                'warehouse_name' => 'Rahim Islam Willowmill'
            ]
        );
        SpaBookingDiary::query()->updateOrCreate(
            ['entry_title' => 'Spa Booking diary 1 · Lamia Begum Willowmill · Willowmill'],
            [
                'entry_title' => 'Spa Booking diary 1 · Lamia Begum Willowmill · Willowmill',
                'closed_flag' => true,
                'severity' => 'info',
                'witness_name' => 'Lamia Begum Willowmill',
                'minutes_spent' => 61,
                'public_flag' => true
            ]
        );
        SpaBookingDiary::query()->updateOrCreate(
            ['entry_title' => 'Spa Booking diary 2 · Kabir Islam Willowmill · Willowmill'],
            [
                'entry_title' => 'Spa Booking diary 2 · Kabir Islam Willowmill · Willowmill',
                'closed_flag' => false,
                'severity' => 'watch',
                'witness_name' => 'Kabir Islam Willowmill',
                'minutes_spent' => 66,
                'public_flag' => false
            ]
        );
        SpaBookingDiary::query()->updateOrCreate(
            ['entry_title' => 'Spa Booking diary 3 · Nusrat Begum Willowmill · Willowmill'],
            [
                'entry_title' => 'Spa Booking diary 3 · Nusrat Begum Willowmill · Willowmill',
                'closed_flag' => true,
                'severity' => 'act',
                'witness_name' => 'Nusrat Begum Willowmill',
                'minutes_spent' => 71,
                'public_flag' => true
            ]
        );
        SpaBookingDiary::query()->updateOrCreate(
            ['entry_title' => 'Spa Booking diary 4 · Tariq Islam Willowmill · Willowmill'],
            [
                'entry_title' => 'Spa Booking diary 4 · Tariq Islam Willowmill · Willowmill',
                'closed_flag' => false,
                'severity' => 'stop',
                'witness_name' => 'Tariq Islam Willowmill',
                'minutes_spent' => 76,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'spa-booking-open'],
            [
                'title' => 'How Willowmill opens Spa Booking',
                'excerpt' => 'Willowmill\'s Spa Booking is the hospitality record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Willowmill in Dhaka runs Spa Booking from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'spa-booking-monday'],
            [
                'title' => 'Spa Booking Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Spa Booking, then Money · Willowmill, then Diary · Willowmill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
