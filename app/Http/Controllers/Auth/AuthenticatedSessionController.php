<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'phone' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Attempt login with phone number
        if (!Auth::attempt(['phone' => $request->phone, 'password' => $request->password], $request->boolean('remember'))) {
            return back()->withErrors([
                'phone' => 'Nomor atau password salah.',
            ])->onlyInput('phone');
        }

        $request->session()->regenerate();

        // Update last seen
        Auth::user()->update(['last_seen' => now()]);

        return redirect()->intended(route('chat'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        // Update last seen before logout
        if (Auth::check()) {
            Auth::user()->update(['last_seen' => now()]);
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
