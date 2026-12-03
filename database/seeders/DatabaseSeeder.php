<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EquipmentMaintenancePropertyRecord;
use App\Models\EquipmentMaintenancePropertyParty;
use App\Models\EquipmentMaintenancePropertyCash;
use App\Models\EquipmentMaintenancePropertyCrew;
use App\Models\EquipmentMaintenancePropertySupply;
use App\Models\EquipmentMaintenancePropertyDiary;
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
                'name' => 'Ridgetable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25400000444',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@equipment-maintenance-property.test'],
            [
                'name' => 'Amara Abebe Ridgetable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+254000004441',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@equipment-maintenance-property.test'],
            [
                'name' => 'Chika Adebayo Ridgetable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+254000004442',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ridgetable',
            'legal_name' => 'Ridgetable Equipment Maintenance Property',
            'tagline' => 'Equipment Maintenance Property in Nairobi',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Kenya',
            'city' => 'Nairobi',
            'currency' => 'KES',
            'address' => '544 Kenyatta Avenue, Nairobi, Kenya',
            'timezone' => 'Africa/Nairobi',
            'locale' => 'en_KE',
            'company_phone' => '+25400000444',
            'company_email' => 'hello@equipment-maintenance-property.test',
            'whatsapp' => '25400000444',
            'service_area' => 'Nairobi, Kenya',
            'tax_name' => 'VAT',
            'tax_rate' => '16',
            'invoice_prefix' => 'RIDG-0444',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                EquipmentMaintenancePropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Equipment Maintenance Property record 1 · Amara Abebe Ridgetable · Ridgetable'],
            [
                'property_code' => 'Equipment Maintenance Property record 1 · Amara Abebe Ridgetable · Ridgetable',
                'address_line' => 'Nairobi Address 1',
                'listing_price' => 3676.00,
                'quantity_count' => 86,
                'balance_due' => 3676.00,
                'condition_note' => 'Equipment Maintenance Property record 1 · Amara Abebe Ridgetable · Ridgetable is a real estate row for Ridgetable in Nairobi, Kenya. The amount on this row is 3676.00 KES. It belongs on the Equipment Maintenance Property book and is not reused by another application.'
            ]
        );
        EquipmentMaintenancePropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Equipment Maintenance Property record 2 · Chika Adebayo Ridgetable · Ridgetable'],
            [
                'property_code' => 'Equipment Maintenance Property record 2 · Chika Adebayo Ridgetable · Ridgetable',
                'address_line' => 'Nairobi Address 2',
                'listing_price' => 3700.00,
                'quantity_count' => 91,
                'balance_due' => 3700.00,
                'condition_note' => 'Equipment Maintenance Property record 2 · Chika Adebayo Ridgetable · Ridgetable is a real estate row for Ridgetable in Nairobi, Kenya. The amount on this row is 3700.00 KES. It belongs on the Equipment Maintenance Property book and is not reused by another application.'
            ]
        );
        EquipmentMaintenancePropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Equipment Maintenance Property record 3 · Kwame Abebe Ridgetable · Ridgetable'],
            [
                'property_code' => 'Equipment Maintenance Property record 3 · Kwame Abebe Ridgetable · Ridgetable',
                'address_line' => 'Nairobi Address 3',
                'listing_price' => 3724.00,
                'quantity_count' => 6,
                'balance_due' => 3724.00,
                'condition_note' => 'Equipment Maintenance Property record 3 · Kwame Abebe Ridgetable · Ridgetable is a real estate row for Ridgetable in Nairobi, Kenya. The amount on this row is 3724.00 KES. It belongs on the Equipment Maintenance Property book and is not reused by another application.'
            ]
        );
        EquipmentMaintenancePropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Equipment Maintenance Property record 4 · Amina Adebayo Ridgetable · Ridgetable'],
            [
                'property_code' => 'Equipment Maintenance Property record 4 · Amina Adebayo Ridgetable · Ridgetable',
                'address_line' => 'Nairobi Address 4',
                'listing_price' => 3748.00,
                'quantity_count' => 11,
                'balance_due' => 3748.00,
                'condition_note' => 'Equipment Maintenance Property record 4 · Amina Adebayo Ridgetable · Ridgetable is a real estate row for Ridgetable in Nairobi, Kenya. The amount on this row is 3748.00 KES. It belongs on the Equipment Maintenance Property book and is not reused by another application.'
            ]
        );
        EquipmentMaintenancePropertyParty::query()->updateOrCreate(
            ['account_name' => 'Equipment Maintenance Property party 1 · Jelani Abebe Ridgetable · Ridgetable'],
            [
                'account_name' => 'Equipment Maintenance Property party 1 · Jelani Abebe Ridgetable · Ridgetable',
                'contact_name' => 'Jelani Abebe Ridgetable',
                'credit_ok' => true,
                'account_note' => 'Equipment Maintenance Property party 1 · Jelani Abebe Ridgetable · Ridgetable is a real estate row for Ridgetable in Nairobi, Kenya. The amount on this row is 3687.00 KES. It belongs on the Accounts · Equipment Maintenance Property book and is not reused by another application.',
                'owner_name' => 'Jelani Abebe Ridgetable',
                'window_start' => '2026-12-13 08:15:00'
            ]
        );
        EquipmentMaintenancePropertyParty::query()->updateOrCreate(
            ['account_name' => 'Equipment Maintenance Property party 2 · Zuri Adebayo Ridgetable · Ridgetable'],
            [
                'account_name' => 'Equipment Maintenance Property party 2 · Zuri Adebayo Ridgetable · Ridgetable',
                'contact_name' => 'Zuri Adebayo Ridgetable',
                'credit_ok' => false,
                'account_note' => 'Equipment Maintenance Property party 2 · Zuri Adebayo Ridgetable · Ridgetable is a real estate row for Ridgetable in Nairobi, Kenya. The amount on this row is 3711.00 KES. It belongs on the Accounts · Equipment Maintenance Property book and is not reused by another application.',
                'owner_name' => 'Zuri Adebayo Ridgetable',
                'window_start' => '2026-12-14 09:15:00'
            ]
        );
        EquipmentMaintenancePropertyParty::query()->updateOrCreate(
            ['account_name' => 'Equipment Maintenance Property party 3 · Kofi Abebe Ridgetable · Ridgetable'],
            [
                'account_name' => 'Equipment Maintenance Property party 3 · Kofi Abebe Ridgetable · Ridgetable',
                'contact_name' => 'Kofi Abebe Ridgetable',
                'credit_ok' => true,
                'account_note' => 'Equipment Maintenance Property party 3 · Kofi Abebe Ridgetable · Ridgetable is a real estate row for Ridgetable in Nairobi, Kenya. The amount on this row is 3735.00 KES. It belongs on the Accounts · Equipment Maintenance Property book and is not reused by another application.',
                'owner_name' => 'Kofi Abebe Ridgetable',
                'window_start' => '2026-12-15 10:15:00'
            ]
        );
        EquipmentMaintenancePropertyParty::query()->updateOrCreate(
            ['account_name' => 'Equipment Maintenance Property party 4 · Ayo Adebayo Ridgetable · Ridgetable'],
            [
                'account_name' => 'Equipment Maintenance Property party 4 · Ayo Adebayo Ridgetable · Ridgetable',
                'contact_name' => 'Ayo Adebayo Ridgetable',
                'credit_ok' => false,
                'account_note' => 'Equipment Maintenance Property party 4 · Ayo Adebayo Ridgetable · Ridgetable is a real estate row for Ridgetable in Nairobi, Kenya. The amount on this row is 3759.00 KES. It belongs on the Accounts · Equipment Maintenance Property book and is not reused by another application.',
                'owner_name' => 'Ayo Adebayo Ridgetable',
                'window_start' => '2026-12-16 11:15:00'
            ]
        );
        EquipmentMaintenancePropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Equipment Maintenance Property cash 1 · Imani Abebe Ridgetable · Ridgetable'],
            [
                'currency_code' => 'Equipment Maintenance Property cash 1 · Imani Abebe Ridgetable · Ridgetable',
                'late_fee' => 3698.00,
                'money_note' => 'Equipment Maintenance Property cash 1 · Imani Abebe Ridgetable · Ridgetable is a real estate row for Ridgetable in Nairobi, Kenya. The amount on this row is 3698.00 KES. It belongs on the Money · Ridgetable book and is not reused by another application.',
                'tax_amount' => 3698.00,
                'chase_on' => '2026-12-13',
                'receipt_sent' => true
            ]
        );
        EquipmentMaintenancePropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Equipment Maintenance Property cash 2 · Thabo Adebayo Ridgetable · Ridgetable'],
            [
                'currency_code' => 'Equipment Maintenance Property cash 2 · Thabo Adebayo Ridgetable · Ridgetable',
                'late_fee' => 3722.00,
                'money_note' => 'Equipment Maintenance Property cash 2 · Thabo Adebayo Ridgetable · Ridgetable is a real estate row for Ridgetable in Nairobi, Kenya. The amount on this row is 3722.00 KES. It belongs on the Money · Ridgetable book and is not reused by another application.',
                'tax_amount' => 3722.00,
                'chase_on' => '2026-12-14',
                'receipt_sent' => false
            ]
        );
        EquipmentMaintenancePropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Equipment Maintenance Property cash 3 · Nia Abebe Ridgetable · Ridgetable'],
            [
                'currency_code' => 'Equipment Maintenance Property cash 3 · Nia Abebe Ridgetable · Ridgetable',
                'late_fee' => 3746.00,
                'money_note' => 'Equipment Maintenance Property cash 3 · Nia Abebe Ridgetable · Ridgetable is a real estate row for Ridgetable in Nairobi, Kenya. The amount on this row is 3746.00 KES. It belongs on the Money · Ridgetable book and is not reused by another application.',
                'tax_amount' => 3746.00,
                'chase_on' => '2026-12-15',
                'receipt_sent' => true
            ]
        );
        EquipmentMaintenancePropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Equipment Maintenance Property cash 4 · Sefu Adebayo Ridgetable · Ridgetable'],
            [
                'currency_code' => 'Equipment Maintenance Property cash 4 · Sefu Adebayo Ridgetable · Ridgetable',
                'late_fee' => 3770.00,
                'money_note' => 'Equipment Maintenance Property cash 4 · Sefu Adebayo Ridgetable · Ridgetable is a real estate row for Ridgetable in Nairobi, Kenya. The amount on this row is 3770.00 KES. It belongs on the Money · Ridgetable book and is not reused by another application.',
                'tax_amount' => 3770.00,
                'chase_on' => '2026-12-16',
                'receipt_sent' => false
            ]
        );
        EquipmentMaintenancePropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Equipment Maintenance Property crew 1 · Amara Abebe Ridgetable · Ridgetable'],
            [
                'station_name' => 'Equipment Maintenance Property crew 1 · Amara Abebe Ridgetable · Ridgetable',
                'skill_name' => 'Amara Abebe Ridgetable',
                'review_on' => '2026-12-13',
                'overtime_ok' => true,
                'badge_code' => 'Nairobi Badge 1',
                'active_crew' => true
            ]
        );
        EquipmentMaintenancePropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Equipment Maintenance Property crew 2 · Chika Adebayo Ridgetable · Ridgetable'],
            [
                'station_name' => 'Equipment Maintenance Property crew 2 · Chika Adebayo Ridgetable · Ridgetable',
                'skill_name' => 'Chika Adebayo Ridgetable',
                'review_on' => '2026-12-14',
                'overtime_ok' => false,
                'badge_code' => 'Nairobi Badge 2',
                'active_crew' => false
            ]
        );
        EquipmentMaintenancePropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Equipment Maintenance Property crew 3 · Kwame Abebe Ridgetable · Ridgetable'],
            [
                'station_name' => 'Equipment Maintenance Property crew 3 · Kwame Abebe Ridgetable · Ridgetable',
                'skill_name' => 'Kwame Abebe Ridgetable',
                'review_on' => '2026-12-15',
                'overtime_ok' => true,
                'badge_code' => 'Nairobi Badge 3',
                'active_crew' => true
            ]
        );
        EquipmentMaintenancePropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Equipment Maintenance Property crew 4 · Amina Adebayo Ridgetable · Ridgetable'],
            [
                'station_name' => 'Equipment Maintenance Property crew 4 · Amina Adebayo Ridgetable · Ridgetable',
                'skill_name' => 'Amina Adebayo Ridgetable',
                'review_on' => '2026-12-16',
                'overtime_ok' => false,
                'badge_code' => 'Nairobi Badge 4',
                'active_crew' => false
            ]
        );
        EquipmentMaintenancePropertySupply::query()->updateOrCreate(
            ['supplier_name' => 'Equipment Maintenance Property supply 1 · Jelani Abebe Ridgetable · Ridgetable'],
            [
                'supplier_name' => 'Equipment Maintenance Property supply 1 · Jelani Abebe Ridgetable · Ridgetable',
                'item_name' => 'Jelani Abebe Ridgetable',
                'sku_code' => 'Nairobi Supplier SKU 1',
                'pack_qty' => 86,
                'min_order' => 86,
                'warehouse_name' => 'Jelani Abebe Ridgetable'
            ]
        );
        EquipmentMaintenancePropertySupply::query()->updateOrCreate(
            ['supplier_name' => 'Equipment Maintenance Property supply 2 · Zuri Adebayo Ridgetable · Ridgetable'],
            [
                'supplier_name' => 'Equipment Maintenance Property supply 2 · Zuri Adebayo Ridgetable · Ridgetable',
                'item_name' => 'Zuri Adebayo Ridgetable',
                'sku_code' => 'Nairobi Supplier SKU 2',
                'pack_qty' => 91,
                'min_order' => 91,
                'warehouse_name' => 'Zuri Adebayo Ridgetable'
            ]
        );
        EquipmentMaintenancePropertySupply::query()->updateOrCreate(
            ['supplier_name' => 'Equipment Maintenance Property supply 3 · Kofi Abebe Ridgetable · Ridgetable'],
            [
                'supplier_name' => 'Equipment Maintenance Property supply 3 · Kofi Abebe Ridgetable · Ridgetable',
                'item_name' => 'Kofi Abebe Ridgetable',
                'sku_code' => 'Nairobi Supplier SKU 3',
                'pack_qty' => 6,
                'min_order' => 6,
                'warehouse_name' => 'Kofi Abebe Ridgetable'
            ]
        );
        EquipmentMaintenancePropertySupply::query()->updateOrCreate(
            ['supplier_name' => 'Equipment Maintenance Property supply 4 · Ayo Adebayo Ridgetable · Ridgetable'],
            [
                'supplier_name' => 'Equipment Maintenance Property supply 4 · Ayo Adebayo Ridgetable · Ridgetable',
                'item_name' => 'Ayo Adebayo Ridgetable',
                'sku_code' => 'Nairobi Supplier SKU 4',
                'pack_qty' => 11,
                'min_order' => 11,
                'warehouse_name' => 'Ayo Adebayo Ridgetable'
            ]
        );
        EquipmentMaintenancePropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'Equipment Maintenance Property diary 1 · Imani Abebe Ridgetable · Ridgetable'],
            [
                'entry_title' => 'Equipment Maintenance Property diary 1 · Imani Abebe Ridgetable · Ridgetable',
                'happened_on' => '2026-12-13',
                'happened_at' => '2026-12-13 08:15:00',
                'closed_flag' => true,
                'severity' => 'info',
                'public_flag' => true
            ]
        );
        EquipmentMaintenancePropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'Equipment Maintenance Property diary 2 · Thabo Adebayo Ridgetable · Ridgetable'],
            [
                'entry_title' => 'Equipment Maintenance Property diary 2 · Thabo Adebayo Ridgetable · Ridgetable',
                'happened_on' => '2026-12-14',
                'happened_at' => '2026-12-14 09:15:00',
                'closed_flag' => false,
                'severity' => 'watch',
                'public_flag' => false
            ]
        );
        EquipmentMaintenancePropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'Equipment Maintenance Property diary 3 · Nia Abebe Ridgetable · Ridgetable'],
            [
                'entry_title' => 'Equipment Maintenance Property diary 3 · Nia Abebe Ridgetable · Ridgetable',
                'happened_on' => '2026-12-15',
                'happened_at' => '2026-12-15 10:15:00',
                'closed_flag' => true,
                'severity' => 'act',
                'public_flag' => true
            ]
        );
        EquipmentMaintenancePropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'Equipment Maintenance Property diary 4 · Sefu Adebayo Ridgetable · Ridgetable'],
            [
                'entry_title' => 'Equipment Maintenance Property diary 4 · Sefu Adebayo Ridgetable · Ridgetable',
                'happened_on' => '2026-12-16',
                'happened_at' => '2026-12-16 11:15:00',
                'closed_flag' => false,
                'severity' => 'stop',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'equipment-maintenance-property-open'],
            [
                'title' => 'How Ridgetable opens Equipment Maintenance Property',
                'excerpt' => 'Equipment Maintenance Property at Ridgetable is how a Nairobi portfolio opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Ridgetable in Nairobi runs Equipment Maintenance Property from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'equipment-maintenance-property-monday'],
            [
                'title' => 'Equipment Maintenance Property Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Equipment Maintenance Property, then Money · Ridgetable, then Diary · Ridgetable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
