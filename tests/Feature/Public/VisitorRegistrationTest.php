<?php

namespace Tests\Feature\Public;

use App\Models\VisitorRegistration;
use App\Models\TourismDestination;
use App\Enums\ContentStatus;
use App\Enums\VisitorRegistrationStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitorRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected TourismDestination $destination;

    protected function setUp(): void
    {
        parent::setUp();

        $this->destination = TourismDestination::create([
            'slug' => 'curug-santana-waterfall',
            'destination_name' => 'Curug Santana Waterfall',
            'short_description' => 'Beautiful waterfall',
            'description' => 'Beautiful waterfall description',
            'status' => ContentStatus::PUBLISHED,
            'operational_status' => \App\Enums\OperationalStatus::OPEN,
            'latitude' => -7.3215,
            'longitude' => 108.1524,
            'address' => 'Desa Santanamekar',
            'opening_hours' => '24 hours',
            'ticket_price' => 5000,
            'capacity_limit' => 100,
            'facilities' => ['toilet'],
        ]);
    }

    public function test_visitor_registration_form_can_be_accessed()
    {
        $response = $this->get(route('visitor.create', $this->destination->slug));

        $response->assertStatus(200);
        $response->assertSee('Daftar Kunjungan');
        $response->assertSee($this->destination->destination_name);
    }

    public function test_visitor_registration_fails_validation_with_invalid_data()
    {
        $response = $this->post(route('visitor.store', $this->destination->slug), [
            'visitor_name' => '',
            'visitor_phone' => '12345678',
            'visitor_email' => 'invalid-email',
            'gender' => 'Other',
            'visit_date' => now()->subDay()->format('Y-m-d'),
            'number_of_people' => 0,
            'origin' => '',
        ]);

        $response->assertSessionHasErrors([
            'visitor_name',
            'visitor_phone',
            'visitor_email',
            'gender',
            'visit_date',
            'number_of_people',
            'origin',
        ]);
    }

    public function test_visitor_registration_can_be_submitted_successfully()
    {
        $visitDate = now()->addDays(2)->format('Y-m-d');

        $response = $this->post(route('visitor.store', $this->destination->slug), [
            'visitor_name' => 'Jane Doe',
            'visitor_phone' => '08123456789',
            'visitor_email' => 'jane@example.com',
            'gender' => 'Perempuan',
            'visit_date' => $visitDate,
            'number_of_people' => 4,
            'origin' => 'Bandung',
            'notes' => 'Rombongan liburan sekolah.',
        ]);

        $response->assertRedirect(route('visitor.create', $this->destination->slug));
        $response->assertSessionHas('success_registration');

        $this->assertDatabaseHas('visitor_registrations', [
            'visitor_name' => 'Jane Doe',
            'visitor_phone' => '08123456789',
            'visitor_email' => 'jane@example.com',
            'gender' => 'Perempuan',
            'visit_date' => $visitDate,
            'number_of_people' => 4,
            'origin' => 'Bandung',
            'notes' => 'Rombongan liburan sekolah.',
            'status' => VisitorRegistrationStatus::PENDING->value,
        ]);

        $registration = VisitorRegistration::first();
        $this->assertNotNull($registration->registration_no);
        $this->assertStringStartsWith('REG-', $registration->registration_no);
    }

    public function test_visitor_registration_redirects_if_destination_is_closed()
    {
        $this->destination->update([
            'operational_status' => \App\Enums\OperationalStatus::CLOSED
        ]);

        $response = $this->get(route('visitor.create', $this->destination->slug));
        $response->assertRedirect(route('destinasi.show', $this->destination->slug));
        $response->assertSessionHas('error');
    }

    public function test_visitor_registration_redirects_if_capacity_is_full()
    {
        $this->destination->update([
            'capacity_limit' => 5
        ]);

        VisitorRegistration::create([
            'tourism_destination_id' => $this->destination->id,
            'registration_no' => 'REG-TODAY-001',
            'visitor_name' => 'John Full',
            'visitor_phone' => '08123456789',
            'gender' => 'Laki-laki',
            'origin' => 'Tasikmalaya',
            'number_of_people' => 5,
            'visit_date' => now()->toDateString(),
            'status' => VisitorRegistrationStatus::APPROVED,
        ]);

        $response = $this->get(route('visitor.create', $this->destination->slug));
        $response->assertRedirect(route('destinasi.show', $this->destination->slug));
        $response->assertSessionHas('error');
    }
}
