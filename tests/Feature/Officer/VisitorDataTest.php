<?php

namespace Tests\Feature\Officer;

use App\Enums\ContentStatus;
use App\Enums\OperationalStatus;
use App\Enums\UserRole;
use App\Enums\VisitorRegistrationStatus;
use App\Models\Role;
use App\Models\TourismDestination;
use App\Models\User;
use App\Models\VisitorRegistration;
use App\Models\VisitorValidation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitorDataTest extends TestCase
{
    use RefreshDatabase;

    protected User $officer;
    protected User $admin;
    protected TourismDestination $destination;
    protected VisitorRegistration $pendingReg;
    protected VisitorRegistration $approvedReg;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'administrator', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'tourism_officer', 'guard_name' => 'web']);

        $this->admin = User::factory()->create(['role' => UserRole::ADMINISTRATOR, 'email' => 'admin@test.com']);
        $this->admin->assignRole('administrator');

        $this->officer = User::factory()->create(['role' => UserRole::TOURISM_OFFICER, 'email' => 'officer@test.com']);
        $this->officer->assignRole('tourism_officer');

        $this->destination = TourismDestination::create([
            'destination_name'   => 'Curug Test',
            'slug'               => 'curug-test',
            'short_description'  => 'Test',
            'description'        => 'Test description',
            'status'             => ContentStatus::PUBLISHED,
            'operational_status' => OperationalStatus::OPEN,
            'latitude'           => -7.25,
            'longitude'          => 108.12,
            'address'            => 'Desa Santanamekar',
            'opening_hours'      => '08.00 - 17.00',
            'ticket_price'       => 10000,
            'capacity_limit'     => 100,
            'facilities'         => ['toilet'],
        ]);

        $this->pendingReg = VisitorRegistration::create([
            'tourism_destination_id' => $this->destination->id,
            'registration_no'        => 'REG-20260730-PEND01',
            'visitor_name'           => 'Budi Santoso',
            'visitor_phone'          => '081234567890',
            'visitor_email'          => 'budi@test.com',
            'gender'                 => 'Laki-laki',
            'origin'                 => 'Tasikmalaya',
            'number_of_people'       => 2,
            'visit_date'             => '2026-07-30',
            'status'                 => VisitorRegistrationStatus::PENDING,
        ]);

        $this->approvedReg = VisitorRegistration::create([
            'tourism_destination_id' => $this->destination->id,
            'registration_no'        => 'REG-20260730-APPR01',
            'visitor_name'           => 'Siti Aminah',
            'visitor_phone'          => '082345678901',
            'visitor_email'          => 'siti@test.com',
            'gender'                 => 'Perempuan',
            'origin'                 => 'Garut',
            'number_of_people'       => 3,
            'visit_date'             => '2026-07-30',
            'status'                 => VisitorRegistrationStatus::APPROVED,
        ]);

        VisitorValidation::create([
            'visitor_registration_id' => $this->approvedReg->id,
            'validated_by_user_id'    => $this->officer->id,
            'validation_notes'        => 'Registrasi valid.',
        ]);
    }

    // ─────────────────────────────────────────────────────────
    // Officer Visitors Index (Data Pengunjung)
    // ─────────────────────────────────────────────────────────

    public function test_guest_cannot_access_visitors_page(): void
    {
        $this->get(route('officer.visitors'))->assertRedirect(route('login'));
    }

    public function test_admin_cannot_access_visitors_page(): void
    {
        $this->actingAs($this->admin)->get(route('officer.visitors'))->assertStatus(403);
    }

    public function test_officer_can_access_visitors_page(): void
    {
        $response = $this->actingAs($this->officer)->get(route('officer.visitors'));
        $response->assertStatus(200);
        $response->assertViewIs('dashboard.visitors.index');
    }

    public function test_visitors_page_shows_all_registrations(): void
    {
        $response = $this->actingAs($this->officer)->get(route('officer.visitors'));
        $response->assertSee('Budi Santoso');
        $response->assertSee('Siti Aminah');
    }

    public function test_visitors_page_search_filter_works(): void
    {
        $response = $this->actingAs($this->officer)->get(route('officer.visitors', ['search' => 'Budi']));
        $response->assertStatus(200);
        $response->assertSee('Budi Santoso');
        $response->assertDontSee('Siti Aminah');
    }

    public function test_visitors_page_status_filter_works(): void
    {
        $response = $this->actingAs($this->officer)->get(route('officer.visitors', ['status' => 'pending']));
        $response->assertStatus(200);
        $response->assertSee('Budi Santoso');
        $response->assertDontSee('Siti Aminah');
    }

    public function test_visitors_page_destination_filter_works(): void
    {
        $response = $this->actingAs($this->officer)->get(route('officer.visitors', ['destination_id' => $this->destination->id]));
        $response->assertStatus(200);
        $response->assertSee('Budi Santoso');
        $response->assertSee('Siti Aminah');
    }

    // ─────────────────────────────────────────────────────────
    // Officer History (Riwayat Check-in)
    // ─────────────────────────────────────────────────────────

    public function test_guest_cannot_access_history_page(): void
    {
        $this->get(route('officer.history'))->assertRedirect(route('login'));
    }

    public function test_admin_cannot_access_history_page(): void
    {
        $this->actingAs($this->admin)->get(route('officer.history'))->assertStatus(403);
    }

    public function test_officer_can_access_history_page(): void
    {
        $response = $this->actingAs($this->officer)->get(route('officer.history'));
        $response->assertStatus(200);
        $response->assertViewIs('dashboard.visitors.history');
    }

    public function test_history_page_shows_only_approved_registrations(): void
    {
        $response = $this->actingAs($this->officer)->get(route('officer.history'));
        $response->assertSee('Siti Aminah');
        $response->assertDontSee('Budi Santoso');
    }

    public function test_history_page_search_filter_works(): void
    {
        $response = $this->actingAs($this->officer)->get(route('officer.history', ['search' => 'Siti']));
        $response->assertStatus(200);
        $response->assertSee('Siti Aminah');
    }
}
