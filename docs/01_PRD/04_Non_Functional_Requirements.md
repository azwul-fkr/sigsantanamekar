# ExploreSantanaMekar

# Software Requirements Specification (SRS)

# Phase 4 — Non Functional Requirements

---

# Document Information

| Attribute | Value |
|-----------|--------|
| Project | ExploreSantanaMekar |
| Document | Non Functional Requirements |
| Framework | Laravel 13 |
| PHP | 8.3 |
| Database | MySQL 8+ |
| Version | 1.0 |
| Status | Draft |

---

# 1. Purpose

Dokumen ini mendefinisikan kebutuhan non-fungsional yang harus dipenuhi oleh sistem ExploreSantanaMekar.

Kebutuhan non-fungsional menjadi standar kualitas sistem yang mencakup performa, keamanan, ketersediaan, skalabilitas, kompatibilitas, dan kemudahan pemeliharaan.

---

# 2. Performance Requirements

## NFR-001 Response Time

- Halaman publik dimuat maksimal 3 detik pada koneksi normal.
- Dashboard dimuat maksimal 5 detik.
- Permintaan API rata-rata selesai kurang dari 500 ms.

---

## NFR-002 Concurrent Users

Sistem harus mampu melayani minimal:

- 200 pengguna aktif secara bersamaan.
- 50 registrasi wisata dalam waktu yang hampir bersamaan.

---

## NFR-003 Realtime Update

Dashboard realtime menggunakan Laravel Reverb.

Target pembaruan:

- Maksimal 3 detik setelah registrasi divalidasi.

---

## NFR-004 Optimization

Sistem wajib menggunakan:

- Eager Loading
- Pagination
- Lazy Loading untuk gambar
- Cache untuk data yang jarang berubah

---

# 3. Security Requirements

## NFR-005 Authentication

- Menggunakan Laravel Breeze.
- Password disimpan menggunakan Hash.
- Session terenkripsi.

---

## NFR-006 Authorization

Hak akses menggunakan Role Based Access Control (RBAC).

Role:

- Administrator
- Tourism Officer

---

## NFR-007 Input Validation

Seluruh input wajib divalidasi pada:

- Client Side
- Server Side

---

## NFR-008 Data Protection

Data pengunjung hanya digunakan untuk kebutuhan operasional wisata.

Nomor telepon dan data pribadi tidak ditampilkan pada halaman publik.

---

## NFR-009 Activity Log

Sistem mencatat aktivitas berikut:

- Login
- Logout
- Registrasi
- Validasi
- Perubahan data
- Penghapusan data

---

# 4. Availability Requirements

## NFR-010 Uptime

Target ketersediaan sistem:

Minimal 99%.

---

## NFR-011 Backup

Backup database dilakukan:

- Harian
- Mingguan
- Bulanan

Backup disimpan di lokasi yang berbeda dengan server utama.

---

# 5. Scalability Requirements

Sistem dirancang agar dapat mendukung:

- Penambahan destinasi wisata.
- Penambahan modul.
- Penambahan desa lain di masa depan.
- Peningkatan jumlah pengguna tanpa perubahan arsitektur utama.

---

# 6. Compatibility Requirements

Sistem mendukung browser:

- Google Chrome
- Microsoft Edge
- Mozilla Firefox
- Safari

Versi dua tahun terakhir.

---

# 7. Responsive Requirements

Website harus optimal pada:

- Desktop
- Laptop
- Tablet
- Smartphone

Minimal lebar layar:

320 px.

---

# 8. Accessibility Requirements

Mengikuti prinsip WCAG 2.1 Level AA.

Minimal meliputi:

- Kontras warna yang memadai.
- Navigasi menggunakan keyboard.
- Alt text pada gambar.
- Label pada seluruh form.
- Fokus elemen yang jelas.

---

# 9. GIS Requirements

Peta menggunakan:

- Leaflet.js
- OpenStreetMap

Seluruh marker harus memiliki koordinat valid.

---

# 10. Reliability Requirements

Sistem harus tetap berjalan apabila:

- Salah satu destinasi tidak memiliki data.
- Tidak terdapat berita.
- Tidak terdapat galeri.

Gunakan Empty State yang informatif.

---

# 11. Maintainability Requirements

Kode mengikuti standar Laravel.

Business Logic dipisahkan ke dalam Service Layer.

Konfigurasi menggunakan Environment Variable.

Seluruh kode mengikuti PSR-12.

---

# 12. Monitoring Requirements

Sistem harus mampu memantau:

- Error aplikasi.
- Aktivitas login.
- Aktivitas validasi.
- Aktivitas ekspor laporan.
- Performa server.

---

# 13. Reporting Requirements

Sistem mendukung ekspor:

- PDF
- Excel (.xlsx)
- CSV

Laporan yang tersedia:

- Pengunjung Wisata
- Pengunjung Website
- Statistik Destinasi
- Statistik Desa

---

# 14. Browser Storage

Sistem hanya menggunakan browser storage untuk:

- Preferensi tampilan.
- Tema antarmuka.
- Session yang diizinkan oleh Laravel.

Data sensitif tidak boleh disimpan pada Local Storage.

---

# 15. Code Quality Requirements

Standar pengembangan:

- PSR-12 Coding Standard.
- Laravel Pint.
- Form Request Validation.
- Resource Controller.
- Service Layer Pattern.
- Repository Pattern.

---

# 16. UI Quality Requirements

Seluruh halaman wajib:

- Konsisten dengan Design Context.
- Menggunakan komponen yang seragam.
- Memiliki Loading State.
- Memiliki Empty State.
- Memiliki Error State.

---

# 17. Success Criteria

Sistem dinyatakan memenuhi kebutuhan non-fungsional apabila:

- Lighthouse Performance ≥ 90.
- Lighthouse Accessibility ≥ 90.
- Lighthouse Best Practices ≥ 90.
- Lighthouse SEO ≥ 90.
- Response time sesuai target.
- Realtime update maksimal 3 detik.
- Ekspor laporan berjalan tanpa kehilangan data.
- Website responsif pada seluruh perangkat.
- Tidak ditemukan celah keamanan kritis pada pengujian internal.

---
