<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SignupController extends Controller
{
    public function create(Request $request): View
    {
        $role = $request->query('role', 'client');

        abort_unless(in_array($role, ['client', 'salon_owner'], true), 404);

        return view('auth.signup', compact('role'));
    }

    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'role' => ['required', 'in:client,salon_owner'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ];

        if ($request->input('role') === 'salon_owner') {
            $rules += [
                'phone' => ['required', 'string', 'max:30'],
                'salon_name' => ['required', 'string', 'max:255'],
                'salon_address' => ['required', 'string', 'max:500'],
                'salon_phone' => ['required', 'string', 'max:30'],
                'valid_id' => ['required', 'file', 'image', 'max:5120'],
                'business_permit' => ['required', 'file', 'image', 'max:5120'],
            ];
        }

        $validated = $request->validate($rules);

        $application = [
            'phone' => $validated['phone'] ?? null,
            'salon_name' => $validated['salon_name'] ?? null,
            'salon_address' => $validated['salon_address'] ?? null,
            'salon_phone' => $validated['salon_phone'] ?? null,
            'valid_id_path' => $request->file('valid_id')?->store('salon-applications', 'public'),
            'business_permit_path' => $request->file('business_permit')?->store('salon-applications', 'public'),
            'status' => $validated['role'] === 'salon_owner' ? 'pending' : 'approved',
        ];

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            ...$application,
        ]);

        if ($validated['role'] === 'salon_owner') {
            return redirect()->route('signup')->with('success', 'Your salon application was submitted. A super admin will review it before your account is activated.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($validated['role'] === 'salon_owner'
            ? 'admin.dashboard'
            : 'client.dashboard');
    }

    public function document(User $user, string $document)
    {
        abort_unless(auth()->user()?->role === 'super_admin', 403);

        $path = match ($document) {
            'valid-id' => $user->valid_id_path,
            'business-permit' => $user->business_permit_path,
            default => null,
        };

        abort_unless($user->role === 'salon_owner' && $path, 404);

        return Storage::disk('public')->response($path);
    }
}
