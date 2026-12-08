<?php
namespace App\Classes;
use App\Interfaces\NotificationsInterface;

class EmailNotification implements NotificationsInterface{
    public function send(string $message):void{
            echo "This is the Email service Notification Class". $message;
    }
}