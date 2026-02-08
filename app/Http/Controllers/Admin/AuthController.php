<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminLoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('admin.auth.login');
    }

    public function login(AdminLoginRequest $request): RedirectResponse
    {
        if ($request->input('password') !== config('app.admin_password')) {
            return back()->withErrors(['password' => 'Invalid admin password.']);
        }

        $request->session()->put('admin_token_valid', true);

        return redirect()->intended(route('admin.dashboard'))
            ->with('status', 'Welcome back, admin.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('admin_token_valid');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('status', 'Signed out.');
    }
}
