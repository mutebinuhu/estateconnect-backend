<?php
namespace App\Interfaces;
interface NotificationsInterface{
    public function send(string $message):void;
}