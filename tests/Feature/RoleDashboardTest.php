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

        $this->get(route('salonplace'))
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
            ->assertSee('Pending')
            ->assertSee('Salon locations')
            ->assertSee('SALONIFY')
            ->assertDontSee('Loyalty points');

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

    public function test_client_can_choose_a_stylist_when_booking(): void
    {
        $owner = User::factory()->create([
            'role' => 'salon_owner',
            'status' => 'approved',
            'salon_name' => 'Stylist Hub Salon',
        ]);
        $staff = User::factory()->create([
            'name' => 'Maria Stylist',
            'role' => 'staff',
            'owner_id' => $owner->id,
            'position' => 'Senior Hair Stylist',
        ]);
        $client = User::factory()->create(['role' => 'client']);
        $service = Service::create([
            'owner_id' => $owner->id,
            'name' => 'Hair Coloring',
            'category' => 'Hair Care',
            'price' => 1500,
            'duration' => 90,
        ]);

        $this->actingAs($client)
            ->get(route('client.booking', $owner))
            ->assertOk()
            ->assertSee('Preferred stylist')
            ->assertSee('Maria Stylist (Senior Hair Stylist)');

        $this->actingAs($client)
            ->post(route('client.booking.store', $owner), [
                'service_id' => $service->id,
                'staff_id' => $staff->id,
                'appointment_date' => today()->addDay()->toDateString(),
                'appointment_time' => '13:00',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('appointments', [
            'owner_id' => $owner->id,
            'client_id' => $client->id,
            'service_id' => $service->id,
            'staff_id' => $staff->id,
            'status' => 'pending',
        ]);

        $this->actingAs($owner)
            ->get(route('tenant.online-bookings'))
            ->assertOk()
            ->assertSee('Maria Stylist');
    }

    public function test_client_sees_only_stylists_for_the_specific_salon_or_branch(): void
    {
        $owner = User::factory()->create([
            'role' => 'salon_owner',
            'status' => 'approved',
            'salon_name' => 'Main Salon',
        ]);
        $branch = \App\Models\Branch::create([
            'owner_id' => $owner->id,
            'branch_name' => 'Branch 2',
            'branch_address' => '456 Branch St',
            'status' => 'approved',
        ]);

        $mainStaff = User::factory()->create([
            'name' => 'Main Salon Stylist',
            'role' => 'staff',
            'owner_id' => $owner->id,
            'branch_id' => null,
        ]);

        $branchStaff = User::factory()->create([
            'name' => 'Branch 2 Stylist',
            'role' => 'staff',
            'owner_id' => $owner->id,
            'branch_id' => $branch->id,
        ]);

        $client = User::factory()->create(['role' => 'client']);

        // When booking main salon, should only see main salon staff (not branch 2 staff)
        $this->actingAs($client)
            ->get(route('client.booking', $owner))
            ->assertOk()
            ->assertSee('Main Salon Stylist')
            ->assertDontSee('Branch 2 Stylist');

        // When booking branch 2, should only see branch 2 staff (not main salon staff)
        $this->actingAs($client)
            ->get(route('client.booking', [$owner, 'branch_id' => $branch->id]))
            ->assertOk()
            ->assertSee('Branch 2 Stylist')
            ->assertDontSee('Main Salon Stylist');
    }

    public function test_online_booking_clients_appear_in_crm_dashboard(): void
    {
        $owner = User::factory()->create(['role' => 'salon_owner', 'status' => 'approved']);
        $client = User::factory()->create(['name' => 'Alex Online Client', 'role' => 'client']);
        $service = Service::create([
            'owner_id' => $owner->id,
            'name' => 'Manicure',
            'category' => 'Nails',
            'price' => 300,
            'duration' => 30,
        ]);

        Appointment::create([
            'owner_id' => $owner->id,
            'client_id' => $client->id,
            'service_id' => $service->id,
            'service_name' => $service->name,
            'appointment_date' => today()->toDateString(),
            'appointment_time' => '14:00',
            'status' => 'confirmed',
        ]);

        $this->actingAs($owner)
            ->get(route('tenant.crm'))
            ->assertOk()
            ->assertSee('Alex Online Client')
            ->assertSee('Online Booking');
    }

    public function test_staff_can_manually_add_stamps_and_redeem_rewards_persistently(): void
    {
        $owner = User::factory()->create(['role' => 'salon_owner', 'status' => 'approved']);
        $crmClient = \App\Models\CrmClient::create([
            'owner_id' => $owner->id,
            'name' => 'Walkin Customer',
            'phone' => '09123456789',
            'type' => 'walkin',
            'stamps' => 0,
            'visits' => 1,
        ]);

        $this->actingAs($owner)
            ->post(route('tenant.crm.clients.add-stamp', $crmClient))
            ->assertRedirect();

        $this->assertDatabaseHas('crm_clients', [
            'id' => $crmClient->id,
            'stamps' => 1,
        ]);

        $this->actingAs($owner)
            ->get(route('tenant.crm'))
            ->assertOk()
            ->assertSee('Walkin Customer');

        $this->actingAs($owner)
            ->post(route('tenant.crm.clients.remove-stamp', $crmClient))
            ->assertRedirect();

        $this->assertDatabaseHas('crm_clients', [
            'id' => $crmClient->id,
            'stamps' => 0,
        ]);

        $this->actingAs($owner)
            ->post(route('tenant.crm.clients.redeem', $crmClient))
            ->assertRedirect();

        $this->assertDatabaseHas('crm_clients', [
            'id' => $crmClient->id,
            'stamps' => 0,
        ]);
    }

    public function test_staff_can_update_loyalty_program_rules_persistently(): void
    {
        $owner = User::factory()->create(['role' => 'salon_owner', 'status' => 'approved']);

        $this->actingAs($owner)
            ->post(route('tenant.crm.loyalty-program.store'), [
                'reward' => 'Free Haircut & Spa',
                'stampsRequired' => 3,
                'spendRequired' => 50,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('loyalty_programs', [
            'owner_id' => $owner->id,
            'reward' => 'Free Haircut & Spa',
            'stamps_required' => 3,
            'spend_required' => 50,
        ]);

        $this->actingAs($owner)
            ->get(route('tenant.crm'))
            ->assertOk()
            ->assertSee('Free Haircut', false);
    }

    public function test_super_admin_can_login_from_the_shared_login_page_using_either_visible_account_type(): void
    {
        $superAdmin = User::factory()->create([
            'email' => 'superadmin@gmail.com',
            'password' => '123456789',
            'role' => 'super_admin',
        ]);

        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('>Admin</button>', false);

        foreach (['client', 'salon_personnel'] as $role) {
            $response = $this->post(route('login.store'), [
                'email' => 'superadmin@gmail.com',
                'password' => '123456789',
                'role' => $role,
            ]);

            $response->assertRedirect(route('super-admin.dashboard'));
            $this->assertAuthenticatedAs($superAdmin);
            $this->post(route('logout'));
        }
    }

    public function test_super_admin_can_login_from_the_separate_platform_access_page(): void
    {
        $superAdmin = User::factory()->create([
            'email' => 'superadmin@gmail.com',
            'password' => '123456789',
            'role' => 'super_admin',
        ]);

        $this->get(route('platform.login'))
            ->assertOk()
            ->assertSee('Administrator sign in')
            ->assertDontSee('Salon Workspace');

        $response = $this->post(route('platform.login.store'), [
            'email' => 'superadmin@gmail.com',
            'password' => '123456789',
        ]);

        $response->assertRedirect(route('super-admin.dashboard'));
        $this->assertAuthenticatedAs($superAdmin);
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

        $this->assertDatabaseHas('owner_applications', ['owner_id' => $owner->id, 'status' => 'approved']);
        $this->assertSame('approved', $owner->fresh()->status);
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

    public function test_staff_dashboard_route_redirects_to_combined_dashboard(): void
    {
        $owner = User::factory()->create(['role' => 'salon_owner', 'status' => 'approved']);
        $staff = User::factory()->create(['role' => 'staff', 'owner_id' => $owner->id]);

        $this->actingAs($staff)
            ->get(route('staff.dashboard'))
            ->assertRedirect(route('tenant.dashboard'));
    }

        public function test_salon_owner_has_full_management_access_on_combined_dashboard(): void
    {
        $owner = User::factory()->create(['role' => 'salon_owner', 'status' => 'approved', 'salon_name' => 'Prestige Hair Lounge']);

        $response = $this->actingAs($owner)
            ->get(route('tenant.dashboard'))
            ->assertOk();

        $response->assertSee('Prestige Hair Lounge')
            ->assertSee('Point of Sale (POS)')
            ->assertSee('Appointment Queue')
            ->assertSee('Online Bookings')
            ->assertSee('Service Menu')
            ->assertSee('Staff Profiles')
            ->assertSee('Sales Reports')
            ->assertSee('Workspace Settings')
            ->assertDontSee('Walk-in Queue')
            ->assertDontSee('Branches')
            ->assertDontSee('Client CRM');
    }

    public function test_owner_can_add_staff_profile_with_contact_address_and_photo(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'salon_owner', 'status' => 'approved']);
        $photo = UploadedFile::fake()->create('stylist.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($owner)->post(route('tenant.staff.store'), [
            'name'     => 'Sarah Stylist',
            'position' => 'Senior Colorist',
            'phone'    => '09123456789',
            'address'  => 'Unit 4B Glam Tower, Makati',
            'email'    => 'sarah.stylist@gmail.com',
            'photo'    => $photo,
        ]);

        $response->assertRedirect();
        $staff = User::where('email', 'sarah.stylist@gmail.com')->firstOrFail();
        $this->assertSame('Sarah Stylist', $staff->name);
        $this->assertSame('Senior Colorist', $staff->position);
        $this->assertSame('09123456789', $staff->phone);
        $this->assertSame('Unit 4B Glam Tower, Makati', $staff->address);
        $this->assertNotNull($staff->photo_path);
        Storage::disk('public')->assertExists($staff->photo_path);

        $this->actingAs($owner)
            ->get(route('tenant.staff'))
            ->assertOk()
            ->assertSee('Sarah Stylist')
            ->assertSee('Senior Colorist')
            ->assertSee('09123456789')
            ->assertSee('Unit 4B Glam Tower, Makati')
            ->assertSee('sarah.stylist@gmail.com')
            ->assertSee(asset('storage/' . $staff->photo_path), false);
    }

    public function test_salon_owner_can_assign_staff_to_walk_in_queue(): void
    {
        $owner = User::factory()->create(['role' => 'salon_owner', 'status' => 'approved']);
        $staff = User::factory()->create(['role' => 'staff', 'owner_id' => $owner->id, 'name' => 'Michael Stylist', 'position' => 'Master Barber']);

        $this->actingAs($owner)
            ->post(route('tenant.queue.store'), [
                'name'     => 'John Client',
                'phone'    => '09987654321',
                'service'  => 'Haircut & Styling',
                'staff_id' => $staff->id,
            ])
            ->assertRedirect();

        $queueItem = \App\Models\QueueItem::where('client_name', 'John Client')->firstOrFail();
        $this->assertSame($staff->id, $queueItem->staff_id);
        $this->assertStringContainsString('Michael Stylist', $queueItem->staff_name);
        $this->assertSame('waiting', $queueItem->status);

        // Salon owner can seat client in chair and reassign staff if desired
        $this->actingAs($owner)
            ->post(route('tenant.queue.assign', $queueItem), [
                'status' => 'in_chair',
            ])
            ->assertRedirect();

        $this->assertSame('in_chair', $queueItem->fresh()->status);
    }
}