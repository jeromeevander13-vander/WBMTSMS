<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\SignupController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\BranchController;
use App\Models\Service;
use App\Models\Appointment;
use App\Models\Sale;
use App\Models\User;
use App\Models\Branch;
use App\Models\CrmClient;
use App\Models\QueueItem;

/*
|--------------------------------------------------------------------------
| Web Routes - Multi-Tenant Salon Management System
|--------------------------------------------------------------------------
*/

// Public Landing Page & Discovery Portal
$landingView = function () {
    $salons = User::query()
        ->where('role', 'salon_owner')
        ->whereHas('application', fn ($query) => $query->where('status', 'approved'))
        ->with(['salon', 'application'])
        ->join('salons', 'salons.owner_id', '=', 'users.id')
        ->select('users.*')
        ->orderBy('salons.name')
        ->paginate(9)
        ->withQueryString();

    return view('landing-page.landing', compact('salons'));
};

Route::get('/', $landingView)->name('home');
Route::get('/salons', $landingView)->name('salons.index');
Route::get('/features', function () {
    return view('landing-page.features');
})->name('features');
Route::get('/how-it-works', function () {
    return view('landing-page.how-it-works');
})->name('how-it-works');
Route::get('/salonplace', function () {
    $salons = User::query()
        ->where('role', 'salon_owner')
        ->whereHas('application', fn ($query) => $query->where('status', 'approved'))
        ->with(['salon', 'application'])
        ->join('salons', 'salons.owner_id', '=', 'users.id')
        ->select('users.*')
        ->orderBy('salons.name')
        ->paginate(9)
        ->withQueryString();
    $branches = Branch::with(['owner.salon', 'owner.application'])
        ->where('status', 'approved')
        ->whereHas('owner.application', fn ($query) => $query->where('status', 'approved'))
        ->orderBy('branch_name')
        ->get();

    return view('landing-page.salonplace', compact('salons', 'branches'));
})->name('salonplace');
Route::get('/about', $landingView)->name('about');
Route::get('/contact', $landingView)->name('contact');

// Authentication Routes
Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
Route::get('/platform-access', [AuthController::class, 'adminCreate'])->name('platform.login');
Route::post('/platform-access', [AuthController::class, 'adminStore'])->middleware('throttle:5,1')->name('platform.login.store');
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::get('/signup', [SignupController::class, 'create'])->name('signup');
Route::post('/signup', [SignupController::class, 'store'])->name('signup.store');

Route::middleware('auth')->group(function () {
    Route::prefix('staffdashboard')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            abort_unless(auth()->user()->role === 'salon_owner', 403);

            return redirect()->route('tenant.dashboard');
        })->name('dashboard');

        Route::get('/services', function () {
            abort_unless(auth()->user()->role === 'salon_owner', 403);

            $owner = auth()->user();
            $branchId = request()->integer('branch_id') ?: null;
            $branches = $owner->branches()->where('status', 'approved')->orderBy('branch_name')->get();
            abort_if($branchId && !$branches->contains('id', $branchId), 404);
            $services = Service::with('branch')->where('owner_id', $owner->id)
                ->when($branchId, fn ($query) => $query->where('branch_id', $branchId))
                ->latest()->get();

            return view('admindashboard.services', compact('services', 'branches', 'branchId'));
        })->name('services');

        Route::post('/services', function () {
            abort_unless(auth()->user()->role === 'salon_owner', 403);

            $validated = request()->validate([
                'name' => ['required', 'string', 'max:255'],
                'category' => ['required', 'string', 'max:255'],
                'price' => ['required', 'numeric', 'min:0'],
                'duration' => ['nullable', 'integer', 'min:5'],
                'description' => ['nullable', 'string', 'max:1000'],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'branch_id' => ['nullable', 'integer', 'exists:branches,id'],
            ]);
            $branchId = $validated['branch_id'] ?? null;
            if ($branchId) {
                abort_unless(auth()->user()->branches()->whereKey($branchId)->where('status', 'approved')->exists(), 422);
            }
            $imagePath = request()->file('image')?->store('services', 'public');
            Service::create([
                ...collect($validated)->except('image')->all(),
                'owner_id' => auth()->id(),
                'branch_id' => $branchId,
                'duration' => $validated['duration'] ?? 45,
                'image_path' => $imagePath,
            ]);

            return back()->with('success', 'Service saved successfully.');
        })->name('services.store');

        Route::delete('/services/{service}', function (Service $service) {
            abort_unless(auth()->user()->role === 'salon_owner', 403);
            abort_unless($service->owner_id === auth()->id(), 404);
            if ($service->image_path) {
                Storage::disk('public')->delete($service->image_path);
            }
            $service->delete();

            return back()->with('success', 'Service removed successfully.');
        })->name('services.destroy');

        Route::get('/staff', [StaffController::class, 'index'])->name('staff');
        Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
        Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy');

        Route::get('/branches', [BranchController::class, 'index'])->name('branches');
        Route::post('/branches', [BranchController::class, 'store'])->name('branches.store');

        Route::get('/queue', function () {
            abort_unless(auth()->user()->role === 'salon_owner', 403);

            $ownerId = auth()->id();
            $bookings = Appointment::with(['client', 'staff'])
                ->where('owner_id', $ownerId)
                ->whereIn('status', ['pending', 'confirmed'])
                ->whereDate('appointment_date', '>=', today())
                ->orderBy('appointment_date')->orderBy('appointment_time')->get();
            $walkIns = QueueItem::with('staff')
                ->where('owner_id', $ownerId)
                ->whereIn('status', ['waiting', 'in_chair'])
                ->latest()
                ->get();
            $staffMembers = User::where('owner_id', $ownerId)->where('role', 'staff')->orderBy('name')->get();
            $services = Service::where('owner_id', $ownerId)->orderBy('name')->get();

            $queue = $bookings->map(fn (Appointment $booking) => [
                'id'      => 'A-' . $booking->id,
                'name'    => $booking->client->name,
                'service' => $booking->service_name,
                'staff'   => $booking->staff?->name ?? 'Any Stylist',
                'wait'    => 0,
                'status'  => ucfirst($booking->status),
                'state'   => 'waiting',
                'date'    => $booking->appointment_date->format('M d, Y'),
                'time'    => date('g:i A', strtotime($booking->appointment_time)),
            ])->concat($walkIns->map(fn (QueueItem $item) => [
                'id' => 'Q-' . $item->id,
                'name' => $item->client_name,
                'service' => $item->service_name,
                'staff' => $item->staff_name ?: $item->staff?->name ?: 'Next Available',
                'wait' => 0,
                'status' => ucfirst(str_replace('_', ' ', $item->status)),
                'state' => 'new',
            ]))->values();

            return view('staffdashboard.queue', compact('queue', 'bookings', 'walkIns', 'staffMembers', 'services'));
        })->name('queue');

        Route::get('/crm', function () {
            abort_unless(auth()->user()->role === 'salon_owner', 403);

            return redirect()->route('tenant.crm');
        })->name('crm');

        Route::get('/pos', function () {
            abort_unless(auth()->user()->role === 'salon_owner', 403);

            $services = Service::where('owner_id', auth()->id())->orderBy('category')->orderBy('name')->get();

            return view('staffdashboard.pos', compact('services'));
        })->name('pos');

        Route::get('/reports', function () {
            abort_unless(auth()->user()->role === 'salon_owner', 403);

            $sales = Sale::with('cashier')->where('owner_id', auth()->id())->latest()->get();
            $branches = auth()->user()->branches()->where('status', 'approved')->orderBy('branch_name')->get();
            $branchId = null;

            return view('admindashboard.reports', compact('sales', 'branches', 'branchId'));
        })->name('reports');
    });

    Route::get('/client/dashboard', function () {
        abort_unless(auth()->user()->role === 'client', 403);

        $search = trim((string) request('search', ''));
        $salons = User::query()
            ->where('role', 'salon_owner')
            ->whereHas('application', fn ($query) => $query->where('status', 'approved'))
            ->with(['salon', 'application'])
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('salon', function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->join('salons', 'salons.owner_id', '=', 'users.id')
            ->select('users.*')
            ->orderBy('salons.name')
            ->get();
        $branches = Branch::with(['owner.salon', 'owner.application'])
            ->where('status', 'approved')
            ->whereHas('owner.application', fn ($query) => $query->where('status', 'approved'))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('branch_name', 'like', "%{$search}%")
                        ->orWhere('branch_address', 'like', "%{$search}%")
                        ->orWhereHas('owner.salon', fn ($ownerSalon) => $ownerSalon->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('branch_name')
            ->get();
        $bookingQuery = Appointment::with(['owner', 'staff'])
            ->where('client_id', auth()->id())
            ->whereDate('appointment_date', '>=', today())
            ->orderBy('appointment_date')
            ->orderBy('appointment_time');
        $upcomingBookings = (clone $bookingQuery)->where('status', 'confirmed')->get();
        $pendingBookings = (clone $bookingQuery)->where('status', 'pending')->get();

        return view('clientdashboard.dashboard', compact('salons', 'branches', 'search', 'upcomingBookings', 'pendingBookings'));
    })->name('client.dashboard');

    Route::get('/staff/dashboard', function () {
        return redirect()->route('tenant.dashboard');
    })->name('staff.dashboard');

    Route::get('/super-admin/dashboard', [SuperAdminController::class, 'index'])
        ->middleware('can:manage-platform')
        ->name('super-admin.dashboard');
    Route::get('/super-admin/approvals', [SuperAdminController::class, 'approvals'])
        ->middleware('can:manage-platform')
        ->name('super-admin.approvals');
    Route::get('/super-admin/analytics', [SuperAdminController::class, 'analytics'])
        ->middleware('can:manage-platform')
        ->name('super-admin.analytics');
    Route::post('/super-admin/salons/{user}/approve', [SuperAdminController::class, 'approve'])
        ->middleware('can:manage-platform')->name('super-admin.salons.approve');
    Route::post('/super-admin/salons/{user}/reject', [SuperAdminController::class, 'reject'])
        ->middleware('can:manage-platform')->name('super-admin.salons.reject');
    Route::get('/super-admin/salons/{user}/documents/{document}', [SignupController::class, 'document'])
        ->middleware('can:manage-platform')->name('super-admin.salons.document');
    Route::post('/super-admin/branches/{branch}/approve', [SuperAdminController::class, 'approveBranch'])
        ->middleware('can:manage-platform')->name('super-admin.branches.approve');
    Route::post('/super-admin/branches/{branch}/reject', [SuperAdminController::class, 'rejectBranch'])
        ->middleware('can:manage-platform')->name('super-admin.branches.reject');
    Route::get('/super-admin/branches/{branch}/documents/{document}', [BranchController::class, 'document'])
        ->middleware('can:manage-platform')->name('super-admin.branches.document');
});


// --------------------------------------------------------------------------
// Unified Tenant Management & Operations Workspace (Salon Owner & Staff)
// --------------------------------------------------------------------------
Route::middleware('auth')->prefix('tenant')->name('tenant.')->group(function () {

    // ── Unified Dashboard ────────────────────────────────────────────────────
    Route::get('/dashboard', function () {
        abort_unless(in_array(auth()->user()->role, ['salon_owner', 'staff']), 403);

        $user = auth()->user();
        $ownerId = $user->role === 'staff' ? $user->owner_id : $user->id;

        $todayRevenue = (float) Sale::where('owner_id', $ownerId)->whereDate('created_at', today())->sum('total');
        $todaySalesCount = Sale::where('owner_id', $ownerId)->whereDate('created_at', today())->count();
        $weekStart = today()->subDays(6);
        $weeklySales = Sale::where('owner_id', $ownerId)
            ->whereBetween('created_at', [$weekStart->copy()->startOfDay(), now()])
            ->get(['total', 'created_at'])
            ->groupBy(fn (Sale $sale) => $sale->created_at->toDateString())
            ->map(fn ($sales) => (float) $sales->sum('total'));
        $weeklyRevenue = collect(range(6, 0))->map(function (int $daysAgo) use ($weeklySales) {
            $day = today()->subDays($daysAgo);

            return [
                'label' => $day->format('D'),
                'value' => $weeklySales->get($day->toDateString(), 0),
            ];
        });
        $todayAppointmentsCount = Appointment::where('owner_id', $ownerId)->whereDate('appointment_date', today())->count();
        $completedServicesCount = Appointment::where('owner_id', $ownerId)->whereDate('appointment_date', today())->where('status', 'completed')->count();
        $staffCount = User::where('owner_id', $ownerId)->where('role', 'staff')->count();
        $servicesCount = \App\Models\Service::where('owner_id', $ownerId)->count();
        $pendingAppointmentsCount = Appointment::where('owner_id', $ownerId)->where('status', 'pending')->count();
        $waitingQueueCount = QueueItem::where('owner_id', $ownerId)->whereIn('status', ['waiting', 'in_chair'])->count();

        $upcomingAppointments = Appointment::with(['client', 'staff'])
            ->where('owner_id', $ownerId)
            ->whereDate('appointment_date', '>=', today())
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('appointment_date')->orderBy('appointment_time')
            ->limit(8)
            ->get();

        $liveQueue = QueueItem::with('staff')
            ->where('owner_id', $ownerId)
            ->whereIn('status', ['waiting', 'in_chair'])
            ->latest()
            ->limit(5)
            ->get();

        $recentSales = Sale::with('cashier')
            ->where('owner_id', $ownerId)
            ->whereDate('created_at', today())
            ->latest()
            ->limit(5)
            ->get();

        $staffMembers = User::where('owner_id', $ownerId)->where('role', 'staff')->orderBy('name')->get();
        $services = Service::where('owner_id', $ownerId)->orderBy('name')->get();

        return view('tenant.dashboard', compact(
            'todayRevenue', 'todaySalesCount', 'todayAppointmentsCount', 'completedServicesCount',
            'staffCount', 'servicesCount', 'pendingAppointmentsCount', 'waitingQueueCount', 'weeklyRevenue',
            'upcomingAppointments', 'liveQueue', 'recentSales', 'staffMembers', 'services'
        ));
    })->name('dashboard');

    // ── Salon Workspace Settings (Owner only) ────────────────────────────────
    Route::get('/settings', function () {
        abort_unless(auth()->user()->role === 'salon_owner', 403);
        return view('admindashboard.settings');
    })->name('settings');

    Route::put('/settings', function () {
        abort_unless(auth()->user()->role === 'salon_owner', 403);

        $validated = request()->validate([
            'salon_name'    => ['required', 'string', 'max:255'],
            'salon_phone'   => ['required', 'string', 'max:30'],
            'salon_address' => ['required', 'string', 'max:500'],
            'phone'         => ['nullable', 'string', 'max:30'],
        ]);

        $user = auth()->user();
        if (isset($validated['phone'])) {
            $user->update(['phone' => $validated['phone']]);
        }

        $user->salon()->updateOrCreate(
            ['owner_id' => $user->id],
            [
                'name'    => $validated['salon_name'],
                'phone'   => $validated['salon_phone'],
                'address' => $validated['salon_address'],
            ]
        );

        return back()->with('success', 'Salon workspace settings updated successfully.');
    })->name('settings.update');

    // ── Service Menu (Owner: full CRUD; Staff: 403 on write) ─────────────────
    Route::get('/services', function () {
        abort_unless(in_array(auth()->user()->role, ['salon_owner', 'staff']), 403);

        $user = auth()->user();
        $ownerId = $user->role === 'staff' ? $user->owner_id : $user->id;
        $owner = User::findOrFail($ownerId);
        $branchId = request()->integer('branch_id') ?: null;
        $branches = $owner->branches()->where('status', 'approved')->orderBy('branch_name')->get();
        abort_if($branchId && !$branches->contains('id', $branchId), 404);
        $services = Service::with('branch')->where('owner_id', $ownerId)
            ->when($branchId, fn ($query) => $query->where('branch_id', $branchId))
            ->latest()->get();

        return view('admindashboard.services', compact('services', 'branches', 'branchId'));
    })->name('services');

    // ── Staff Profiles (Owner only) ─────────────────────────────────────────
    Route::get('/staff', [StaffController::class, 'index'])->name('staff');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy');

    // ── Analytics & Reports ───────────────────────────────────────────────────
    Route::get('/reports', function () {
        abort_unless(in_array(auth()->user()->role, ['salon_owner', 'staff']), 403);

        $user = auth()->user();
        $ownerId = $user->role === 'staff' ? $user->owner_id : $user->id;
        $branchId = request()->integer('branch_id') ?: null;
        $branches = User::findOrFail($ownerId)->branches()->where('status', 'approved')->orderBy('branch_name')->get();
        if ($branchId && !$branches->contains('id', $branchId)) {
            abort(404);
        }
        $sales = Sale::with(['cashier', 'branch'])->where('owner_id', $ownerId)
            ->when($branchId, fn ($query) => $query->where('branch_id', $branchId))
            ->latest()->get();

        return view('admindashboard.reports', compact('sales', 'branches', 'branchId'));
    })->name('reports');

    // ── Point of Sale (POS) ───────────────────────────────────────────────────
    Route::get('/pos', function () {
        abort_unless(in_array(auth()->user()->role, ['salon_owner', 'staff']), 403);

        $ownerId = auth()->user()->role === 'staff' ? auth()->user()->owner_id : auth()->id();
        $services = Service::where('owner_id', $ownerId)->orderBy('category')->orderBy('name')->get();

        return view('staffdashboard.pos', compact('services'));
    })->name('pos');

    Route::post('/pos/sales', function () {
        abort_unless(in_array(auth()->user()->role, ['salon_owner', 'staff']), 403);

        $user = auth()->user();
        $ownerId = $user->role === 'staff' ? $user->owner_id : $user->id;

        $validated = request()->validate([
            'items'         => ['required', 'json'],
            'total'         => ['required', 'numeric', 'min:0.01'],
            'cash_received' => ['required', 'numeric', 'gte:total'],
        ]);
        $items = json_decode($validated['items'], true);

        abort_unless(is_array($items) && count($items) > 0, 422);
        $total = collect($items)->sum(fn ($item) => (float) ($item['price'] ?? 0));
        abort_unless(round($total, 2) === round((float) $validated['total'], 2), 422);

        Sale::create([
            'owner_id'      => $ownerId,
            'branch_id'     => $user->branch_id,
            'cashier_id'    => $user->id,
            'items'         => $items,
            'total'         => $total,
            'cash_received' => $validated['cash_received'],
            'change'        => (float) $validated['cash_received'] - $total,
        ]);

        return back()->with('success', 'Cash sale recorded successfully.');
    })->name('pos.sales.store');

    // ── Walk-in Queue ─────────────────────────────────────────────────────────
    Route::get('/queue', function () {
        abort_unless(in_array(auth()->user()->role, ['salon_owner', 'staff']), 403);

        $ownerId = auth()->user()->role === 'staff' ? auth()->user()->owner_id : auth()->id();
        $bookings = Appointment::with(['client', 'staff'])
            ->where('owner_id', $ownerId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('appointment_date', '>=', today())
            ->orderBy('appointment_date')->orderBy('appointment_time')->get();
        $walkIns = QueueItem::with('staff')
            ->where('owner_id', $ownerId)
            ->whereIn('status', ['waiting', 'in_chair'])
            ->latest()
            ->get();
        $staffMembers = User::where('owner_id', $ownerId)->where('role', 'staff')->orderBy('name')->get();
        $services = Service::where('owner_id', $ownerId)->orderBy('name')->get();

        $queue = $bookings->map(fn (Appointment $booking) => [
            'id'      => 'A-' . $booking->id,
            'name'    => $booking->client->name,
            'service' => $booking->service_name,
            'staff'   => $booking->staff?->name ?? 'Any Stylist',
            'wait'    => 0,
            'status'  => ucfirst($booking->status),
            'state'   => 'waiting',
            'date'    => $booking->appointment_date->format('M d, Y'),
            'time'    => date('g:i A', strtotime($booking->appointment_time)),
        ])->concat($walkIns->map(fn (QueueItem $item) => [
            'id' => 'Q-' . $item->id,
            'name' => $item->client_name,
            'service' => $item->service_name,
            'staff' => $item->staff_name ?: $item->staff?->name ?: 'Next Available',
            'wait' => 0,
            'status' => ucfirst(str_replace('_', ' ', $item->status)),
            'state' => 'new',
        ]))->values();

        return view('staffdashboard.queue', compact('queue', 'walkIns', 'bookings', 'staffMembers', 'services'));
    })->name('queue');

    Route::post('/queue', function () {
        abort_unless(in_array(auth()->user()->role, ['salon_owner', 'staff']), 403);

        $user = auth()->user();
        $ownerId = $user->role === 'staff' ? $user->owner_id : $user->id;
        $validated = request()->validate([
            'name'     => ['required', 'string', 'max:255'],
            'phone'    => ['nullable', 'string', 'max:50'],
            'service'  => ['required', 'string', 'max:255'],
            'staff'    => ['nullable', 'string', 'max:255'],
            'staff_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $staffName = $validated['staff'] ?? null;
        $staffId = $validated['staff_id'] ?? null;
        if ($staffId) {
            $assigned = User::where('id', $staffId)->where('owner_id', $ownerId)->first();
            if ($assigned) {
                $staffName = $assigned->name . ' (' . ($assigned->position ?: 'Stylist') . ')';
            }
        }

        QueueItem::create([
            'owner_id'     => $ownerId,
            'client_name'  => $validated['name'],
            'client_phone' => $validated['phone'] ?? null,
            'service_name' => $validated['service'],
            'staff_id'     => $staffId,
            'staff_name'   => $staffName ?: 'Next Available Stylist',
            'type'         => 'walkin',
            'status'       => 'waiting',
        ]);

        return back()->with('success', 'Walk-in client checked in successfully.');
    })->name('queue.store');

    Route::post('/queue/{queueItem}/assign', function (QueueItem $queueItem) {
        abort_unless(in_array(auth()->user()->role, ['salon_owner', 'staff']), 403);
        $ownerId = auth()->user()->role === 'staff' ? auth()->user()->owner_id : auth()->id();
        abort_unless($queueItem->owner_id === $ownerId, 404);

        $validated = request()->validate([
            'staff_id' => ['nullable', 'integer', 'exists:users,id'],
            'status'   => ['nullable', 'string', 'in:waiting,in_chair,completed,cancelled'],
        ]);

        if (array_key_exists('staff_id', $validated)) {
            $staff = $validated['staff_id'] ? User::where('id', $validated['staff_id'])->where('owner_id', $ownerId)->first() : null;
            $queueItem->staff_id = $staff?->id;
            $queueItem->staff_name = $staff ? ($staff->name . ' (' . ($staff->position ?: 'Stylist') . ')') : 'Next Available Stylist';
        }

        if (!empty($validated['status'])) {
            $queueItem->status = $validated['status'];
        }

        $queueItem->save();

        return back()->with('success', 'Queue item updated.');
    })->name('queue.assign');

    Route::delete('/queue/{queueItem}', function (QueueItem $queueItem) {
        abort_unless(in_array(auth()->user()->role, ['salon_owner', 'staff']), 403);
        $ownerId = auth()->user()->role === 'staff' ? auth()->user()->owner_id : auth()->id();
        abort_unless($queueItem->owner_id === $ownerId, 404);

        $queueItem->delete();

        return back()->with('success', 'Queue item removed.');
    })->name('queue.destroy');

    // ── Online Bookings ───────────────────────────────────────────────────────
    Route::get('/online-bookings', function () {
        abort_unless(in_array(auth()->user()->role, ['salon_owner', 'staff']), 403);

        $ownerId = auth()->user()->role === 'staff' ? auth()->user()->owner_id : auth()->id();
        $bookings = Appointment::with(['client', 'staff'])
            ->where('owner_id', $ownerId)
            ->whereDate('appointment_date', '>=', today())
            ->orderBy('appointment_date')->orderBy('appointment_time')->get();
        $staffMembers = User::where('owner_id', $ownerId)->where('role', 'staff')->orderBy('name')->get();

        return view('staffdashboard.online-bookings', compact('bookings', 'staffMembers'));
    })->name('online-bookings');

    Route::post('/online-bookings/{appointment}/status', [AppointmentController::class, 'updateStatus'])
        ->name('online-bookings.status');

    Route::post('/online-bookings/{appointment}/assign', function (Appointment $appointment) {
        abort_unless(in_array(auth()->user()->role, ['salon_owner', 'staff']), 403);
        $ownerId = auth()->user()->role === 'staff' ? auth()->user()->owner_id : auth()->id();
        abort_unless($appointment->owner_id === $ownerId, 404);

        $validated = request()->validate([
            'staff_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $appointment->update([
            'staff_id' => $validated['staff_id'] ?: null,
        ]);

        return back()->with('success', 'Staff assigned to booking successfully.');
    })->name('online-bookings.assign');

    // ── Client CRM & Digital Loyalty Cards ───────────────────────────────────
    Route::get('/crm', function () {
        abort_unless(in_array(auth()->user()->role, ['salon_owner', 'staff']), 403);
        $ownerId = auth()->user()->role === 'staff' ? auth()->user()->owner_id : auth()->id();

        $appointments = Appointment::with('client')->where('owner_id', $ownerId)->get();
        foreach ($appointments->groupBy('client_id') as $clientId => $clientBookings) {
            $client = $clientBookings->first()?->client;
            if ($client) {
                $confirmedCount = $clientBookings->whereIn('status', ['confirmed', 'completed'])->count();
                $latestDate = $clientBookings->sortByDesc('appointment_date')->first()?->appointment_date;
                $crmRecord = CrmClient::where('owner_id', $ownerId)->where('client_id', $client->id)->first();
                if (!$crmRecord) {
                    CrmClient::create([
                        'owner_id'   => $ownerId,
                        'client_id'  => $client->id,
                        'name'       => $client->name,
                        'email'      => $client->email,
                        'phone'      => $client->phone,
                        'type'       => 'online',
                        'stamps'     => 0,
                        'visits'     => $confirmedCount,
                        'last_visit' => $latestDate,
                    ]);
                }
            }
        }

        $onlineClients = CrmClient::where('owner_id', $ownerId)->orderBy('name')->get()->map(fn (CrmClient $c) => [
            'id'            => $c->id,
            'name'          => $c->name,
            'email'         => $c->email ?? 'N/A',
            'phone'         => $c->phone ?? 'N/A',
            'type'          => $c->type === 'online' ? 'Online Booking' : 'Walk-in',
            'visits'        => $c->visits,
            'stamps'        => $c->stamps,
            'lastVisit'     => $c->last_visit ? $c->last_visit->format('M d, Y') : 'No visits yet',
            'spent'         => 0,
        ])->values();

        $owner = User::find($ownerId);
        $loyaltyProgram = [
            'reward'         => $owner?->loyalty_reward ?? 'Free Hair Treatment',
            'stampsRequired' => (int) ($owner?->loyalty_stamps_required ?? 5),
            'spendRequired'  => (float) ($owner?->loyalty_spend_required ?? 30.00),
        ];

        return view('staffdashboard.crm', compact('onlineClients', 'loyaltyProgram'));
    })->name('crm');

    Route::post('/crm/loyalty-program', function () {
        abort_unless(in_array(auth()->user()->role, ['salon_owner', 'staff']), 403);
        $ownerId = auth()->user()->role === 'staff' ? auth()->user()->owner_id : auth()->id();
        $owner = User::findOrFail($ownerId);

        $validated = request()->validate([
            'reward'         => ['required', 'string', 'max:255'],
            'stampsRequired' => ['required', 'integer', 'min:1', 'max:50'],
            'spendRequired'  => ['required', 'numeric', 'min:0'],
        ]);

        \App\Models\LoyaltyProgram::updateOrCreate(
            ['owner_id' => $ownerId],
            [
                'reward'          => $validated['reward'],
                'stamps_required' => $validated['stampsRequired'],
                'spend_required'  => $validated['spendRequired'],
            ]
        );

        return back()->with('success', 'Salon Loyalty Program updated successfully.');
    })->name('crm.loyalty-program.store');

    Route::post('/crm/clients', function () {
        abort_unless(in_array(auth()->user()->role, ['salon_owner', 'staff']), 403);
        $ownerId = auth()->user()->role === 'staff' ? auth()->user()->owner_id : auth()->id();

        $validated = request()->validate([
            'name'  => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);

        CrmClient::create([
            'owner_id'   => $ownerId,
            'name'       => $validated['name'],
            'phone'      => $validated['phone'] ?? null,
            'type'       => 'walkin',
            'stamps'     => 0,
            'visits'     => 1,
            'last_visit' => today(),
        ]);

        return back()->with('success', 'Walk-in client registered successfully.');
    })->name('crm.clients.store');

    Route::post('/crm/clients/{crmClient}/add-stamp', function (CrmClient $crmClient) {
        abort_unless(in_array(auth()->user()->role, ['salon_owner', 'staff']), 403);
        $ownerId = auth()->user()->role === 'staff' ? auth()->user()->owner_id : auth()->id();
        abort_unless($crmClient->owner_id === $ownerId, 404);

        $crmClient->increment('stamps');
        $crmClient->increment('visits');
        $crmClient->update(['last_visit' => today()]);

        return back()->with('success', 'Stamp added for ' . $crmClient->name);
    })->name('crm.clients.add-stamp');

    Route::post('/crm/clients/{crmClient}/remove-stamp', function (CrmClient $crmClient) {
        abort_unless(in_array(auth()->user()->role, ['salon_owner', 'staff']), 403);
        $ownerId = auth()->user()->role === 'staff' ? auth()->user()->owner_id : auth()->id();
        abort_unless($crmClient->owner_id === $ownerId, 404);

        if ($crmClient->stamps > 0) {
            $crmClient->decrement('stamps');
        }

        return back()->with('success', 'Stamp removed for ' . $crmClient->name);
    })->name('crm.clients.remove-stamp');

    Route::post('/crm/clients/{crmClient}/redeem', function (CrmClient $crmClient) {
        abort_unless(in_array(auth()->user()->role, ['salon_owner', 'staff']), 403);
        $ownerId = auth()->user()->role === 'staff' ? auth()->user()->owner_id : auth()->id();
        abort_unless($crmClient->owner_id === $ownerId, 404);

        $crmClient->update(['stamps' => 0]);

        return back()->with('success', 'Reward redeemed for ' . $crmClient->name . '. Stamps reset to 0.');
    })->name('crm.clients.redeem');
});

// --------------------------------------------------------------------------
// Client Discovery & Booking Portal
// --------------------------------------------------------------------------
Route::prefix('client')->name('client.')->group(function () {
    Route::get('/booking/{salon}', function (User $salon) {
        abort_unless(auth()->user()?->role === 'client', 403);
        abort_unless($salon->role === 'salon_owner' && $salon->status === 'approved', 404);
        $branchId = request()->integer('branch_id') ?: null;
        $branch = $branchId
            ? $salon->branches()->whereKey($branchId)->where('status', 'approved')->firstOrFail()
            : null;
        $services = Service::where('owner_id', $salon->id)
            ->when($branch, fn ($query) => $query->where('branch_id', $branch->id))
            ->when(!$branch, fn ($query) => $query->whereNull('branch_id'))
            ->orderBy('name')->get();
        $stylists = User::where('role', 'staff')
            ->where('owner_id', $salon->id)
            ->when($branch, fn ($query) => $query->where('branch_id', $branch->id))
            ->when(!$branch, fn ($query) => $query->whereNull('branch_id'))
            ->orderBy('name')->get();

        return view('clientdashboard.booking', compact('salon', 'branch', 'services', 'stylists'));
    })->middleware('auth')->name('booking');

    Route::post('/booking/{salon}', [AppointmentController::class, 'store'])
        ->middleware('auth')->name('booking.store');
});
