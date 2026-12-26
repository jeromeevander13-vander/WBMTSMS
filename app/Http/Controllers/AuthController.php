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
        return view('auth.login', ['adminLogin' => false]);
    }

    public function adminCreate(): View
    {
        return view('auth.login', ['adminLogin' => true]);
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'role' => ['required', 'in:salon_personnel,salon_owner,staff,client'],
        ]);

        $attemptSuccess = false;

        if ($credentials['role'] === 'salon_personnel') {
            if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password'], 'role' => 'salon_owner'])
                || Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password'], 'role' => 'staff'])) {
                $attemptSuccess = true;
            }
        } else {
            $attemptSuccess = Auth::attempt([
                'email' => $credentials['email'],
                'password' => $credentials['password'],
                'role' => $credentials['role'],
            ]);
        }

        if (! $attemptSuccess) {
            $attemptSuccess = Auth::attempt([
                'email' => $credentials['email'],
                'password' => $credentials['password'],
                'role' => 'super_admin',
            ]);
        }

        if (!$attemptSuccess) {
            return back()
                ->withErrors(['email' => 'The email, password, or account type is incorrect.'])
                ->withInput($request->only('email', 'role'));
        }

        if (Auth::user()->role === 'salon_owner' && Auth::user()->application?->status !== 'approved') {
            $statusMessage = Auth::user()->application?->status === 'rejected'
                ? 'Your salon application was rejected. Please contact support.'
                : 'Your salon application is still waiting for super admin approval.';
            Auth::logout();

            return back()->withErrors(['email' => $statusMessage])->withInput($request->only('email', 'role'));
        }

        $request->session()->regenerate();

        return redirect()->intended(match (Auth::user()->role) {
            'super_admin' => route('super-admin.dashboard'),
            'salon_personnel' => route('tenant.dashboard'),
            'salon_owner' => route('tenant.dashboard'),
            'staff' => route('staff.dashboard'),
            default => route('client.dashboard'),
        });
    }

    public function adminStore(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => 'super_admin',
        ])) {
            return back()->withErrors([
                'email' => 'The email or password is incorrect.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('super-admin.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
