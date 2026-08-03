<?php

namespace Database\Seeders;

use App\Models\MapLayer;
use Illuminate\Database\Seeder;

class MapLayerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Batas Wilayah (Polygon)
        MapLayer::firstOrCreate(
            ['layer_name' => 'Batas Administrasi Desa Santanamekar'],
            [
                'layer_name'   => 'Batas Administrasi Desa Santanamekar',
                'layer_type'   => 'polygon',
                'color_code'   => '#1E3A8A',
                'description'  => 'Batas administratif resmi wilayah Desa Santanamekar, Kecamatan Cisayong, Kabupaten Tasikmalaya.',
                'geojson_data' => json_encode([
                    'type' => 'Feature',
                    'properties' => [
                        'name' => 'Desa Santanamekar',
                        'district' => 'Cisayong',
                        'regency' => 'Kabupaten Tasikmalaya'
                    ],
                    'geometry' => [
                        'type' => 'Polygon',
                        'coordinates' => [[
                            [108.110000, -7.265000],
                            [108.165000, -7.265000],
                            [108.165000, -7.230000],
                            [108.110000, -7.230000],
                            [108.110000, -7.265000]
                        ]]
                    ]
                ]),
                'is_active' => true,
            ]
        );

        // 2. Jalur Wisata (Polyline)
        $paths = [
            [
                'name' => 'Jalur Trekking Curug Gado Bangkong',
                'color' => '#2E7D32',
                'desc' => 'Rute trekking menyusuri jalan setapak ke lokasi air terjun Curug Gado Bangkong.',
                'coordinates' => [
                    [108.151800, -7.251800],
                    [108.140000, -7.251500],
                    [108.130000, -7.252000],
                    [108.122000, -7.251000],
                    [108.118670, -7.251410]
                ]
            ],
            [
                'name' => 'Jalur Trekking Curug Batu Blek',
                'color' => '#F59E0B',
                'desc' => 'Rute trekking menyusuri persawahan warga menuju Curug Batu Blek.',
                'coordinates' => [
                    [108.151800, -7.251800],
                    [108.145000, -7.251200],
                    [108.138000, -7.251000],
                    [108.134015, -7.251145]
                ]
            ],
            [
                'name' => 'Jalur Trekking Curug Putih',
                'color' => '#DC2626',
                'desc' => 'Rute perjalanan menyusuri persawahan menuju Curug Putih.',
                'coordinates' => [
                    [108.151800, -7.251800],
                    [108.142000, -7.248500],
                    [108.135000, -7.247000],
                    [108.128760, -7.247290]
                ]
            ]
        ];

        foreach ($paths as $path) {
            MapLayer::firstOrCreate(
                ['layer_name' => $path['name']],
                [
                    'layer_name'   => $path['name'],
                    'layer_type'   => 'polyline',
                    'color_code'   => $path['color'],
                    'description'  => $path['desc'],
                    'geojson_data' => json_encode([
                        'type' => 'Feature',
                        'properties' => [
                            'name' => $path['name']
                        ],
                        'geometry' => [
                            'type' => 'LineString',
                            'coordinates' => $path['coordinates']
                        ]
                    ]),
                    'is_active' => true,
                ]
            );
        }

        // 3. Marker Reference Layers
        $markerLayers = [
            ['name' => 'Destinasi Wisata', 'color' => '#10B981', 'desc' => 'Layer penanda seluruh titik destinasi wisata alam Desa Santanamekar.'],
            ['name' => 'Kantor Desa', 'color' => '#1E3A8A', 'desc' => 'Layer penanda kantor pemerintahan desa.'],
            ['name' => 'Tempat Ibadah', 'color' => '#EA580C', 'desc' => 'Layer penanda sarana peribadahan masyarakat.'],
            ['name' => 'Sekolah Dasar', 'color' => '#6D28D9', 'desc' => 'Layer penanda sekolah dasar di lingkungan desa.'],
            ['name' => 'Layanan Kesehatan', 'color' => '#DC2626', 'desc' => 'Layer penanda puskesmas pembantu dan posyandu desa.']
        ];

        foreach ($markerLayers as $layer) {
            MapLayer::firstOrCreate(
                ['layer_name' => $layer['name']],
                [
                    'layer_name'   => $layer['name'],
                    'layer_type'   => 'marker',
                    'color_code'   => $layer['color'],
                    'description'  => $layer['desc'],
                    'geojson_data' => null,
                    'is_active'    => true,
                ]
            );
        }
    }
}
