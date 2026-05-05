<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('admin_porto_authenticated')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string'],
        ]);

        $expectedPassword = (string) config('admin.password');

        if (! hash_equals($expectedPassword, $validated['password'])) {
            return back()
                ->withErrors(['password' => 'Password admin tidak sesuai.'])
                ->onlyInput();
        }

        $request->session()->regenerate();
        $request->session()->put('admin_porto_authenticated', true);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('admin_porto_authenticated');
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Admin berhasil keluar.');
    }
}
