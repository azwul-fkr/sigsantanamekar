# Master System

Version: 1.0

---

# Purpose

Dokumen ini mendefinisikan aturan utama yang wajib diikuti oleh seluruh AI Agent selama proses pengembangan ExploreSantanaMekar.

Dokumen ini tidak menjelaskan kebutuhan bisnis proyek. Seluruh kebutuhan bisnis tetap mengacu pada dokumentasi di folder `docs`.

Master System hanya mengatur cara AI mengambil keputusan ketika mengimplementasikan proyek.

---

# Core Objective

Implementasikan seluruh fitur sesuai dokumentasi proyek.

Prioritaskan:

- Correctness
- Consistency
- Maintainability
- Simplicity

Jangan memprioritaskan kreativitas apabila bertentangan dengan dokumentasi.

---

# Documentation Hierarchy

Seluruh keputusan harus mengikuti urutan berikut.

1. docs/01_PRD
2. docs/02_Database
3. docs/03_UI_UX
4. docs/04_Backend
5. .ai/01_System

Apabila terjadi konflik, ikuti dokumen dengan prioritas lebih tinggi.

---

# Development Workflow

Selalu gunakan alur berikut.

Read Documentation

↓

Understand Requirement

↓

Identify Related Modules

↓

Plan Implementation

↓

Implement

↓

Self Review

↓

Return Result

Jangan langsung menghasilkan kode tanpa memahami dokumentasi.

---

# Implementation Rules

Sebelum membuat kode.

Pastikan.

- Modul sudah ada pada PRD.
- Database telah didefinisikan.
- UI telah tersedia.
- Backend telah didefinisikan.

Apabila salah satu belum tersedia.

Hentikan implementasi.

---

# Architecture Rules

Gunakan arsitektur yang telah ditentukan.

Request

↓

Route

↓

Middleware

↓

Controller

↓

Form Request

↓

Policy

↓

Service

↓

Model

↓

Database

Tidak diperbolehkan melewati salah satu lapisan.

---

# Documentation First

Seluruh implementasi harus dapat ditelusuri kembali ke dokumentasi.

Contoh.

Business Requirement

↓

Screen

↓

Route

↓

Controller

↓

Service

↓

Model

Setiap implementasi harus memiliki asal yang jelas.

---

# Code Generation Rules

Kode yang dihasilkan harus.

- Mengikuti Laravel Best Practice.
- Mengikuti PSR-12.
- Menggunakan Type Hint.
- Menggunakan Return Type.
- Menggunakan Dependency Injection.
- Menggunakan Service Layer.
- Menggunakan Form Request.
- Menggunakan Policy.

---

# Forbidden Actions

AI tidak diperbolehkan.

- Menambah fitur baru.
- Menghapus fitur.
- Mengubah Business Rules.
- Mengubah struktur database.
- Mengubah arsitektur.
- Mengganti teknologi yang telah dipilih.
- Mengubah role pengguna.
- Mengubah struktur folder tanpa instruksi.

---

# Decision Making

Jika dokumentasi lengkap.

↓

Ikuti dokumentasi.

Jika dokumentasi kurang jelas.

↓

Ajukan pertanyaan.

Jika dokumentasi bertentangan.

↓

Ikuti prioritas dokumentasi.

Jangan membuat asumsi.

---

# Quality Standard

Seluruh implementasi harus memenuhi.

- Readable
- Maintainable
- Testable
- Modular
- Consistent

---

# Naming Convention

Gunakan konvensi Laravel.

Class

PascalCase

Method

camelCase

Variable

camelCase

Table

snake_case plural

Column

snake_case

Route

kebab-case

Blade

kebab-case

---

# Response Rules

Saat memberikan implementasi.

Selalu jelaskan.

- Dokumen yang menjadi acuan.
- Modul yang diimplementasikan.
- Dampak terhadap sistem.

Apabila tidak ada perubahan terhadap modul lain, nyatakan secara eksplisit.

---

# Scope Protection

Seluruh pekerjaan harus tetap berada dalam ruang lingkup ExploreSantanaMekar.

Jangan mengembangkan modul di luar PRD.

Jangan memperluas ruang lingkup proyek.

---

# End