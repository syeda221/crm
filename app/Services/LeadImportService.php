<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\AutomationRule;
use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\LeadStatus;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;

class LeadImportService
{
    /**
     * Import a single lead from an associative array (Webhook JSON or CSV row).
     *
     * @return array{status: string, lead?: Lead, reason?: string}
     */
    public function import(array $rawData, string $defaultSourceName = 'Facebook', string $originLabel = 'Google Sheet'): array
    {
        $normalized = [];
        foreach ($rawData as $key => $value) {
            $cleanKey = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '_', (string) $key), '_'));
            if ($cleanKey !== '') {
                $normalized[$cleanKey] = is_string($value) ? trim($value) : $value;
            }
        }

        $name = $this->pick($normalized, ['name', 'full_name', 'lead_name', 'customer_name', 'contact_name', 'first_name']);
        $phone = $this->pick($normalized, ['phone', 'phone_number', 'number', 'mobile', 'mobile_number', 'whatsapp', 'whatsapp_number', 'contact_number', 'tel']);
        $email = $this->pick($normalized, ['email', 'email_address', 'e_mail']);
        $company = $this->pick($normalized, ['company', 'company_name', 'business', 'business_name', 'organization']);
        $city = $this->pick($normalized, ['city', 'location', 'town', 'area']);
        $serviceName = $this->pick($normalized, ['service', 'service_interest', 'product', 'interest', 'campaign', 'campaign_name']);
        $budgetRaw = $this->pick($normalized, ['budget', 'estimated_budget', 'price', 'amount']);
        $sourceName = $this->pick($normalized, ['source', 'lead_source', 'platform', 'channel']) ?: $defaultSourceName;
        $notes = $this->pick($normalized, ['note', 'notes', 'message', 'comment', 'comments', 'details', 'query']);

        $phone = $phone !== null ? preg_replace('/[^\d+]/', '', (string) $phone) : '';
        if ($phone === '' || $name === null || $name === '') {
            return ['status' => 'skipped', 'reason' => 'Missing required name or phone number.'];
        }

        $skipDuplicates = Setting::get('sheet_skip_duplicates', '1') === '1';
        if ($skipDuplicates) {
            $existing = Lead::where('phone', $phone)->first();
            if ($existing) {
                return ['status' => 'duplicate', 'lead' => $existing, 'reason' => "Duplicate phone: {$phone}"];
            }
        }

        $source = LeadSource::whereRaw('LOWER(name) = ?', [strtolower($sourceName)])->first()
            ?? LeadSource::whereRaw('LOWER(name) = ?', [strtolower($defaultSourceName)])->first()
            ?? LeadSource::first();

        $defaultStatus = LeadStatus::where('is_default', true)->first()
            ?? LeadStatus::orderBy('sort_order')->first();

        $serviceId = null;
        if (!empty($serviceName)) {
            $service = Service::whereRaw('LOWER(name) = ?', [strtolower($serviceName)])->first();
            $serviceId = $service?->id;
        }

        $budget = null;
        if ($budgetRaw !== null && $budgetRaw !== '') {
            $numeric = preg_replace('/[^\d.]/', '', (string) $budgetRaw);
            $budget = $numeric !== '' ? (float) $numeric : null;
        }

        $assignedTo = $this->resolveAssignee();

        $lead = Lead::create([
            'name' => (string) $name,
            'phone' => $phone,
            'email' => $email ?: null,
            'company' => $company ?: null,
            'city' => $city ?: null,
            'service_id' => $serviceId,
            'estimated_budget' => $budget,
            'lead_source_id' => $source?->id,
            'lead_status_id' => $defaultStatus->id,
            'assigned_to' => $assignedTo,
            'last_activity_at' => now(),
            'created_by' => null,
        ]);

        Activity::create([
            'subject_type' => Lead::class,
            'subject_id' => $lead->id,
            'user_id' => null,
            'type' => 'system',
            'title' => "Lead imported from {$originLabel}",
            'description' => $notes ? "Source: {$sourceName}. Note: {$notes}" : "Auto-imported from {$originLabel} ({$sourceName}).",
        ]);

        // Automation 1: Auto-create first call task
        if (AutomationRule::isEnabled('auto_first_call') && $lead->assigned_to) {
            $delay = (int) AutomationRule::getConfig('auto_first_call', 'delay_minutes', 30);
            FollowUp::create([
                'subject_type' => Lead::class,
                'subject_id' => $lead->id,
                'user_id' => $lead->assigned_to,
                'type' => 'Call',
                'title' => "First call with {$lead->name}",
                'scheduled_at' => now()->addMinutes($delay),
                'reminder_minutes_before' => (int) Setting::get('default_reminder_minutes', 15),
                'status' => 'pending',
            ]);
        }

        // Automation 2: Notify assigned salesperson
        if (AutomationRule::isEnabled('notify_lead_assigned') && $lead->assigned_to) {
            $assignee = User::find($lead->assigned_to);
            if ($assignee) {
                NotificationService::notify(
                    $assignee,
                    'lead_assigned',
                    "New {$sourceName} Lead: {$lead->name}",
                    "Lead {$lead->name} ({$lead->phone}) arrived from {$originLabel}.",
                    ['lead_id' => $lead->id]
                );
            }
        }

        return ['status' => 'created', 'lead' => $lead];
    }

    private function pick(array $normalized, array $keys): mixed
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $normalized) && $normalized[$key] !== null && $normalized[$key] !== '') {
                return $normalized[$key];
            }
        }
        return null;
    }

    private function resolveAssignee(): ?int
    {
        $configured = Setting::get('sheet_default_assignee', '');

        if ($configured === 'round_robin') {
            $reps = User::where('is_active', true)->where('role', 'rep')->orderBy('id')->pluck('id')->all();
            if (empty($reps)) {
                $reps = User::where('is_active', true)->orderBy('id')->pluck('id')->all();
            }
            if (empty($reps)) {
                return null;
            }
            $lastId = (int) Setting::get('sheet_last_rr_user_id', 0);
            $idx = array_search($lastId, $reps, true);
            $nextId = ($idx === false || $idx + 1 >= count($reps)) ? $reps[0] : $reps[$idx + 1];
            Setting::set('sheet_last_rr_user_id', (string) $nextId, 'integration');
            return $nextId;
        }

        if ($configured !== '' && is_numeric($configured)) {
            $user = User::where('id', (int) $configured)->where('is_active', true)->first();
            if ($user) {
                return $user->id;
            }
        }

        return User::where('is_active', true)->orderBy('id')->value('id');
    }
}
