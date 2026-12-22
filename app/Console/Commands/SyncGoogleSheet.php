<?php

namespace App\Console\Commands;

use App\Models\Setting;
use App\Services\LeadImportService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SyncGoogleSheet extends Command
{
    protected $signature = 'crm:sync-google-sheet';
    protected $description = 'Fetch leads from a published Google Sheet CSV URL and import them into the CRM.';

    public function handle(LeadImportService $importer): int
    {
        $enabled = Setting::get('sheet_csv_auto_sync', '0') === '1';
        $csvUrl = trim((string) Setting::get('sheet_csv_url', ''));

        if ($csvUrl === '') {
            $this->warn('No Google Sheet CSV URL configured.');
            return self::SUCCESS;
        }

        if (!$this->option('no-interaction') && !$enabled && !$this->isManualRun()) {
            return self::SUCCESS;
        }

        try {
            $response = Http::timeout(20)->get($csvUrl);
            if (!$response->successful()) {
                $msg = "Failed to fetch Google Sheet (HTTP {$response->status()}).";
                Setting::set('sheet_last_sync_at', now()->toDateTimeString(), 'integration');
                Setting::set('sheet_last_sync_summary', $msg, 'integration');
                $this->error($msg);
                return self::FAILURE;
            }

            $body = $response->body();
            $lines = preg_split("/\r\n|\n|\r/", trim($body));
            if (empty($lines) || count($lines) < 2) {
                $msg = 'CSV file has no data rows.';
                Setting::set('sheet_last_sync_at', now()->toDateTimeString(), 'integration');
                Setting::set('sheet_last_sync_summary', $msg, 'integration');
                $this->warn($msg);
                return self::SUCCESS;
            }

            $headers = str_getcsv(array_shift($lines));
            $defaultSource = Setting::get('sheet_default_source', 'Facebook');
            $results = ['created' => 0, 'duplicate' => 0, 'skipped' => 0];

            foreach ($lines as $line) {
                if (trim($line) === '') {
                    continue;
                }
                $values = str_getcsv($line);
                $row = [];
                foreach ($headers as $i => $header) {
                    $row[$header] = $values[$i] ?? '';
                }
                $res = $importer->import($row, $defaultSource, 'Google Sheet CSV');
                $results[$res['status']] = ($results[$res['status']] ?? 0) + 1;
            }

            $summary = "CSV Sync: {$results['created']} added, {$results['duplicate']} duplicates, {$results['skipped']} skipped";
            Setting::set('sheet_last_sync_at', now()->toDateTimeString(), 'integration');
            Setting::set('sheet_last_sync_summary', $summary, 'integration');

            $this->info($summary);
            return self::SUCCESS;
        } catch (\Throwable $e) {
            $msg = 'CSV Sync error: ' . $e->getMessage();
            Setting::set('sheet_last_sync_at', now()->toDateTimeString(), 'integration');
            Setting::set('sheet_last_sync_summary', $msg, 'integration');
            $this->error($msg);
            return self::FAILURE;
        }
    }

    private function isManualRun(): bool
    {
        return app()->runningInConsole() && isset($_SERVER['argv'][1]) && $_SERVER['argv'][1] === 'crm:sync-google-sheet';
    }
}
