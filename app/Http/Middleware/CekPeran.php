<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekPeran
{
    public function handle(Request $request, Closure $next, string ...$peranDiizinkan): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        if (! $user->aktif) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'Akun Anda sedang dinonaktifkan.');
        }

        if (! in_array($user->peran, $peranDiizinkan, true)) {
            $redirectRoute = match ($user->peran) {
                'pemilik' => 'dashboard',
                'admin_gudang' => 'barang.index',
                'kasir' => 'shift.index',
                'pemasok' => 'pemasok.dashboard',
                default => 'login',
            };

            return redirect()
                ->route($redirectRoute)
                ->with('error', 'Akses Ditolak: Anda tidak memiliki wewenang untuk membuka modul ini');
        }

        return $next($request);
    }
}