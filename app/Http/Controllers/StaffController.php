<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(): View
    {
        $owner = auth()->user();

        abort_unless($owner->role === 'salon_owner', 403);

        return view('admindashboard.staff-accounts', [
            'staffMembers' => $owner->staffMembers()->latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $owner = auth()->user();

        abort_unless($owner->role === 'salon_owner', 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
            'position' => ['required', 'string', 'max:100'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'staff',
            'salon_name' => $owner->salon_name,
            'owner_id' => $owner->id,
            'position' => $validated['position'],
        ]);

        return back()->with('success', 'Staff account created. They can now sign in from the Salon Owner login option.');
    }
}