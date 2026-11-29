<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AuthController extends Controller
{
    /**
     * Tampilkan Halaman Login
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return Inertia::render('Auth/Login');
    }

    /**
     * Proses Login Pengguna dengan OWASP Proteksi
     */
    public function login(Request $request)
    {
        // Input sudah disanitasi oleh OWASPLoginMiddleware sebelum masuk ke sini.
        // Validasi lanjut: format email & password wajib ada.
        $credentials = $request->validate([
            'email'    => ['required', 'string', 'email:rfc,filter', 'max:254'],
            'password' => ['required', 'string', 'min:6', 'max:1024'],
        ], [
            'email.required'    => 'Email resmi sekolah / NIP wajib diisi.',
            'email.email'       => 'Format email resmi tidak valid.',
            'password.required' => 'Password keamanan wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
        ]);

        // OWASP A07: Normalisasi email (middleware sudah lowercase, tapi double-check)
        $credentials['email'] = strtolower(trim($credentials['email']));

        // OWASP A07: Session fixation prevention — regenerate session sebelum login
        $request->session()->regenerate();

        if (Auth::attempt(
            ['email' => $credentials['email'], 'password' => $credentials['password']],
            $request->boolean('remember')
        )) {
            // OWASP A07: Regenerate session ID setelah login berhasil (ganda, untuk keamanan ekstra)
            $request->session()->regenerate(true);

            return redirect()
                ->intended(route('dashboard'))
                ->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '!');
        }

        // OWASP A02: Pesan error generik — tidak bocorkan apakah email ada atau tidak
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    /**
     * Proses Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}
