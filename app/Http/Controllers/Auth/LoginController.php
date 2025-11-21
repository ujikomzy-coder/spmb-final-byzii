<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Log aktivitas login
            try {
                $this->logAktivitas(Auth::user(), 'login');
            } catch (\Exception $e) {
                // Continue even if logging fails
            }

            // Redirect berdasarkan role
            $user = Auth::user();
            if ($user->role === 'pendaftar') {
                return redirect()->route('dashboard');
            } elseif ($user->role === 'verifikator') {
                return redirect()->route('verifikator.dashboard');
            } elseif ($user->role === 'keuangan') {
                return redirect()->route('keuangan.dashboard');
            } elseif (in_array($user->role, ['admin', 'kepsek'])) {
                return redirect()->route('admin.dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        // Log aktivitas logout
        if (Auth::check()) {
            $this->logAktivitas(Auth::user(), 'logout');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah berhasil logout.');
    }

    private function logAktivitas($user, $action)
    {
        \App\Models\LogAktivitas::create([
            'user_id' => $user->id,
            'action' => $action,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}