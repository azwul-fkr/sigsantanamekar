# ExploreSantanaMekar

# Software Requirements Specification (SRS)

# Phase 5 — Business Rules

---

# Document Information

| Attribute | Value |
|-----------|--------|
| Project | ExploreSantanaMekar |
| Document | Business Rules |
| Framework | Laravel 13 |
| Version | 1.0 |
| Status | Draft |

---

# 1. Purpose

Dokumen ini mendefinisikan seluruh aturan bisnis yang berlaku pada sistem ExploreSantanaMekar.

Business Rules menjadi acuan implementasi validasi, proses bisnis, dan logika aplikasi.

Seluruh aturan pada dokumen ini bersifat wajib.

---

# 2. User Rules

## BR-001 Guest

Guest dapat:

- Mengakses seluruh halaman publik.
- Melihat informasi desa.
- Melihat informasi wisata.
- Melihat peta interaktif.
- Mengisi formulir registrasi kunjungan.

Guest tidak dapat:

- Mengubah data.
- Melakukan validasi.
- Mengakses dashboard.

---

## BR-002 Tourism Officer

Tourism Officer dapat:

- Login.
- Melihat dashboard petugas.
- Memvalidasi registrasi.
- Melihat statistik destinasi yang menjadi tanggung jawabnya.
- Mengekspor laporan destinasi.

Tourism Officer tidak dapat:

- Mengubah data desa.
- Mengubah data GIS.
- Mengelola pengguna.
- Mengubah konfigurasi sistem.

---

## BR-003 Administrator

Administrator memiliki akses penuh terhadap seluruh modul sistem.

---

# 3. Destination Rules

## BR-004 Destination Status

Setiap destinasi memiliki salah satu status berikut.

- Draft
- Published
- Archived

Hanya destinasi berstatus Published yang tampil pada website.

---

## BR-005 Featured Destination

Curug Batu Blek wajib menjadi destinasi unggulan.

Administrator dapat menambahkan destinasi unggulan lainnya tanpa menghapus status unggulan Curug Batu Blek.

---

## BR-006 Destination Capacity

Setiap destinasi wajib memiliki kapasitas maksimum.

Nilai kapasitas dapat diubah oleh Administrator.

---

# 4. Visitor Registration Rules

## BR-007 Registration Method

Registrasi hanya dilakukan melalui QR Code atau tombol "Daftar Kunjungan" pada halaman destinasi.

---

## BR-008 Registration Status

Status registrasi:

- Pending
- Approved
- Rejected
- Expired

Status awal selalu Pending.

---

## BR-009 Required Data

Data minimum yang wajib diisi:

- Nama Lengkap
- Nomor Telepon
- Asal Pengunjung
- Jenis Kelamin
- Kelompok Usia
- Jumlah Tiket
- Kendaraan
- Tanggal Kunjungan

---

## BR-010 Ticket Quantity

Jumlah tiket minimal 1.

Jumlah tiket maksimum mengikuti kapasitas destinasi yang tersedia.

---

## BR-011 Duplicate Registration

Nomor telepon tidak boleh memiliki lebih dari satu registrasi aktif untuk destinasi yang sama pada tanggal kunjungan yang sama.

---

## BR-012 Expired Registration

Registrasi Pending yang tidak divalidasi pada hari kunjungan berubah menjadi Expired secara otomatis.

---

# 5. Validation Rules

## BR-013 Validation Authority

Hanya Tourism Officer yang dapat melakukan validasi registrasi.

Administrator hanya dapat melakukan validasi apabila diperlukan untuk keperluan administrasi.

---

## BR-014 Validation Result

Pilihan validasi:

- Approve
- Reject

Tidak diperbolehkan mengubah status Approved kembali menjadi Pending.

---

## BR-015 Physical Ticket

Tiket fisik diberikan setelah registrasi berstatus Approved.

---

# 6. Analytics Rules

## BR-016 Visitor Counter

Visitor Counter hanya menghitung registrasi berstatus Approved.

---

## BR-017 Dashboard

Seluruh dashboard menggunakan data realtime.

---

## BR-018 Website Analytics

Website Analytics hanya mengumpulkan data statistik kunjungan website.

Tidak menyimpan data sensitif pengunjung.

---

# 7. Reporting Rules

## BR-019 Export Format

Laporan dapat diekspor ke:

- PDF
- Excel (.xlsx)
- CSV

---

## BR-020 Export Scope

Tourism Officer hanya dapat mengekspor laporan destinasi yang menjadi tanggung jawabnya.

Administrator dapat mengekspor seluruh laporan.

---

## BR-021 Report Period

Laporan dapat difilter berdasarkan:

- Harian
- Mingguan
- Bulanan
- Tahunan
- Rentang Tanggal

---

## BR-022 Report Content

Minimal memuat:

- Total Pengunjung
- Jumlah Tiket
- Asal Pengunjung
- Jenis Kelamin
- Kelompok Usia
- Destinasi
- Status Registrasi
- Petugas Validator

---

# 8. Village Information Rules

## BR-023 Village Data

Perubahan data desa hanya dilakukan oleh Administrator.

---

## BR-024 News

Berita hanya tampil apabila berstatus Published.

---

## BR-025 Gallery

Media yang diunggah harus memiliki:

- Judul
- Kategori
- Tanggal
- Status Publish

---

# 9. GIS Rules

## BR-026 Coordinate

Seluruh marker wajib memiliki koordinat yang valid.

---

## BR-027 Destination Marker

Setiap destinasi hanya memiliki satu marker utama.

---

## BR-028 Public Facility

Seluruh fasilitas umum menggunakan kategori yang telah ditentukan.

---

# 10. Audit Rules

## BR-029 Activity Log

Sistem wajib mencatat:

- Login
- Logout
- Registrasi
- Validasi
- Ekspor Laporan
- Perubahan Data
- Penghapusan Data

---

## BR-030 Soft Delete

Data utama tidak dihapus permanen.

Gunakan Soft Delete apabila memungkinkan.

---

# 11. Future Business Rules

Versi berikutnya dapat menambahkan:

- Reservasi online.
- Pembayaran digital.
- Rating destinasi.
- Review pengunjung.
- Event desa.
- Homestay.
- Integrasi UMKM.
- Integrasi WhatsApp Notification.
- AI Tourism Recommendation.
- Visitor Forecasting.

---

## BR-031 Offline Resilience

Tourism Officer tetap dapat mengakses data registrasi yang telah tersinkronisasi apabila terjadi gangguan koneksi internet sementara.

Aturan yang berlaku:

- Data yang tersedia dalam cache hanya bersifat sementara.
- Data cache hanya dapat dibaca, bukan diubah.
- Validasi baru dilakukan ketika koneksi internet kembali tersedia.
- Setelah koneksi kembali normal, sistem melakukan sinkronisasi otomatis dengan server.
- Dashboard dan statistik diperbarui setelah sinkronisasi berhasil.

Implementasi teknis menggunakan Progressive Web App (PWA), Service Worker, dan mekanisme cache lokal tanpa mengubah sumber data utama.

---

## BR-032 Historical Data Retention

Data historis merupakan aset utama sistem dan tidak boleh dihapus secara permanen.

Data yang termasuk:

- Registrasi Pengunjung
- Validasi Pengunjung
- Statistik Pengunjung
- Statistik Website
- Laporan Bulanan
- Laporan Tahunan
- Activity Log
- Audit Trail

Apabila diperlukan penghapusan karena kebijakan tertentu, gunakan salah satu mekanisme berikut:

- Soft Delete
- Archive
- Anonymization

Data historis harus tetap dapat digunakan sebagai dasar analisis tren wisata, evaluasi hibah, serta penyusunan laporan tahunan Desa Santanamekar.

---

## BR-033 Monthly Snapshot Reporting

Sistem secara otomatis membuat Snapshot Report pada akhir setiap bulan.

Snapshot disimpan sebagai arsip permanen dan tidak berubah meskipun terdapat perubahan data di kemudian hari.

Snapshot minimal memuat:

- Total Pengunjung Website
- Total Pengunjung Wisata
- Total Pengunjung per Destinasi
- Destinasi Terpopuler
- Persentase Pengunjung Lokal
- Persentase Pengunjung Luar Kota
- Persentase Wisatawan Mancanegara
- Distribusi Jenis Kelamin
- Distribusi Kelompok Usia
- Pertumbuhan dibanding bulan sebelumnya

Snapshot digunakan sebagai dasar laporan bulanan dan evaluasi perkembangan sektor pariwisata Desa Santanamekar.

---

## BR-034 Audit Trail

Sistem wajib mencatat setiap perubahan terhadap data penting.

Audit Trail minimal mencatat:

- Jenis aktivitas
- Nama tabel atau modul
- Data sebelum perubahan
- Data setelah perubahan
- Pengguna yang melakukan perubahan
- Waktu perubahan
- Alamat IP (opsional)

Audit Trail diterapkan pada:

- Data Desa
- Destinasi Wisata
- Layer GIS
- Berita
- Galeri
- Pengguna
- Pengaturan Sistem

Audit Trail hanya dapat diakses oleh Administrator.

## BR-035 Destination Operational Status

Setiap destinasi wisata wajib memiliki Status Operasional yang dikelola oleh Administrator.

Status operasional terdiri dari:

- Open
- Limited Access
- Maintenance
- Weather Warning
- Closed

### Penjelasan Status

Open

Destinasi dapat dikunjungi dan menerima registrasi.

---

Limited Access

Destinasi tetap dibuka, tetapi jumlah pengunjung dibatasi sesuai kapasitas yang ditentukan Administrator.

---

Maintenance

Destinasi ditutup sementara karena proses perawatan fasilitas, jalur, atau infrastruktur.

---

Weather Warning

Destinasi ditutup sementara karena kondisi cuaca yang berpotensi membahayakan pengunjung.

---

Closed

Destinasi ditutup sampai batas waktu yang belum ditentukan.

---

### Business Rules

Administrator dapat mengubah Status Operasional kapan saja.

Perubahan status harus langsung diperbarui pada seluruh halaman yang berkaitan, termasuk:

- Homepage
- Tourism Explorer
- Destination Detail
- Interactive GIS
- Command Center

Jika status bukan **Open**, maka:

- Tombol "Daftar Kunjungan" dinonaktifkan.
- QR Code tetap dapat diakses.
- Halaman destinasi tetap dapat dibuka.
- Sistem menampilkan informasi status operasional beserta alasan penutupan.
- Pengunjung tidak dapat mengirim registrasi baru.

Apabila terdapat registrasi Pending saat status berubah menjadi selain Open, registrasi tersebut tetap dapat diproses oleh Tourism Officer sesuai kebijakan operasional.

Riwayat perubahan Status Operasional wajib dicatat pada Audit Trail.

Status Operasional harus ditampilkan menggunakan indikator warna yang konsisten pada seluruh sistem.

- Open → Hijau
- Limited Access → Kuning
- Maintenance → Biru
- Weather Warning → Oranye
- Closed → Merah

## BR-036 Smart Capacity Warning

Sistem secara otomatis memantau kapasitas setiap destinasi berdasarkan jumlah pengunjung yang telah divalidasi.

Apabila kapasitas mencapai batas tertentu, sistem akan menampilkan peringatan secara otomatis.

Kategori kapasitas:

- Normal (0%–70%)
- Ramai (71%–90%)
- Hampir Penuh (91%–99%)
- Penuh (100%)

Status kapasitas ditampilkan pada:

- Homepage
- Tourism Explorer
- Destination Detail
- Dashboard Tourism Officer
- Dashboard Administrator
- Command Center

Jika kapasitas mencapai 100%, maka:

- Tombol "Daftar Kunjungan" dinonaktifkan secara otomatis.
- Registrasi baru tidak dapat dilakukan.
- Destinasi tetap dapat dilihat oleh pengunjung.
- Sistem menampilkan pesan bahwa kapasitas kunjungan telah penuh.

Perubahan status kapasitas harus diperbarui secara realtime melalui Laravel Reverb.