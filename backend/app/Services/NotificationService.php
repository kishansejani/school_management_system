<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\User;

class NotificationService
{
    public function send(User $user, string $title, string $body, array $data = [], ?int $schoolId = null, string $channel = 'in_app'): AppNotification
    {
        return AppNotification::create([
            'school_id' => $schoolId ?? $user->school_id,
            'user_id' => $user->id,
            'channel' => $channel,
            'title' => $title,
            'body' => $body,
            'data' => $data,
            'status' => 'sent',
        ]);
    }
}
