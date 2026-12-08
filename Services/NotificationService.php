<?php
namespace App\Services;

use App\Interfaces\NotificationsInterface;

class NotificationService{
    public function __construct(private NotificationsInterface $notification)
    {
    }
    public function notify(string $message)
    {
        $this->notification->send($message);
    }
}