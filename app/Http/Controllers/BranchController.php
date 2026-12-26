<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BranchController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()->role === 'salon_owner', 403);

        $branches = Branch::where('owner_id', auth()->id())
            ->latest()
            ->get();

        return view('admindashboard.branches', compact('branches'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->role === 'salon_owner', 403);

        $validated = $request->validate([
            'branch_name'    => ['required', 'string', 'max:255'],
            'branch_address' => ['required', 'string', 'max:500'],
            'branch_phone'   => ['nullable', 'string', 'max:30'],
            'valid_id'      => ['required', 'file', 'image', 'max:5120'],
            'business_permit' => ['required', 'file', 'image', 'max:5120'],
        ]);

        Branch::create([
            'branch_name' => $validated['branch_name'],
            'branch_address' => $validated['branch_address'],
            'branch_phone' => $validated['branch_phone'] ?? null,
            'valid_id_path' => $request->file('valid_id')->store('branch-applications', 'public'),
            'business_permit_path' => $request->file('business_permit')->store('branch-applications', 'public'),
            'owner_id' => auth()->id(),
            'status'   => 'pending',
        ]);

        return back()->with('success', 'Branch submitted for approval. You will be notified once the super-admin reviews it.');
    }

    public function document(Branch $branch, string $document)
    {
        abort_unless(auth()->user()?->role === 'super_admin', 403);

        $path = match ($document) {
            'valid-id' => $branch->valid_id_path,
            'business-permit' => $branch->business_permit_path,
            default => null,
        };

        abort_unless($path, 404);

        return Storage::disk('public')->response($path);
    }
}
