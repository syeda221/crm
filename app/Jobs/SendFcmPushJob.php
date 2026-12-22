<?php

namespace App\Jobs;

use App\Models\CrmNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendFcmPushJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $notificationId) {}

    public function handle(): void
    {
        $notification = CrmNotification::with('user')->find($this->notificationId);
        if (!$notification || !$notification->user?->fcm_token) {
            return;
        }

        $serverKey = config('services.fcm.server_key');
        if (empty($serverKey)) {
            $notification->update(['fcm_status' => 'skipped']);
            return;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'key=' . $serverKey,
                'Content-Type' => 'application/json',
            ])->post('https://fcm.googleapis.com/fcm/send', [
                'to' => $notification->user->fcm_token,
                'notification' => [
                    'title' => $notification->title,
                    'body' => $notification->body,
                ],
                'data' => $notification->data ?? [],
            ]);

            $notification->update([
                'fcm_status' => $response->successful() ? 'sent' : 'failed',
                'sent_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::error('FCM push failed: ' . $e->getMessage());
            $notification->update(['fcm_status' => 'failed']);
        }
    }
}
