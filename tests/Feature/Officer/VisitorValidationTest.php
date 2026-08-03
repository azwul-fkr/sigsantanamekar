<?php

namespace Tests\Feature\Officer;

use App\Models\User;
use App\Models\Role;
use App\Models\TourismDestination;
use App\Models\VisitorRegistration;
use App\Enums\UserRole;
use App\Enums\ContentStatus;
use App\Enums\OperationalStatus;
use App\Enums\VisitorRegistrationStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitorValidationTest extends TestCase
{
    use RefreshDatabase;

    protected User $officer;
    protected User $admin;
    protected TourismDestination $destination;
    protected VisitorRegistration $registration;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Create Spatie Roles
        Role::firstOrCreate(['name' => 'administrator', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'tourism_officer', 'guard_name' => 'web']);

        // 2. Create mock users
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

        // 3. Create destination
        $this->destination = TourismDestination::create([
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

        // 4. Create visitor registration
        $this->registration = VisitorRegistration::create([
            'tourism_destination_id' => $this->destination->id,
            'registration_no' => 'REG-20260730-TEST12',
            'visitor_name' => 'Ahmad Fauzi',
            'visitor_phone' => '081234567890',
            'visitor_email' => 'ahmad@test.com',
            'gender' => 'Laki-laki',
            'origin' => 'Tasikmalaya',
            'notes' => 'Checking in early',
            'number_of_people' => 4,
            'visit_date' => '2026-07-30',
            'status' => VisitorRegistrationStatus::PENDING,
            'qr_code' => null,
        ]);
    }

    /**
     * Guest cannot access the validation listing.
     */
    public function test_guest_cannot_access_validation_index(): void
    {
        $response = $this->get(route('officer.validation'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Administrator cannot access validation listing.
     */
    public function test_administrator_cannot_access_validation_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('officer.validation'));
        $response->assertStatus(403);
    }

    /**
     * Tourism Officer can access validation listing successfully.
     */
    public function test_officer_can_access_validation_index(): void
    {
        $response = $this->actingAs($this->officer)->get(route('officer.validation'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.validation.index');
        $response->assertViewHasAll(['registrations', 'destinations']);
        $response->assertSee('Validasi Pengunjung');
        $response->assertSee($this->registration->registration_no);
    }

    /**
     * Check-in action works successfully for pending registration.
     */
    public function test_officer_can_check_in_visitor(): void
    {
        $response = $this->actingAs($this->officer)
            ->from(route('officer.validation'))
            ->post(route('officer.validation.check-in', $this->registration), [
                'notes' => 'Checked in by officer Fauzi'
            ]);

        $response->assertRedirect(route('officer.validation'));
        $response->assertSessionHas('success');

        $this->registration->refresh();
        $this->assertEquals(VisitorRegistrationStatus::APPROVED, $this->registration->status);
        $this->assertDatabaseHas('visitor_validations', [
            'visitor_registration_id' => $this->registration->id,
            'validated_by_user_id' => $this->officer->id,
            'validation_notes' => 'Checked in by officer Fauzi'
        ]);
    }

    /**
     * Checking in an already approved registration throws an error.
     */
    public function test_officer_cannot_check_in_already_approved_visitor(): void
    {
        // First check in
        $this->registration->update(['status' => VisitorRegistrationStatus::APPROVED]);

        $response = $this->actingAs($this->officer)
            ->from(route('officer.validation'))
            ->post(route('officer.validation.check-in', $this->registration), [
                'notes' => 'Duplicate attempt'
            ]);

        $response->assertRedirect(route('officer.validation'));
        $response->assertSessionHas('error');
    }

    /**
     * Cancel action works successfully.
     */
    public function test_officer_can_cancel_registration(): void
    {
        $response = $this->actingAs($this->officer)
            ->from(route('officer.validation'))
            ->post(route('officer.validation.cancel', $this->registration), [
                'notes' => 'Cancelled due to bad weather'
            ]);

        $response->assertRedirect(route('officer.validation'));
        $response->assertSessionHas('success');

        $this->registration->refresh();
        $this->assertEquals(VisitorRegistrationStatus::REJECTED, $this->registration->status);
        $this->assertDatabaseHas('visitor_validations', [
            'visitor_registration_id' => $this->registration->id,
            'validated_by_user_id' => $this->officer->id,
            'validation_notes' => 'Cancelled due to bad weather'
        ]);
    }

    /**
     * Scanning a valid registration UUID redirects to index with query parameters.
     */
    public function test_scan_with_uuid_redirects_to_index(): void
    {
        $response = $this->actingAs($this->officer)
            ->get(route('officer.validation.scan', $this->registration->id));

        $response->assertRedirect(route('officer.validation', [
            'search' => $this->registration->registration_no,
            'auto_open' => 1
        ]));
    }

    /**
     * Scanning a valid registration number redirects to index with query parameters.
     */
    public function test_scan_with_registration_no_redirects_to_index(): void
    {
        $response = $this->actingAs($this->officer)
            ->get(route('officer.validation.scan', $this->registration->registration_no));

        $response->assertRedirect(route('officer.validation', [
            'search' => $this->registration->registration_no,
            'auto_open' => 1
        ]));
    }

    /**
     * Scanning an invalid token redirects to index with an error.
     */
    public function test_scan_with_invalid_token_redirects_with_error(): void
    {
        $response = $this->actingAs($this->officer)
            ->get(route('officer.validation.scan', 'INVALID-KEY'));

        $response->assertRedirect(route('officer.validation'));
        $response->assertSessionHas('error', 'Registrasi tidak ditemukan.');
    }

    /**
     * Guest cannot access the QR Scanner page.
     */
    public function test_guest_cannot_access_scanner(): void
    {
        $response = $this->get(route('officer.scan'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Tourism Officer can access the QR Scanner page.
     */
    public function test_officer_can_access_scanner(): void
    {
        $response = $this->actingAs($this->officer)->get(route('officer.scan'));
        $response->assertStatus(200);
        $response->assertViewIs('dashboard.scan.index');
        $response->assertSee('Scan QR Code');
    }

    /**
     * Administrator cannot access the QR Scanner page.
     */
    public function test_administrator_cannot_access_scanner(): void
    {
        $response = $this->actingAs($this->admin)->get(route('officer.scan'));
        $response->assertStatus(403);
    }
}
