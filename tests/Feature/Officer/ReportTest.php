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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    protected User $officer;
    protected User $admin;
    protected TourismDestination $destination;
    protected VisitorRegistration $registration;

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

        $this->registration = VisitorRegistration::create([
            'tourism_destination_id' => $this->destination->id,
            'registration_no'        => 'REG-20260730-TEST99',
            'visitor_name'           => 'Budi Santoso',
            'visitor_phone'          => '081234567890',
            'visitor_email'          => 'budi@test.com',
            'gender'                 => 'Laki-laki',
            'origin'                 => 'Tasikmalaya',
            'number_of_people'       => 2,
            'visit_date'             => '2026-07-30',
            'status'                 => VisitorRegistrationStatus::APPROVED,
        ]);
    }

    public function test_guest_cannot_export_reports(): void
    {
        $response = $this->post(route('officer.reports.export'), [
            'format'     => 'pdf',
            'start_date' => '2026-07-01',
            'end_date'   => '2026-07-31',
        ]);
        $response->assertRedirect(route('login'));
    }

    public function test_admin_cannot_export_reports(): void
    {
        $response = $this->actingAs($this->admin)->post(route('officer.reports.export'), [
            'format'     => 'pdf',
            'start_date' => '2026-07-01',
            'end_date'   => '2026-07-31',
        ]);
        $response->assertStatus(403);
    }

    public function test_officer_can_export_pdf_report(): void
    {
        $response = $this->actingAs($this->officer)->post(route('officer.reports.export'), [
            'format'     => 'pdf',
            'start_date' => '2026-07-01',
            'end_date'   => '2026-07-31',
        ]);
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_officer_can_export_excel_report(): void
    {
        $response = $this->actingAs($this->officer)->post(route('officer.reports.export'), [
            'format'     => 'excel',
            'start_date' => '2026-07-01',
            'end_date'   => '2026-07-31',
        ]);
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/vnd.ms-excel; charset=utf-8');
        $response->assertSee('PEMERINTAH KABUPATEN TASIKMALAYA');
        $response->assertSee('REG-20260730-TEST99');
    }

    public function test_export_validation_requires_dates(): void
    {
        $response = $this->actingAs($this->officer)->post(route('officer.reports.export'), [
            'format' => 'pdf',
        ]);
        $response->assertSessionHasErrors(['start_date', 'end_date']);
    }
}
