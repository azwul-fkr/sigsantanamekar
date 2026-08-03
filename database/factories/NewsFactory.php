<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Models\News;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<News>
 */
class NewsFactory extends Factory
{
    private static array $newsData = [
        [
            'title' => 'Festival Panen Raya Santanamekar 2024: Ribuan Pengunjung Padati Desa',
            'content' => 'Desa Santanamekar kembali menggelar Festival Panen Raya tahunan yang menjadi salah satu agenda wisata budaya terbesar di Tasikmalaya. Festival yang berlangsung selama tiga hari ini menampilkan pertunjukan seni tradisional Sunda, pameran produk lokal, dan berbagai kegiatan wisata edukasi.',
        ],
        [
            'title' => 'Program Pemberdayaan UMKM Wisata Santanamekar Raih Penghargaan Nasional',
            'content' => 'Program pemberdayaan Usaha Mikro Kecil dan Menengah (UMKM) berbasis wisata yang digagas oleh Pemerintah Desa Santanamekar berhasil meraih penghargaan tingkat nasional dari Kementerian Pariwisata dan Ekonomi Kreatif.',
        ],
        [
            'title' => 'Jalur Trek Baru Curug Panetean Resmi Dibuka untuk Umum',
            'content' => 'Jalur trek sepanjang 2,5 kilometer yang menghubungkan jalan utama desa dengan Curug Panetean resmi dibuka. Jalur ini dilengkapi dengan penanda arah, pos peristirahatan, dan fasilitas ramah wisatawan.',
        ],
        [
            'title' => 'Sistem QR Code Check-In Wisata Santanamekar Diluncurkan',
            'content' => 'Inovasi teknologi terbaru hadir di Desa Santanamekar. Sistem QR Code untuk registrasi dan check-in pengunjung destinasi wisata kini resmi diluncurkan. Pengunjung cukup scan QR Code di pintu masuk untuk mendaftarkan kunjungan mereka.',
        ],
        [
            'title' => 'Data Pengunjung Santanamekar Semester Pertama 2024: Naik 35%',
            'content' => 'Jumlah pengunjung wisata Desa Santanamekar pada semester pertama tahun 2024 mengalami peningkatan signifikan sebesar 35% dibandingkan periode yang sama tahun lalu. Total kunjungan mencapai 24.500 orang dari berbagai daerah.',
        ],
        [
            'title' => 'Pelatihan Pemandu Wisata Lokal Santanamekar Dimulai',
            'content' => 'Pemerintah Desa Santanamekar bersama Dinas Pariwisata Kabupaten Tasikmalaya menggelar pelatihan intensif bagi pemuda desa yang ingin menjadi pemandu wisata profesional. Pelatihan ini mencakup materi kepemanduan, bahasa asing dasar, dan pengelolaan wisata berkelanjutan.',
        ],
    ];

    private static int $index = 0;

    public function definition(): array
    {
        $data = self::$newsData[self::$index % count(self::$newsData)];
        self::$index++;

        $slug = Str::slug($data['title']) . '-' . fake()->unique()->numerify('###');

        return [
            'slug' => $slug,
            'title' => $data['title'],
            'excerpt' => Str::limit($data['content'], 200),
            'content' => $data['content'],
            'featured_image' => null,
            'status' => ContentStatus::PUBLISHED,
            'published_at' => fake()->dateTimeBetween('-6 months', 'now'),
            'meta_title' => $data['title'],
            'meta_description' => Str::limit($data['content'], 160),
            'robots' => 'index,follow',
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ContentStatus::PUBLISHED,
            'published_at' => now(),
        ]);
    }
}
