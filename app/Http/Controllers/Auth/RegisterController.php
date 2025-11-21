<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\OtpMail;
use Carbon\Carbon;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Generate 6-digit OTP
        $otpCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'pendaftar',
            'otp_code' => $otpCode,
            'otp_expires_at' => Carbon::now()->addMinutes(10),
            'is_verified' => false,
        ]);

        // Send OTP via email
        try {
            Mail::to($user->email)->send(new OtpMail($otpCode, $user->name));
            $emailSent = true;
        } catch (\Exception $e) {
            $emailSent = false;
        }

        // Log aktivitas register
        $this->logAktivitas($user, 'register');

        // Store user ID in session for OTP verification
        session(['otp_user_id' => $user->id]);

        $message = $emailSent 
            ? 'Akun berhasil dibuat! Kode OTP telah dikirim ke email Anda.'
            : 'Akun berhasil dibuat! Kode OTP Anda: ' . $otpCode . ' (Email gagal dikirim)';

        return redirect()->route('auth.otp.verify')->with('success', $message);
    }

    public function showOtpForm(Request $request)
    {
        if (!session('otp_user_id')) {
            return redirect()->route('register')->with('error', 'Sesi tidak valid. Silakan daftar ulang.');
        }
        
        // Regenerate session untuk refresh CSRF token
        $request->session()->regenerateToken();
        
        return view('auth.otp-verify');
    }

    public function verifyOtp(Request $request)
    {
        $userId = session('otp_user_id');
        if (!$userId) {
            return redirect()->route('register')->with('error', 'Sesi tidak valid. Silakan daftar ulang.');
        }

        $request->validate([
            'otp_code' => 'required|string|size:6',
        ], [
            'otp_code.required' => 'Kode OTP harus diisi.',
            'otp_code.size' => 'Kode OTP harus 6 digit.',
        ]);

        $user = User::find($userId);
        if (!$user) {
            session()->forget('otp_user_id');
            return redirect()->route('register')->with('error', 'User tidak ditemukan.');
        }

        // Check if OTP is expired
        if (Carbon::now()->isAfter($user->otp_expires_at)) {
            session()->forget('otp_user_id');
            return redirect()->route('auth.otp.verify')->with('error', 'Kode OTP telah kedaluwarsa. Silakan daftar ulang.');
        }

        // Verify OTP
        if ($request->otp_code !== $user->otp_code) {
            return back()->with('error', 'Kode OTP tidak valid.');
        }

        // Mark user as verified
        $user->update([
            'is_verified' => true,
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        // Login user
        Auth::login($user);
        $request->session()->regenerate();
        session()->forget('otp_user_id');

        $this->logAktivitas($user, 'otp_verified');

        return redirect()->route('dashboard')->with('success', 'Verifikasi berhasil! Selamat datang.');
    }

    private function logAktivitas($user, $action)
    {
        \App\Models\LogAktivitas::create([
            'user_id' => $user->id,
            'action' => $action,
            'target_type' => 'App\Models\User',
            'target_id' => $user->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
