<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private const SESSION_PASSWORD_KEY = 'auth_password_check';

    public const PASSWORD_RESET_LOGOUT_MESSAGE = 'Password akun Anda telah direset. Silakan login kembali menggunakan password baru Anda.';

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun Anda telah dinonaktifkan. Silakan hubungi pengurus/pemilik.',
                ]);
            }

            $request->session()->regenerate();
            self::syncSessionPasswordHash($request, $user);

            return match ($user->role->value) {
                'pemilik' => redirect()->intended('/pemilik/dashboard'),
                'pengurus' => redirect()->intended('/pengurus/dashboard'),
                'penghuni' => redirect()->intended('/penghuni/dashboard'),
                default => redirect('/'),
            };
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    /**
     * Endpoint ringan untuk memeriksa apakah sesi login masih valid
     * (misalnya setelah password pemilik direset lewat Telegram).
     */
    public function sessionStatus(Request $request): JsonResponse
    {
        if (! Auth::check()) {
            return response()->json([
                'authenticated' => false,
                'redirect' => route('login'),
            ], 401);
        }

        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return response()->json([
                'authenticated' => false,
                'redirect' => route('login'),
            ], 401);
        }

        if (self::hasPasswordChangedInSession($request, $user)) {
            self::invalidateSessionWithStatus($request, self::PASSWORD_RESET_LOGOUT_MESSAGE);

            return response()->json([
                'authenticated' => false,
                'reason' => 'password_reset',
                'redirect' => route('login'),
            ], 401);
        }

        return response()->json(['authenticated' => true]);
    }

    /**
     * Simpan sidik hash password user saat ini ke sesi agar perubahan password
     * dari luar sesi (seperti /resetpass Telegram) otomatis mengeluarkan sesi aktif.
     */
    public static function syncSessionPasswordHash(Request $request, Authenticatable $user): void
    {
        $request->session()->put(self::SESSION_PASSWORD_KEY, [
            'user_id' => $user->getAuthIdentifier(),
            'password_hash' => (string) $user->getAuthPassword(),
        ]);
    }

    public static function hasPasswordChangedInSession(Request $request, Authenticatable $user): bool
    {
        $record = $request->session()->get(self::SESSION_PASSWORD_KEY);

        if (! is_array($record) || (string) ($record['user_id'] ?? '') !== (string) $user->getAuthIdentifier()) {
            self::syncSessionPasswordHash($request, $user);

            return false;
        }

        return ! hash_equals((string) ($record['password_hash'] ?? ''), (string) $user->getAuthPassword());
    }

    public static function invalidateSessionWithStatus(Request $request, string $message): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->flash('status', $message);
    }
}
