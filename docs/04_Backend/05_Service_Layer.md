# ExploreSantanaMekar

# Service Layer

---

# Document Information

| Attribute | Value |
|-----------|--------|
| Project | ExploreSantanaMekar |
| Document | Service Layer |
| Framework | Laravel 13 |
| PHP | 8.3 |
| Version | 1.0 |
| Status | Draft |

---

# 1. Purpose

Service Layer merupakan pusat Business Logic pada sistem ExploreSantanaMekar.

Seluruh aturan bisnis yang telah didefinisikan pada PRD diimplementasikan pada layer ini.

Controller tidak diperbolehkan menjalankan Business Logic secara langsung.

---

# 2. Service Principles

Seluruh Service mengikuti prinsip berikut.

- Single Responsibility.
- Business Logic Only.
- Tidak menangani HTTP Request.
- Tidak menghasilkan View.
- Menggunakan Database Transaction apabila melibatkan lebih dari satu proses.
- Mengembalikan hasil yang dapat digunakan oleh Controller.

---

# 3. Service Structure

app/

└── Services/

    ├── Authentication/
    ├── Village/
    ├── Tourism/
    ├── Visitor/
    ├── GIS/
    ├── Content/
    ├── Analytics/
    ├── Report/
    └── System/

---

# 4. Authentication Module

## AuthenticationService

Responsibility

- Login
- Logout
- Session Management

Business Rules

- Hanya Administrator dan Tourism Officer yang dapat login.
- Redirect berdasarkan Role.

---

# 5. Village Module

## VillageService

Responsibility

- Mengambil profil desa.
- Memperbarui profil desa.

Business Rules

- Hanya Administrator.
- Selalu hanya terdapat satu profil desa.

---

## HamletService

Responsibility

- CRUD Dusun.

Business Rules

- Tidak boleh membuat nama dusun yang sama.
- Seluruh dusun harus berada pada Desa Santanamekar.

---

# 6. Tourism Module

## DestinationService

Responsibility

- CRUD Destinasi.
- Publish Destinasi.
- Archive Destinasi.

Business Rules

- Slug harus unik.
- Curug Batu Blek dapat ditandai sebagai destinasi unggulan.
- Status operasional mengikuti data Administrator.

---

## DestinationGalleryService

Responsibility

- Upload Foto.
- Hapus Foto.
- Atur Foto Utama.

Business Rules

- Minimal satu foto aktif untuk destinasi yang dipublikasikan.

---

# 7. Visitor Module

## VisitorRegistrationService

Responsibility

- Membuat registrasi pengunjung.
- Menyimpan data registrasi.

Business Rules

- Registrasi hanya melalui QR Code atau URL destinasi.
- Status awal adalah Pending.
- Belum dihitung sebagai pengunjung hingga divalidasi.
- Registrasi harus terkait dengan satu destinasi wisata.

---

## VisitorValidationService

Responsibility

- Validasi registrasi.
- Menolak registrasi.
- Mengubah status registrasi.

Business Rules

- Hanya Tourism Officer.
- Validasi dilakukan satu kali.
- Registrasi yang telah divalidasi tidak dapat divalidasi ulang.
- Saat status menjadi Approved, sistem memperbarui statistik pengunjung secara realtime.

---

# 8. GIS Module

## GISService

Responsibility

- Mengelola data geografis.
- Mengelola layer peta.

Business Rules

- Titik koordinat harus valid.
- Layer tidak boleh duplikat.

---

# 9. Content Module

## NewsService

Responsibility

- CRUD Berita.

Business Rules

- Slug unik.
- Hanya berita Published yang tampil pada halaman publik.

---

## GalleryService

Responsibility

- CRUD Galeri.

Business Rules

- File gambar harus valid.
- Gambar mengikuti standar ukuran sistem.

---

# 10. Analytics Module

## AnalyticsService

Responsibility

- Menghasilkan statistik dashboard.
- Menghitung statistik website.
- Menghasilkan grafik.

Business Rules

- Statistik selalu berdasarkan data terbaru.
- Statistik pengunjung hanya menghitung registrasi yang telah disetujui.

---

# 11. Report Module

## ReportService

Responsibility

- Membuat laporan.
- Export PDF.
- Export Excel.

Business Rules

- Data mengikuti filter periode.
- Administrator dapat melihat seluruh laporan.
- Tourism Officer hanya melihat laporan wisata.

---

# 12. System Module

## SettingService

Responsibility

- Mengelola konfigurasi website.

Business Rules

- Hanya Administrator.
- Perubahan langsung diterapkan pada sistem.

---

# 13. Database Transaction Strategy

Transaction wajib digunakan pada proses berikut.

- Registrasi Pengunjung.
- Validasi Registrasi.
- Publish Destinasi.
- Export Laporan.
- Perubahan Pengaturan.

Apabila salah satu proses gagal, seluruh perubahan dibatalkan.

---

# 14. Service Dependency Rules

Service boleh memanggil Service lain apabila diperlukan.

Contoh.

VisitorValidationService

↓

AnalyticsService

↓

ReportService

Namun tidak boleh terjadi Circular Dependency.

---

# 15. Business Rule Mapping

| Business Rule | Service |
|---------------|---------|
| BR-001 | AuthenticationService |
| BR-002 | VillageService |
| BR-003 | HamletService |
| BR-004 | DestinationService |
| BR-005 | DestinationGalleryService |
| BR-006 | VisitorRegistrationService |
| BR-007 | VisitorValidationService |
| BR-008 | GISService |
| BR-009 | NewsService |
| BR-010 | GalleryService |
| BR-011 | AnalyticsService |
| BR-012 | ReportService |
| BR-013 | SettingService |

Catatan: Seluruh BR yang telah didefinisikan pada PRD dipetakan ke Service terkait. Satu Service dapat mengimplementasikan lebih dari satu Business Rule.

---

# 16. Service Validation Checklist

Pastikan.

- Tidak terdapat HTTP Request.
- Tidak terdapat Blade Response.
- Tidak terdapat Redirect.
- Seluruh Business Logic berada di Service.
- Menggunakan Database Transaction apabila diperlukan.
- Mengikuti Business Rules.
- Mengikuti Database Architecture.
- Mengikuti Controller Specification.
- Tidak terdapat Circular Dependency.

---

# End of Service Layer