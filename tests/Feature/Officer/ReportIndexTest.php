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
use App\Models\ExportLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportIndexTest extends TestCase
{
    use RefreshDatabase;

    protected User $officer;
    protected User $admin;
    protected TourismDestination $destination;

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

        // Create Visitor Registrations
        VisitorRegistration::create([
            'tourism_destination_id' => $this->destination->id,
            'registration_no'        => 'REG-20260730-TEST01',
            'visitor_name'           => 'Ahmad Fauzi',
            'visitor_phone'          => '081234567890',
            'visitor_email'          => 'ahmad@test.com',
            'gender'                 => 'Laki-laki',
            'origin'                 => 'Tasikmalaya',
            'number_of_people'       => 5,
            'visit_date'             => '2026-07-30',
            'status'                 => VisitorRegistrationStatus::APPROVED,
        ]);

        VisitorRegistration::create([
            'tourism_destination_id' => $this->destination->id,
            'registration_no'        => 'REG-20260730-TEST02',
            'visitor_name'           => 'Budi Santoso',
            'visitor_phone'          => '082345678901',
            'visitor_email'          => 'budi@test.com',
            'gender'                 => 'Laki-laki',
            'origin'                 => 'Tasikmalaya',
            'number_of_people'       => 3,
            'visit_date'             => '2026-07-30',
            'status'                 => VisitorRegistrationStatus::PENDING,
        ]);
    }

    public function test_guest_cannot_access_reports_index(): void
    {
        $this->get(route('officer.reports'))->assertRedirect(route('login'));
    }

    public function test_admin_cannot_access_reports_index(): void
    {
        $this->actingAs($this->admin)->get(route('officer.reports'))->assertStatus(403);
    }

    public function test_officer_can_access_reports_index(): void
    {
        $response = $this->actingAs($this->officer)->get(route('officer.reports'));
        $response->assertStatus(200);
        $response->assertViewIs('dashboard.reports.index');
        
        // Assert stats are displayed
        $response->assertSee('Laporan Petugas');
        $response->assertSee('2'); // Total Registrasi (Budi & Ahmad)
        $response->assertSee('5'); // Total Pengunjung (Ahmad, Budi is pending)
    }

    public function test_reports_index_filters_work(): void
    {
        // Filter by status approved
        $response = $this->actingAs($this->officer)->get(route('officer.reports', ['status' => 'approved']));
        $response->assertStatus(200);
        $response->assertSee('1'); // Total Registrasi (Only Ahmad)
    }

    public function test_exporting_creates_export_log(): void
    {
        $this->assertDatabaseCount('export_logs', 0);

        $response = $this->actingAs($this->officer)->post(route('officer.reports.export'), [
            'format'     => 'pdf',
            'start_date' => '2026-07-01',
            'end_date'   => '2026-07-31',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseCount('export_logs', 1);

        $log = ExportLog::first();
        $this->assertEquals('pdf', $log->format);
        $this->assertEquals($this->officer->id, $log->user_id);
    }
}
