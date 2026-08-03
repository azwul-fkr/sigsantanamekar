<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Models\Village;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Village>
 */
class VillageFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Desa Santanamekar';
        return [
            'village_name' => $name,
            'slug' => Str::slug($name),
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
            'description' => 'Desa Santanamekar adalah desa yang terletak di Kecamatan Cisayong, Kabupaten Tasikmalaya, Jawa Barat. Desa ini dikenal dengan keindahan alam berupa persawahan terasering, sungai jernih, dan beberapa air terjun yang menakjubkan. Santanamekar menjadi salah satu destinasi wisata alam unggulan di kawasan Tasikmalaya Selatan.',
            'featured_image' => null,
            'status' => ContentStatus::PUBLISHED,
            'published_at' => now(),
            'meta_title' => 'Profil Desa Santanamekar - Smart Tourism Village',
            'meta_description' => 'Profil lengkap Desa Santanamekar, desa wisata berbasis GIS di Cisayong, Tasikmalaya, Jawa Barat.',
            'meta_keywords' => 'Santanamekar, Desa Wisata, Cisayong, Tasikmalaya, Smart Tourism',
            'robots' => 'index,follow',
        ];
    }
}
