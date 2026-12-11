<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function root()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }
        return $this->home(Auth::user());
    }

    private function home(User $u)
    {
        return $u->isStaff() ? redirect()->route('admin.dashboard') : redirect()->route('home');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'phone' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt(['phone' => $data['phone'], 'password' => $data['password']], $request->boolean('remember'))) {
            return back()->withErrors(['phone' => 'Nomor HP atau password salah.'])->onlyInput('phone');
        }

        $user = Auth::user();
        if ($user->status !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $msg = $user->status === 'blocked' ? 'Akun kamu diblokir. Hubungi admin.' : 'Akun kamu sedang ditangguhkan. Hubungi admin.';
            return back()->withErrors(['phone' => $msg])->onlyInput('phone');
        }

        $request->session()->regenerate();
        return $this->home($user);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^[0-9+]{9,16}$/', 'unique:users,phone'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [
            'phone.regex' => 'Nomor HP tidak valid (9-16 digit angka).',
            'phone.unique' => 'Nomor HP sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user = User::create($data + ['role' => 'user', 'status' => 'active', 'credit_score' => 100]);
        Auth::login($user);
        $request->session()->regenerate();

        \App\Services\WalletService::notify($user->id, 'info', 'Selamat datang!', 'Akun kamu berhasil dibuat. Mulai kerjakan task dan dapatkan komisi.');

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
