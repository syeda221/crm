<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\AutomationRule;
use App\Models\Customer;
use App\Models\CustomerContact;
use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\LeadNote;
use App\Models\LeadSource;
use App\Models\LeadStatus;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Lead::with(['source', 'status', 'service', 'assignee']);

        if (!$user->isAdmin()) {
            $query->where('assigned_to', $user->id);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('company', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status_id')) {
            $query->where('lead_status_id', $request->status_id);
        }
        if ($request->filled('source_id')) {
            $query->where('lead_source_id', $request->source_id);
        }
        if ($request->filled('assigned_to') && $user->isAdmin()) {
            $query->where('assigned_to', $request->assigned_to);
        }
        if ($request->boolean('inactive')) {
            $query->where('is_inactive', true);
        }

        $leads = $query->latest()->paginate(15)->withQueryString();
        $statuses = LeadStatus::orderBy('sort_order')->get();
        $sources = LeadSource::where('is_active', true)->orderBy('sort_order')->get();
        $reps = User::where('is_active', true)->orderBy('name')->get();

        return view('leads.index', compact('leads', 'statuses', 'sources', 'reps'));
    }

    public function create()
    {
        $statuses = LeadStatus::orderBy('sort_order')->get();
        $sources = LeadSource::where('is_active', true)->orderBy('sort_order')->get();
        $services = Service::where('is_active', true)->orderBy('name')->get();
        $reps = User::where('is_active', true)->orderBy('name')->get();

        return view('leads.create', compact('statuses', 'sources', 'services', 'reps'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'service_id' => ['nullable', 'exists:services,id'],
            'estimated_budget' => ['nullable', 'numeric', 'min:0'],
            'lead_source_id' => ['nullable', 'exists:lead_sources,id'],
            'lead_status_id' => ['required', 'exists:lead_statuses,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'lost_reason' => ['nullable', 'string'],
        ]);

        $status = LeadStatus::findOrFail($data['lead_status_id']);
        if ($status->is_lost && empty($data['lost_reason'])) {
            return back()->withErrors(['lost_reason' => 'Lost reason is mandatory when status is Lost.'])->withInput();
        }

        if (!auth()->user()->isAdmin() && empty($data['assigned_to'])) {
            $data['assigned_to'] = auth()->id();
        }

        $data['created_by'] = auth()->id();
        $data['last_activity_at'] = now();

        $lead = Lead::create($data);

        Activity::create([
            'subject_type' => Lead::class,
            'subject_id' => $lead->id,
            'user_id' => auth()->id(),
            'type' => 'system',
            'title' => 'Lead created',
            'description' => "Lead {$lead->name} created.",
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
                    'New Lead Assigned',
                    "Lead {$lead->name} ({$lead->phone}) has been assigned to you.",
                    ['lead_id' => $lead->id]
                );
            }
        }

        return redirect()->route('leads.show', $lead)->with('success', 'Lead created successfully.');
    }

    public function show(Lead $lead)
    {
        $this->authorizeLead($lead);
        $lead->load(['source', 'status', 'service', 'assignee', 'notes.user', 'followUps.user', 'activities.user', 'customer']);
        $statuses = LeadStatus::orderBy('sort_order')->get();
        return view('leads.show', compact('lead', 'statuses'));
    }

    public function edit(Lead $lead)
    {
        $this->authorizeLead($lead);
        $statuses = LeadStatus::orderBy('sort_order')->get();
        $sources = LeadSource::where('is_active', true)->orderBy('sort_order')->get();
        $services = Service::where('is_active', true)->orderBy('name')->get();
        $reps = User::where('is_active', true)->orderBy('name')->get();

        return view('leads.edit', compact('lead', 'statuses', 'sources', 'services', 'reps'));
    }

    public function update(Request $request, Lead $lead)
    {
        $this->authorizeLead($lead);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'service_id' => ['nullable', 'exists:services,id'],
            'estimated_budget' => ['nullable', 'numeric', 'min:0'],
            'lead_source_id' => ['nullable', 'exists:lead_sources,id'],
            'lead_status_id' => ['required', 'exists:lead_statuses,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'lost_reason' => ['nullable', 'string'],
        ]);

        $newStatus = LeadStatus::findOrFail($data['lead_status_id']);
        if ($newStatus->is_lost && empty($data['lost_reason'])) {
            return back()->withErrors(['lost_reason' => 'Lost reason is mandatory when status is Lost.'])->withInput();
        }

        $oldStatusId = $lead->lead_status_id;
        $oldAssignee = $lead->assigned_to;

        $data['last_activity_at'] = now();
        $data['is_inactive'] = false;
        $lead->update($data);

        if ($oldStatusId != $lead->lead_status_id) {
            $this->handleStatusChange($lead, $newStatus);
        }

        if ($oldAssignee != $lead->assigned_to && $lead->assigned_to && AutomationRule::isEnabled('notify_lead_assigned')) {
            $assignee = User::find($lead->assigned_to);
            if ($assignee) {
                NotificationService::notify(
                    $assignee,
                    'lead_assigned',
                    'Lead Assigned to You',
                    "Lead {$lead->name} has been assigned to you.",
                    ['lead_id' => $lead->id]
                );
            }
        }

        return redirect()->route('leads.show', $lead)->with('success', 'Lead updated.');
    }

    public function destroy(Lead $lead)
    {
        $this->authorizeLead($lead);
        $lead->delete();
        return redirect()->route('leads.index')->with('success', 'Lead deleted.');
    }

    public function addNote(Request $request, Lead $lead)
    {
        $this->authorizeLead($lead);
        $request->validate([
            'note' => ['required', 'string'],
            'attachment' => ['nullable', 'file', 'max:5120'],
        ]);

        $path = null;
        $name = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $name = $file->getClientOriginalName();
            $path = $file->store('lead-attachments', 'public');
        }

        LeadNote::create([
            'lead_id' => $lead->id,
            'user_id' => auth()->id(),
            'note' => $request->note,
            'attachment_path' => $path,
            'attachment_name' => $name,
        ]);

        Activity::create([
            'subject_type' => Lead::class,
            'subject_id' => $lead->id,
            'user_id' => auth()->id(),
            'type' => 'note',
            'title' => 'Note added',
            'description' => $request->note,
        ]);

        $lead->update(['last_activity_at' => now(), 'is_inactive' => false]);

        return back()->with('success', 'Note added.');
    }

    public function logActivity(Request $request, Lead $lead)
    {
        $this->authorizeLead($lead);
        $data = $request->validate([
            'type' => ['required', 'in:call,whatsapp,email,meeting,note'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'outcome' => ['nullable', 'string'],
        ]);

        Activity::create([
            'subject_type' => Lead::class,
            'subject_id' => $lead->id,
            'user_id' => auth()->id(),
            'type' => $data['type'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'outcome' => $data['outcome'] ?? null,
        ]);

        $lead->update(['last_activity_at' => now(), 'is_inactive' => false]);

        return back()->with('success', 'Activity logged.');
    }

    public function convertToCustomer(Lead $lead)
    {
        $this->authorizeLead($lead);

        if ($lead->customer) {
            return redirect()->route('customers.show', $lead->customer)->with('success', 'Lead is already converted.');
        }

        $wonStatus = LeadStatus::where('is_won', true)->first();
        if ($wonStatus) {
            $lead->update(['lead_status_id' => $wonStatus->id, 'last_activity_at' => now()]);
        }

        $customer = Customer::create([
            'lead_id' => $lead->id,
            'company_name' => $lead->company ?: $lead->name,
            'primary_contact_name' => $lead->name,
            'phone' => $lead->phone,
            'email' => $lead->email,
            'city' => $lead->city,
            'assigned_to' => $lead->assigned_to,
        ]);

        CustomerContact::create([
            'customer_id' => $customer->id,
            'name' => $lead->name,
            'role' => 'Primary Contact',
            'phone' => $lead->phone,
            'email' => $lead->email,
            'is_primary' => true,
        ]);

        Activity::create([
            'subject_type' => Lead::class,
            'subject_id' => $lead->id,
            'user_id' => auth()->id(),
            'type' => 'conversion',
            'title' => 'Converted to Customer',
            'description' => "Lead converted to customer #{$customer->id}.",
        ]);

        return redirect()->route('customers.show', $customer)->with('success', 'Lead converted to customer!');
    }

    public function handleStatusChange(Lead $lead, LeadStatus $newStatus): void
    {
        Activity::create([
            'subject_type' => Lead::class,
            'subject_id' => $lead->id,
            'user_id' => auth()->id(),
            'type' => 'status_change',
            'title' => "Status changed to {$newStatus->name}",
        ]);

        // Automation 6: Proposal Sent -> auto-schedule follow-up
        if ($newStatus->slug === 'proposal-sent' && AutomationRule::isEnabled('proposal_sent_followup') && $lead->assigned_to) {
            $days = (int) AutomationRule::getConfig('proposal_sent_followup', 'delay_days', 3);
            FollowUp::create([
                'subject_type' => Lead::class,
                'subject_id' => $lead->id,
                'user_id' => $lead->assigned_to,
                'type' => 'Call',
                'title' => "Follow up on proposal for {$lead->name}",
                'scheduled_at' => now()->addDays($days),
                'reminder_minutes_before' => (int) Setting::get('default_reminder_minutes', 15),
                'status' => 'pending',
            ]);
        }

        // Automation 7: Won -> log conversion
        if ($newStatus->is_won && AutomationRule::isEnabled('won_conversion_stats')) {
            Activity::create([
                'subject_type' => Lead::class,
                'subject_id' => $lead->id,
                'user_id' => auth()->id(),
                'type' => 'conversion',
                'title' => 'Deal Won!',
                'description' => 'Conversion statistics updated.',
            ]);
        }
    }

    private function authorizeLead(Lead $lead): void
    {
        if (!auth()->user()->isAdmin() && $lead->assigned_to !== auth()->id()) {
            abort(403, 'You do not have access to this lead.');
        }
    }
}
