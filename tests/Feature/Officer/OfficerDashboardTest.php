<?php

namespace Tests\Feature\Officer;

use App\Models\User;
use App\Models\Role;
use App\Models\TourismDestination;
use App\Enums\UserRole;
use App\Enums\ContentStatus;
use App\Enums\OperationalStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OfficerDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $officer;
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Create Spatie Roles
        $adminRole = Role::firstOrCreate(['name' => 'administrator', 'guard_name' => 'web']);
        $officerRole = Role::firstOrCreate(['name' => 'tourism_officer', 'guard_name' => 'web']);

        // 2. Create mock users with Enum roles
        $this->admin = User::factory()->create([
            'role' => UserRole::ADMINISTRATOR,
            'email' => 'admin@test.com',
        ]);
        $this->admin->assignRole('administrator');

        $this->officer = User::factory()->create([
            'role' => UserRole::TOURISM_OFFICER,
            'email' => 'officer@test.com',
        ]);
        $this->officer->assignRole('tourism_officer');

        // 3. Create at least one destination to prevent empty list errors
        TourismDestination::create([
            'destination_name' => 'Curug Gado Bangkong',
            'slug' => 'curug-gado-bangkong',
            'short_description' => 'Beautiful curug',
            'description' => 'Beautiful curug description',
            'status' => ContentStatus::PUBLISHED,
            'operational_status' => OperationalStatus::OPEN,
            'latitude' => -7.251410,
            'longitude' => 108.118670,
            'address' => 'Desa Santanamekar',
            'opening_hours' => '08.00 - 17.00 WIB',
            'ticket_price' => 15000,
            'capacity_limit' => 150,
            'facilities' => ['toilet'],
        ]);
    }

    /**
     * Guest cannot access the officer dashboard.
     */
    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('officer.dashboard'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Administrator cannot access the officer dashboard (403 Forbidden).
     */
    public function test_administrator_cannot_access_officer_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get(route('officer.dashboard'));
        $response->assertStatus(403);
    }

    /**
     * Tourism Officer can access the dashboard successfully.
     */
    public function test_tourism_officer_can_access_dashboard(): void
    {
        $response = $this->actingAs($this->officer)->get(route('officer.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.officer');
        $response->assertViewHasAll([
            'stats',
            'destinations',
            'top_crowded',
            'least_crowded',
            'notifications',
            'recent_registrations',
            'chart',
        ]);

        $response->assertSee('Welcome back');
        $response->assertSee($this->officer->name);
    }
}
