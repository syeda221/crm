<?php

namespace App\Http\Controllers;

use App\Models\CrmNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = CrmNotification::where('user_id', auth()->id())
            ->latest()
            ->paginate(25);

        return view('notifications.index', compact('notifications'));
    }

    public function markRead(CrmNotification $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }
        $notification->update(['read_at' => now()]);
        return back();
    }

    public function markAllRead()
    {
        CrmNotification::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }

    public function saveFcmToken(Request $request)
    {
        $request->validate(['fcm_token' => ['required', 'string']]);
        auth()->user()->update(['fcm_token' => $request->fcm_token]);
        return response()->json(['status' => 'ok']);
    }

    public function updatePreferences(Request $request)
    {
        auth()->user()->update([
            'notification_preferences' => [
                'push' => $request->boolean('push'),
                'in_app' => $request->boolean('in_app'),
                'daily_summary' => $request->boolean('daily_summary'),
            ],
        ]);
        return back()->with('success', 'Notification preferences saved.');
    }

    public function unreadCheck()
    {
        $query = CrmNotification::where('user_id', auth()->id())->whereNull('read_at');
        $count = (clone $query)->count();
        $latest = (clone $query)->latest()->first(['id', 'type', 'title', 'body', 'created_at']);

        return response()->json([
            'count' => $count,
            'latest' => $latest,
        ]);
    }
}
