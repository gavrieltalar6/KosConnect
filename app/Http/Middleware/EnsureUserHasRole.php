<?php

namespace App\Http\Middleware;

use App\Http\Controllers\AuthController;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['authenticated' => false, 'redirect' => route('login')], 401);
            }

            return redirect('login');
        }

        $user = Auth::user();

        // Cek apakah user aktif
        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json(['authenticated' => false, 'redirect' => route('login')], 401);
            }

            return redirect('login')->withErrors(['email' => 'Akun Anda tidak aktif.']);
        }

        // Kick sesi lama jika password akun telah direset/diubah dari luar sesi ini
        if (AuthController::hasPasswordChangedInSession($request, $user)) {
            AuthController::invalidateSessionWithStatus($request, AuthController::PASSWORD_RESET_LOGOUT_MESSAGE);

            if ($request->expectsJson()) {
                return response()->json([
                    'authenticated' => false,
                    'reason' => 'password_reset',
                    'redirect' => route('login'),
                ], 401);
            }

            return redirect()->route('login');
        }

        if (in_array($user->role->value, $roles)) {
            return $next($request);
        }

        abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }
}
