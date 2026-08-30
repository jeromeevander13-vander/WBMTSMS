<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SuperAdminController extends Controller
{
    public function index(): View
    {
        return view('superadmindashboard.dashboard', [
            'pendingOwners' => User::where('role', 'salon_owner')->where('status', 'pending')->latest()->get(),
            'registeredSalons' => User::where('role', 'salon_owner')->where('status', 'approved')->count(),
            'pendingCount' => User::where('role', 'salon_owner')->where('status', 'pending')->count(),
            'activeClients' => User::where('role', 'client')->where('status', 'approved')->count(),
        ]);
    }

    public function approvals(): View
    {
        return view('superadmindashboard.approvals', [
            'pendingOwners' => User::where('role', 'salon_owner')->where('status', 'pending')->latest()->get(),
            'pendingCount' => User::where('role', 'salon_owner')->where('status', 'pending')->count(),
        ]);
    }

    public function analytics(): View
    {
        return view('superadmindashboard.analytics', [
            'salonCounts' => [
                'Approved' => User::where('role', 'salon_owner')->where('status', 'approved')->count(),
                'Pending' => User::where('role', 'salon_owner')->where('status', 'pending')->count(),
                'Rejected' => User::where('role', 'salon_owner')->where('status', 'rejected')->count(),
            ],
            'clientCounts' => [
                'Active' => User::where('role', 'client')->where('status', 'approved')->count(),
                'Pending' => User::where('role', 'client')->where('status', 'pending')->count(),
            ],
            'staffCount' => User::where('role', 'staff')->count(),
        ]);
    }

    public function approve(User $user): RedirectResponse
    {
        abort_unless($user->role === 'salon_owner', 404);
        $user->update(['status' => 'approved', 'rejection_reason' => null]);

        return back()->with('success', $user->salon_name . ' was approved.');
    }

    public function reject(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'salon_owner', 404);
        $validated = $request->validate(['rejection_reason' => ['required', 'string', 'max:1000']]);
        $user->update(['status' => 'rejected', 'rejection_reason' => $validated['rejection_reason']]);

        return back()->with('success', $user->salon_name . ' was rejected.');
    }
}