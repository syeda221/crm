<?php

namespace App\Services;

use App\Jobs\SendFcmPushJob;
use App\Models\CrmNotification;
use App\Models\User;

class NotificationService
{
    public static function notify(User $user, string $type, string $title, string $body, array $data = []): CrmNotification
    {
        $prefs = $user->notification_preferences ?? ['push' => true, 'in_app' => true];

        $notification = CrmNotification::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'data' => $data,
            'fcm_status' => ($prefs['push'] ?? true) && !empty($user->fcm_token) ? 'pending' : 'skipped',
        ]);

        if (($prefs['push'] ?? true) && !empty($user->fcm_token)) {
            SendFcmPushJob::dispatch($notification->id);
        }

        return $notification;
    }
}
