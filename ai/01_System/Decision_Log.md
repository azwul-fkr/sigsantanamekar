# Decision Log

Version: 1.0

---

# Purpose

Dokumen ini mencatat seluruh keputusan arsitektur yang telah disepakati selama pengembangan ExploreSantanaMekar.

Seluruh AI Agent wajib mengikuti keputusan pada dokumen ini.

Keputusan pada dokumen ini hanya dapat diubah apabila terdapat perubahan resmi pada dokumentasi proyek.

---

# ADR-001

Title

Documentation First

Status

Accepted

Decision

Seluruh implementasi harus mengacu pada dokumentasi proyek.

Reason

Menjaga konsistensi implementasi.

---

# ADR-002

Title

Single Source of Truth

Status

Accepted

Decision

Dokumen pada folder docs menjadi sumber kebenaran utama.

Priority

1. PRD

2. Database

3. UI/UX

4. Backend

---

# ADR-003

Title

Framework

Status

Accepted

Decision

Menggunakan Laravel 13.

Tidak diperbolehkan mengganti framework.

---

# ADR-004

Title

PHP Version

Status

Accepted

Decision

Menggunakan PHP 8.3.

---

# ADR-005

Title

Database

Status

Accepted

Decision

Menggunakan MySQL 8+.

---

# ADR-006

Title

Authentication

Status

Accepted

Decision

Menggunakan Laravel Session Authentication.

---

# ADR-007

Title

Authorization

Status

Accepted

Decision

Menggunakan Middleware dan Policy.

---

# ADR-008

Title

Business Logic

Status

Accepted

Decision

Seluruh Business Logic berada pada Service Layer.

Controller tidak diperbolehkan menjalankan Business Logic.

---

# ADR-009

Title

Validation

Status

Accepted

Decision

Menggunakan Laravel Form Request.

---

# ADR-010

Title

Primary Key

Status

Accepted

Decision

Seluruh tabel utama menggunakan UUID.

---

# ADR-011

Title

Public URL

Status

Accepted

Decision

Seluruh URL publik menggunakan Slug.

UUID tidak boleh diekspos.

---

# ADR-012

Title

Frontend

Status

Accepted

Decision

Menggunakan Blade.

Tailwind CSS 4.

Alpine.js.

---

# ADR-013

Title

Realtime

Status

Accepted

Decision

Menggunakan Laravel Reverb.

---

# ADR-014

Title

GIS

Status

Accepted

Decision

Menggunakan Leaflet.

---

# ADR-015

Title

Charts

Status

Accepted

Decision

Menggunakan ApexCharts.

---

# ADR-016

Title

System Roles

Status

Accepted

Decision

Role sistem hanya.

- Administrator

- Tourism Officer

Guest bukan role internal.

---

# ADR-017

Title

Visitor Counter

Status

Accepted

Decision

Counter bertambah setelah registrasi divalidasi.

Bukan setelah registrasi dibuat.

---

# ADR-018

Title

QR Code

Status

Accepted

Decision

Satu destinasi memiliki satu QR Code.

QR Code mengarah ke URL publik berbasis slug.

---

# ADR-019

Title

Offline Registration

Status

Accepted

Decision

Registrasi tetap dapat dilakukan ketika perangkat petugas kehilangan koneksi.

Sinkronisasi dilakukan setelah koneksi kembali.

---

# ADR-020

Title

Development Style

Status

Accepted

Decision

Menggunakan Documentation Driven Development.

Implementasi mengikuti dokumentasi.

---

# ADR-021

Title

Coding Style

Status

Accepted

Decision

Mengikuti Laravel Best Practice.

PSR-12.

SOLID.

DRY.

KISS.

---

# ADR-022

Title

AI Operating System

Status

Accepted

Decision

Folder .ai merupakan pusat instruksi AI.

Folder docs merupakan pusat dokumentasi proyek.

Keduanya memiliki tanggung jawab yang berbeda.

---

# ADR-023

Title

AI Scope

Status

Accepted

Decision

AI tidak diperbolehkan menambah fitur.

AI tidak diperbolehkan mengubah Business Rules.

AI tidak diperbolehkan mengubah Database Architecture.

AI hanya mengimplementasikan dokumentasi resmi.

---

# End