<?php

namespace App\Http\Controllers\Admin;

use App\Services\Admin\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

final class AuthController
{
    public function form(Request $request): View|RedirectResponse
    {
        return $request->user() ? redirect()->route('admin.dashboard') : view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        if ($request->user()) {
            return redirect()->route('admin.dashboard');
        }
        $data = $request->validate([
            'email'=>['required','email','max:190'],
            'password'=>['required','string','max:255'],
        ]);
        $data['email'] = mb_strtolower($data['email']);
        $data['active'] = true;
        if (! Auth::attempt($data)) {
            return back()->onlyInput('email')->withErrors(['email'=>'ورود ممکن نشد. ایمیل و رمز عبور را بررسی کنید.']);
        }
        $request->session()->regenerate();
        Audit::record('ورود به پنل', $request->user());

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Audit::record('خروج از پنل', $request->user());
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
