<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\SignupController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SuperAdminController;
use App\Models\Service;
use App\Models\Appointment;
use App\Models\Sale;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Web Routes - Multi-Tenant Salon Management System
|--------------------------------------------------------------------------
*/

// Public Landing Page & Discovery Portal
$landingView = function () {
    $salons = User::query()
        ->where('role', 'salon_owner')
        ->where('status', 'approved')
        ->orderBy('salon_name')
        ->paginate(9)
        ->withQueryString();

    return view('landing', compact('salons'));
};

Route::get('/', $landingView)->name('home');
Route::get('/salons', $landingView)->name('salons.index');
Route::get('/about', $landingView)->name('about');
Route::get('/contact', $landingView)->name('contact');

// Authentication Routes
Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->name('login.store');
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::get('/signup', [SignupController::class, 'create'])->name('signup');
Route::post('/signup', [SignupController::class, 'store'])->name('signup.store');

Route::middleware('auth')->group(function () {
    Route::prefix('staffdashboard')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            abort_unless(auth()->user()->role === 'salon_owner', 403);

            $ownerId = auth()->id();
            $todayRevenue = Sale::where('owner_id', $ownerId)->whereDate('created_at', today())->sum('total');
            $todayAppointments = Appointment::where('owner_id', $ownerId)->whereDate('appointment_date', today())->count();
            $staffCount = User::where('owner_id', $ownerId)->where('role', 'staff')->count();

            return view('admindashboard.dashboard', compact('todayRevenue', 'todayAppointments', 'staffCount'));
        })->name('dashboard');

        Route::get('/services', function () {
            abort_unless(auth()->user()->role === 'salon_owner', 403);

            $services = Service::where('owner_id', auth()->id())->latest()->get();

            return view('admindashboard.services', compact('services'));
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
            ]);
            $imagePath = request()->file('image')?->store('services', 'public');
            Service::create([
                ...collect($validated)->except('image')->all(),
                'owner_id' => auth()->id(),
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

        Route::get('/queue', function () {
            abort_unless(auth()->user()->role === 'salon_owner', 403);
            $bookings = Appointment::with('client')
                ->where('owner_id', auth()->id())
                ->whereIn('status', ['pending', 'confirmed'])
                ->whereDate('appointment_date', '>=', today())
                ->orderBy('appointment_date')->orderBy('appointment_time')->get();
            $queue = $bookings->map(fn (Appointment $booking) => [
                'id' => 'A-' . $booking->id,
                'name' => $booking->client->name,
                'service' => $booking->service_name,
                'staff' => 'Appointment',
                'wait' => 0,
                'status' => ucfirst($booking->status),
                'state' => 'waiting',
                'date' => $booking->appointment_date->format('M d, Y'),
                'time' => date('g:i A', strtotime($booking->appointment_time)),
            ])->values();

            return view('staffdashboard.queue', compact('queue'));
        })->name('queue');

        Route::get('/crm', function () {
            abort_unless(auth()->user()->role === 'salon_owner', 403);

            return view('staffdashboard.crm');
        })->name('crm');

        Route::get('/pos', function () {
            abort_unless(auth()->user()->role === 'salon_owner', 403);

            $services = Service::where('owner_id', auth()->id())->orderBy('category')->orderBy('name')->get();

            return view('staffdashboard.pos', compact('services'));
        })->name('pos');

        Route::get('/reports', function () {
            abort_unless(auth()->user()->role === 'salon_owner', 403);

            $sales = Sale::with('cashier')->where('owner_id', auth()->id())->latest()->get();

            return view('admindashboard.reports', compact('sales'));
        })->name('reports');
    });

    Route::get('/client/dashboard', function () {
        abort_unless(auth()->user()->role === 'client', 403);

        $search = trim((string) request('search', ''));
        $salons = User::query()
            ->where('role', 'salon_owner')
            ->where('status', 'approved')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('salon_name', 'like', "%{$search}%")
                        ->orWhere('salon_address', 'like', "%{$search}%")
                        ->orWhere('salon_phone', 'like', "%{$search}%");
                });
            })
            ->orderBy('salon_name')
            ->get();
        $bookingQuery = Appointment::with('owner')
            ->where('client_id', auth()->id())
            ->whereDate('appointment_date', '>=', today())
            ->orderBy('appointment_date')
            ->orderBy('appointment_time');
        $upcomingBookings = (clone $bookingQuery)->where('status', 'confirmed')->get();
        $pendingBookings = (clone $bookingQuery)->where('status', 'pending')->get();

        return view('clientdashboard.dashboard', compact('salons', 'search', 'upcomingBookings', 'pendingBookings'));
    })->name('client.dashboard');

    Route::get('/staff/dashboard', function () {
        abort_unless(auth()->user()->role === 'staff', 403);
        $ownerId = auth()->user()->owner_id;
        $todayAppointments = Appointment::with('client')
            ->where('owner_id', $ownerId)
            ->whereDate('appointment_date', today())
            ->where('status', 'confirmed')
            ->orderBy('appointment_time')
            ->get();
        $upcomingAppointments = Appointment::with('client')
            ->where('owner_id', $ownerId)
            ->whereDate('appointment_date', '>=', today())
            ->where('status', 'confirmed')
            ->orderBy('appointment_date')->orderBy('appointment_time')
            ->limit(10)
            ->get();
        $completedServices = Appointment::where('owner_id', $ownerId)
            ->whereDate('appointment_date', today())
            ->where('status', 'completed')
            ->count();

        return view('staffdashboard.dashboard', compact('todayAppointments', 'upcomingAppointments', 'completedServices'));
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
});

// --------------------------------------------------------------------------
// Tenant Workspace (Salon Owner & Staff Operational Hub)
// --------------------------------------------------------------------------
Route::middleware('auth')->prefix('tenant')->name('tenant.')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('tenant.dashboard');
    })->name('dashboard');

    // Service Management Module
    Route::get('/services', function () {
        $ownerId = auth()->user()->role === 'staff'
            ? auth()->user()->owner_id
            : auth()->id();
        $services = Service::where('owner_id', $ownerId)->latest()->get();

        return view('admindashboard.services', compact('services'));
    })->name('services');

    // Staff Management & Commission Tracking Page
    Route::get('/staff', function () {
        return view('admindashboard.staff');
    })->name('staff');

    // Appointment Queueing & Walk-in Page
    Route::get('/queue', function () {
        $ownerId = auth()->user()->role === 'staff' ? auth()->user()->owner_id : auth()->id();
        $bookings = Appointment::with('client')
            ->where('owner_id', $ownerId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('appointment_date', '>=', today())
            ->orderBy('appointment_date')->orderBy('appointment_time')->get();
        $queue = $bookings->map(fn (Appointment $booking) => [
            'id' => 'A-' . $booking->id,
            'name' => $booking->client->name,
            'service' => $booking->service_name,
            'staff' => 'Appointment',
            'wait' => 0,
            'status' => ucfirst($booking->status),
            'state' => 'waiting',
            'date' => $booking->appointment_date->format('M d, Y'),
            'time' => date('g:i A', strtotime($booking->appointment_time)),
        ])->values();

        return view('staffdashboard.queue', compact('queue'));
    })->name('queue');

    Route::get('/online-bookings', function () {
        $ownerId = auth()->user()->role === 'staff' ? auth()->user()->owner_id : auth()->id();
        $bookings = Appointment::with('client')
            ->where('owner_id', $ownerId)
            ->whereDate('appointment_date', '>=', today())
            ->orderBy('appointment_date')->orderBy('appointment_time')->get();

        return view('staffdashboard.online-bookings', compact('bookings'));
    })->name('online-bookings');

    Route::post('/online-bookings/{appointment}/status', [AppointmentController::class, 'updateStatus'])
        ->name('online-bookings.status');

    // Client CRM & Digital Loyalty Card Module
    Route::get('/crm', function () {
        return view('staffdashboard.crm');
    })->name('crm');

    // Point of Sale (POS) Page
    Route::get('/pos', function () {
        $ownerId = auth()->user()->role === 'staff' ? auth()->user()->owner_id : auth()->id();
        $services = Service::where('owner_id', $ownerId)->orderBy('category')->orderBy('name')->get();

        return view('staffdashboard.pos', compact('services'));
    })->name('pos');

    Route::post('/pos/sales', function () {
        $user = auth()->user();
        $ownerId = $user->role === 'staff' ? $user->owner_id : $user->id;
        $validated = request()->validate([
            'items' => ['required', 'json'],
            'total' => ['required', 'numeric', 'min:0.01'],
            'cash_received' => ['required', 'numeric', 'gte:total'],
        ]);
        $items = json_decode($validated['items'], true);

        abort_unless(is_array($items) && count($items) > 0, 422);
        $total = collect($items)->sum(fn ($item) => (float) ($item['price'] ?? 0));
        abort_unless(round($total, 2) === round((float) $validated['total'], 2), 422);

        Sale::create([
            'owner_id' => $ownerId,
            'cashier_id' => $user->id,
            'items' => $items,
            'total' => $total,
            'cash_received' => $validated['cash_received'],
            'change' => (float) $validated['cash_received'] - $total,
        ]);

        return back()->with('success', 'Cash sale recorded successfully.');
    })->name('pos.sales.store');

    // Sales & Analytics Reporting
    Route::get('/reports', function () {
        $ownerId = auth()->user()->role === 'staff' ? auth()->user()->owner_id : auth()->id();
        $sales = Sale::with('cashier')->where('owner_id', $ownerId)->latest()->get();

        return view('admindashboard.reports', compact('sales'));
    })->name('reports');
});

// --------------------------------------------------------------------------
// Client Discovery & Booking Portal
// --------------------------------------------------------------------------
Route::prefix('client')->name('client.')->group(function () {
    Route::get('/booking/{salon}', function (User $salon) {
        abort_unless(auth()->user()?->role === 'client', 403);
        abort_unless($salon->role === 'salon_owner' && $salon->status === 'approved', 404);
        $services = Service::where('owner_id', $salon->id)->orderBy('name')->get();

        return view('clientdashboard.booking', compact('salon', 'services'));
    })->middleware('auth')->name('booking');

    Route::post('/booking/{salon}', [AppointmentController::class, 'store'])
        ->middleware('auth')->name('booking.store');
});
