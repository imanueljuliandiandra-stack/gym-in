<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmailOtpService
{
    private const EXPIRY_MINUTES = 5;
    private const MAX_ATTEMPTS = 5;

    public function generate(string $email): string
    {
        $email = strtolower(trim($email));

        $otp = (string) random_int(100000, 999999);

        DB::table('email_otps')->updateOrInsert(
            ['email' => $email],
            [
                'otp_hash' => Hash::make($otp),
                'expires_at' => now()->addMinutes(self::EXPIRY_MINUTES),
                'attempts' => 0,
                'updated_at' => now(),
            ]
        );

        return $otp;
    }

    public function verify(string $email, string $otp): bool
    {
        $email = strtolower(trim($email));

        return DB::transaction(function () use ($email, $otp) {
            $record = DB::table('email_otps')
                ->where('email', $email)
                ->lockForUpdate()
                ->first();

            if (!$record) {
                return false;
            }

            if (now()->greaterThan($record->expires_at)) {
                DB::table('email_otps')
                    ->where('email', $email)
                    ->delete();

                return false;
            }

            if ($record->attempts >= self::MAX_ATTEMPTS) {
                return false;
            }

            if (!Hash::check($otp, $record->otp_hash)) {
                DB::table('email_otps')
                    ->where('email', $email)
                    ->increment('attempts');

                return false;
            }

            DB::table('email_otps')
                ->where('email', $email)
                ->delete();

            return true;
        });
    }

    public function deleteExpired(): int
    {
        return DB::table('email_otps')
            ->where('expires_at', '<', now())
            ->delete();
    }
}
