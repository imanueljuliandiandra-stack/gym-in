<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\User;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Perintah sementara untuk membuat Super Admin pertama
Artisan::command('gym:make-owner', function () {
    $email = $this->ask('Masukkan email akun GYM IN');

    $user = User::where('email', $email)->first();

    if (!$user) {
        $this->error('Akun tidak ditemukan.');
        return;
    }

    $user->role = 'super_admin';
    $user->save();

    $this->info('Super Admin berhasil dibuat!');
});
