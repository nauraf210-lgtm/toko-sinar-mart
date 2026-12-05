<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->peran);
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $pengguna = Pengguna::where('username', $credentials['username'])->first();

        if (! $pengguna || ! Hash::check($credentials['password'], $pengguna->password_hash)) {
            return back()
                ->withErrors(['username' => 'Username atau password salah.'])
                ->with('error', 'Username atau password salah.')
                ->onlyInput('username');
        }

        if (! $pengguna->aktif) {
            return back()
                ->withErrors(['username' => 'Akun tidak aktif. Hubungi Pemilik.'])
                ->with('error', 'Akun tidak aktif. Hubungi Pemilik.')
                ->onlyInput('username');
        }

        Auth::login($pengguna);
        $request->session()->regenerate();

        return $this->redirectByRole($pengguna->peran);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah keluar dari sistem.');
    }

    private function redirectByRole(string $peran)
    {
        return match ($peran) {
            'pemilik' => redirect()->route('dashboard'),
            'admin_gudang' => redirect()->route('barang.index'),
            'kasir' => redirect()->route('shift.index'),
            'pemasok' => redirect()->route('pemasok.dashboard'),
            default => redirect()->route('login'),
        };
    }
}   