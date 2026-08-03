<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\Gallery;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedNews();
        $this->seedGallery();
    }

    private function seedNews(): void
    {
        $adminId = User::where('role', \App\Enums\UserRole::ADMINISTRATOR)->first()?->id;

        $newsItems = [
            [
                'title' => 'Festival Panen Raya Santanamekar 2024: Ribuan Pengunjung Padati Desa',
                'excerpt' => 'Festival Panen Raya Santanamekar kembali digelar selama tiga hari, menarik ribuan pengunjung dari berbagai daerah.',
                'content' => '<p>Desa Santanamekar kembali menggelar <strong>Festival Panen Raya</strong> tahunan yang menjadi salah satu agenda wisata budaya terbesar di Tasikmalaya. Festival yang berlangsung selama tiga hari ini menampilkan pertunjukan seni tradisional Sunda, pameran produk lokal, dan berbagai kegiatan wisata edukasi.</p><p>Bupati Tasikmalaya hadir secara langsung untuk membuka acara yang dihadiri lebih dari 5.000 pengunjung dari berbagai daerah. "Festival ini bukan sekadar hiburan, tetapi juga sarana promosi kekayaan budaya dan produk unggulan Desa Santanamekar," ujar Kepala Desa Santanamekar, H. Ahmad Sopyan.</p>',
                'image' => 'https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&q=80&w=800',
            ],
            [
                'title' => 'Sistem QR Code Check-In Wisata Santanamekar Resmi Diluncurkan',
                'excerpt' => 'ExploreSantanaMekar meluncurkan sistem QR Code check-in yang memudahkan pendaftaran pengunjung destinasi wisata.',
                'content' => '<p>Inovasi teknologi terbaru hadir di Desa Santanamekar. <strong>Sistem QR Code</strong> untuk registrasi dan check-in pengunjung destinasi wisata kini resmi diluncurkan bersamaan dengan platform <em>ExploreSantanaMekar</em>.</p><p>Dengan sistem ini, pengunjung cukup melakukan scan QR Code yang terpasang di pintu masuk setiap destinasi, lalu mengisi formulir pendaftaran digital. Data kunjungan akan langsung tercatat secara otomatis dan dapat dipantau secara real-time oleh petugas wisata.</p>',
                'image' => 'https://images.unsplash.com/photo-1552596888-5248ab827130?auto=format&fit=crop&q=80&w=800',
            ],
            [
                'title' => 'Jumlah Wisatawan Santanamekar Naik 35% di Semester Pertama 2024',
                'excerpt' => 'Kunjungan wisatawan ke Desa Santanamekar meningkat signifikan 35% dengan total 24.500 pengunjung di semester pertama 2024.',
                'content' => '<p>Data resmi Dinas Pariwisata Kabupaten Tasikmalaya mencatat kunjungan wisatawan ke Desa Santanamekar pada semester pertama 2024 <strong>meningkat 35%</strong> dibandingkan periode yang sama tahun sebelumnya. Total kunjungan mencapai 24.500 orang.</p><p>Destinasi paling diminati adalah Curug Santana Waterfall dengan 8.200 kunjungan, diikuti Sawah Terasering Panetean (5.600 kunjungan) dan Perkampungan Budaya Cikahuripan (4.100 kunjungan).</p>',
                'image' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&q=80&w=800',
            ],
            [
                'title' => 'Pelatihan Pemandu Wisata Lokal Santanamekar Tahun 2024 Dimulai',
                'excerpt' => '30 pemuda Santanamekar mengikuti pelatihan intensif pemandu wisata lokal untuk meningkatkan kualitas layanan kepada wisatawan.',
                'content' => '<p>Pemerintah Desa Santanamekar bersama Dinas Pariwisata Kabupaten Tasikmalaya menggelar <strong>Pelatihan Pemandu Wisata Lokal</strong> bagi 30 pemuda desa terpilih. Pelatihan intensif selama 5 hari ini mencakup teknik kepemanduan, bahasa Inggris dasar, pengelolaan wisata berkelanjutan, dan penggunaan platform digital ExploreSantanaMekar.</p><p>Program ini merupakan bagian dari strategi peningkatan SDM pariwisata desa guna mendukung target kunjungan wisatawan 50.000 orang pada tahun 2024.</p>',
                'image' => 'https://images.unsplash.com/photo-1508873696983-2df519f0397e?auto=format&fit=crop&q=80&w=800',
            ],
            [
                'title' => 'Jalur Trek Baru Curug Panetean Resmi Dibuka',
                'excerpt' => 'Jalur trekking 2,5 km menuju Curug Panetean resmi dibuka, dilengkapi fasilitas penanda arah dan titik observasi.',
                'content' => '<p>Jalur trek sepanjang 2,5 kilometer yang menghubungkan jalan utama desa dengan Curug Panetean resmi dibuka untuk umum. Jalur ini merupakan hasil kolaborasi antara pemerintah desa, komunitas pemuda, dan kelompok sadar wisata (Pokdarwis) Santanamekar.</p><p>Fasilitas di sepanjang jalur meliputi papan penanda arah, bangku peristirahatan setiap 500 meter, dan titik observasi di tiga lokasi strategis. "Kami berharap jalur baru ini membuat Curug Panetean lebih mudah diakses namun tetap aman bagi wisatawan," kata Ketua Pokdarwis.</p>',
                'image' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&q=80&w=800',
            ],
            [
                'title' => 'Program UMKM Wisata Santanamekar Raih Penghargaan Nasional',
                'excerpt' => 'Program UMKM wisata Santanamekar meraih penghargaan nasional atas inovasi pemberdayaan ekonomi warga berbasis potensi wisata desa.',
                'content' => '<p>Program <strong>Pemberdayaan UMKM Berbasis Wisata</strong> yang digagas oleh Pemerintah Desa Santanamekar berhasil meraih penghargaan tingkat nasional dari Kementerian Pariwisata dan Ekonomi Kreatif dalam kategori "Inovasi Pengembangan Desa Wisata Terbaik 2024".</p><p>Program yang telah berjalan selama dua tahun ini berhasil memberdayakan 85 pelaku UMKM dengan total omzet kolektif mencapai Rp 2,3 miliyar per tahun. Produk unggulan meliputi kerajinan bambu, batik Santana, dan kuliner khas berbahan baku lokal.</p>',
                'image' => 'https://images.unsplash.com/photo-1518005020951-eccb494ad742?auto=format&fit=crop&q=80&w=800',
            ],
            [
                'title' => 'Gerakan Menanam 1000 Bambu Hijau di Bantaran Sungai Santana',
                'excerpt' => 'Komunitas Sadar Lingkungan Desa Santanamekar menggelar aksi restorasi bantaran sungai dengan menanam ribuan bibit bambu hijau.',
                'content' => '<p>Sebagai upaya pelestarian lingkungan dan mitigasi bencana longsor, Komunitas Sadar Lingkungan (Kosali) bersama ratusan warga Desa Santanamekar menanam 1.000 bibit bambu hijau di sepanjang bantaran Sungai Santana.</p><p>Bambu hijau dipilih karena memiliki sistem perakaran kuat yang efektif mengikat tanah dan menjaga kualitas debit air sungai. Program ini didanai oleh program CSR pariwisata berkelanjutan dan didukung penuh oleh pemerintah desa setempat.</p>',
                'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&q=80&w=800',
            ],
            [
                'title' => 'Kunjungan Delegasi Ekowisata ASEAN ke Desa Santanamekar',
                'excerpt' => 'Perwakilan dari delegasi ekowisata negara-negara ASEAN melakukan studi banding sistem pengelolaan pariwisata berbasis masyarakat di Santanamekar.',
                'content' => '<p>Desa Wisata Santanamekar terpilih menjadi salah satu destinasi kunjungan studi banding ekowisata tingkat ASEAN. Sebanyak 15 delegasi dari berbagai negara Asia Tenggara meninjau langsung integrasi GIS dalam pariwisata, program pemberdayaan masyarakat, dan pengelolaan sampah berbasis mandiri.</p><p>Delegasi memberikan apresiasi tinggi atas keterlibatan aktif pemuda desa (Pokdarwis) dalam menjaga orisinalitas alam sembari memanfaatkan kemajuan teknologi digital secara optimal.</p>',
                'image' => 'https://images.unsplash.com/photo-1501555088652-021faa106b9b?auto=format&fit=crop&q=80&w=800',
            ],
            [
                'title' => 'Nasi Liwet khas Cikahuripan Jadi Menu Favorit Wisatawan Kuliner',
                'excerpt' => 'Eksplorasi cita rasa Nasi Liwet Sunda tradisional beralaskan daun pisang yang disajikan hangat di saung sawah Desa Santanamekar.',
                'content' => '<p>Kuliner tradisional Desa Santanamekar semakin bersinar. <strong>Nasi Liwet khas Cikahuripan</strong> kini dinobatkan sebagai menu terpopuler oleh para penikmat kuliner yang berkunjung ke desa.</p><p>Disajikan hangat dengan lauk pauk khas seperti asin peda, lalapan segar, sambal goang pedas, dan ayam bakar bambu, sajian kuliner ini dinikmati langsung di saung-saung di tengah hembusan angin persawahan Panetean yang sejuk.</p>',
                'image' => 'https://images.unsplash.com/photo-1490730141103-6cac27aaab94?auto=format&fit=crop&q=80&w=800',
            ],
            [
                'title' => 'Pemetaan Wilayah Hutan Lindung Desa Berbasis Sistem Informasi Geografis (GIS)',
                'excerpt' => 'Desa Santanamekar merampungkan pemetaan digital kawasan hutan lindung dan batas dusun guna menunjang pelestarian alam terarah.',
                'content' => '<p>Pemerintah Desa Santanamekar bekerja sama dengan tim akademisi dari Bandung berhasil merampungkan pemetaan digital batas hutan lindung dan zonasi wisata berbasis GIS. Data spasial ini digunakan untuk mempermudah perizinan pembangunan pariwisata agar tidak melanggar zona konservasi alam.</p><p>Peta interaktif ini juga dapat diakses oleh investor dan wisatawan melalui platform digital web desa guna mendukung keterbukaan tata kelola ruang wilayah.</p>',
                'image' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&q=80&w=800',
            ],
        ];

        foreach ($newsItems as $news) {
            $slug = Str::slug($news['title']) . '-' . now()->format('Y');

            News::firstOrCreate(
                ['slug' => $slug],
                [
                    'slug' => $slug,
                    'title' => $news['title'],
                    'excerpt' => $news['excerpt'],
                    'content' => $news['content'],
                    'featured_image' => $news['image'],
                    'status' => ContentStatus::PUBLISHED,
                    'published_at' => now()->subDays(rand(5, 120)),
                    'meta_title' => $news['title'] . ' | Berita Santanamekar',
                    'meta_description' => $news['excerpt'],
                    'robots' => 'index,follow',
                    'created_by_user_id' => $adminId,
                    'updated_by_user_id' => $adminId,
                ]
            );
        }
    }

    private function seedGallery(): void
    {
        $adminId = User::where('role', \App\Enums\UserRole::ADMINISTRATOR)->first()?->id;

        $galleryItems = [
            ['title' => 'Keindahan Curug Santana dari Udara', 'desc' => 'Foto udara menakjubkan memperlihatkan aliran Curug Santana di balik hutan hijau.', 'cat' => 'Wisata Alam', 'loc' => 'Dusun Santana', 'img' => 'https://images.unsplash.com/photo-1546182990-dffeafbe841d?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Pesona Kabut Pagi Sawah Terasering', 'desc' => 'Sunrise berselimut kabut tipis di atas petak-petak terasering Panetean.', 'cat' => 'Wisata Alam', 'loc' => 'Dusun Panetean', 'img' => 'https://images.unsplash.com/photo-1552596888-5248ab827130?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Kemeriahan Kirab Budaya Desa', 'desc' => 'Parade pakaian tradisional dan tumpeng hasil bumi warga Santanamekar.', 'cat' => 'Budaya', 'loc' => 'Dusun Cikahuripan', 'img' => 'https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Segarnya Air Kolam Alami Batu Blek', 'desc' => 'Kolam batu dengan air jernih kehijauan tempat favorit berendam wisatawan.', 'cat' => 'Wisata Alam', 'loc' => 'Dusun Mekar', 'img' => 'https://images.unsplash.com/photo-1501555088652-021faa106b9b?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Jalur Trekking Hutan Bambu Teduh', 'desc' => 'Wisatawan menyusuri rimbunnya hutan bambu di sore hari yang sejuk.', 'cat' => 'Wisata Alam', 'loc' => 'Dusun Santana', 'img' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Rumah Adat Julang Ngapak Cikahuripan', 'desc' => 'Arsitektur rumah kayu tradisional Sunda yang masih lestari dan dihuni warga.', 'cat' => 'Budaya', 'loc' => 'Dusun Cikahuripan', 'img' => 'https://images.unsplash.com/photo-1518005020951-eccb494ad742?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Pemandangan 360 Derajat dari Puncak', 'desc' => 'Panorama menakjubkan perbukitan Tasikmalaya dari Puncak Cikuray View.', 'cat' => 'Wisata Alam', 'loc' => 'Dusun Panetean', 'img' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Workshop Kerajinan Bambu Anyaman', 'desc' => 'Pengrajin lokal memperagakan cara menganyam tas dan hiasan dinding dari bambu.', 'cat' => 'Kegiatan Desa', 'loc' => 'Dusun Mekar', 'img' => 'https://images.unsplash.com/photo-1508873696983-2df519f0397e?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Cahaya Senja di Tepian Sungai', 'desc' => 'Pantulan langit jingga di atas riak air Sungai Santana yang tenang.', 'cat' => 'Wisata Alam', 'loc' => 'Dusun Santana', 'img' => 'https://images.unsplash.com/photo-1475924156734-496f6cac6ec1?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Petani Merawat Padi Organik', 'desc' => 'Aktivitas gotong royong petani membersihkan rumput liar di sawah Panetean.', 'cat' => 'Kegiatan Desa', 'loc' => 'Dusun Panetean', 'img' => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Bermain Angklung Bersama Wisatawan', 'desc' => 'Anak-anak desa mengajari wisatawan memainkan lagu tradisional memakai angklung.', 'cat' => 'Budaya', 'loc' => 'Dusun Cikahuripan', 'img' => 'https://images.unsplash.com/photo-1518005020951-eccb494ad742?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Outbound Trekking Tebing Batu', 'desc' => 'Aktivitas petualangan memanjat tebing berbatu di Batu Blek Adventure.', 'cat' => 'Wisata Alam', 'loc' => 'Dusun Mekar', 'img' => 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Jembatan Gantung Kayu Santana', 'desc' => 'Jembatan gantung penghubung antardusun yang menjadi spot foto favorit.', 'cat' => 'Wisata Alam', 'loc' => 'Dusun Santana', 'img' => 'https://images.unsplash.com/photo-1447752875215-b2761acb3c5d?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Pertunjukan Tari Merak Tradisional', 'desc' => 'Pementasan tari klasik Sunda menyambut kedatangan wisatawan asing.', 'cat' => 'Budaya', 'loc' => 'Dusun Cikahuripan', 'img' => 'https://images.unsplash.com/photo-1490730141103-6cac27aaab94?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Menyusuri Sungai Menggunakan Perahu', 'desc' => 'Wisatawan menikmati pemandangan tepi sungai yang asri naik perahu bambu.', 'cat' => 'Wisata Alam', 'loc' => 'Dusun Santana', 'img' => 'https://images.unsplash.com/photo-1501555088652-021faa106b9b?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Camping Ground Puncak Cikuray', 'desc' => 'Tenda-tenda dome menghiasi area camping saat malam bertabur bintang.', 'cat' => 'Wisata Alam', 'loc' => 'Dusun Panetean', 'img' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Pembuatan Gula Aren Alami', 'desc' => 'Proses tradisional merebus air nira kelapa menjadi gula aren cetak khas desa.', 'cat' => 'Kegiatan Desa', 'loc' => 'Dusun Mekar', 'img' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Suasana Teduh Gazebo Panetean', 'desc' => 'Tempat beristirahat di tepi sawah sambil menikmati segelas kelapa muda.', 'cat' => 'Wisata Alam', 'loc' => 'Dusun Panetean', 'img' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Lomba Egrang Anak-Anak Desa', 'desc' => 'Keceriaan anak-anak bermain permainan tradisional egrang bambu saat agustusan.', 'cat' => 'Budaya', 'loc' => 'Dusun Cikahuripan', 'img' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Jalur Trekking Curug Panetean', 'desc' => 'Jalur jalan setapak berpasir melewati rimbunnya perkebunan warga.', 'cat' => 'Wisata Alam', 'loc' => 'Dusun Panetean', 'img' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Upacara Adat Seren Taun', 'desc' => 'Ritual penyerahan padi ke dalam leuit (lumbung) sebagai wujud rasa syukur.', 'cat' => 'Budaya', 'loc' => 'Dusun Cikahuripan', 'img' => 'https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Flying Fox Membelah Lembah Mekar', 'desc' => 'Wisatawan meluncur dari ketinggian melintasi pepohonan rindang.', 'cat' => 'Wisata Alam', 'loc' => 'Dusun Mekar', 'img' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Kicau Burung Pagi Hari di Hutan', 'desc' => 'Embun segar membasahi pepohonan pinus di batas wilayah utara desa.', 'cat' => 'Wisata Alam', 'loc' => 'Dusun Santana', 'img' => 'https://images.unsplash.com/photo-1447752875215-b2761acb3c5d?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Panen Buah Naga Organik', 'desc' => 'Wisatawan memetik langsung buah naga merah dari pohonnya di kebun buah.', 'cat' => 'Kegiatan Desa', 'loc' => 'Dusun Panetean', 'img' => 'https://images.unsplash.com/photo-1552596888-5248ab827130?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Pameran Produk Bambu Kreatif', 'desc' => 'Stand pameran memajang lampu hias, jam tangan, dan radio dari bambu.', 'cat' => 'Kegiatan Desa', 'loc' => 'Dusun Mekar', 'img' => 'https://images.unsplash.com/photo-1508873696983-2df519f0397e?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Bermain Lumpur di Sawah', 'desc' => 'Keseruan anak-anak dan wisatawan belajar membajak sawah menggunakan kerbau.', 'cat' => 'Kegiatan Desa', 'loc' => 'Dusun Panetean', 'img' => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Tarian Tradisional Jaipongan', 'desc' => 'Tari persembahan menyambut rombongan studi banding dari luar kota.', 'cat' => 'Budaya', 'loc' => 'Dusun Cikahuripan', 'img' => 'https://images.unsplash.com/photo-1490730141103-6cac27aaab94?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Curug Santana Air Deras', 'desc' => 'Debit air yang melimpah saat musim hujan menciptakan pelangi di dasar air terjun.', 'cat' => 'Wisata Alam', 'loc' => 'Dusun Santana', 'img' => 'https://images.unsplash.com/photo-1432406186267-3c5633a7f05c?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Pembuatan Gamelan Sunda', 'desc' => 'Proses penempaan perunggu untuk membuat gong dan saron di bengkel seni.', 'cat' => 'Budaya', 'loc' => 'Dusun Cikahuripan', 'img' => 'https://images.unsplash.com/photo-1518005020951-eccb494ad742?auto=format&fit=crop&q=80&w=800'],
            ['title' => 'Sunset Romantis Sawah Panetean', 'desc' => 'Pemandangan barisan bukit di kejauhan saat matahari perlahan tenggelam.', 'cat' => 'Wisata Alam', 'loc' => 'Dusun Panetean', 'img' => 'https://images.unsplash.com/photo-1475924156734-496f6cac6ec1?auto=format&fit=crop&q=80&w=800'],
        ];

        foreach ($galleryItems as $i => $item) {
            $slug = Str::slug($item['title']) . '-' . now()->format('Y') . '-' . ($i + 1);

            Gallery::firstOrCreate(
                ['slug' => $slug],
                [
                    'slug' => $slug,
                    'title' => $item['title'],
                    'description' => $item['desc'],
                    'image_path' => $item['img'],
                    'category' => $item['cat'],
                    'location' => $item['loc'],
                    'status' => ContentStatus::PUBLISHED,
                    'published_at' => now()->subDays(rand(10, 180)),
                    'meta_title' => $item['title'] . ' | Galeri Santanamekar',
                    'meta_description' => $item['desc'],
                    'robots' => 'index,follow',
                    'created_by_user_id' => $adminId,
                    'updated_by_user_id' => $adminId,
                ]
            );
        }
    }
}
