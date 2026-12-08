<?php
namespace App\Classes;

require_once "./Interfaces/NotificationsInterface.php";
use App\Interfaces\NotificationsInterface;

class TelegramNotification implements NotificationsInterface{

    public function send(string $message):void
    {
        echo $message . "This is from Telegram Notification";
    }
}