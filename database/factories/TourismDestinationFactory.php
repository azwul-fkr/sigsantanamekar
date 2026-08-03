<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Enums\OperationalStatus;
use App\Models\TourismDestination;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<TourismDestination>
 */
class TourismDestinationFactory extends Factory
{
    private static array $destinationData = [
        [
            'name' => 'Curug Santana Waterfall',
            'desc' => 'Air terjun megah dengan ketinggian 45 meter yang dikelilingi hutan tropis lebat. Curug Santana merupakan ikon wisata alam terpopuler di Desa Santanamekar dengan debit air yang deras sepanjang tahun.',
        ],
        [
            'name' => 'Sawah Terasering Panetean',
            'desc' => 'Hamparan sawah terasering bertingkat yang memanjakan mata, mirip dengan Tegalalang di Bali. Lokasi terbaik untuk menikmati sunrise dan foto pemandangan alam pedesaan yang autentik.',
        ],
        [
            'name' => 'Perkampungan Budaya Cikahuripan',
            'desc' => 'Dusun tradisional yang masih mempertahankan kearifan lokal Sunda. Pengunjung dapat belajar membuat kerajinan tangan, mengenal adat istiadat, dan merasakan kehidupan masyarakat desa.',
        ],
        [
            'name' => 'Batu Blek Adventure Park',
            'desc' => 'Kawasan petualangan alam dengan jalur trekking menantang, panjat tebing alami, dan berenang di kolam alam yang jernih berwarna tosca kehijauan.',
        ],
        [
            'name' => 'Puncak Cikuray View',
            'desc' => 'Titik tertinggi di Desa Santanamekar yang menawarkan panorama 360 derajat perbukitan Tasikmalaya, hamparan kebun teh, dan siluet Gunung Galunggung di kejauhan.',
        ],
        [
            'name' => 'Curug Panetean',
            'desc' => 'Air terjun dua tingkat yang tersembunyi di balik kebun bambu. Lebih sepi dan tenang dibanding Curug Santana, cocok untuk wisatawan yang mencari ketenangan.',
        ],
    ];

    private static int $index = 0;

    public function definition(): array
    {
        $data = self::$destinationData[self::$index % count(self::$destinationData)];
        self::$index++;

        $slug = Str::slug($data['name']);

        return [
            'slug' => $slug . '-' . fake()->unique()->numerify('##'),
            'destination_name' => $data['name'],
            'short_description' => Str::limit($data['desc'], 150),
            'description' => $data['desc'],
            'featured_image' => null,
            'status' => ContentStatus::PUBLISHED,
            'operational_status' => OperationalStatus::OPEN,
            'latitude' => fake()->latitude(-7.40, -7.20),
            'longitude' => fake()->longitude(108.10, 108.30),
            'address' => 'Dusun ' . fake()->word() . ', Desa Santanamekar, Cisayong, Tasikmalaya',
            'opening_hours' => '07.00 - 17.00 WIB',
            'ticket_price' => fake()->randomElement([10000, 15000, 20000, 25000]),
            'capacity_limit' => fake()->numberBetween(100, 500),
            'facilities' => ['toilet', 'parkir', 'warung_makan', 'mushola'],
            'published_at' => now(),
            'meta_title' => $data['name'] . ' - Wisata Santanamekar',
            'meta_description' => $data['desc'],
            'robots' => 'index,follow',
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ContentStatus::PUBLISHED,
            'operational_status' => OperationalStatus::OPEN,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ContentStatus::DRAFT,
        ]);
    }
}
