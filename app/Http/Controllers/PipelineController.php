<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadStatus;
use Illuminate\Http\Request;

class PipelineController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $statuses = LeadStatus::orderBy('sort_order')->get();

        $leads = Lead::with(['source', 'assignee', 'service'])
            ->when(!$user->isAdmin(), fn ($q) => $q->where('assigned_to', $user->id))
            ->latest()
            ->get()
            ->groupBy('lead_status_id');

        return view('pipeline.index', compact('statuses', 'leads'));
    }

    public function moveStage(Request $request, Lead $lead)
    {
        $request->validate([
            'lead_status_id' => ['required', 'exists:lead_statuses,id'],
            'lost_reason' => ['nullable', 'string'],
        ]);

        $newStatus = LeadStatus::findOrFail($request->lead_status_id);
        if ($newStatus->is_lost && empty($request->lost_reason)) {
            return back()->with('error', 'Lost reason is required when moving a lead to Lost.');
        }

        $lead->update([
            'lead_status_id' => $newStatus->id,
            'lost_reason' => $newStatus->is_lost ? $request->lost_reason : $lead->lost_reason,
            'last_activity_at' => now(),
            'is_inactive' => false,
        ]);

        app(LeadController::class)->handleStatusChange($lead, $newStatus);

        return back()->with('success', "Moved {$lead->name} to {$newStatus->name}.");
    }
}
