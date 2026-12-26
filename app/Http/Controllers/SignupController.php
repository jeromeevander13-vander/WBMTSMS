<?php

namespace App\Http\Controllers;

use App\Models\OwnerApplication;
use App\Models\Salon;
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
            'role'     => ['required', 'in:client,salon_owner'],
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ];

        if ($request->input('role') === 'salon_owner') {
            $rules += [
                'phone'           => ['required', 'string', 'max:30'],
                'salon_name'      => ['required', 'string', 'max:255'],
                'salon_address'   => ['required', 'string', 'max:500'],
                'salon_phone'     => ['required', 'string', 'max:30'],
                'valid_id'        => ['required', 'file', 'image', 'max:5120'],
                'business_permit' => ['required', 'file', 'image', 'max:5120'],
            ];
        }

        $validated = $request->validate($rules);

        // Create the user account (personal info only)
        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => $validated['password'],
            'role'     => $validated['role'],
            'phone'    => $validated['phone'] ?? null,
        ]);

        if ($validated['role'] === 'salon_owner') {
            // Create the salon business profile
            Salon::create([
                'owner_id' => $user->id,
                'name'     => $validated['salon_name'],
                'address'  => $validated['salon_address'],
                'phone'    => $validated['salon_phone'],
            ]);

            // Create the registration application with documents + pending status
            OwnerApplication::create([
                'owner_id'             => $user->id,
                'valid_id_path'        => $request->file('valid_id')->store('salon-applications', 'public'),
                'business_permit_path' => $request->file('business_permit')->store('salon-applications', 'public'),
                'status'               => 'pending',
            ]);

            return redirect()->route('signup')->with('success', 'Your salon application was submitted. A super admin will review it before your account is activated.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('client.dashboard');
    }

    public function document(User $user, string $document)
    {
        abort_unless(auth()->user()?->role === 'super_admin', 403);

        $application = $user->application;

        $path = match ($document) {
            'valid-id'       => $application?->valid_id_path,
            'business-permit' => $application?->business_permit_path,
            default          => null,
        };

        abort_unless($user->role === 'salon_owner' && $path, 404);

        return Storage::disk('public')->response($path);
    }
}
