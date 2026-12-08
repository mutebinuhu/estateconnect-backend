<?php
namespace App\Classes;
require_once "./Interfaces/NotificationsInterface.php";

use App\Interfaces\NotificationsInterface;

class SmsNotification implements NotificationsInterface{
    public function send(string $message):void
    {
        echo $message . "From Sms Notification"; 
    }
}