<?php

namespace App\Http\Controllers;

use App\Models\LeadSource;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class IntegrationController extends Controller
{
    public function index()
    {
        if (empty(Setting::get('sheet_webhook_token'))) {
            Setting::set('sheet_webhook_token', Str::random(32), 'integration');
        }

        $settings = [
            'token' => Setting::get('sheet_webhook_token'),
            'default_source' => Setting::get('sheet_default_source', 'Facebook'),
            'default_assignee' => Setting::get('sheet_default_assignee', 'round_robin'),
            'skip_duplicates' => Setting::get('sheet_skip_duplicates', '1'),
            'csv_url' => Setting::get('sheet_csv_url', ''),
            'csv_auto_sync' => Setting::get('sheet_csv_auto_sync', '0'),
            'last_sync_at' => Setting::get('sheet_last_sync_at'),
            'last_sync_summary' => Setting::get('sheet_last_sync_summary'),
        ];

        $webhookUrl = url('/api/webhooks/leads');
        $sources = LeadSource::where('is_active', true)->orderBy('sort_order')->get();
        $reps = User::where('is_active', true)->orderBy('name')->get();

        return view('integrations.index', compact('settings', 'webhookUrl', 'sources', 'reps'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'sheet_default_source' => ['required', 'string', 'max:100'],
            'sheet_default_assignee' => ['required', 'string', 'max:50'],
            'sheet_csv_url' => ['nullable', 'url', 'max:1000'],
        ]);

        Setting::set('sheet_default_source', $request->sheet_default_source, 'integration');
        Setting::set('sheet_default_assignee', $request->sheet_default_assignee, 'integration');
        Setting::set('sheet_skip_duplicates', $request->boolean('sheet_skip_duplicates') ? '1' : '0', 'integration');
        Setting::set('sheet_csv_url', $request->sheet_csv_url ?? '', 'integration');
        Setting::set('sheet_csv_auto_sync', $request->boolean('sheet_csv_auto_sync') ? '1' : '0', 'integration');

        return back()->with('success', 'Integration settings saved.');
    }

    public function regenerateToken()
    {
        Setting::set('sheet_webhook_token', Str::random(32), 'integration');
        return back()->with('success', 'Webhook secret token regenerated. Update your Google Apps Script with the new token.');
    }

    public function syncNow()
    {
        if (empty(Setting::get('sheet_csv_url'))) {
            return back()->with('error', 'Please save a published Google Sheet CSV URL first.');
        }

        Artisan::call('crm:sync-google-sheet');
        $summary = Setting::get('sheet_last_sync_summary', 'Sync finished.');

        return back()->with('success', $summary);
    }
}
