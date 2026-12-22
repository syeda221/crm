<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\LeadStatus;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $sourceReport = LeadSource::withCount('leads')->get();

        $wonId = LeadStatus::where('is_won', true)->value('id');
        $lostId = LeadStatus::where('is_lost', true)->value('id');

        $totalLeads = Lead::count();
        $wonLeads = Lead::where('lead_status_id', $wonId)->count();
        $lostLeads = Lead::where('lead_status_id', $lostId)->count();
        $conversionRate = $totalLeads > 0 ? round(($wonLeads / $totalLeads) * 100, 1) : 0;

        $repPerformance = User::where('is_active', true)->get()->map(function ($rep) use ($wonId) {
            $assigned = Lead::where('assigned_to', $rep->id)->count();
            $won = Lead::where('assigned_to', $rep->id)->where('lead_status_id', $wonId)->count();
            $completedTasks = FollowUp::where('user_id', $rep->id)->where('status', 'completed')->count();
            $overdueTasks = FollowUp::where('user_id', $rep->id)->where('status', 'pending')->where('scheduled_at', '<', now())->count();
            return [
                'name' => $rep->name,
                'assigned' => $assigned,
                'won' => $won,
                'conversion' => $assigned > 0 ? round(($won / $assigned) * 100, 1) : 0,
                'completed_tasks' => $completedTasks,
                'overdue_tasks' => $overdueTasks,
            ];
        });

        $followUpStats = [
            'total' => FollowUp::count(),
            'completed' => FollowUp::where('status', 'completed')->count(),
            'pending' => FollowUp::where('status', 'pending')->count(),
            'overdue' => FollowUp::where('status', 'pending')->where('scheduled_at', '<', now())->count(),
        ];

        $monthExpr = \Illuminate\Support\Facades\DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', created_at)"
            : "DATE_FORMAT(created_at, '%Y-%m')";

        $monthlySummary = Lead::selectRaw("{$monthExpr} as month, count(*) as total")
            ->groupBy('month')
            ->orderByDesc('month')
            ->limit(6)
            ->get();

        return view('reports.index', compact(
            'sourceReport',
            'totalLeads',
            'wonLeads',
            'lostLeads',
            'conversionRate',
            'repPerformance',
            'followUpStats',
            'monthlySummary'
        ));
    }

    public function exportCsv()
    {
        $leads = Lead::with(['source', 'status', 'service', 'assignee'])->latest()->get();
        $filename = 'sales-crm-report-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($leads) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Name', 'Phone', 'Email', 'Company', 'City', 'Service', 'Budget', 'Source', 'Status', 'Assigned To', 'Created At']);
            foreach ($leads as $lead) {
                fputcsv($out, [
                    $lead->id,
                    $lead->name,
                    $lead->phone,
                    $lead->email,
                    $lead->company,
                    $lead->city,
                    $lead->service?->name,
                    $lead->estimated_budget,
                    $lead->source?->name,
                    $lead->status?->name,
                    $lead->assignee?->name,
                    $lead->created_at?->toDateTimeString(),
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
