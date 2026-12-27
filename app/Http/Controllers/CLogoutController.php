<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CLogoutController extends Controller
{
    public function logout(Request $request)
    {
        // Mengeluarkan pengguna dari akun
        Auth::logout();

        // Menghapus session pengguna
        $request->session()->invalidate();

        // Membuat token CSRF baru
        $request->session()->regenerateToken();

        // Kembali ke halaman login
        return redirect()
            ->route('login')
            ->with('success', 'Anda telah berhasil keluar dari SIMSERVIKOM.');
    }
}
