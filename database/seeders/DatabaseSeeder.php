<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PropertyNotificationRecord;
use App\Models\PropertyNotificationParty;
use App\Models\PropertyNotificationCash;
use App\Models\PropertyNotificationCrew;
use App\Models\PropertyNotificationSupply;
use App\Models\PropertyNotificationDiary;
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
                'name' => 'Goldentable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5500000423',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@property-notification.test'],
            [
                'name' => 'Mateo Ibarra Goldentable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+55000004231',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@property-notification.test'],
            [
                'name' => 'Sofia Fernandes Goldentable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+55000004232',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Goldentable',
            'legal_name' => 'Goldentable Property Notification',
            'tagline' => 'Property Notification in Sao Paulo',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Brazil',
            'city' => 'Sao Paulo',
            'currency' => 'BRL',
            'address' => '523 Avenida Paulista, Sao Paulo, Brazil',
            'timezone' => 'America/Sao_Paulo',
            'locale' => 'pt_BR',
            'company_phone' => '+5500000423',
            'company_email' => 'hello@property-notification.test',
            'whatsapp' => '5500000423',
            'service_area' => 'Sao Paulo, Brazil',
            'tax_name' => 'ICMS',
            'tax_rate' => '18',
            'invoice_prefix' => 'GOLD-0423',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PropertyNotificationRecord::query()->updateOrCreate(
            ['property_code' => 'Property Notification record 1 · Mateo Ibarra Goldentable · Goldentable'],
            [
                'property_code' => 'Property Notification record 1 · Mateo Ibarra Goldentable · Goldentable',
                'address_line' => 'Sao Paulo Address 1',
                'available_on' => '2026-12-19',
                'property_state' => 'vacant',
                'location_name' => 'Mateo Ibarra Goldentable',
                'renewal_on' => '2026-12-19'
            ]
        );
        PropertyNotificationRecord::query()->updateOrCreate(
            ['property_code' => 'Property Notification record 2 · Sofia Fernandes Goldentable · Goldentable'],
            [
                'property_code' => 'Property Notification record 2 · Sofia Fernandes Goldentable · Goldentable',
                'address_line' => 'Sao Paulo Address 2',
                'available_on' => '2026-12-20',
                'property_state' => 'occupied',
                'location_name' => 'Sofia Fernandes Goldentable',
                'renewal_on' => '2026-12-20'
            ]
        );
        PropertyNotificationRecord::query()->updateOrCreate(
            ['property_code' => 'Property Notification record 3 · Camila Ibarra Goldentable · Goldentable'],
            [
                'property_code' => 'Property Notification record 3 · Camila Ibarra Goldentable · Goldentable',
                'address_line' => 'Sao Paulo Address 3',
                'available_on' => '2026-12-21',
                'property_state' => 'listed',
                'location_name' => 'Camila Ibarra Goldentable',
                'renewal_on' => '2026-12-21'
            ]
        );
        PropertyNotificationRecord::query()->updateOrCreate(
            ['property_code' => 'Property Notification record 4 · Andre Fernandes Goldentable · Goldentable'],
            [
                'property_code' => 'Property Notification record 4 · Andre Fernandes Goldentable · Goldentable',
                'address_line' => 'Sao Paulo Address 4',
                'available_on' => '2026-12-22',
                'property_state' => 'maintenance',
                'location_name' => 'Andre Fernandes Goldentable',
                'renewal_on' => '2026-12-22'
            ]
        );
        PropertyNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Property Notification party 1 · Lucia Ibarra Goldentable · Goldentable'],
            [
                'account_name' => 'Property Notification party 1 · Lucia Ibarra Goldentable · Goldentable',
                'contact_name' => 'Lucia Ibarra Goldentable',
                'since_on' => '2026-12-19',
                'location_name' => 'Lucia Ibarra Goldentable',
                'window_start' => '2026-12-19 08:15:00',
                'tax_amount' => 3288.00
            ]
        );
        PropertyNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Property Notification party 2 · Diego Fernandes Goldentable · Goldentable'],
            [
                'account_name' => 'Property Notification party 2 · Diego Fernandes Goldentable · Goldentable',
                'contact_name' => 'Diego Fernandes Goldentable',
                'since_on' => '2026-12-20',
                'location_name' => 'Diego Fernandes Goldentable',
                'window_start' => '2026-12-20 09:15:00',
                'tax_amount' => 3312.00
            ]
        );
        PropertyNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Property Notification party 3 · Valentina Ibarra Goldentable · Goldentable'],
            [
                'account_name' => 'Property Notification party 3 · Valentina Ibarra Goldentable · Goldentable',
                'contact_name' => 'Valentina Ibarra Goldentable',
                'since_on' => '2026-12-21',
                'location_name' => 'Valentina Ibarra Goldentable',
                'window_start' => '2026-12-21 10:15:00',
                'tax_amount' => 3336.00
            ]
        );
        PropertyNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Property Notification party 4 · Noah Fernandes Goldentable · Goldentable'],
            [
                'account_name' => 'Property Notification party 4 · Noah Fernandes Goldentable · Goldentable',
                'contact_name' => 'Noah Fernandes Goldentable',
                'since_on' => '2026-12-22',
                'location_name' => 'Noah Fernandes Goldentable',
                'window_start' => '2026-12-22 11:15:00',
                'tax_amount' => 3360.00
            ]
        );
        PropertyNotificationCash::query()->updateOrCreate(
            ['reference_code' => 'Property Notification cash 1 · Isabella Ibarra Goldentable · Goldentable'],
            [
                'reference_code' => 'Property Notification cash 1 · Isabella Ibarra Goldentable · Goldentable',
                'chase_on' => '2026-12-19',
                'receipt_sent' => true,
                'approved_flag' => true,
                'net_amount' => 3299.00,
                'method_name' => 'cash'
            ]
        );
        PropertyNotificationCash::query()->updateOrCreate(
            ['reference_code' => 'Property Notification cash 2 · Leo Fernandes Goldentable · Goldentable'],
            [
                'reference_code' => 'Property Notification cash 2 · Leo Fernandes Goldentable · Goldentable',
                'chase_on' => '2026-12-20',
                'receipt_sent' => false,
                'approved_flag' => false,
                'net_amount' => 3323.00,
                'method_name' => 'card'
            ]
        );
        PropertyNotificationCash::query()->updateOrCreate(
            ['reference_code' => 'Property Notification cash 3 · Maya Ibarra Goldentable · Goldentable'],
            [
                'reference_code' => 'Property Notification cash 3 · Maya Ibarra Goldentable · Goldentable',
                'chase_on' => '2026-12-21',
                'receipt_sent' => true,
                'approved_flag' => true,
                'net_amount' => 3347.00,
                'method_name' => 'transfer'
            ]
        );
        PropertyNotificationCash::query()->updateOrCreate(
            ['reference_code' => 'Property Notification cash 4 · Owen Fernandes Goldentable · Goldentable'],
            [
                'reference_code' => 'Property Notification cash 4 · Owen Fernandes Goldentable · Goldentable',
                'chase_on' => '2026-12-22',
                'receipt_sent' => false,
                'approved_flag' => false,
                'net_amount' => 3371.00,
                'method_name' => 'credit'
            ]
        );
        PropertyNotificationCrew::query()->updateOrCreate(
            ['skill_name' => 'Property Notification crew 1 · Mateo Ibarra Goldentable · Goldentable'],
            [
                'skill_name' => 'Property Notification crew 1 · Mateo Ibarra Goldentable · Goldentable',
                'review_on' => '2026-12-19',
                'overtime_ok' => true,
                'hired_on' => '2026-12-19',
                'hours_week' => 65,
                'active_crew' => true
            ]
        );
        PropertyNotificationCrew::query()->updateOrCreate(
            ['skill_name' => 'Property Notification crew 2 · Sofia Fernandes Goldentable · Goldentable'],
            [
                'skill_name' => 'Property Notification crew 2 · Sofia Fernandes Goldentable · Goldentable',
                'review_on' => '2026-12-20',
                'overtime_ok' => false,
                'hired_on' => '2026-12-20',
                'hours_week' => 70,
                'active_crew' => false
            ]
        );
        PropertyNotificationCrew::query()->updateOrCreate(
            ['skill_name' => 'Property Notification crew 3 · Camila Ibarra Goldentable · Goldentable'],
            [
                'skill_name' => 'Property Notification crew 3 · Camila Ibarra Goldentable · Goldentable',
                'review_on' => '2026-12-21',
                'overtime_ok' => true,
                'hired_on' => '2026-12-21',
                'hours_week' => 75,
                'active_crew' => true
            ]
        );
        PropertyNotificationCrew::query()->updateOrCreate(
            ['skill_name' => 'Property Notification crew 4 · Andre Fernandes Goldentable · Goldentable'],
            [
                'skill_name' => 'Property Notification crew 4 · Andre Fernandes Goldentable · Goldentable',
                'review_on' => '2026-12-22',
                'overtime_ok' => false,
                'hired_on' => '2026-12-22',
                'hours_week' => 80,
                'active_crew' => false
            ]
        );
        PropertyNotificationSupply::query()->updateOrCreate(
            ['contact_name' => 'Property Notification supply 1 · Lucia Ibarra Goldentable · Goldentable'],
            [
                'contact_name' => 'Property Notification supply 1 · Lucia Ibarra Goldentable · Goldentable',
                'quality_ok' => true,
                'warehouse_name' => 'Lucia Ibarra Goldentable',
                'tax_number' => 'Sao Paulo Tax number 1',
                'lead_days' => 65,
                'preferred' => true
            ]
        );
        PropertyNotificationSupply::query()->updateOrCreate(
            ['contact_name' => 'Property Notification supply 2 · Diego Fernandes Goldentable · Goldentable'],
            [
                'contact_name' => 'Property Notification supply 2 · Diego Fernandes Goldentable · Goldentable',
                'quality_ok' => false,
                'warehouse_name' => 'Diego Fernandes Goldentable',
                'tax_number' => 'Sao Paulo Tax number 2',
                'lead_days' => 70,
                'preferred' => false
            ]
        );
        PropertyNotificationSupply::query()->updateOrCreate(
            ['contact_name' => 'Property Notification supply 3 · Valentina Ibarra Goldentable · Goldentable'],
            [
                'contact_name' => 'Property Notification supply 3 · Valentina Ibarra Goldentable · Goldentable',
                'quality_ok' => true,
                'warehouse_name' => 'Valentina Ibarra Goldentable',
                'tax_number' => 'Sao Paulo Tax number 3',
                'lead_days' => 75,
                'preferred' => true
            ]
        );
        PropertyNotificationSupply::query()->updateOrCreate(
            ['contact_name' => 'Property Notification supply 4 · Noah Fernandes Goldentable · Goldentable'],
            [
                'contact_name' => 'Property Notification supply 4 · Noah Fernandes Goldentable · Goldentable',
                'quality_ok' => false,
                'warehouse_name' => 'Noah Fernandes Goldentable',
                'tax_number' => 'Sao Paulo Tax number 4',
                'lead_days' => 80,
                'preferred' => false
            ]
        );
        PropertyNotificationDiary::query()->updateOrCreate(
            ['next_step' => 'Property Notification diary 1 · Isabella Ibarra Goldentable · Goldentable'],
            [
                'next_step' => 'Property Notification diary 1 · Isabella Ibarra Goldentable · Goldentable',
                'closed_flag' => true,
                'entry_body' => 'Property Notification diary 1 · Isabella Ibarra Goldentable · Goldentable is a real estate row for Goldentable in Sao Paulo, Brazil. The amount on this row is 3332.00 BRL. It belongs on the Diary · Goldentable book and is not reused by another application.',
                'severity' => 'info',
                'cost_impact' => 3332.00,
                'public_flag' => true
            ]
        );
        PropertyNotificationDiary::query()->updateOrCreate(
            ['next_step' => 'Property Notification diary 2 · Leo Fernandes Goldentable · Goldentable'],
            [
                'next_step' => 'Property Notification diary 2 · Leo Fernandes Goldentable · Goldentable',
                'closed_flag' => false,
                'entry_body' => 'Property Notification diary 2 · Leo Fernandes Goldentable · Goldentable is a real estate row for Goldentable in Sao Paulo, Brazil. The amount on this row is 3356.00 BRL. It belongs on the Diary · Goldentable book and is not reused by another application.',
                'severity' => 'watch',
                'cost_impact' => 3356.00,
                'public_flag' => false
            ]
        );
        PropertyNotificationDiary::query()->updateOrCreate(
            ['next_step' => 'Property Notification diary 3 · Maya Ibarra Goldentable · Goldentable'],
            [
                'next_step' => 'Property Notification diary 3 · Maya Ibarra Goldentable · Goldentable',
                'closed_flag' => true,
                'entry_body' => 'Property Notification diary 3 · Maya Ibarra Goldentable · Goldentable is a real estate row for Goldentable in Sao Paulo, Brazil. The amount on this row is 3380.00 BRL. It belongs on the Diary · Goldentable book and is not reused by another application.',
                'severity' => 'act',
                'cost_impact' => 3380.00,
                'public_flag' => true
            ]
        );
        PropertyNotificationDiary::query()->updateOrCreate(
            ['next_step' => 'Property Notification diary 4 · Owen Fernandes Goldentable · Goldentable'],
            [
                'next_step' => 'Property Notification diary 4 · Owen Fernandes Goldentable · Goldentable',
                'closed_flag' => false,
                'entry_body' => 'Property Notification diary 4 · Owen Fernandes Goldentable · Goldentable is a real estate row for Goldentable in Sao Paulo, Brazil. The amount on this row is 3404.00 BRL. It belongs on the Diary · Goldentable book and is not reused by another application.',
                'severity' => 'stop',
                'cost_impact' => 3404.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'property-notification-open'],
            [
                'title' => 'How Goldentable opens Property Notification',
                'excerpt' => 'Goldentable\'s Property Notification is the real estate record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Goldentable in Sao Paulo runs Property Notification from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'property-notification-monday'],
            [
                'title' => 'Property Notification Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Property Notification, then Money · Goldentable, then Diary · Goldentable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
