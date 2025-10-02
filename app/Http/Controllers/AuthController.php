<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Guru;
use App\Models\Murid;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'login' => 'required|string|max:255',
            'password' => 'required|string|min:8',
            'remember' => 'nullable|in:on',
        ]);

        // Batasi percobaan login
        $key = 'login-attempts:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors(['login' => "Terlalu banyak percobaan login. Coba lagi dalam $seconds detik."]);
        }

        $loginInput = $request->input('login');
        $password = $request->input('password');
        $remember = $request->has('remember');

        // Logging untuk debugging
        Log::debug('Mencoba login', ['input' => $loginInput, 'ip' => $request->ip()]);

        // Cari pengguna berdasarkan username
        $user = User::where('username', $loginInput)->first();

        // Jika tidak ditemukan di users, coba cari di guru (nip)
        if (!$user) {
            $guru = Guru::where('nip', $loginInput)->first();
            if ($guru) {
                Log::debug('Guru ditemukan', ['nip' => $guru->nip, 'username_user' => $guru->username_user]);
                $user = User::where('username', $guru->username_user)->first();
                if (!$user) {
                    Log::error('Pengguna tidak ditemukan untuk guru', ['nip' => $loginInput, 'username_user' => $guru->username_user]);
                    return back()->withErrors(['login' => 'NIP guru tidak terhubung ke akun pengguna yang valid. Silakan hubungi administrator.']);
                }
                if ($user->role !== 'guru') {
                    Log::error('Role pengguna tidak sesuai untuk guru', ['username' => $user->username, 'role' => $user->role]);
                    return back()->withErrors(['login' => 'Akun ini bukan akun guru.']);
                }
            }
        }

        // Jika tidak ditemukan di guru, coba cari di murid (nis)
        if (!$user) {
            $murid = Murid::where('nis', $loginInput)->first();
            if ($murid) {
                Log::debug('Murid ditemukan', ['nis' => $murid->nis, 'username_user' => $murid->username_user]);
                $user = User::where('username', $murid->username_user)->first();
                if (!$user) {
                    Log::error('Pengguna tidak ditemukan untuk murid', ['nis' => $loginInput, 'username_user' => $murid->username_user]);
                    return back()->withErrors(['login' => 'NIS murid tidak terhubung ke akun pengguna yang valid. Silakan hubungi administrator.']);
                }
                if ($user->role !== 'murid') {
                    Log::error('Role pengguna tidak sesuai untuk murid', ['username' => $user->username, 'role' => $user->role]);
                    return back()->withErrors(['login' => 'Akun ini bukan akun murid.']);
                }
            }
        }

        // Verifikasi user dan password
        if (!$user) {
            Log::error('Tidak ada pengguna yang ditemukan', ['input' => $loginInput]);
            RateLimiter::hit($key, 60);
            return back()->withErrors(['login' => 'Username, NIP, atau NIS tidak ditemukan.']);
        }

        if (!Hash::check($password, $user->password)) {
            Log::error('Kata sandi tidak cocok', ['username' => $user->username]);
            RateLimiter::hit($key, 60);
            return back()->withErrors(['login' => 'Kata sandi salah.']);
        }

        // Login berhasil
        RateLimiter::clear($key);
        Auth::login($user, $remember);
        Log::info('Pengguna berhasil login', ['username' => $user->username, 'role' => $user->role, 'ip' => $request->ip()]);

        // Arahkan berdasarkan role
        switch ($user->role) {
            case 'admin':
                return redirect()->route('dashboard');
            case 'guru':
                return redirect()->route('guru.dashboard');
            case 'murid':
                return redirect()->route('murid.dashboard');
            default:
                Log::error('Role tidak dikenal', ['username' => $user->username, 'role' => $user->role]);
                Auth::logout();
                return back()->withErrors(['login' => 'Role tidak dikenal.']);
        }
    }

    public function logout(Request $request)
    {
        $username = Auth::user()->username ?? 'unknown';
        Log::info('Pengguna logout', ['username' => $username, 'ip' => $request->ip()]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function checkAuth()
    {
        if (Auth::check()) {
            $user = Auth::user();
            Log::debug('Memeriksa autentikasi', ['username' => $user->username, 'role' => $user->role]);
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('dashboard');
                case 'guru':
                    return redirect()->route('guru.dashboard');
                case 'murid':
                    return redirect()->route('murid.dashboard');
                default:
                    Log::error('Role tidak dikenal di checkAuth', ['username' => $user->username, 'role' => $user->role]);
                    Auth::logout();
                    return redirect()->route('login');
            }
        }
        return redirect()->route('login');
    }
}