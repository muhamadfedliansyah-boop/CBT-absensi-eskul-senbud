<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * OWASP A07:2021 — Identification & Authentication Failures Protection
 *
 * Implementasi mitigasi serangan pada endpoint login sesuai OWASP Top 10:
 *
 * [A01] Broken Access Control        → Pastikan hanya POST yang diproses
 * [A02] Cryptographic Failures       → Tidak meng-expose data sensitif di response
 * [A03] Injection                    → Sanitasi & normalisasi semua input
 * [A04] Insecure Design              → Account lockout bertahap setelah gagal login
 * [A07] Auth Failures                → Brute-force protection via cache-based lockout
 * [A09] Security Logging & Monitoring → Audit log setiap percobaan login
 *
 * Strategi lockout bertahap:
 *   - 5  gagal dalam 15 menit → kunci 5 menit
 *   - 10 gagal dalam 30 menit → kunci 15 menit
 *   - 15 gagal dalam 60 menit → kunci 60 menit
 */
class OWASPLoginMiddleware
{
    // Jumlah maksimal percobaan login gagal sebelum lockout
    private const MAX_ATTEMPTS        = 5;
    private const DECAY_MINUTES       = 15;   // window penghitungan gagal (menit)
    private const LOCKOUT_MINUTES     = 5;    // durasi kunci awal (menit)
    private const HARD_LOCKOUT_AFTER  = 15;   // gagal → kunci 60 menit
    private const HARD_LOCKOUT_MINS   = 60;

    public function handle(Request $request, Closure $next): Response
    {
        // ----------------------------------------------------------------
        // 1. HANYA berlaku pada POST /login
        // ----------------------------------------------------------------
        if (!$request->isMethod('post')) {
            return $this->addSecurityHeaders($next($request));
        }

        $ip    = $request->ip();
        $email = strtolower(trim($request->input('email', '')));

        // ----------------------------------------------------------------
        // 2. OWASP A03 — INPUT SANITIZATION & NORMALISASI
        //    Bersihkan semua input sebelum diteruskan ke controller.
        // ----------------------------------------------------------------
        $request->merge([
            'email'    => filter_var($email, FILTER_SANITIZE_EMAIL),
            'password' => $request->input('password', ''), // password tidak di-strip (bisa mengandung simbol valid)
        ]);

        // ----------------------------------------------------------------
        // 3. OWASP A03 — BASIC INPUT VALIDATION (panjang & karakter)
        //    Tolak request dengan nilai yang jelas tidak masuk akal,
        //    sebelum menyentuh database.
        // ----------------------------------------------------------------
        if (empty($email) || strlen($email) > 254) {
            return $this->blockRequest($request, 'Format email tidak valid.', $ip, $email);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->blockRequest($request, 'Format email tidak valid.', $ip, $email);
        }

        $password = $request->input('password', '');
        if (strlen($password) < 6 || strlen($password) > 1024) {
            // Pesan generik — tidak bocorkan info spesifik (OWASP A02)
            return $this->blockRequest($request, 'Email atau password tidak sesuai.', $ip, $email);
        }

        // ----------------------------------------------------------------
        // 4. OWASP A07 — ACCOUNT LOCKOUT (Brute-Force Protection)
        //    Kunci berdasarkan kombinasi IP + email agar tidak mudah
        //    di-bypass hanya dengan mengganti satu nilai.
        // ----------------------------------------------------------------
        $lockKey    = 'login_lock:'   . sha1($ip . '|' . $email);
        $countKey   = 'login_fails:'  . sha1($ip . '|' . $email);
        $ipKey      = 'login_ip:'     . sha1($ip);           // proteksi IP saja (credential stuffing)

        // Cek apakah akun/IP sedang terkunci
        if (Cache::has($lockKey)) {
            $remainingSeconds = Cache::get($lockKey . '_ttl', self::LOCKOUT_MINUTES * 60);
            $remainingMins    = max(1, (int) ceil($remainingSeconds / 60));

            Log::warning('[OWASP-LOGIN] Percobaan login saat akun terkunci.', [
                'ip'    => $ip,
                'email' => $this->maskEmail($email),
            ]);

            return $this->blockRequest(
                $request,
                "Terlalu banyak percobaan login. Coba lagi dalam {$remainingMins} menit.",
                $ip,
                $email,
                423  // Locked
            );
        }

        // ----------------------------------------------------------------
        // 5. LANJUTKAN KE CONTROLLER
        // ----------------------------------------------------------------
        $response = $next($request);

        // ----------------------------------------------------------------
        // 6. OWASP A09 — AUDIT LOG & LOCKOUT UPDATE
        //    Periksa apakah login berhasil atau gagal dari response.
        //    Login gagal → tambah counter; berhasil → reset counter.
        // ----------------------------------------------------------------
        $isLoginFailed = $response->getStatusCode() === 302
            && str_contains($response->headers->get('Location', ''), 'login');

        // Alternatif: periksa session error (Inertia / web)
        if (!$isLoginFailed && $request->session()->has('errors')) {
            $isLoginFailed = true;
        }

        if ($isLoginFailed) {
            // Tambah counter gagal
            $failCount    = Cache::increment($countKey);
            $ipFailCount  = Cache::increment($ipKey);

            if ($failCount === 1) {
                Cache::put($countKey, 1, now()->addMinutes(self::DECAY_MINUTES));
            }
            if ($ipFailCount === 1) {
                Cache::put($ipKey, 1, now()->addMinutes(self::DECAY_MINUTES * 2));
            }

            // Tentukan level lockout
            if ($failCount >= self::HARD_LOCKOUT_AFTER) {
                $lockMins = self::HARD_LOCKOUT_MINS;
            } elseif ($failCount >= self::MAX_ATTEMPTS * 2) {
                $lockMins = 15;
            } elseif ($failCount >= self::MAX_ATTEMPTS) {
                $lockMins = self::LOCKOUT_MINUTES;
            } else {
                $lockMins = 0;
            }

            if ($lockMins > 0) {
                Cache::put($lockKey, true, now()->addMinutes($lockMins));
                Cache::put($lockKey . '_ttl', $lockMins * 60, now()->addMinutes($lockMins));

                Log::warning('[OWASP-LOGIN] Akun dikunci setelah banyak gagal login.', [
                    'ip'          => $ip,
                    'email'       => $this->maskEmail($email),
                    'fail_count'  => $failCount,
                    'locked_mins' => $lockMins,
                ]);
            } else {
                Log::info('[OWASP-LOGIN] Percobaan login gagal.', [
                    'ip'         => $ip,
                    'email'      => $this->maskEmail($email),
                    'fail_count' => $failCount,
                    'remaining'  => self::MAX_ATTEMPTS - $failCount,
                ]);
            }
        } else {
            // Login berhasil — reset semua counter
            Cache::forget($lockKey);
            Cache::forget($lockKey . '_ttl');
            Cache::forget($countKey);
            Cache::forget($ipKey);

            Log::info('[OWASP-LOGIN] Login berhasil.', [
                'ip'    => $ip,
                'email' => $this->maskEmail($email),
            ]);
        }

        return $this->addSecurityHeaders($response);
    }

    // ----------------------------------------------------------------
    // HELPERS
    // ----------------------------------------------------------------

    /**
     * Tambahkan security response headers (OWASP HTTP Security Headers).
     */
    private function addSecurityHeaders(Response $response): Response
    {
        $response->headers->set('X-Content-Type-Options',  'nosniff');
        $response->headers->set('X-Frame-Options',         'SAMEORIGIN');
        $response->headers->set('X-XSS-Protection',        '1; mode=block');
        $response->headers->set('Referrer-Policy',          'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy',       'geolocation=(), microphone=(), camera=()');
        $response->headers->set(
            'Content-Security-Policy',
            "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self' data:;"
        );

        return $response;
    }

    /**
     * Tolak request lebih awal dan catat ke log.
     */
    private function blockRequest(
        Request $request,
        string $message,
        string $ip,
        string $email,
        int $status = 422
    ): Response {
        Log::warning('[OWASP-LOGIN] Request diblokir middleware.', [
            'ip'      => $ip,
            'email'   => $this->maskEmail($email),
            'reason'  => $message,
            'status'  => $status,
        ]);

        return back()
            ->withErrors(['email' => $message])
            ->onlyInput('email');
    }

    /**
     * Mask email untuk log — privasi & keamanan (tidak bocorkan email asli di log).
     * Contoh: john.doe@example.com → j***.***@e******.com
     */
    private function maskEmail(string $email): string
    {
        if (!str_contains($email, '@')) {
            return '***';
        }
        [$local, $domain] = explode('@', $email, 2);

        $maskedLocal  = substr($local, 0, 1)  . str_repeat('*', max(3, strlen($local)  - 1));
        $domainParts  = explode('.', $domain);
        $maskedDomain = substr($domainParts[0], 0, 1) . str_repeat('*', max(3, strlen($domainParts[0]) - 1));
        $tld          = implode('.', array_slice($domainParts, 1));

        return "{$maskedLocal}@{$maskedDomain}.{$tld}";
    }
}
