<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\RequireEmailCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class EmailCodeController extends Controller
{
    public function show(Request $request)
    {
        $this->authorizeAdmin($request);

        $error = Cache::has($this->key($request)) ? null : $this->send($request);

        return view('auth.email-code', ['sendError' => $error]);
    }

    public function resend(Request $request)
    {
        $this->authorizeAdmin($request);
        Cache::forget($this->key($request));

        return redirect()->route('admin.code.show');
    }

    public function verify(Request $request)
    {
        $this->authorizeAdmin($request);
        $request->validate(['code' => ['required', 'digits:6']]);

        $limit = 'admin-code-try:'.$request->user()->id;
        if (RateLimiter::tooManyAttempts($limit, 15)) {
            return back()->withErrors(['code' => 'Terlalu banyak percobaan. Coba lagi nanti.']);
        }
        RateLimiter::hit($limit, 3600);

        $hash = Cache::get($this->key($request));
        if (! $hash || ! Hash::check($request->input('code'), $hash)) {
            return back()->withErrors(['code' => 'Kode salah atau sudah kedaluwarsa.']);
        }

        Cache::forget($this->key($request));
        RateLimiter::clear($limit);
        $request->session()->regenerate();
        $request->session()->put('email_code_ok', RequireEmailCode::fingerprint($request->user()));

        return redirect('/admin');
    }

    private function authorizeAdmin(Request $request): void
    {
        abort_unless(strcasecmp($request->user()->email, (string) config('security.admin_email')) === 0, 403);
    }

    private function key(Request $request): string
    {
        return 'admin-code:'.$request->user()->id.':'.$request->session()->getId();
    }

    private function send(Request $request): ?string
    {
        if (app()->isProduction() && in_array(config('mail.default'), ['log', 'array'], true)) {
            return 'Email belum diatur di server. Isi pengaturan MAIL di .env.';
        }

        $limit = 'admin-code-send:'.$request->user()->id;
        if (RateLimiter::tooManyAttempts($limit, 5)) {
            return 'Terlalu banyak permintaan kode. Coba lagi dalam satu jam.';
        }
        RateLimiter::hit($limit, 3600);

        $code = (string) random_int(100000, 999999);

        try {
            Mail::raw(
                "Kode masuk admin portofolio: {$code}\nBerlaku 10 menit. IP peminta: {$request->ip()}\n".
                'Kalau bukan kamu yang masuk, segera ganti kata sandi admin.',
                fn ($mail) => $mail->to(config('security.admin_email'))->subject('Kode masuk admin')
            );
        } catch (\Throwable $e) {
            report($e);

            return 'Email gagal dikirim. Periksa pengaturan MAIL di .env.';
        }

        Cache::put($this->key($request), Hash::make($code), now()->addMinutes(10));

        return null;
    }
}
