<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\EmailOtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Throwable;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request, EmailOtpService $otpService)
    {
        $ip = $request->ip();
        $hourKey = 'register-hour:' . sha1($ip);
        $dayKey = 'register-day:' . sha1($ip);

        if (RateLimiter::tooManyAttempts($hourKey, 5) ||
            RateLimiter::tooManyAttempts($dayKey, 15)) {
            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak pendaftaran dari jaringan ini. Coba lagi nanti.',
            ]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $email = strtolower(trim($data['email']));

        // Akun publik selalu role user. Model User meng-hash password otomatis.
        $user = User::create([
            'name' => $data['name'],
            'email' => $email,
            'password' => $data['password'],
        ]);

        RateLimiter::hit($hourKey, 3600);
        RateLimiter::hit($dayKey, 86400);

        Auth::login($user);
        $request->session()->regenerate();

        // Buat OTP sesudah akun tersimpan. Pengiriman gagal tidak menghapus akun.
        // Pengguna bisa mengirim ulang melalui halaman verifikasi.
        try {
            $otp = $otpService->generate($user->email);

            $safeName = e($user->name);
            $safeOtp = e($otp);

            $html = <<<HTML
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"></head>
<body style="margin:0;padding:32px 16px;background:#f2f4f0;font-family:Arial,sans-serif;">
  <div style="max-width:540px;margin:auto;background:#fff;border-radius:16px;overflow:hidden;">
    <div style="background:#111318;padding:26px 32px;">
      <h1 style="margin:0;color:#b8ff3b;font-size:27px;">GYM IN.</h1>
    </div>
    <div style="padding:32px;">
      <h2 style="margin-top:0;color:#111318;">Verify Your Email.</h2>
      <p style="color:#525b66;line-height:1.7;">Halo, {$safeName}!</p>
      <p style="color:#525b66;line-height:1.7;">Masukkan kode berikut untuk memverifikasi akun GYM IN kamu.</p>
      <div style="padding:24px;text-align:center;background:#f4f8e9;border-radius:12px;margin:26px 0;">
        <div style="color:#65735a;font-size:11px;letter-spacing:2px;">YOUR VERIFICATION CODE</div>
        <div style="color:#111318;font-size:38px;font-weight:bold;letter-spacing:9px;margin:14px 0;">{$safeOtp}</div>
        <div style="color:#65735a;font-size:12px;">Kode berlaku selama 5 menit.</div>
      </div>
      <p style="color:#737b85;font-size:12px;line-height:1.7;">Jangan bagikan kode ini. Jika kamu tidak membuat akun GYM IN, abaikan email ini.</p>
    </div>
    <div style="padding:20px;text-align:center;background:#f8f9f7;color:#89919a;font-size:11px;">
      GYM IN — Build Your Strength. Start Your Journey.
    </div>
  </div>
</body>
</html>
HTML;

            Mail::html($html, function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Kode Verifikasi Email GYM IN');
            });

            return redirect()->route('verification.notice')
                ->with('status', 'Kode OTP telah diproses. Saat mode testing, cek storage/logs/laravel.log.');
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('verification.notice')
                ->withErrors([
                    'otp' => 'Kode belum berhasil diproses. Silakan gunakan Kirim Ulang Kode OTP.',
                ]);
        }
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = strtolower(trim($credentials['email']));
        $key = 'login:' . sha1($email . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak percobaan login. Coba lagi nanti.',
            ]);
        }

        if (!Auth::attempt(['email' => $email, 'password' => $credentials['password']])) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        $user = $request->user();

        if ($user->role === 'user' && !$user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        return $this->redirectByRole($user);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectByRole(User $user)
    {
        if (in_array($user->role, ['admin', 'super_admin'], true)) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('dashboard');
    }
}
