<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    public function store(array $data): Notification
    {
        return Notification::create($data);
    }

    public function update(Notification $notification, array $data): Notification
    {
        $notification->update($data);
        return $notification;
    }

    public function delete(Notification $notification): bool
    {
        return (bool) $notification->delete();
    }
}
