<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function store(Request $request, User $salon): RedirectResponse
    {
        $client = $request->user();
        abort_unless($client->role === 'client', 403);

        abort_unless($salon->role === 'salon_owner' && $salon->status === 'approved', 404);

        $validated = $request->validate([
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'staff_id' => ['nullable', 'integer', 'exists:users,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', 'date_format:H:i'],
        ]);
        $service = Service::where('id', $validated['service_id'])
            ->where('owner_id', $salon->id)
            ->when($request->integer('branch_id'), fn ($query) => $query->where('branch_id', $request->integer('branch_id')))
            ->firstOrFail();

        $staffId = null;
        if (!empty($validated['staff_id'])) {
            $staffMember = User::where('id', $validated['staff_id'])
                ->where('role', 'staff')
                ->where('owner_id', $salon->id)
                ->when($request->integer('branch_id'), fn ($query) => $query->where('branch_id', $request->integer('branch_id')))
                ->when(!$request->integer('branch_id'), fn ($query) => $query->whereNull('branch_id'))
                ->firstOrFail();
            $staffId = $staffMember->id;
        }

        Appointment::create([
            'owner_id' => $service->owner_id,
            'client_id' => $client->id,
            'service_id' => $service->id,
            'service_name' => $service->name,
            'staff_id' => $staffId,
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Your booking request was sent to the salon.');
    }

    public function updateStatus(Request $request, Appointment $appointment): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['salon_owner', 'staff'], true), 403);

        $ownerId = $request->user()->role === 'staff'
            ? $request->user()->owner_id
            : $request->user()->id;
        abort_unless($appointment->owner_id === $ownerId, 404);

        $appointment->update([
            'status' => $request->validate([
                'status' => ['required', 'in:confirmed,rejected'],
            ])['status'],
        ]);

        return back()->with('success', 'Booking status updated.');
    }
}
