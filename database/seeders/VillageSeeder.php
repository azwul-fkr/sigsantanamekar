<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\Hamlet;
use App\Models\Village;
use App\Models\FacilityCategory;
use App\Models\VillageFacility;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VillageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // =============================================
        // Create Main Village Profile
        // =============================================
        $village = Village::firstOrCreate(
            ['slug' => 'santanamekar'],
            [
                'slug' => 'santanamekar',
                'village_name' => 'Desa Santanamekar',
                'village_head' => 'H. Ahmad Sopyan, S.IP',
                'address' => 'Jl. Raya Santanamekar No. 1, Desa Santanamekar',
                'district' => 'Cisayong',
                'regency' => 'Kabupaten Tasikmalaya',
                'province' => 'Jawa Barat',
                'postal_code' => '46153',
                'latitude' => -7.3215,
                'longitude' => 108.1524,
                'area_km2' => 12.50,
                'population' => 6842,
                'description' => 'Desa Santanamekar adalah desa yang terletak di Kecamatan Cisayong, Kabupaten Tasikmalaya, Jawa Barat. Desa ini dikenal dengan keindahan alam berupa persawahan terasering, sungai jernih, dan beberapa air terjun yang menakjubkan. Santanamekar menjadi salah satu destinasi wisata alam unggulan di kawasan Tasikmalaya Selatan dengan konsep Smart Tourism yang mengintegrasikan teknologi informasi dalam pengelolaan wisata.',
                'vision' => 'Menjadi desa wisata berbasis GIS yang mandiri, asri, dan berkebudayaan dengan mengedepankan pariwisata berkelanjutan.',
                'mission' => [
                    ['title' => 'Pelestarian Lingkungan Hidup', 'desc' => 'Memastikan seluruh program pariwisata dan pembangunan desa selalu berorientasi pada pelestarian alam dan konservasi hutan pegunungan.'],
                    ['title' => 'Ekonomi Kreatif Berkelanjutan', 'desc' => 'Memberdayakan pengrajin bambu, petani lokal, dan pelaku UMKM kuliner melalui pendampingan digital dan akses pasar langsung.'],
                    ['title' => 'Pemerintahan Berbasis Teknologi (GIS)', 'desc' => 'Menggunakan sistem informasi geografis untuk mempermudah tata kelola tata ruang, layanan publik, dan peta pariwisata interaktif.']
                ],
                'featured_image' => null,
                'status' => ContentStatus::PUBLISHED,
                'published_at' => now()->subDays(30),
                'meta_title' => 'Profil Desa Santanamekar - Smart Tourism Village',
                'meta_description' => 'Profil lengkap Desa Santanamekar, desa wisata berbasis GIS di Cisayong, Tasikmalaya, Jawa Barat. Jelajahi destinasi wisata alam, budaya, dan kuliner terbaik.',
                'meta_keywords' => 'Santanamekar, Desa Wisata, Cisayong, Tasikmalaya, Smart Tourism, GIS',
                'robots' => 'index,follow',
            ]
        );

        // =============================================
        // Create Hamlets (Dusun)
        // =============================================
        $hamlets = [
            [
                'hamlet_name' => 'Dusun Santana',
                'head_name' => 'Drs. Surya Kusumah',
                'area_km2' => 3.20,
                'population' => 1820,
                'description' => 'Dusun Santana merupakan pusat administrasi dan pemerintahan desa, berdekatan dengan kantor desa dan fasilitas publik utama.',
            ],
            [
                'hamlet_name' => 'Dusun Cikahuripan',
                'head_name' => 'Asep Wahidin',
                'area_km2' => 2.80,
                'population' => 1550,
                'description' => 'Dusun Cikahuripan dikenal sebagai pusat seni dan budaya Desa Santanamekar. Di sini terdapat grup kesenian Sisingaan, angklung, dan wayang.',
            ],
            [
                'hamlet_name' => 'Dusun Panetean',
                'head_name' => 'H. Ujang Hermawan',
                'area_km2' => 3.80,
                'population' => 1890,
                'description' => 'Dusun Panetean terletak di dataran lebih tinggi, kaya akan lahan pertanian terasering yang menjadi ikon wisata fotografis desa ini.',
            ],
            [
                'hamlet_name' => 'Dusun Mekar',
                'head_name' => 'Siti Rohmah, A.Md',
                'area_km2' => 2.70,
                'population' => 1582,
                'description' => 'Dusun Mekar merupakan dusun yang paling baru dan berkembang pesat. Area ini menjadi pusat UMKM dan industri rumahan warga.',
            ],
        ];

        foreach ($hamlets as $hamlet) {
            Hamlet::firstOrCreate(
                ['hamlet_name' => $hamlet['hamlet_name'], 'village_id' => $village->id],
                array_merge($hamlet, ['village_id' => $village->id])
            );
        }

        // =============================================
        // Create Facility Categories
        // =============================================
        $categories = [
            'pemerintahan' => FacilityCategory::firstOrCreate(
                ['category_name' => 'Kantor Desa'],
                ['category_name' => 'Kantor Desa', 'description' => 'Kantor pelayanan publik pemerintahan desa', 'icon' => 'building']
            ),
            'ibadah' => FacilityCategory::firstOrCreate(
                ['category_name' => 'Tempat Ibadah'],
                ['category_name' => 'Tempat Ibadah', 'description' => 'Fasilitas ibadah umat beragama', 'icon' => 'home']
            ),
            'pendidikan' => FacilityCategory::firstOrCreate(
                ['category_name' => 'Sekolah Dasar'],
                ['category_name' => 'Sekolah Dasar', 'description' => 'Sekolah dasar negeri dan swasta', 'icon' => 'book-open']
            ),
            'kesehatan' => FacilityCategory::firstOrCreate(
                ['category_name' => 'Layanan Kesehatan'],
                ['category_name' => 'Layanan Kesehatan', 'description' => 'Klinik dan puskesmas desa', 'icon' => 'activity']
            ),
        ];

        // =============================================
        // Create Village Facilities
        // =============================================
        $facilities = [
            [
                'facility_category_id' => $categories['pemerintahan']->id,
                'facility_name' => 'Kantor Desa Santanamekar',
                'description' => "Pusat pelayanan administrasi kependudukan dan koordinasi pembangunan Desa Santanamekar.\n**Jam Pelayanan:** Senin - Jumat, 08.00 - 15.00 WIB\n**Kontak:** 0811-2345-6789\n**Google Maps:** https://maps.google.com/?q=-7.251800,108.151800",
                'latitude' => -7.251800,
                'longitude' => 108.151800,
                'address' => 'Jl. Raya Santanamekar No. 1, Desa Santanamekar, Kec. Cisayong, Kab. Tasikmalaya, Jawa Barat 46153',
                'image' => 'https://images.unsplash.com/photo-1541829011-8524458d1179?auto=format&fit=crop&q=80&w=800'
            ],
            [
                'facility_category_id' => $categories['ibadah']->id,
                'facility_name' => 'Masjid Jami Al-Hidayah',
                'description' => 'Masjid jami utama Desa Santanamekar yang digunakan untuk ibadah shalat berjamaah, shalat Jumat, dan pusat pengajian warga dusun Santana.',
                'latitude' => -7.252200,
                'longitude' => 108.153000,
                'address' => 'Dusun Santana RT 02/RW 01, Desa Santanamekar',
            ],
            [
                'facility_category_id' => $categories['ibadah']->id,
                'facility_name' => 'Masjid Al-Mukhlisin',
                'description' => 'Masjid dusun di wilayah Panetean, tempat beribadah dan kegiatan keagamaan warga sekitar.',
                'latitude' => -7.255000,
                'longitude' => 108.149200,
                'address' => 'Dusun Panetean RT 03/RW 02, Desa Santanamekar',
            ],
            [
                'facility_category_id' => $categories['ibadah']->id,
                'facility_name' => 'Masjid Baiturrahman',
                'description' => 'Masjid jami di wilayah Cikahuripan, aktif digunakan untuk kegiatan keagamaan anak-anak dan remaja masjid.',
                'latitude' => -7.249000,
                'longitude' => 108.154000,
                'address' => 'Dusun Cikahuripan RT 01/RW 01, Desa Santanamekar',
            ],
            [
                'facility_category_id' => $categories['ibadah']->id,
                'facility_name' => 'Mushola Al-Barokah',
                'description' => 'Mushola umum yang terletak dekat area trekking Curug Batu Blek, memudahkan wisatawan beribadah saat berkunjung.',
                'latitude' => -7.251200,
                'longitude' => 108.134500,
                'address' => 'Dusun Mekar RT 04/RW 03, Desa Santanamekar',
            ],
            [
                'facility_category_id' => $categories['kesehatan']->id,
                'facility_name' => 'Puskesmas Pembantu Santanamekar',
                'description' => "Layanan kesehatan masyarakat tingkat pertama untuk rawat jalan, imunisasi, dan posyandu desa.\n**Jam Buka:** 08.00 - 12.00 WIB",
                'latitude' => -7.252500,
                'longitude' => 108.151200,
                'address' => 'Jl. Raya Santanamekar No. 3',
            ],
            [
                'facility_category_id' => $categories['pendidikan']->id,
                'facility_name' => 'SDN 3 Cisayong',
                'description' => "Sekolah Dasar Negeri 3 Cisayong yang melayani pendidikan dasar bagi anak-anak di Desa Santanamekar.\n**Jenis:** Sekolah Dasar Negeri",
                'latitude' => -7.254100,
                'longitude' => 108.139200,
                'address' => 'Desa Santanamekar, Kec. Cisayong, Kab. Tasikmalaya',
            ],
            [
                'facility_category_id' => $categories['pendidikan']->id,
                'facility_name' => 'SDN Leuwi Bodas',
                'description' => "Sekolah Dasar Negeri Leuwi Bodas yang berkomitmen memberikan pendidikan tingkat dasar berkualitas bagi warga desa.\n**Jenis:** Sekolah Dasar Negeri",
                'latitude' => -7.254200,
                'longitude' => 108.134000,
                'address' => 'Desa Santanamekar, Kec. Cisayong, Kab. Tasikmalaya',
            ],
        ];

        foreach ($facilities as $facility) {
            VillageFacility::firstOrCreate(
                ['facility_name' => $facility['facility_name']],
                $facility
            );
        }
    }
}
