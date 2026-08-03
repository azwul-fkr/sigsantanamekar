# ExploreSantanaMekar

# Controller Specification

---

# Document Information

| Attribute | Value |
|-----------|--------|
| Project | ExploreSantanaMekar |
| Document | Controller Specification |
| Framework | Laravel 13 |
| PHP | 8.3 |
| Version | 1.0 |
| Status | Draft |

---

# 1. Purpose

Dokumen ini mendefinisikan seluruh Controller pada sistem ExploreSantanaMekar.

Controller bertugas sebagai penghubung antara HTTP Request dan Service Layer.

Controller tidak diperbolehkan mengandung Business Logic.

---

# 2. Controller Principles

Seluruh Controller mengikuti prinsip berikut.

- Single Responsibility.
- Thin Controller.
- Business Logic berada pada Service Layer.
- Validation menggunakan Form Request.
- Authorization menggunakan Policy.
- Response konsisten.

---

# 3. Controller Namespace

Controllers/

├── Public/
├── Admin/
└── Officer/

---

# 4. Public Controllers

| Controller | Screen | Responsibility |
|------------|--------|----------------|
| HomeController | SCR-001 | Homepage |
| VillageController | SCR-002 | Profil Desa |
| StatisticsController | SCR-003 | Statistik Desa |
| DestinationController | SCR-004, SCR-005 | Destinasi Wisata |
| GISController | SCR-007 | Peta Interaktif |
| VisitorRegistrationController | SCR-006 | Registrasi Pengunjung |
| NewsController | SCR-001 | Berita |
| GalleryController | SCR-001 | Galeri |
| ContactController | SCR-001 | Kontak |

---

# 5. Administrator Controllers

| Controller | Responsibility |
|------------|----------------|
| DashboardController | Dashboard Administrator |
| VillageController | Kelola Profil Desa |
| HamletController | Kelola Dusun |
| DestinationController | Kelola Destinasi |
| FacilityController | Kelola Fasilitas Desa |
| GISController | Kelola Layer GIS |
| NewsController | Kelola Berita |
| GalleryController | Kelola Galeri |
| UserController | Kelola Pengguna |
| AnalyticsController | Analitik Website |
| ReportController | Laporan |
| SettingController | Konfigurasi Sistem |

---

# 6. Tourism Officer Controllers

| Controller | Responsibility |
|------------|----------------|
| DashboardController | Dashboard Petugas |
| RegistrationController | Validasi Registrasi |
| ReportController | Laporan Bulanan |

---

# 7. Standard Resource Actions

Controller Resource mengikuti standar Laravel.

| Method | Function |
|---------|----------|
| index | Menampilkan daftar data |
| create | Menampilkan form tambah |
| store | Menyimpan data |
| show | Menampilkan detail |
| edit | Menampilkan form ubah |
| update | Memperbarui data |
| destroy | Menghapus data |

Tidak semua Controller wajib memiliki seluruh method. Method disesuaikan dengan kebutuhan bisnis.

---

# 8. Controller Responsibilities

## Public Controller

Boleh.

- Memanggil Service.
- Mengembalikan View.
- Mengembalikan Redirect.

Tidak boleh.

- CRUD Database.
- Business Logic.
- Authorization Role.

---

## Administrator Controller

Boleh.

- Memanggil Service.
- Memanggil Policy.
- Mengembalikan View.
- Mengelola Data.

Tidak boleh.

- Query Database langsung.
- Business Logic.

---

## Tourism Officer Controller

Boleh.

- Memanggil Service.
- Validasi Registrasi.
- Export Laporan.

Tidak boleh.

- Mengubah Master Data.
- Mengubah Pengaturan Sistem.
- Mengakses Menu Administrator.

---

# 9. Controller → Service Mapping

| Controller | Service |
|------------|---------|
| HomeController | HomeService |
| VillageController | VillageService |
| StatisticsController | StatisticsService |
| DestinationController | DestinationService |
| GISController | GISService |
| VisitorRegistrationController | VisitorRegistrationService |
| NewsController | NewsService |
| GalleryController | GalleryService |
| DashboardController | DashboardService |
| HamletController | HamletService |
| FacilityController | FacilityService |
| AnalyticsController | AnalyticsService |
| ReportController | ReportService |
| SettingController | SettingService |
| RegistrationController | VisitorValidationService |

---

# 10. Response Strategy

Public Controller

↓

Blade View

Administrator Controller

↓

Blade View + Redirect

Tourism Officer Controller

↓

Blade View + Redirect

Seluruh Redirect menggunakan Flash Message yang konsisten.

---

# 11. Error Handling

Controller tidak menangani Exception secara langsung.

Exception diteruskan ke:

- Service Layer
- Laravel Exception Handler

---

# 12. Controller Validation Checklist

Pastikan.

- Tidak terdapat Business Logic.
- Tidak terdapat Query Database.
- Menggunakan Form Request.
- Menggunakan Service Layer.
- Menggunakan Policy.
- Mengembalikan Response yang konsisten.
- Mengikuti Routing Specification.
- Mengikuti PRD.
- Mengikuti UI Specification.

---

# End of Controller Specification