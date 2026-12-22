<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\LeadImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeadWebhookController extends Controller
{
    public function store(Request $request, LeadImportService $importer): JsonResponse
    {
        $expectedToken = Setting::get('sheet_webhook_token', '');
        $providedToken = $request->header('X-CRM-Token')
            ?? $request->bearerToken()
            ?? $request->input('token');

        if (empty($expectedToken) || !hash_equals($expectedToken, (string) $providedToken)) {
            return response()->json([
                'ok' => false,
                'message' => 'Invalid or missing webhook token.',
            ], 401);
        }

        $payload = $request->all();
        unset($payload['token']);

        // Support either a single lead object or a batch {"leads": [...]}
        if (isset($payload['leads']) && is_array($payload['leads'])) {
            $results = ['created' => 0, 'duplicate' => 0, 'skipped' => 0];
            foreach ($payload['leads'] as $row) {
                if (!is_array($row)) {
                    $results['skipped']++;
                    continue;
                }
                $res = $importer->import($row, Setting::get('sheet_default_source', 'Facebook'), 'Google Sheet Webhook');
                $results[$res['status']] = ($results[$res['status']] ?? 0) + 1;
            }
            Setting::set('sheet_last_sync_at', now()->toDateTimeString(), 'integration');
            Setting::set('sheet_last_sync_summary', "Webhook batch: {$results['created']} created, {$results['duplicate']} duplicates, {$results['skipped']} skipped", 'integration');

            return response()->json(['ok' => true, 'summary' => $results]);
        }

        $result = $importer->import($payload, Setting::get('sheet_default_source', 'Facebook'), 'Google Sheet Webhook');

        if ($result['status'] === 'skipped') {
            return response()->json([
                'ok' => false,
                'status' => 'skipped',
                'message' => $result['reason'] ?? 'Invalid lead payload.',
            ], 422);
        }

        Setting::set('sheet_last_sync_at', now()->toDateTimeString(), 'integration');
        Setting::set('sheet_last_sync_summary', "Webhook: 1 {$result['status']} ({$result['lead']->name})", 'integration');

        return response()->json([
            'ok' => true,
            'status' => $result['status'],
            'lead_id' => $result['lead']->id,
        ], $result['status'] === 'created' ? 201 : 200);
    }
}
