<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function showLogin()
    {
        if (session('admin_email')) {
            return redirect()->route('admin.apps.index');
        }

        return view('auth.login');
    }

    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $exception) {
            Log::warning('Google login failed', ['message' => $exception->getMessage()]);

            return redirect()->route('login')->with('error', 'เข้าสู่ระบบด้วย Google ไม่สำเร็จ กรุณาลองใหม่');
        }

        $email = strtolower((string) $googleUser->getEmail());
        if ($email === '') {
            return redirect()->route('login')->with('error', 'บัญชี Google นี้ไม่มีอีเมลที่ใช้ยืนยันสิทธิ์');
        }

        Admin::seedFromEnv();

        if (! Admin::query()->exists()) {
            Admin::query()->create([
                'email' => $email,
                'name' => $googleUser->getName() ?: $email,
            ]);
        }

        if (! Admin::allows($email)) {
            return redirect()->route('login')->with('error', 'อีเมล '.$email.' ยังไม่ได้รับสิทธิ์ผู้ดูแล');
        }

        $request->session()->regenerate();
        session([
            'admin_email' => $email,
            'admin_name' => $googleUser->getName() ?: $email,
        ]);

        return redirect()->route('admin.apps.index');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
