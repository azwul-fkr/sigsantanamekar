# ExploreSantanaMekar

# UI Specification

---

# Document Information

| Attribute | Value |
|-----------|--------|
| Project | ExploreSantanaMekar |
| Document | UI Specification |
| Framework | Laravel 13 |
| Frontend | Blade + Tailwind CSS 4 + Alpine.js |
| Version | 1.0 |
| Status | Draft |

---

# 1. Purpose

UI Specification mendefinisikan struktur setiap halaman pada sistem ExploreSantanaMekar.

Dokumen ini menjadi acuan utama bagi:

- Google Stitch
- Antigravity
- Frontend Development
- UI Testing

Seluruh halaman harus mengikuti Design System, Component Library, dan Layout System.

---

# 2. Screen Inventory

## Public

- Homepage
- Village Profile
- Village Statistics
- Tourism Explorer
- Destination Detail
- Interactive GIS
- News
- News Detail
- Gallery
- Contact

---

## Visitor

- Visitor Registration
- Registration Success

---

## Tourism Officer

- Login
- Dashboard
- Registration Validation
- Monthly Report

---

## Administrator

- Login
- Dashboard
- Village Management
- Hamlet Management
- Tourism Management
- GIS Management
- Facility Management
- News Management
- Gallery Management
- User Management
- Website Analytics
- Monthly Report
- System Settings

---

# 3. UI Specification Format

Seluruh halaman menggunakan format yang sama.

- Purpose
- User
- Layout
- Components
- Actions
- Validation
- Responsive Behaviour

---

# SCR-001 Homepage

## Purpose

Menjadi halaman utama ExploreSantanaMekar.

Menampilkan informasi penting desa dan wisata.

---

## User

Guest

---

## Layout

Public Layout

---

## Components

- Transparent Navbar
- Hero Banner
- Village Introduction
- Quick Statistics
- Featured Destinations
- Interactive Map Preview
- Latest News
- Gallery Preview
- CTA Section
- Footer

---

## Main Actions

- Jelajahi Wisata
- Lihat Peta
- Buka Detail Destinasi
- Baca Berita

---

## Responsive Behaviour

Desktop

Hero Full Width

3 Featured Destination

4 KPI Card

Tablet

2 Destination Card

2 KPI Card

Mobile

1 Destination Card

1 KPI Card

Vertical Layout

---

# SCR-002 Village Profile

## Purpose

Menampilkan profil lengkap Desa Santanamekar.

---

## User

Guest

---

## Layout

Public Layout

---

## Components

- Header Image
- Village Information
- Vision Mission
- Geographic Information
- Administrative Information
- CTA

---

## Main Actions

- Lihat Peta
- Jelajahi Wisata

---

## Responsive Behaviour

Mengikuti Layout System.

---

# SCR-003 Village Statistics

## Purpose

Menampilkan statistik desa.

---

## Components

- KPI Card
- Population Chart
- Hamlet Chart
- Education Chart
- Religious Facilities
- Health Facilities

---

## Chart

Menggunakan ApexCharts.

---

## Responsive Behaviour

Chart menjadi Full Width pada Mobile.

---

# SCR-004 Tourism Explorer

## Purpose

Menampilkan seluruh destinasi wisata.

---

## Components

- Hero
- Search
- Filter
- Destination Grid
- Pagination

---

## Filter

- Nama
- Status Operasional

---

## Card Information

- Foto
- Nama
- Lokasi
- Visitor Counter
- Status
- Detail Button

---

## Main Actions

- Detail Destinasi
- Registrasi

---

# SCR-005 Destination Detail

## Purpose

Menampilkan informasi lengkap destinasi wisata.

---

## Components

- Hero Image
- Gallery
- Description
- Facilities
- Interactive Map
- Live Visitor Counter
- Registration Button

---

## Main Actions

- Registrasi
- Buka Google Maps
- Lihat Galeri

---

# SCR-006 Visitor Registration

## Purpose

Form registrasi pengunjung.

---

## Components

- Destination Summary
- Registration Form
- Confirmation
- Success Message

---

## Form

- Nama
- Nomor Telepon
- Asal Pengunjung
- Jenis Kelamin
- Kelompok Usia
- Jumlah Tiket
- Kendaraan
- Tanggal Kunjungan

---

## Main Actions

- Kirim Registrasi

---

# SCR-007 Interactive GIS

## Purpose

Menampilkan peta interaktif Desa Santanamekar.

---

## Components

- Leaflet Map
- Layer Control
- Legend
- Marker
- Popup

---

## Marker

- Curug
- Dusun
- Fasilitas Desa

---

## Main Actions

- Zoom
- Cari Destinasi
- Buka Detail

---

# SCR-008 Tourism Officer Dashboard

## Components

- Sidebar
- Topbar
- KPI
- Pending Registration
- Visitor Chart
- Recent Validation

---

## Main Actions

- Validasi Registrasi
- Export Laporan

---

# SCR-009 Administrator Dashboard

## Components

- Sidebar
- Topbar
- KPI
- Analytics
- Village Summary
- Tourism Summary
- Website Analytics
- Activity Log

---

## Main Actions

- Kelola Data
- Export
- Monitoring

---

# SCR-010 Login

## Purpose

Autentikasi Administrator dan Tourism Officer.

---

## Components

- Logo
- Login Form
- Remember Me
- Forgot Password (opsional)

---

## Main Actions

- Login