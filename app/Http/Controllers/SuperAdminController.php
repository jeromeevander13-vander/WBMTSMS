<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\OwnerApplication;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SuperAdminController extends Controller
{
    public function index(): View
    {
        return view('superadmindashboard.dashboard', [
            'pendingOwners'    => User::where('role', 'salon_owner')
                                      ->whereHas('application', fn ($q) => $q->where('status', 'pending'))
                                      ->with('salon', 'application')
                                      ->latest()
                                      ->get(),
            'registeredSalons' => OwnerApplication::where('status', 'approved')->count(),
            'pendingCount'     => OwnerApplication::where('status', 'pending')->count()
                                   + Branch::where('status', 'pending')->count(),
            'activeClients'    => User::where('role', 'client')->count(),
        ]);
    }

    public function approvals(): View
    {
        return view('superadmindashboard.approvals', [
            'pendingOwners'      => User::where('role', 'salon_owner')
                                         ->whereHas('application', fn ($q) => $q->where('status', 'pending'))
                                         ->with('salon', 'application')
                                         ->latest()
                                         ->get(),
            'pendingCount'       => OwnerApplication::where('status', 'pending')->count(),
            'pendingBranches'    => Branch::with('owner')->where('status', 'pending')->latest()->get(),
            'pendingBranchCount' => Branch::where('status', 'pending')->count(),
        ]);
    }

    public function analytics(): View
    {
        return view('superadmindashboard.analytics', [
            'salonCounts' => [
                'Approved' => OwnerApplication::where('status', 'approved')->count(),
                'Pending'  => OwnerApplication::where('status', 'pending')->count(),
                'Rejected' => OwnerApplication::where('status', 'rejected')->count(),
            ],
            'clientCounts' => [
                'Active'  => User::where('role', 'client')->count(),
                'Pending' => 0, // Clients are always active; no application required
            ],
            'staffCount' => User::where('role', 'staff')->count(),
        ]);
    }

    // ── Salon owner approve / reject ──────────────────────────────────────────

    public function approve(User $user): RedirectResponse
    {
        abort_unless($user->role === 'salon_owner', 404);

        $user->application()->updateOrCreate(
            ['owner_id' => $user->id],
            ['status' => 'approved', 'rejection_reason' => null]
        );

        return back()->with('success', $user->salon->name . ' was approved.');
    }

    public function reject(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'salon_owner', 404);

        $validated = $request->validate(['rejection_reason' => ['required', 'string', 'max:1000']]);

        $user->application()->updateOrCreate(
            ['owner_id' => $user->id],
            ['status' => 'rejected', 'rejection_reason' => $validated['rejection_reason']]
        );

        return back()->with('success', $user->salon->name . ' was rejected.');
    }

    // ── Branch approve / reject ───────────────────────────────────────────────

    public function approveBranch(Branch $branch): RedirectResponse
    {
        $branch->update(['status' => 'approved', 'rejection_reason' => null]);

        return back()->with('success', '"' . $branch->branch_name . '" branch was approved.');
    }

    public function rejectBranch(Request $request, Branch $branch): RedirectResponse
    {
        $validated = $request->validate(['rejection_reason' => ['required', 'string', 'max:1000']]);

        $branch->update(['status' => 'rejected', 'rejection_reason' => $validated['rejection_reason']]);

        return back()->with('success', '"' . $branch->branch_name . '" branch was rejected.');
    }
}