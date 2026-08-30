<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Service;
use App\Models\Sale;
use App\Models\Appointment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoleDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_lists_only_approved_salons_and_guest_clicks_go_to_login(): void
    {
        $approvedSalon = User::factory()->create([
            'role' => 'salon_owner',
            'status' => 'approved',
            'salon_name' => 'North Star Salon',
        ]);
        User::factory()->create([
            'role' => 'salon_owner',
            'status' => 'pending',
            'salon_name' => 'Waiting Room Salon',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('North Star Salon')
            ->assertDontSee('Waiting Room Salon')
            ->assertSee(route('client.booking', $approvedSalon), false);

        $this->get(route('client.booking', $approvedSalon))
            ->assertRedirect(route('login'));

        $client = User::factory()->create(['role' => 'client']);

        $this->post(route('login.store'), [
            'email' => $client->email,
            'password' => 'password',
            'role' => 'client',
        ])->assertRedirect(route('client.booking', $approvedSalon));
    }

    public function test_client_can_open_a_salon_from_the_landing_page(): void
    {
        $salon = User::factory()->create([
            'role' => 'salon_owner',
            'status' => 'approved',
            'salon_name' => 'North Star Salon',
        ]);
        $client = User::factory()->create(['role' => 'client']);

        $this->actingAs($client)
            ->get(route('client.booking', $salon))
            ->assertOk()
            ->assertSee('North Star Salon');
    }

    public function test_owner_can_create_a_service(): void
    {
        $owner = User::factory()->create(['role' => 'salon_owner']);

        $this->actingAs($owner)
            ->post(route('admin.services.store'), [
                'name' => 'Haircut',
                'category' => 'Hair Care',
                'price' => '250.00',
                'duration' => 45,
                'description' => 'Includes shampoo and styling',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('services', [
            'owner_id' => $owner->id,
            'name' => 'Haircut',
            'category' => 'Hair Care',
            'price' => '250.00',
            'duration' => 45,
        ]);
    }

    public function test_owner_can_upload_a_service_image_that_clients_can_see(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create([
            'role' => 'salon_owner',
            'status' => 'approved',
        ]);
        $image = UploadedFile::fake()->create('haircut.jpg', 100, 'image/jpeg');

        $this->actingAs($owner)
            ->post(route('admin.services.store'), [
                'name' => 'Haircut',
                'category' => 'Hair Care',
                'price' => '250.00',
                'duration' => 45,
                'description' => 'Includes shampoo and styling',
                'image' => $image,
            ])
            ->assertRedirect();

        $service = Service::where('owner_id', $owner->id)->firstOrFail();
        $this->assertNotNull($service->image_path);
        Storage::disk('public')->assertExists($service->image_path);

        $client = User::factory()->create(['role' => 'client']);
        $this->actingAs($client)
            ->get(route('client.booking', $owner))
            ->assertOk()
            ->assertSee(asset('storage/' . $service->image_path), false);
    }

    public function test_staff_cash_sale_is_saved_and_visible_in_reports(): void
    {
        $owner = User::factory()->create(['role' => 'salon_owner']);
        $staff = User::factory()->create(['role' => 'staff', 'owner_id' => $owner->id]);
        $items = [
            ['name' => 'Haircut', 'price' => 250, 'type' => 'Service'],
        ];

        $this->actingAs($staff)
            ->post(route('tenant.pos.sales.store'), [
                'items' => json_encode($items),
                'total' => 250,
                'cash_received' => 300,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('sales', [
            'owner_id' => $owner->id,
            'cashier_id' => $staff->id,
            'total' => '250.00',
            'cash_received' => '300.00',
            'change' => '50.00',
        ]);

        $this->get(route('tenant.reports'))
            ->assertOk()
            ->assertSee('₱250.00');

        $this->actingAs($owner)
            ->get(route('admin.reports'))
            ->assertOk()
            ->assertSee('₱250.00');

        $this->assertSame(1, Sale::where('owner_id', $owner->id)->count());
    }

    public function test_client_booking_is_visible_in_staff_queue(): void
    {
        $owner = User::factory()->create([
            'role' => 'salon_owner',
            'status' => 'approved',
            'salon_name' => 'North Star Salon',
        ]);
        $client = User::factory()->create(['role' => 'client']);
        $service = Service::create([
            'owner_id' => $owner->id,
            'name' => 'Haircut',
            'category' => 'Hair Care',
            'price' => 250,
            'duration' => 45,
        ]);

        $this->actingAs($client)
            ->post(route('client.booking.store', $owner), [
                'service_id' => $service->id,
                'appointment_date' => today()->addDay()->toDateString(),
                'appointment_time' => '10:00',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('appointments', [
            'owner_id' => $owner->id,
            'client_id' => $client->id,
            'service_id' => $service->id,
            'status' => 'pending',
        ]);

        $this->actingAs($client)
            ->get(route('client.dashboard'))
            ->assertOk()
            ->assertSee('Pending requests')
            ->assertSee('Pending');

        $this->actingAs($owner)
            ->get(route('admin.queue'))
            ->assertOk()
            ->assertSee($client->name)
            ->assertSee('Haircut');

        $staff = User::factory()->create([
            'role' => 'staff',
            'owner_id' => $owner->id,
            'salon_name' => $owner->salon_name,
        ]);

        $this->actingAs($staff)
            ->get(route('tenant.queue'))
            ->assertOk()
            ->assertSee($client->name)
            ->assertSee('Haircut');

        $appointment = Appointment::where('client_id', $client->id)->latest()->firstOrFail();
        $this->actingAs($staff)
            ->post(route('tenant.online-bookings.status', $appointment), ['status' => 'confirmed'])
            ->assertRedirect();

        $this->actingAs($client)
            ->get(route('client.dashboard'))
            ->assertOk()
            ->assertSee('Confirmed upcoming')
            ->assertSee('Confirmed')
            ->assertSee('Haircut');
    }

    public function test_super_admin_can_login_from_the_shared_login_page(): void
    {
        User::factory()->create([
            'email' => 'superadmin@gmail.com',
            'password' => '123456789',
            'role' => 'super_admin',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'superadmin@gmail.com',
            'password' => '123456789',
            'role' => 'super_admin',
        ]);

        $response->assertRedirect(route('super-admin.dashboard'));
        $this->assertAuthenticatedAs(User::where('email', 'superadmin@gmail.com')->first());
    }

    public function test_owner_can_create_a_staff_account_and_staff_gets_staff_dashboard(): void
    {
        $owner = User::factory()->create(['role' => 'salon_owner', 'salon_name' => 'North Star Salon']);

        $response = $this->actingAs($owner)->post(route('admin.staff.store'), [
            'name' => 'Taylor Staff',
            'email' => 'taylor@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'position' => 'Hair Stylist',
        ]);

        $response->assertRedirect();
        $staff = User::where('email', 'taylor@example.com')->firstOrFail();
        $this->assertSame('staff', $staff->role);
        $this->assertSame($owner->id, $staff->owner_id);

        $this->post(route('logout'));
        $response = $this->post(route('login.store'), [
            'email' => 'taylor@example.com',
            'password' => 'password123',
            'role' => 'staff',
        ]);

        $response->assertRedirect(route('staff.dashboard'));
    }

    public function test_roles_cannot_open_another_role_dashboard(): void
    {
        $client = User::factory()->create(['role' => 'client']);

        $this->actingAs($client)
            ->get(route('super-admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($client)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_salon_owner_application_waits_for_super_admin_approval(): void
    {
        Storage::fake('public');

        $response = $this->post(route('signup.store'), [
            'role' => 'salon_owner',
            'name' => 'Owner Applicant',
            'email' => 'owner@example.com',
            'phone' => '09123456789',
            'salon_name' => 'North Star Salon',
            'salon_address' => '123 Main Street',
            'salon_phone' => '0281234567',
            'valid_id' => UploadedFile::fake()->create('valid-id.jpg', 100, 'image/jpeg'),
            'business_permit' => UploadedFile::fake()->create('permit.jpg', 100, 'image/jpeg'),
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('signup'));
        $owner = User::where('email', 'owner@example.com')->firstOrFail();
        $this->assertSame('pending', $owner->status);
        $this->assertGuest();
        Storage::disk('public')->assertExists($owner->valid_id_path);
        Storage::disk('public')->assertExists($owner->business_permit_path);
    }

    public function test_super_admin_can_approve_a_pending_salon_owner(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);
        $owner = User::factory()->create(['role' => 'salon_owner', 'status' => 'pending', 'salon_name' => 'North Star Salon']);

        $this->actingAs($superAdmin)
            ->post(route('super-admin.salons.approve', $owner))
            ->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $owner->id, 'status' => 'approved']);
    }

    public function test_pending_salon_owner_cannot_login(): void
    {
        $owner = User::factory()->create([
            'role' => 'salon_owner',
            'status' => 'pending',
            'password' => 'password123',
        ]);

        $this->post(route('login.store'), [
            'email' => $owner->email,
            'password' => 'password123',
            'role' => 'salon_owner',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}