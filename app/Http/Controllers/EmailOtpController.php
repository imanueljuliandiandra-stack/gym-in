<?php

namespace App\Http\Controllers;

use App\Services\EmailOtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Throwable;

class EmailOtpController extends Controller
{
    public function __construct(
        private EmailOtpService $otpService
    ) {}

    /**
     * Menampilkan halaman input OTP.
     */
    public function show(Request $request)
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return $this->redirectByRole($user);
        }

        return view('auth.verify-email', [
            'email' => $user->email,
        ]);
    }

    /**
     * Mengirim atau mengirim ulang OTP.
     */
    public function send(Request $request)
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return $this->redirectByRole($user);
        }

        $key = 'otp-send:' . $user->id;
        $ipKey = 'otp-send-ip:' . sha1($request->ip());

        if (
            RateLimiter::tooManyAttempts($key, 3) ||
            RateLimiter::tooManyAttempts($ipKey, 10)
        ) {
            return back()->withErrors([
                'otp' => 'Terlalu banyak permintaan OTP. Coba lagi nanti.',
            ]);
        }

        // Jeda minimal 60 detik untuk akun yang sama.
        $cooldownKey = 'otp-cooldown:' . $user->id;

        if (RateLimiter::tooManyAttempts($cooldownKey, 1)) {
            return back()->withErrors([
                'otp' => 'Tunggu 60 detik sebelum meminta kode baru.',
            ]);
        }

        RateLimiter::hit($key, 3600);
        RateLimiter::hit($ipKey, 3600);
        RateLimiter::hit($cooldownKey, 60);

        $otp = $this->otpService->generate($user->email);

        $name = e($user->name);
        $code = e($otp);

        $html = <<<HTML
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
        </head>
        <body style="margin:0;padding:32px 16px;background:#f2f4f0;font-family:Arial,sans-serif;">
            <div style="max-width:540px;margin:auto;background:#ffffff;border-radius:16px;overflow:hidden;">
                <div style="background:#111318;padding:26px 32px;">
                    <h1 style="margin:0;color:#b8ff3b;font-size:27px;">
                        GYM IN.
                    </h1>
                </div>

                <div style="padding:32px;">
                    <h2 style="margin-top:0;color:#111318;">
                        Verify Your Email.
                    </h2>

                    <p style="color:#525b66;line-height:1.7;">
                        Halo, {$name}!
                    </p>

                    <p style="color:#525b66;line-height:1.7;">
                        Gunakan kode berikut untuk memverifikasi
                        alamat email akun GYM IN kamu.
                    </p>

                    <div style="padding:24px;text-align:center;background:#f4f8e9;border-radius:12px;margin:26px 0;">
                        <div style="color:#65735a;font-size:11px;letter-spacing:2px;">
                            YOUR VERIFICATION CODE
                        </div>

                        <div style="color:#111318;font-size:38px;font-weight:bold;letter-spacing:9px;margin:14px 0;">
                            {$code}
                        </div>

                        <div style="color:#65735a;font-size:12px;">
                            Kode berlaku selama 5 menit.
                        </div>
                    </div>

                    <p style="color:#737b85;font-size:12px;line-height:1.7;">
                        Jangan berikan kode ini kepada siapa pun.
                        Jika kamu tidak membuat akun GYM IN,
                        abaikan email ini.
                    </p>
                </div>

                <div style="padding:20px;text-align:center;background:#f8f9f7;color:#89919a;font-size:11px;">
                    GYM IN — Build Your Strength. Start Your Journey.
                </div>
            </div>
        </body>
        </html>
        HTML;

        try {
            Mail::html($html, function ($message) use ($user) {
                $message
                    ->to($user->email)
                    ->subject('Kode Verifikasi Email GYM IN');
            });
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'otp' => 'Gagal memproses pengiriman OTP. Coba lagi nanti.',
            ]);
        }

        return back()->with(
            'status',
            'Kode OTP berhasil diproses. Silakan periksa email atau log pengujian.'
        );
    }

    /**
     * Memeriksa kode OTP 6 digit.
     */
    public function verify(Request $request)
    {
        $data = $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return $this->redirectByRole($user);
        }

        $key = 'otp-verify:' . $user->id;
        $ipKey = 'otp-verify-ip:' . sha1($request->ip());

        if (
            RateLimiter::tooManyAttempts($key, 10) ||
            RateLimiter::tooManyAttempts($ipKey, 50)
        ) {
            throw ValidationException::withMessages([
                'otp' => 'Terlalu banyak percobaan. Coba lagi nanti.',
            ]);
        }

        RateLimiter::hit($key, 900);
        RateLimiter::hit($ipKey, 900);

        $valid = $this->otpService->verify(
            $user->email,
            $data['otp']
        );

        if (!$valid) {
            throw ValidationException::withMessages([
                'otp' => 'Kode OTP salah, kedaluwarsa, atau sudah tidak berlaku.',
            ]);
        }

        DB::table('users')
            ->where('id', $user->id)
            ->whereNull('email_verified_at')
            ->update([
                'email_verified_at' => now(),
                'updated_at' => now(),
            ]);

        $user->refresh();

        RateLimiter::clear($key);

        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    /**
     * Redirect setelah verifikasi berhasil.
     */
    private function redirectByRole($user)
    {
        if (in_array($user->role, ['admin', 'super_admin'], true)) {
            return redirect()->route('admin.dashboard');
        }

        if (!$user->fitnessProfile()->exists()) {
            return redirect()->route('onboarding');
        }

        return redirect()->route('dashboard');
    }
}
