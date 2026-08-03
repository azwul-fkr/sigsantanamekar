<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Enums\OperationalStatus;
use App\Models\DestinationGallery;
use App\Models\TourismDestination;
use App\Models\Hamlet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TourismSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Fetch hamlets mapping
        $hamletMap = Hamlet::pluck('id', 'hamlet_name')->toArray();

        $destinations = [
            [
                'name' => 'Curug Gado Bangkong',
                'short_desc' => 'Air terjun asri dengan aliran air menyerupai bentuk bangkong (kodok) di sela bebatuan besar.',
                'description' => 'Curug Gado Bangkong adalah salah satu destinasi wisata alam tersembunyi di Desa Santanamekar. Air terjun ini dinamai demikian karena aliran airnya yang terpecah oleh batuan besar menyerupai siluet kodok (bangkong). Dikelilingi rimbunnya pohon hutan hujan tropis, tempat ini menyajikan udara sejuk dan petualangan trekking yang menantang.',
                'lat' => -7.251410,
                'lng' => 108.118670,
                'ticket' => 15000,
                'hours' => '08.00 - 17.00 WIB',
                'capacity' => 150,
                'facilities' => ['toilet', 'parkir', 'gazebo', 'penjaga_wisata'],
                'category' => 'Wisata Alam',
                'hamlet_name' => 'Dusun Santana',
                'operational_status' => OperationalStatus::OPEN,
            ],
            [
                'name' => 'Curug Batu Blek',
                'short_desc' => 'Air terjun eksotis dengan tebing batu hitam tegak lurus menyerupai dinding raksasa.',
                'description' => 'Curug Batu Blek menyajikan keindahan dinding batu hitam tegak lurus setinggi 30 meter. Aliran airnya mengalir deras menyusuri permukaan batu yang hitam berkilau saat terkena sinar matahari pagi. Akses jalan setapak menuju lokasi menyusuri persawahan warga yang asri dan sejuk.',
                'lat' => -7.251145,
                'lng' => 108.134015,
                'ticket' => 15000,
                'hours' => '07.30 - 17.00 WIB',
                'capacity' => 100,
                'facilities' => ['toilet', 'parkir', 'warung_makan', 'penjaga_wisata'],
                'category' => 'Wisata Alam',
                'hamlet_name' => 'Dusun Mekar',
                'operational_status' => OperationalStatus::OPEN,
            ],
            [
                'name' => 'Curug Putih',
                'short_desc' => 'Aliran air terjun deras dengan buih putih berkilauan, menyajikan kolam rendam alami yang luas.',
                'description' => 'Curug Putih terkenal dengan buih airnya yang putih bersih akibat hantaman debit air yang sangat deras ke kolam tampungan alami di bawahnya. Kolam ini sangat luas dan dangkal di tepiannya, menjadikannya lokasi paling aman dan favorit untuk berenang dan bermain air bagi keluarga.',
                'lat' => -7.247290,
                'lng' => 108.128760,
                'ticket' => 10000,
                'hours' => '08.00 - 16.00 WIB',
                'capacity' => 200,
                'facilities' => ['toilet', 'parkir', 'warung_makan', 'mushola', 'gazebo'],
                'category' => 'Wisata Alam',
                'hamlet_name' => 'Dusun Panetean',
                'operational_status' => OperationalStatus::OPEN,
            ],
            [
                'name' => 'Curug Arjuna',
                'short_desc' => 'Keindahan air terjun gagah yang dibingkai oleh formasi tebing bebatuan kokoh pewayangan.',
                'description' => 'Dinamakan Curug Arjuna karena warga setempat mengagumi kegagahan dan keindahan dinding batu yang membelah aliran air terjun utama. Dengan ketinggian mencapai 40 meter, embun air terjun ini dapat dirasakan hingga radius 20 meter dari bibir kolam.',
                'lat' => -7.249110,
                'lng' => 108.130250,
                'ticket' => 12000,
                'hours' => '08.00 - 17.00 WIB',
                'capacity' => 120,
                'facilities' => ['toilet', 'parkir', 'gazebo', 'penjaga_wisata'],
                'category' => 'Wisata Alam',
                'hamlet_name' => 'Dusun Santana',
                'operational_status' => OperationalStatus::OPEN,
            ],
            [
                'name' => 'Curug Cihanjuang 2',
                'short_desc' => 'Bagian dari sistem air terjun berundak Cihanjuang, menyuguhkan suasana hutan sunyi.',
                'description' => 'Curug Cihanjuang 2 merupakan aliran air terjun tingkat kedua dari rantai sungai Cihanjuang. Lokasinya yang berada jauh di dalam hutan lindung sangat diminati oleh kalangan wisatawan pencinta petualangan liar dan trekking alam bebas.',
                'lat' => -7.243550,
                'lng' => 108.119890,
                'ticket' => 10000,
                'hours' => '08.00 - 15.00 WIB',
                'capacity' => 80,
                'facilities' => ['toilet', 'penjaga_wisata'],
                'category' => 'Petualangan',
                'hamlet_name' => 'Dusun Santana',
                'operational_status' => OperationalStatus::OPEN,
            ],
            [
                'name' => 'Curug Goa Ciung',
                'short_desc' => 'Air terjun unik yang mengalir di sisi goa alami tempat bersarang burung ciung liar.',
                'description' => 'Curug Goa Ciung menawarkan keunikan berupa aliran air terjun yang tepat berada di depan pintu goa batu alami. Goa ini merupakan habitat alami burung ciung yang sering berkicau merdu, menghadirkan harmoni alam yang menenangkan bagi setiap pengunjung.',
                'lat' => -7.239840,
                'lng' => 108.121540,
                'ticket' => 15000,
                'hours' => '08.00 - 17.00 WIB',
                'capacity' => 90,
                'facilities' => ['toilet', 'parkir', 'gazebo', 'pemandu_wisata'],
                'category' => 'Petualangan',
                'hamlet_name' => 'Dusun Cikahuripan',
                'operational_status' => OperationalStatus::OPEN,
            ],
            [
                'name' => 'Curug Kayangan',
                'short_desc' => 'Air terjun tersembunyi dengan kabut abadi pembuat pelangi kecil yang memanjakan mata.',
                'description' => 'Curug Kayangan menyuguhkan pemandangan mistis nan menakjubkan berupa kabut air tebal yang kerap membiaskan pelangi indah saat terpapar sinar matahari pagi. Warga menjulukinya "Kayangan" karena keindahannya yang dinilai bak tempat peristirahatan para bidadari.',
                'lat' => -7.244120,
                'lng' => 108.124870,
                'ticket' => 20000,
                'hours' => '07.00 - 16.00 WIB',
                'capacity' => 150,
                'facilities' => ['toilet', 'parkir', 'warung_makan', 'mushola', 'gazebo'],
                'category' => 'Wisata Alam',
                'hamlet_name' => 'Dusun Panetean',
                'operational_status' => OperationalStatus::OPEN,
            ],
            [
                'name' => 'Curug Lima',
                'short_desc' => 'Fenomena alam berupa lima aliran air terjun kecil berdampingan di satu tebing batu.',
                'description' => 'Sesuai dengan namanya, Curug Lima memiliki keunikan berupa lima aliran air terjun paralel berskala kecil yang mengalir di tebing batu lebar yang sama. Debit airnya yang stabil menjadikannya lokasi favorit berfoto bagi para pelancong.',
                'lat' => -7.246810,
                'lng' => 108.122110,
                'ticket' => 10000,
                'hours' => '08.00 - 16.30 WIB',
                'capacity' => 110,
                'facilities' => ['toilet', 'parkir', 'warung_makan'],
                'category' => 'Wisata Alam',
                'hamlet_name' => 'Dusun Santana',
                'operational_status' => OperationalStatus::OPEN,
            ],
            [
                'name' => 'Curug Ambawi',
                'short_desc' => 'Air terjun berarus tenang dengan pepohonan rindang, cocok untuk relaksasi diri.',
                'description' => 'Curug Ambawi memiliki arus air terjun yang tergolong tenang dengan tebing landai. Dikelilingi pohon pinus yang harum dan rindang, tempat ini sangat direkomendasikan untuk relaksasi pikiran dan menjauh dari kesibukan perkotaan.',
                'lat' => -7.253680,
                'lng' => 108.126420,
                'ticket' => 15000,
                'hours' => '08.00 - 17.00 WIB',
                'capacity' => 100,
                'facilities' => ['toilet', 'parkir', 'warung_makan', 'mushola', 'gazebo'],
                'category' => 'Wisata Alam',
                'hamlet_name' => 'Dusun Mekar',
                'operational_status' => OperationalStatus::OPEN,
            ],
            [
                'name' => 'Curug Patapaan',
                'short_desc' => 'Situs pertapaan bersejarah warga Sunda kuno dengan suasana sunyi nan damai.',
                'description' => 'Curug Patapaan menyimpan nilai sejarah mitologi lokal sebagai tempat bersemedi peninggalan masa lalu. Dikelilingi rimbunnya vegetasi lereng gunung, keheningan di sekitar air terjun ini sangat terjaga dan memberi kedamaian bagi para pencinta kesunyian.',
                'lat' => -7.258150,
                'lng' => 108.129850,
                'ticket' => 10000,
                'hours' => '08.00 - 15.00 WIB',
                'capacity' => 50,
                'facilities' => ['toilet', 'penjaga_wisata'],
                'category' => 'Wisata Budaya',
                'hamlet_name' => 'Dusun Cikahuripan',
                'operational_status' => OperationalStatus::OPEN,
            ],
            [
                'name' => 'Curug Gerwong',
                'short_desc' => 'Gemuruh suara air terjun deras di dalam celah tebing sempit yang memicu adrenalin.',
                'description' => 'Curug Gerwong merupakan air terjun deras yang terhimpit di antara dua tebing sempit. Gema gemuruh airnya (gerwong) terdengar jelas dari kejauhan, menantang para pemuda pencinta susur sungai untuk menaklukkan jalurnya.',
                'lat' => -7.241030,
                'lng' => 108.132510,
                'ticket' => 15000,
                'hours' => '07.30 - 16.00 WIB',
                'capacity' => 70,
                'facilities' => ['toilet', 'penjaga_wisata', 'perlengkapan_keselamatan'],
                'category' => 'Petualangan',
                'hamlet_name' => 'Dusun Mekar',
                'operational_status' => OperationalStatus::CLOSED,
            ],
            [
                'name' => 'Curug Siti Jenar',
                'short_desc' => 'Air terjun unik yang dikelilingi formasi batuan tanah merah liat eksotis.',
                'description' => 'Curug Siti Jenar menyuguhkan fenomena formasi batuan tebing berwarna kemerahan (jenar) yang kontras dengan jernihnya air terjun. Selain indah, tebing ini sering dijadikan lokasi penelitian ilmiah batuan geologi oleh kalangan akademisi.',
                'lat' => -7.245980,
                'lng' => 108.136420,
                'ticket' => 10000,
                'hours' => '08.00 - 17.00 WIB',
                'capacity' => 130,
                'facilities' => ['toilet', 'parkir', 'warung_makan', 'mushola'],
                'category' => 'Wisata Alam',
                'hamlet_name' => 'Dusun Panetean',
                'operational_status' => OperationalStatus::OPEN,
            ],
        ];

        foreach ($destinations as $dest) {
            $slug = Str::slug($dest['name']);
            $hamletId = $hamletMap[$dest['hamlet_name']] ?? null;

            $destination = TourismDestination::firstOrCreate(
                ['slug' => $slug],
                [
                    'slug' => $slug,
                    'destination_name' => $dest['name'],
                    'short_description' => $dest['short_desc'],
                    'description' => $dest['description'],
                    'featured_image' => null,
                    'status' => ContentStatus::PUBLISHED,
                    'operational_status' => $dest['operational_status'],
                    'latitude' => $dest['lat'],
                    'longitude' => $dest['lng'],
                    'address' => 'Desa Santanamekar, Kec. Cisayong, Kabupaten Tasikmalaya',
                    'opening_hours' => $dest['hours'],
                    'ticket_price' => $dest['ticket'],
                    'capacity_limit' => $dest['capacity'],
                    'facilities' => $dest['facilities'],
                    'category' => $dest['category'],
                    'hamlet_id' => $hamletId,
                    'published_at' => now()->subDays(rand(10, 90)),
                    'meta_title' => $dest['name'] . ' - Wisata Santanamekar',
                    'meta_description' => $dest['short_desc'],
                    'robots' => 'index,follow',
                ]
            );

            // Setup realistic high-quality Unsplash images for Curugs
            $imageMap = [
                'curug-gado-bangkong' => [
                    'https://images.unsplash.com/photo-1546182990-dffeafbe841d?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1508873696983-2df519f0397e?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1432406186267-3c5633a7f05c?auto=format&fit=crop&q=80&w=800'
                ],
                'curug-batu-blek' => [
                    'https://images.unsplash.com/photo-1552596888-5248ab827130?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&q=80&w=800'
                ],
                'curug-putih' => [
                    'https://images.unsplash.com/photo-1518005020951-eccb494ad742?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1490730141103-6cac27aaab94?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&q=80&w=800'
                ],
                'curug-arjuna' => [
                    'https://images.unsplash.com/photo-1501555088652-021faa106b9b?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1533240332313-0db49b459ad6?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&q=80&w=800'
                ],
                'curug-cihanjuang-2' => [
                    'https://images.unsplash.com/photo-1475924156734-496f6cac6ec1?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1447752875215-b2761acb3c5d?auto=format&fit=crop&q=80&w=800'
                ],
                'curug-goa-ciung' => [
                    'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1472214222541-d510753a8707?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1500627869374-13cd993b1115?auto=format&fit=crop&q=80&w=800'
                ],
                'curug-kayangan' => [
                    'https://images.unsplash.com/photo-1546182990-dffeafbe841d?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1508873696983-2df519f0397e?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1432406186267-3c5633a7f05c?auto=format&fit=crop&q=80&w=800'
                ],
                'curug-lima' => [
                    'https://images.unsplash.com/photo-1552596888-5248ab827130?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&q=80&w=800'
                ],
                'curug-ambawi' => [
                    'https://images.unsplash.com/photo-1518005020951-eccb494ad742?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1490730141103-6cac27aaab94?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&q=80&w=800'
                ],
                'curug-patapaan' => [
                    'https://images.unsplash.com/photo-1501555088652-021faa106b9b?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1533240332313-0db49b459ad6?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&q=80&w=800'
                ],
                'curug-gerwong' => [
                    'https://images.unsplash.com/photo-1475924156734-496f6cac6ec1?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1447752875215-b2761acb3c5d?auto=format&fit=crop&q=80&w=800'
                ],
                'curug-siti-jenar' => [
                    'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1472214222541-d510753a8707?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1500627869374-13cd993b1115?auto=format&fit=crop&q=80&w=800'
                ]
            ];

            if (isset($imageMap[$slug])) {
                $destination->update(['featured_image' => $imageMap[$slug][0]]);

                foreach ($imageMap[$slug] as $idx => $url) {
                    DestinationGallery::firstOrCreate(
                        ['tourism_destination_id' => $destination->id, 'image_path' => $url],
                        [
                            'tourism_destination_id' => $destination->id,
                            'image_path' => $url,
                            'caption' => 'Pesona Keindahan ' . $dest['name'] . ' - Foto ' . ($idx + 1),
                            'is_featured' => $idx === 0,
                            'order' => $idx,
                        ]
                    );
                }
            }
        }
    }
}
