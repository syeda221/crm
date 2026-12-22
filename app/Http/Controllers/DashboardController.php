<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\LeadStatus;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $leadQuery = Lead::query();
        $followUpQuery = FollowUp::query();

        if (!$user->isAdmin()) {
            $leadQuery->where('assigned_to', $user->id);
            $followUpQuery->where('user_id', $user->id);
        }

        $newStatusId = LeadStatus::where('slug', 'new')->value('id');
        $wonStatusId = LeadStatus::where('is_won', true)->value('id');
        $lostStatusId = LeadStatus::where('is_lost', true)->value('id');

        $stats = [
            'total_leads' => (clone $leadQuery)->count(),
            'new_leads' => (clone $leadQuery)->where('lead_status_id', $newStatusId)->count(),
            'active_leads' => (clone $leadQuery)->whereNotIn('lead_status_id', array_filter([$wonStatusId, $lostStatusId]))->count(),
            'converted_leads' => (clone $leadQuery)->where('lead_status_id', $wonStatusId)->count(),
            'lost_leads' => (clone $leadQuery)->where('lead_status_id', $lostStatusId)->count(),
            'todays_followups' => (clone $followUpQuery)->where('status', 'pending')->whereDate('scheduled_at', today())->count(),
            'overdue_followups' => (clone $followUpQuery)->where('status', 'pending')->where('scheduled_at', '<', now())->count(),
        ];

        $todaysTasks = (clone $followUpQuery)
            ->with('subject', 'user')
            ->where('status', 'pending')
            ->whereDate('scheduled_at', today())
            ->orderBy('scheduled_at')
            ->limit(10)
            ->get();

        $overdueTasks = (clone $followUpQuery)
            ->with('subject', 'user')
            ->where('status', 'pending')
            ->where('scheduled_at', '<', now())
            ->orderBy('scheduled_at')
            ->limit(10)
            ->get();

        $upcomingMeetings = (clone $followUpQuery)
            ->with('subject', 'user')
            ->where('status', 'pending')
            ->where('type', 'Meeting')
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->limit(5)
            ->get();

        $recentActivities = Activity::with('user', 'subject')
            ->when(!$user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->limit(10)
            ->get();

        // 7-day chart data: Leads created vs Follow-ups completed
        $chartLabels = [];
        $chartLeads = [];
        $chartFollowUps = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = today()->subDays($i);
            $chartLabels[] = $day->format('D');
            $chartLeads[] = (clone $leadQuery)->whereDate('created_at', $day)->count();
            $chartFollowUps[] = (clone $followUpQuery)->where('status', 'completed')->whereDate('completed_at', $day)->count();
        }

        // Donut chart: Leads by Source
        $sourceBreakdown = \App\Models\LeadSource::withCount([
            'leads' => fn ($q) => !$user->isAdmin() ? $q->where('assigned_to', $user->id) : $q,
        ])->get();

        return view('dashboard', compact(
            'stats',
            'todaysTasks',
            'overdueTasks',
            'upcomingMeetings',
            'recentActivities',
            'chartLabels',
            'chartLeads',
            'chartFollowUps',
            'sourceBreakdown'
        ));
    }
}
