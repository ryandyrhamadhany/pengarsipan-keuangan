<?php

namespace App\service\features\notification;

interface SubmissionNotification
{
    public function send(string $message, int $id): void;
    public function notifyEmail(string $message, int $id): void;
}
