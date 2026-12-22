<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\AutomationRule;
use App\Models\Customer;
use App\Models\CustomerContact;
use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\LeadStatus;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@crm.local'],
            [
                'name' => 'Admin Manager',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+15550100',
                'is_active' => true,
                'timezone' => 'UTC',
                'notification_preferences' => ['push' => true, 'in_app' => true, 'daily_summary' => true],
            ]
        );

        $rep1 = User::firstOrCreate(
            ['email' => 'sarah@crm.local'],
            [
                'name' => 'Sarah Johnson',
                'password' => Hash::make('password'),
                'role' => 'rep',
                'phone' => '+15550101',
                'is_active' => true,
                'timezone' => 'UTC',
                'notification_preferences' => ['push' => true, 'in_app' => true, 'daily_summary' => true],
            ]
        );

        $rep2 = User::firstOrCreate(
            ['email' => 'ali@crm.local'],
            [
                'name' => 'Ali Khan',
                'password' => Hash::make('password'),
                'role' => 'rep',
                'phone' => '+15550102',
                'is_active' => true,
                'timezone' => 'UTC',
                'notification_preferences' => ['push' => true, 'in_app' => true, 'daily_summary' => true],
            ]
        );

        $sources = ['Website', 'Facebook', 'Instagram', 'WhatsApp', 'Manual'];
        foreach ($sources as $i => $name) {
            LeadSource::firstOrCreate(['name' => $name], ['is_active' => true, 'sort_order' => $i + 1]);
        }

        $statuses = [
            ['name' => 'New', 'slug' => 'new', 'color' => '#0d6efd', 'sort_order' => 1, 'is_default' => true],
            ['name' => 'Contacted', 'slug' => 'contacted', 'color' => '#0dcaf0', 'sort_order' => 2],
            ['name' => 'Interested', 'slug' => 'interested', 'color' => '#6f42c1', 'sort_order' => 3],
            ['name' => 'Proposal Sent', 'slug' => 'proposal-sent', 'color' => '#fd7e14', 'sort_order' => 4],
            ['name' => 'Negotiation', 'slug' => 'negotiation', 'color' => '#ffc107', 'sort_order' => 5],
            ['name' => 'Won', 'slug' => 'won', 'color' => '#198754', 'sort_order' => 6, 'is_won' => true],
            ['name' => 'Lost', 'slug' => 'lost', 'color' => '#dc3545', 'sort_order' => 7, 'is_lost' => true],
        ];
        foreach ($statuses as $s) {
            LeadStatus::firstOrCreate(['slug' => $s['slug']], $s);
        }

        $services = [
            ['name' => 'Web Development', 'category' => 'Development'],
            ['name' => 'Mobile App', 'category' => 'Development'],
            ['name' => 'Digital Marketing', 'category' => 'Marketing'],
            ['name' => 'SEO Optimization', 'category' => 'Marketing'],
            ['name' => 'IT Consulting', 'category' => 'Consulting'],
        ];
        foreach ($services as $srv) {
            Service::firstOrCreate(['name' => $srv['name']], $srv);
        }

        $rules = [
            [
                'key' => 'auto_first_call',
                'name' => 'Auto-create first call task',
                'description' => 'When a new lead is added, automatically create a first-call follow-up task.',
                'is_enabled' => true,
                'config' => ['delay_minutes' => 30],
            ],
            [
                'key' => 'notify_lead_assigned',
                'name' => 'Notify on lead assignment',
                'description' => 'When a lead is assigned, notify the assigned salesperson.',
                'is_enabled' => true,
                'config' => [],
            ],
            [
                'key' => 'upcoming_followup_push',
                'name' => 'Upcoming follow-up push reminder',
                'description' => 'When a follow-up is approaching, send a push & in-app notification.',
                'is_enabled' => true,
                'config' => ['default_minutes_before' => 15],
            ],
            [
                'key' => 'overdue_task_alert',
                'name' => 'Overdue task notification',
                'description' => 'When a task becomes overdue, notify the assigned salesperson.',
                'is_enabled' => true,
                'config' => [],
            ],
            [
                'key' => 'uncontacted_lead_alert',
                'name' => 'Uncontacted lead alert',
                'description' => 'If a lead is not contacted within the configured hours, send an alert.',
                'is_enabled' => true,
                'config' => ['hours' => 24],
            ],
            [
                'key' => 'proposal_sent_followup',
                'name' => 'Auto-schedule follow-up on Proposal Sent',
                'description' => 'When a lead moves to Proposal Sent, automatically schedule the next follow-up.',
                'is_enabled' => true,
                'config' => ['delay_days' => 3],
            ],
            [
                'key' => 'won_conversion_stats',
                'name' => 'Update conversion stats on Won',
                'description' => 'When a lead becomes Won, log conversion activity and update stats.',
                'is_enabled' => true,
                'config' => [],
            ],
            [
                'key' => 'inactive_lead_flag',
                'name' => 'Flag inactive leads',
                'description' => 'When a lead has no activity for a specified number of days, flag it as inactive.',
                'is_enabled' => true,
                'config' => ['days' => 14],
            ],
            [
                'key' => 'daily_morning_summary',
                'name' => 'Daily morning task summary',
                'description' => 'Send daily morning reminders for pending activities.',
                'is_enabled' => true,
                'config' => ['time' => '08:30'],
            ],
        ];
        foreach ($rules as $rule) {
            AutomationRule::firstOrCreate(['key' => $rule['key']], $rule);
        }

        $defaultSettings = [
            ['key' => 'company_name', 'value' => 'Simple Sales CRM', 'group' => 'company'],
            ['key' => 'company_email', 'value' => 'sales@crm.local', 'group' => 'company'],
            ['key' => 'company_phone', 'value' => '+15550199', 'group' => 'company'],
            ['key' => 'default_reminder_minutes', 'value' => '15', 'group' => 'followup'],
            ['key' => 'working_hours_start', 'value' => '09:00', 'group' => 'schedule'],
            ['key' => 'working_hours_end', 'value' => '18:00', 'group' => 'schedule'],
            ['key' => 'holidays', 'value' => 'Saturday, Sunday', 'group' => 'schedule'],
        ];
        foreach ($defaultSettings as $st) {
            Setting::firstOrCreate(['key' => $st['key']], $st);
        }

        if (Lead::count() === 0) {
            $newStatus = LeadStatus::where('slug', 'new')->first();
            $contactedStatus = LeadStatus::where('slug', 'contacted')->first();
            $proposalStatus = LeadStatus::where('slug', 'proposal-sent')->first();
            $wonStatus = LeadStatus::where('slug', 'won')->first();

            $webSource = LeadSource::where('name', 'Website')->first();
            $waSource = LeadSource::where('name', 'WhatsApp')->first();
            $webService = Service::where('name', 'Web Development')->first();
            $appService = Service::where('name', 'Mobile App')->first();

            $lead1 = Lead::create([
                'name' => 'David Miller',
                'phone' => '+15551234567',
                'email' => 'david@acme.test',
                'company' => 'Acme Corp',
                'city' => 'Austin',
                'service_id' => $webService->id,
                'estimated_budget' => 4500.00,
                'lead_source_id' => $webSource->id,
                'lead_status_id' => $newStatus->id,
                'assigned_to' => $rep1->id,
                'last_activity_at' => now(),
                'created_by' => $admin->id,
            ]);

            $lead2 = Lead::create([
                'name' => 'Elena Rostova',
                'phone' => '+15559876543',
                'email' => 'elena@brightstudio.test',
                'company' => 'Bright Studio',
                'city' => 'Seattle',
                'service_id' => $appService->id,
                'estimated_budget' => 12000.00,
                'lead_source_id' => $waSource->id,
                'lead_status_id' => $proposalStatus->id,
                'assigned_to' => $rep2->id,
                'last_activity_at' => now()->subHours(4),
                'created_by' => $admin->id,
            ]);

            $lead3 = Lead::create([
                'name' => 'Marcus Vance',
                'phone' => '+15552223344',
                'email' => 'marcus@vancelogistics.test',
                'company' => 'Vance Logistics',
                'city' => 'Chicago',
                'service_id' => $webService->id,
                'estimated_budget' => 7800.00,
                'lead_source_id' => $webSource->id,
                'lead_status_id' => $wonStatus->id,
                'assigned_to' => $rep1->id,
                'last_activity_at' => now()->subDay(),
                'created_by' => $admin->id,
            ]);

            $customer = Customer::create([
                'lead_id' => $lead3->id,
                'company_name' => 'Vance Logistics',
                'primary_contact_name' => 'Marcus Vance',
                'phone' => '+15552223344',
                'email' => 'marcus@vancelogistics.test',
                'city' => 'Chicago',
                'assigned_to' => $rep1->id,
                'notes' => 'Converted from Website lead.',
            ]);

            CustomerContact::create([
                'customer_id' => $customer->id,
                'name' => 'Marcus Vance',
                'role' => 'Operations Director',
                'phone' => '+15552223344',
                'email' => 'marcus@vancelogistics.test',
                'is_primary' => true,
            ]);

            FollowUp::create([
                'subject_type' => Lead::class,
                'subject_id' => $lead1->id,
                'user_id' => $rep1->id,
                'type' => 'Call',
                'title' => 'First discovery call with David Miller',
                'scheduled_at' => now()->addMinutes(45),
                'reminder_minutes_before' => 15,
                'status' => 'pending',
            ]);

            FollowUp::create([
                'subject_type' => Lead::class,
                'subject_id' => $lead2->id,
                'user_id' => $rep2->id,
                'type' => 'Meeting',
                'title' => 'Proposal review meeting',
                'scheduled_at' => now()->subHours(2),
                'reminder_minutes_before' => 15,
                'status' => 'pending',
            ]);

            Activity::create([
                'subject_type' => Lead::class,
                'subject_id' => $lead1->id,
                'user_id' => $admin->id,
                'type' => 'system',
                'title' => 'Lead created',
                'description' => 'Lead added from Website and assigned to Sarah Johnson.',
            ]);
        }
    }
}
