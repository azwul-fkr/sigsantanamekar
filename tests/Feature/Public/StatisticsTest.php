<?php

namespace Tests\Feature\Public;

use App\Models\VisitorRegistration;
use App\Models\TourismDestination;
use App\Models\Village;
use App\Enums\VisitorRegistrationStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatisticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_statistics_page_can_be_accessed_and_renders_correctly()
    {
        // Seed active village
        Village::factory()->create([
            'status' => \App\Enums\ContentStatus::PUBLISHED,
            'population' => 5000,
            'area_km2' => 15.5,
        ]);

        // Seed destination
        $destination = TourismDestination::create([
            'slug' => 'curug-santana-waterfall',
            'destination_name' => 'Curug Santana Waterfall',
            'short_description' => 'Beautiful waterfall in Santana',
            'description' => 'Beautiful waterfall in Santana description',
            'status' => \App\Enums\ContentStatus::PUBLISHED,
            'operational_status' => \App\Enums\OperationalStatus::OPEN,
            'latitude' => -7.3215,
            'longitude' => 108.1524,
            'address' => 'Desa Santanamekar',
            'opening_hours' => '24 hours',
            'ticket_price' => 5000,
            'capacity_limit' => 100,
            'facilities' => ['toilet'],
        ]);

        // Seed visitor registrations
        VisitorRegistration::create([
            'tourism_destination_id' => $destination->id,
            'registration_no' => 'REG-123456',
            'visitor_name' => 'John Doe',
            'visitor_phone' => '0812345678',
            'visitor_email' => 'john@example.com',
            'gender' => 'Laki-laki',
            'origin' => 'Tasikmalaya',
            'number_of_people' => 5,
            'visit_date' => now()->format('Y-m-d'),
            'status' => VisitorRegistrationStatus::APPROVED,
        ]);

        $response = $this->get('/statistik-desa');

        $response->assertStatus(200);
        $response->assertSee('Statistik');
        $response->assertSee('Analisis Desa');
        $response->assertSee('data-target="5000"', false); // population with count-up target
    }
}
