<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RequireEmailCode
{
    public static function fingerprint($user): string
    {
        // Berubah kalau kata sandi diganti, sehingga sesi lama harus verifikasi ulang.
        return hash('sha256', $user->getAuthIdentifier().'|'.$user->getAuthPassword());
    }

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (! $user || $request->routeIs('filament.admin.auth.logout')) {
            return $next($request);
        }

        abort_unless(strcasecmp($user->email, (string) config('security.admin_email')) === 0, 403);

        if ($request->session()->get('email_code_ok') === self::fingerprint($user)) {
            return $next($request);
        }

        return redirect()->route('admin.code.show');
    }
}
