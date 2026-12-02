<?php

namespace App\service\features\notification;

use App\Models\Notification;
use App\Models\User;
use App\service\features\notification\SubmissionNotification;

class NotificationDivisi implements SubmissionNotification
{
    public function send(string $message, int $id): void
    {

        $keuanganUsers = User::where('role', 'Keuangan')->get();

        // $message = 'Ada pengajuan baru dari
        // <span class="text-blue-600 font-bold">' . e($pengajuan->user->name) . '</span>
        // (Divisi <span class="text-blue-600 font-bold">' . e($pengajuan->user->role) . '</span>) yang perlu diverifikasi.';

        foreach ($keuanganUsers as $user) {
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Pengajuan Baru',
                'message' => $message,
                'type' => 'info',
                'url' => route('verify.item.keuangan', $id),
            ]);
        }
    }

    public function notifyEmail(string $message, int $id): void {}
}
