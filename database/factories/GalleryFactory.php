<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Models\Gallery;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Gallery>
 */
class GalleryFactory extends Factory
{
    private static array $galleryData = [
        ['title' => 'Curug Santana dari Ketinggian', 'description' => 'Foto udara megah Curug Santana yang diambil menggunakan drone pada musim kemarau.'],
        ['title' => 'Sunrise di Sawah Terasering Panetean', 'description' => 'Momen golden hour yang memukau saat matahari terbit di atas hamparan sawah terasering Panetean.'],
        ['title' => 'Festival Panen Raya 2024', 'description' => 'Kemeriahan Festival Panen Raya Santanamekar yang dihadiri ribuan wisatawan dan warga desa.'],
        ['title' => 'Kolam Alami Batu Blek', 'description' => 'Kejernihan air kolam alami Batu Blek yang berwarna tosca kehijauan, sempurna untuk berenang.'],
        ['title' => 'Perahu Bambu Sungai Santana', 'description' => 'Aktivitas menaiki perahu bambu tradisional di aliran Sungai Santana yang tenang.'],
        ['title' => 'Panorama Perkampungan Cikahuripan', 'description' => 'Suasana dusun tradisional Cikahuripan yang masih terjaga keaslian arsitektur rumah sundanya.'],
        ['title' => 'Trekking Jalur Curug Panetean', 'description' => 'Petualangan menyusuri jalur trekking menuju Curug Panetean yang tersembunyi di balik hutan bambu.'],
        ['title' => 'Pemandangan dari Puncak Cikuray', 'description' => 'Hamparan lanskap Tasikmalaya dilihat dari titik tertinggi di Puncak Cikuray View.'],
    ];

    private static int $index = 0;

    public function definition(): array
    {
        $data = self::$galleryData[self::$index % count(self::$galleryData)];
        self::$index++;

        $slug = Str::slug($data['title']) . '-' . fake()->unique()->numerify('###');

        return [
            'slug' => $slug,
            'title' => $data['title'],
            'description' => $data['description'],
            'image_path' => 'gallery/demo-' . fake()->numberBetween(1, 8) . '.jpg',
            'status' => ContentStatus::PUBLISHED,
            'published_at' => fake()->dateTimeBetween('-6 months', 'now'),
            'meta_title' => $data['title'] . ' | Galeri Santanamekar',
            'meta_description' => $data['description'],
            'robots' => 'index,follow',
        ];
    }
}
