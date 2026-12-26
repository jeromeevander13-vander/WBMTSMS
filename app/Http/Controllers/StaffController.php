<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(): View
    {
        $owner = auth()->user();

        abort_unless($owner->role === 'salon_owner', 403);

        return view('admindashboard.staff', [
            'staffMembers' => $owner->staffMembers()->latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $owner = auth()->user();

        abort_unless($owner->role === 'salon_owner', 403);

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:100'],
            'phone'    => ['nullable', 'string', 'max:50'],
            'address'  => ['nullable', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'photo'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('staff-photos', 'public');
        }

        User::create([
            'name'       => $validated['name'],
            'position'   => $validated['position'],
            'phone'      => $validated['phone'] ?? null,
            'address'    => $validated['address'] ?? null,
            'email'      => $validated['email'],
            'photo_path' => $photoPath,
            'password'   => !empty($validated['password']) ? $validated['password'] : 'password123',
            'role'       => 'staff',
            'owner_id'   => $owner->id,
        ]);

        return back()->with('success', 'Staff profile added successfully.');
    }

    public function destroy(User $staff): RedirectResponse
    {
        $owner = auth()->user();
        abort_unless($owner->role === 'salon_owner', 403);
        abort_unless($staff->owner_id === $owner->id && $staff->role === 'staff', 404);

        if ($staff->photo_path) {
            Storage::disk('public')->delete($staff->photo_path);
        }

        $staff->delete();

        return back()->with('success', 'Staff profile removed successfully.');
    }
}
