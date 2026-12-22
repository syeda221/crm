<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Customer;
use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FollowUpController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $tab = $request->get('tab', 'today');

        $baseQuery = FollowUp::with(['subject', 'user'])
            ->when(!$user->isAdmin(), fn ($q) => $q->where('user_id', $user->id));

        $counts = [
            'today' => (clone $baseQuery)->where('status', 'pending')->whereDate('scheduled_at', today())->count(),
            'upcoming' => (clone $baseQuery)->where('status', 'pending')->where('scheduled_at', '>', now()->endOfDay())->count(),
            'overdue' => (clone $baseQuery)->where('status', 'pending')->where('scheduled_at', '<', now())->count(),
            'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
        ];

        $query = clone $baseQuery;
        if ($tab === 'today') {
            $query->where('status', 'pending')->whereDate('scheduled_at', today())->orderBy('scheduled_at');
        } elseif ($tab === 'upcoming') {
            $query->where('status', 'pending')->where('scheduled_at', '>', now()->endOfDay())->orderBy('scheduled_at');
        } elseif ($tab === 'overdue') {
            $query->where('status', 'pending')->where('scheduled_at', '<', now())->orderBy('scheduled_at');
        } else {
            $query->where('status', 'completed')->orderByDesc('completed_at');
        }

        $followUps = $query->paginate(20)->withQueryString();
        return view('follow_ups.index', compact('followUps', 'tab', 'counts'));
    }

    public function create(Request $request)
    {
        $user = auth()->user();
        $leads = Lead::when(!$user->isAdmin(), fn ($q) => $q->where('assigned_to', $user->id))->orderBy('name')->get();
        $customers = Customer::when(!$user->isAdmin(), fn ($q) => $q->where('assigned_to', $user->id))->orderBy('primary_contact_name')->get();
        $reps = User::where('is_active', true)->orderBy('name')->get();
        $defaultReminder = (int) Setting::get('default_reminder_minutes', 15);

        return view('follow_ups.create', compact('leads', 'customers', 'reps', 'defaultReminder', 'request'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject_type' => ['required', 'in:lead,customer'],
            'subject_id' => ['required', 'integer'],
            'user_id' => ['nullable', 'exists:users,id'],
            'type' => ['required', 'in:Call,WhatsApp,Email,Meeting,Visit,Custom'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'scheduled_at' => ['required', 'date'],
            'reminder_minutes_before' => ['required', 'integer', 'min:0'],
            'is_recurring' => ['boolean'],
            'recurrence_pattern' => ['nullable', 'in:daily,weekly,monthly'],
        ]);

        $subjectClass = $data['subject_type'] === 'lead' ? Lead::class : Customer::class;

        $followUp = FollowUp::create([
            'subject_type' => $subjectClass,
            'subject_id' => $data['subject_id'],
            'user_id' => $data['user_id'] ?? auth()->id(),
            'type' => $data['type'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'scheduled_at' => Carbon::parse($data['scheduled_at']),
            'reminder_minutes_before' => $data['reminder_minutes_before'],
            'status' => 'pending',
            'is_recurring' => $request->boolean('is_recurring'),
            'recurrence_pattern' => $request->boolean('is_recurring') ? ($data['recurrence_pattern'] ?? 'weekly') : null,
        ]);

        return redirect()->route('follow-ups.index')->with('success', 'Follow-up scheduled.');
    }

    public function complete(Request $request, FollowUp $followUp)
    {
        $request->validate([
            'outcome' => ['nullable', 'string'],
            'next_scheduled_at' => ['nullable', 'date'],
            'next_title' => ['nullable', 'string', 'max:255'],
        ]);

        $followUp->update([
            'status' => 'completed',
            'completed_at' => now(),
            'outcome' => $request->outcome,
        ]);

        Activity::create([
            'subject_type' => $followUp->subject_type,
            'subject_id' => $followUp->subject_id,
            'user_id' => auth()->id(),
            'type' => strtolower($followUp->type),
            'title' => "Completed: {$followUp->title}",
            'outcome' => $request->outcome,
        ]);

        if ($followUp->subject_type === Lead::class && $followUp->subject) {
            $followUp->subject->update(['last_activity_at' => now(), 'is_inactive' => false]);
        }

        // Auto-create next follow-up if recurring
        if ($followUp->is_recurring && $followUp->recurrence_pattern) {
            $nextDate = match ($followUp->recurrence_pattern) {
                'daily' => $followUp->scheduled_at->copy()->addDay(),
                'monthly' => $followUp->scheduled_at->copy()->addMonth(),
                default => $followUp->scheduled_at->copy()->addWeek(),
            };

            FollowUp::create([
                'subject_type' => $followUp->subject_type,
                'subject_id' => $followUp->subject_id,
                'user_id' => $followUp->user_id,
                'type' => $followUp->type,
                'title' => $followUp->title,
                'description' => $followUp->description,
                'scheduled_at' => $nextDate,
                'reminder_minutes_before' => $followUp->reminder_minutes_before,
                'status' => 'pending',
                'is_recurring' => true,
                'recurrence_pattern' => $followUp->recurrence_pattern,
            ]);
        } elseif ($request->filled('next_scheduled_at')) {
            FollowUp::create([
                'subject_type' => $followUp->subject_type,
                'subject_id' => $followUp->subject_id,
                'user_id' => $followUp->user_id,
                'type' => $followUp->type,
                'title' => $request->next_title ?: "Follow-up: {$followUp->title}",
                'scheduled_at' => Carbon::parse($request->next_scheduled_at),
                'reminder_minutes_before' => $followUp->reminder_minutes_before,
                'status' => 'pending',
            ]);
        }

        return back()->with('success', 'Follow-up marked as completed.');
    }

    public function snooze(Request $request, FollowUp $followUp)
    {
        $minutes = (int) $request->input('minutes', 60);
        $followUp->update([
            'scheduled_at' => now()->addMinutes($minutes),
            'reminder_sent_at' => null,
            'overdue_notified_at' => null,
        ]);

        return back()->with('success', "Follow-up snoozed for {$minutes} minutes.");
    }

    public function reschedule(Request $request, FollowUp $followUp)
    {
        $request->validate(['scheduled_at' => ['required', 'date']]);
        $followUp->update([
            'scheduled_at' => Carbon::parse($request->scheduled_at),
            'reminder_sent_at' => null,
            'overdue_notified_at' => null,
        ]);

        return back()->with('success', 'Follow-up rescheduled.');
    }
}
