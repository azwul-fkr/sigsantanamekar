# ExploreSantanaMekar

# Backend Architecture

---

# Document Information

| Attribute | Value |
|-----------|--------|
| Project | ExploreSantanaMekar |
| Document | Backend Architecture |
| Framework | Laravel 13 |
| PHP | 8.3 |
| Database | MySQL 8+ |
| Version | 1.0 |
| Status | Draft |

---

# 1. Purpose

Dokumen ini mendefinisikan arsitektur backend ExploreSantanaMekar sebagai acuan implementasi menggunakan Laravel 13.

Backend bertanggung jawab terhadap:

- Authentication
- Authorization
- Business Logic
- Data Validation
- Database Transaction
- Realtime Communication
- Reporting
- System Configuration

Seluruh implementasi wajib mengikuti PRD, Database Architecture, dan UI/UX yang telah disepakati.

---

# 2. Architecture Principles

Backend dikembangkan berdasarkan prinsip berikut.

- Modular
- Scalable
- Maintainable
- Secure
- Reusable
- Consistent
- Performance Oriented

Business Logic tidak boleh ditempatkan pada Controller.

Controller hanya bertugas menerima Request dan mengembalikan Response.

---

# 3. Technology Stack

| Component | Technology |
|-----------|------------|
| Framework | Laravel 13 |
| PHP | 8.3 |
| Database | MySQL 8+ |
| Authentication | Laravel Session Authentication |
| Authorization | Laravel Policy & Middleware |
| Queue | Laravel Queue |
| Realtime | Laravel Reverb |
| Cache | Laravel Cache |
| Storage | Laravel Storage |
| File Upload | Laravel Filesystem |
| Validation | Laravel Form Request |
| Logging | Laravel Log |

---

# 4. Backend Modules

Backend dibagi menjadi beberapa modul.

| Module | Description |
|----------|-------------|
| Authentication | Login dan Logout |
| Village | Profil desa dan dusun |
| Tourism | Destinasi wisata |
| Visitor | Registrasi dan validasi pengunjung |
| GIS | Data geografis |
| Content | Berita dan galeri |
| Analytics | Statistik |
| Report | Laporan |
| System | Konfigurasi aplikasi |

Seluruh modul bersifat independen namun saling terintegrasi melalui Service Layer.

---

# 5. Backend Layer

Backend menggunakan pemisahan tanggung jawab.

Request

↓

Route

↓

Middleware

↓

Controller

↓

Form Request Validation

↓

Service

↓

Repository (jika diperlukan)

↓

Model

↓

Database

Controller tidak diperbolehkan mengakses database secara langsung apabila Business Logic lebih dari satu proses.

---

# 6. Folder Structure

app/

├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   ├── Requests/
│
├── Models/
│
├── Services/
│
├── Policies/
│
├── Events/
│
├── Listeners/
│
├── Notifications/
│
└── Providers/

Seluruh Business Logic ditempatkan pada folder Services.

---

# 7. Module Structure

Setiap modul mengikuti pola yang sama.

Authentication

↓

Route

↓

Controller

↓

Request

↓

Service

↓

Model

↓

Policy

Contoh.

Tourism Module

- TourismController
- TourismService
- StoreTourismRequest
- UpdateTourismRequest
- TourismPolicy
- TourismDestination Model

---

# 8. Authentication Flow

Role yang tersedia.

- Administrator
- Tourism Officer

Autentikasi menggunakan Session Authentication Laravel.

Setelah login.

Administrator

↓

Administrator Dashboard

Tourism Officer

↓

Tourism Officer Dashboard

Guest tidak memiliki akses ke Dashboard.

---

# 9. Authorization Strategy

Hak akses menggunakan kombinasi.

- Middleware
- Policy

Middleware digunakan untuk membatasi Role.

Policy digunakan untuk membatasi Action terhadap suatu Resource.

---

# 10. Error Handling

Seluruh error menggunakan format yang konsisten.

Jenis error.

- Validation Error
- Authentication Error
- Authorization Error
- Not Found
- Server Error

Pesan kesalahan menggunakan Bahasa Indonesia yang mudah dipahami.

---

# 11. Database Transaction

Transaction digunakan pada proses berikut.

- Registrasi Pengunjung
- Validasi Pengunjung
- Update Statistik
- Export Laporan

Apabila salah satu proses gagal, seluruh perubahan dibatalkan.

---

# 12. Logging Strategy

Aktivitas berikut wajib dicatat.

- Login
- Logout
- Registrasi Pengunjung
- Validasi Registrasi
- Perubahan Data
- Export Laporan
- Perubahan Pengaturan

Logging mengikuti Activity Log dan Audit Trail yang telah dirancang pada Database Architecture.

---

# 13. File Upload Strategy

File yang diperbolehkan.

- Foto Destinasi
- Foto Galeri
- Logo Website
- Favicon

Penyimpanan menggunakan Laravel Storage.

Nama file dibuat unik untuk menghindari konflik.

---

# 14. Coding Standards

Seluruh implementasi mengikuti standar Laravel.

- PSR-12
- Type Hint
- Return Type
- Dependency Injection
- Constructor Injection

Tidak diperbolehkan menggunakan Business Logic di View.

Tidak diperbolehkan menggunakan Query Database di Blade.

---

# 15. Security Principles

Seluruh Request harus divalidasi.

Password menggunakan Hash Laravel.

CSRF Protection aktif.

Authorization wajib diperiksa sebelum menjalankan Action.

Data sensitif tidak boleh dikirim ke View apabila tidak diperlukan.

---

# 16. Performance Principles

Optimasi backend dilakukan melalui.

- Eager Loading
- Pagination
- Cache
- Queue
- Lazy Loading hanya apabila diperlukan

Tidak diperbolehkan melakukan Query berulang (N+1 Query).

---

# 17. Backend Validation Checklist

Backend dinyatakan memenuhi standar apabila.

- Seluruh modul tersedia.
- Business Logic berada pada Service Layer.
- Authorization menggunakan Policy.
- Validation menggunakan Form Request.
- Logging berjalan.
- Database Transaction diterapkan pada proses penting.
- Tidak terdapat Query di Blade.
- Tidak terdapat Business Logic di Controller.
- Konsisten dengan PRD, Database, dan UI/UX.

---

# End of Backend Architecture