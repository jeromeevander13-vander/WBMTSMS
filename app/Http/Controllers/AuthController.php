<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'role' => ['required', 'in:super_admin,salon_owner,staff,client'],
        ]);

        if (!Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => $credentials['role'],
        ])) {
            return back()
                ->withErrors(['email' => 'The email, password, or account type is incorrect.'])
                ->withInput($request->only('email', 'role'));
        }

        if (Auth::user()->role === 'salon_owner' && Auth::user()->status !== 'approved') {
            $statusMessage = Auth::user()->status === 'rejected'
                ? 'Your salon application was rejected. Please contact support.'
                : 'Your salon application is still waiting for super admin approval.';
            Auth::logout();

            return back()->withErrors(['email' => $statusMessage])->withInput($request->only('email', 'role'));
        }

        $request->session()->regenerate();

        return redirect()->intended(match ($credentials['role']) {
            'super_admin' => route('super-admin.dashboard'),
            'salon_owner' => route('admin.dashboard'),
            'staff' => route('staff.dashboard'),
            default => route('client.dashboard'),
        });
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
