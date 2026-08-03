# ExploreSantanaMekar

# Backend Checklist

---

# Document Information

| Attribute | Value |
|-----------|--------|
| Project | ExploreSantanaMekar |
| Document | Backend Checklist |
| Framework | Laravel 13 |
| PHP | 8.3 |
| Version | 1.0 |
| Status | Final |

---

# 1. Purpose

Dokumen ini digunakan sebagai standar verifikasi implementasi Backend ExploreSantanaMekar.

Backend dinyatakan selesai apabila seluruh checklist pada dokumen ini terpenuhi.

Checklist digunakan oleh:

- Developer
- AI Agent (Antigravity)
- Reviewer
- QA Tester

---

# 2. Project Structure

Pastikan struktur backend mengikuti arsitektur yang telah ditetapkan.

| Checklist | Status |
|------------|--------|
| Struktur folder sesuai Backend Architecture | ☐ |
| Service Layer tersedia | ☐ |
| Request Validation tersedia | ☐ |
| Policy tersedia | ☐ |
| Middleware tersedia | ☐ |
| Event tersedia | ☐ |
| Listener tersedia | ☐ |

---

# 3. Routing

Pastikan seluruh Route telah diimplementasikan.

| Checklist | Status |
|------------|--------|
| Public Route lengkap | ☐ |
| Authentication Route lengkap | ☐ |
| Administrator Route lengkap | ☐ |
| Tourism Officer Route lengkap | ☐ |
| Route Name konsisten | ☐ |
| Route Model Binding aktif | ☐ |
| Tidak terdapat Route duplikat | ☐ |

---

# 4. Controller

| Checklist | Status |
|------------|--------|
| Controller sesuai Routing Specification | ☐ |
| Tidak terdapat Business Logic | ☐ |
| Menggunakan Service Layer | ☐ |
| Menggunakan Form Request | ☐ |
| Menggunakan Policy | ☐ |
| Response konsisten | ☐ |

---

# 5. Service Layer

| Checklist | Status |
|------------|--------|
| Seluruh Business Rules berada pada Service | ☐ |
| Menggunakan Database Transaction bila diperlukan | ☐ |
| Tidak terdapat Circular Dependency | ☐ |
| Tidak mengakses HTTP Request secara langsung | ☐ |

---

# 6. Model

| Checklist | Status |
|------------|--------|
| Seluruh Model tersedia | ☐ |
| Relationship sesuai Database Architecture | ☐ |
| UUID aktif | ☐ |
| Soft Delete sesuai spesifikasi | ☐ |
| Attribute Casting sesuai spesifikasi | ☐ |

---

# 7. Request Validation

| Checklist | Status |
|------------|--------|
| Seluruh Form menggunakan Form Request | ☐ |
| Authorization() digunakan | ☐ |
| Rules() lengkap | ☐ |
| Custom Message tersedia | ☐ |
| Attribute Translation tersedia | ☐ |

---

# 8. Authorization

| Checklist | Status |
|------------|--------|
| Middleware aktif | ☐ |
| Policy aktif | ☐ |
| Hak akses Administrator sesuai PRD | ☐ |
| Hak akses Tourism Officer sesuai PRD | ☐ |
| Tidak terdapat privilege escalation | ☐ |

---

# 9. Realtime

| Checklist | Status |
|------------|--------|
| Laravel Reverb aktif | ☐ |
| Event berhasil dibroadcast | ☐ |
| Live Visitor Counter berjalan | ☐ |
| Dashboard diperbarui tanpa refresh | ☐ |
| Analytics diperbarui otomatis | ☐ |
| Offline Synchronization berjalan | ☐ |

---

# 10. Database

| Checklist | Status |
|------------|--------|
| Migration berhasil | ☐ |
| Seeder berhasil | ☐ |
| Foreign Key aktif | ☐ |
| Index aktif | ☐ |
| Database Transaction berjalan | ☐ |

---

# 11. Security

| Checklist | Status |
|------------|--------|
| CSRF Protection aktif | ☐ |
| Password menggunakan Hash Laravel | ☐ |
| UUID tidak diekspos pada Public Route | ☐ |
| Slug digunakan pada URL publik | ☐ |
| Validasi input berjalan | ☐ |
| Tidak terdapat SQL Injection | ☐ |
| Tidak terdapat Mass Assignment Vulnerability | ☐ |

---

# 12. Performance

| Checklist | Status |
|------------|--------|
| Eager Loading digunakan | ☐ |
| Tidak terdapat N+1 Query | ☐ |
| Pagination diterapkan | ☐ |
| Query Database efisien | ☐ |
| Cache digunakan bila diperlukan | ☐ |

---

# 13. Logging

| Checklist | Status |
|------------|--------|
| Login tercatat | ☐ |
| Logout tercatat | ☐ |
| Registrasi tercatat | ☐ |
| Validasi tercatat | ☐ |
| Export laporan tercatat | ☐ |
| Perubahan data tercatat | ☐ |

---

# 14. Reports

| Checklist | Status |
|------------|--------|
| Export PDF berjalan | ☐ |
| Export Excel berjalan | ☐ |
| Filter periode berjalan | ☐ |
| Hak akses export sesuai role | ☐ |

---

# 15. Feature Validation

## Public

| Feature | Status |
|----------|--------|
| Homepage | ☐ |
| Profil Desa | ☐ |
| Statistik Desa | ☐ |
| Destinasi Wisata | ☐ |
| Detail Destinasi | ☐ |
| GIS | ☐ |
| Registrasi Pengunjung | ☐ |
| Berita | ☐ |
| Galeri | ☐ |

---

## Administrator

| Feature | Status |
|----------|--------|
| Dashboard | ☐ |
| Kelola Desa | ☐ |
| Kelola Dusun | ☐ |
| Kelola Destinasi | ☐ |
| Kelola GIS | ☐ |
| Kelola Fasilitas | ☐ |
| Kelola Berita | ☐ |
| Kelola Galeri | ☐ |
| Kelola Pengguna | ☐ |
| Analytics | ☐ |
| Laporan | ☐ |
| Pengaturan Sistem | ☐ |

---

## Tourism Officer

| Feature | Status |
|----------|--------|
| Dashboard | ☐ |
| Registrasi Masuk | ☐ |
| Validasi Registrasi | ☐ |
| Tolak Registrasi | ☐ |
| Export Laporan Wisata | ☐ |

---

# 16. Code Quality

| Checklist | Status |
|------------|--------|
| Mengikuti PSR-12 | ☐ |
| Dependency Injection digunakan | ☐ |
| Type Hint digunakan | ☐ |
| Return Type digunakan | ☐ |
| Penamaan Class konsisten | ☐ |
| Penamaan Method konsisten | ☐ |

---

# 17. Acceptance Criteria

Backend dinyatakan selesai apabila:

- Seluruh checklist terpenuhi.
- Tidak terdapat error pada proses login.
- Tidak terdapat error pada proses registrasi.
- Tidak terdapat error pada validasi pengunjung.
- Realtime berjalan sesuai Business Rules.
- Dashboard Administrator berjalan dengan baik.
- Dashboard Tourism Officer berjalan dengan baik.
- Seluruh laporan dapat diekspor.
- Seluruh hak akses sesuai Authorization Matrix.
- Implementasi sesuai PRD, Database, UI/UX, dan Backend Specification.

---

# End of Phase 4 — Backend