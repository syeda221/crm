<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $view = $request->get('view', 'month'); // day | week | month
        $date = $request->filled('date') ? Carbon::parse($request->date) : today();
        $user = auth()->user();

        if ($view === 'day') {
            $start = $date->copy()->startOfDay();
            $end = $date->copy()->endOfDay();
        } elseif ($view === 'week') {
            $start = $date->copy()->startOfWeek();
            $end = $date->copy()->endOfWeek();
        } else {
            $start = $date->copy()->startOfMonth()->startOfWeek();
            $end = $date->copy()->endOfMonth()->endOfWeek();
        }

        $tasks = FollowUp::with('subject', 'user')
            ->when(!$user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->whereBetween('scheduled_at', [$start, $end])
            ->orderBy('scheduled_at')
            ->get()
            ->groupBy(fn ($t) => $t->scheduled_at->format('Y-m-d'));

        return view('calendar.index', compact('view', 'date', 'start', 'end', 'tasks'));
    }
}
