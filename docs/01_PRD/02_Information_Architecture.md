# ExploreSantanaMekar

# Product Requirement Document (PRD)

# Phase 2 — Information Architecture

---

# Document Information

| Item | Value |
|------|-------|
| Document Name | Information Architecture |
| Project | ExploreSantanaMekar |
| Product Type | Smart Tourism Geographic Information System (STGIS) |
| Framework | Laravel 13 |
| PHP Version | 8.3 |
| Database | MySQL 8+ |
| Version | 1.0 |
| Status | Draft |
| Author | Software Architecture Team |
| Last Updated | 29 Juli 2026 |

---

# Revision History

| Version | Date | Description | Author |
|----------|------|-------------|--------|
| 1.0 | 29 Juli 2026 | Initial Information Architecture Document | Software Architecture Team |

---

# Table of Contents

1. Purpose
2. Scope
3. Information Architecture Principles
4. Design Philosophy
5. Application Ecosystem
6. Core Product Modules
7. Complete Sitemap
8. Navigation System
9. Screen Inventory
10. Feature Mapping
11. Permission Matrix
12. User Journey
13. Navigation Rules
14. Acceptance Criteria
15. Future Scalability

---

# 1. Purpose

Dokumen Information Architecture merupakan acuan utama dalam menyusun struktur informasi, hubungan antar halaman, navigasi, serta pembagian modul pada sistem ExploreSantanaMekar.

Dokumen ini memastikan bahwa seluruh informasi pada aplikasi tersusun secara logis, konsisten, mudah dipahami oleh pengguna, dan mudah diimplementasikan oleh tim pengembang maupun AI Agent.

Information Architecture menjadi dasar penyusunan:

- UI/UX Design
- Wireframe
- Google Stitch Prompt
- Frontend Development
- Backend Development
- Database Design
- API Design
- User Flow
- Testing

Tidak ada implementasi halaman yang boleh dibuat tanpa mengacu pada dokumen ini.

---

# 2. Scope

Dokumen ini mencakup seluruh struktur aplikasi ExploreSantanaMekar yang terdiri dari area publik, area petugas wisata, dan area administrator.

Dokumen tidak membahas implementasi teknis, database, maupun desain visual secara rinci.

Fokus utama dokumen adalah penyusunan informasi, struktur navigasi, hubungan antar halaman, serta pengalaman pengguna dalam menjelajahi aplikasi.

---

# 3. Information Architecture Principles

Seluruh struktur aplikasi harus mengikuti prinsip berikut.

## 3.1 Simplicity

Pengguna harus dapat memahami struktur website tanpa perlu mempelajari cara penggunaannya.

Setiap menu memiliki tujuan yang jelas dan tidak membingungkan.

---

## 3.2 Discoverability

Informasi penting harus mudah ditemukan.

Pengguna tidak boleh membutuhkan lebih dari tiga kali klik untuk mencapai informasi utama.

---

## 3.3 Consistency

Seluruh halaman harus menggunakan pola navigasi, penamaan, dan tata letak yang konsisten.

Komponen yang sama harus memiliki perilaku yang sama di seluruh sistem.

---

## 3.4 Progressive Disclosure

Informasi ditampilkan secara bertahap.

Homepage hanya menampilkan ringkasan.

Halaman detail menampilkan informasi yang lebih lengkap.

Pengguna tidak boleh langsung dibebani informasi yang terlalu banyak.

---

## 3.5 GIS First

Karena ExploreSantanaMekar merupakan Smart Tourism Geographic Information System, maka seluruh informasi yang berkaitan dengan wisata harus memiliki keterkaitan dengan lokasi geografis.

Setiap destinasi wisata wajib memiliki koordinat geografis yang valid.

---

## 3.6 Data Driven

Seluruh statistik yang ditampilkan berasal dari data aktual yang tersimpan pada database.

Tidak diperbolehkan menggunakan data statis untuk dashboard analitik.

---

## 3.7 Mobile First

Seluruh struktur informasi harus tetap mudah dipahami pada perangkat mobile.

Navigasi tidak boleh bergantung pada ukuran layar desktop.

---

## 3.8 Accessibility

Website harus dapat digunakan oleh seluruh kelompok pengguna.

Informasi penting tidak boleh hanya disampaikan melalui warna.

Navigasi harus mendukung keyboard dan screen reader.

---

# 4. Design Philosophy

Information Architecture pada ExploreSantanaMekar dibangun menggunakan pendekatan "Explore Before Register".

Artinya, pengguna tidak langsung diarahkan untuk mengisi formulir.

Urutan pengalaman pengguna adalah:

Discover

↓

Explore

↓

Understand

↓

Trust

↓

Register

↓

Visit

↓

Experience

↓

Return

Pendekatan ini bertujuan membangun kepercayaan pengguna terhadap destinasi wisata sebelum melakukan registrasi.

Website tidak boleh terasa seperti formulir online.

Website harus terasa seperti platform eksplorasi wisata.

---

# 5. Application Ecosystem

ExploreSantanaMekar terdiri dari enam ekosistem utama.

```

                           ExploreSantanaMekar

                                   │

    ┌──────────────┬──────────────┬──────────────┬──────────────┐

    │              │              │              │

Public Portal   Smart Tourism     GIS        Analytics

    │              │              │              │

    └──────────────┴──────────────┴──────────────┘

                   │

          Visitor Management

                   │

         Administration System

```

Setiap ekosistem saling terintegrasi namun memiliki fungsi yang berbeda.

---

## 5.1 Public Portal

Merupakan wajah utama sistem.

Berfungsi sebagai media informasi resmi Desa Santanamekar.

Modul ini berisi:

- Homepage
- Profil Desa
- Statistik Desa
- Berita
- Galeri
- Kontak

---

## 5.2 Smart Tourism

Merupakan pusat informasi destinasi wisata.

Modul ini menjadi daya tarik utama aplikasi.

Berisi:

- Tourism Explorer
- Detail Destinasi
- QR Registration
- Live Visitor Counter
- Weather Information
- Tourism Facilities

---

## 5.3 Geographic Information System

Menampilkan seluruh informasi berbasis lokasi.

Berisi:

- Interactive Map
- Layer Management
- Village Boundary
- Dusun
- Kampung
- Curug
- Sungai
- Jalan
- Sekolah
- Tempat Ibadah
- Fasilitas Kesehatan
- Kantor Desa

---

## 5.4 Visitor Management

Mengelola seluruh proses registrasi pengunjung.

Meliputi:

- QR Registration
- Pending Validation
- Visitor Confirmation
- Visitor History
- Capacity Monitoring

---

## 5.5 Smart Visitor Analytics

Mengolah seluruh data kunjungan menjadi informasi.

Dashboard harus mampu menampilkan:

- Total Visitor
- Visitor Today
- Visitor Weekly
- Visitor Monthly
- Visitor Yearly
- Destination Ranking
- Gender Distribution
- Age Distribution
- Visitor Origin
- Peak Hour
- Peak Day
- Capacity Status

---

## 5.6 Administration System

Digunakan oleh Administrator Desa dan Petugas Wisata.

Seluruh proses pengelolaan data dilakukan pada modul ini.

Administrator memiliki hak akses penuh.

Petugas hanya memiliki akses terhadap proses validasi registrasi serta monitoring destinasi yang menjadi tanggung jawabnya.

---

# 6. Core Product Modules

ExploreSantanaMekar dibangun menggunakan pendekatan modular.

Setiap modul memiliki fungsi, tanggung jawab, dan ruang lingkup yang jelas.

| Module ID | Module Name | Description |
|------------|-------------|-------------|
| MOD-001 | Public Portal | Informasi publik Desa Santanamekar |
| MOD-002 | Village Profile | Profil lengkap desa |
| MOD-003 | Tourism Explorer | Katalog seluruh destinasi wisata |
| MOD-004 | Destination Detail | Informasi lengkap destinasi |
| MOD-005 | GIS Interactive Map | Peta interaktif desa |
| MOD-006 | Visitor Registration | Registrasi pengunjung |
| MOD-007 | Visitor Validation | Validasi registrasi |
| MOD-008 | Smart Visitor Analytics | Dashboard analitik |
| MOD-009 | Tourism Command Center | Dashboard monitoring realtime |
| MOD-010 | Administration | Pengelolaan seluruh sistem |

---

---

# 7. Complete Sitemap

Bagian ini mendefinisikan struktur lengkap seluruh halaman yang terdapat pada sistem ExploreSantanaMekar.

Sitemap menjadi dasar bagi:

- Perancangan User Experience (UX)
- Penyusunan Navigation System
- Penyusunan Database
- Perancangan URL
- Desain Google Stitch
- Implementasi Frontend Laravel
- Implementasi Backend Laravel

Seluruh halaman pada sistem harus mengikuti struktur ini.

---

## 7.1 Global Sitemap

```text
ExploreSantanaMekar
│
├── Public Website
│
├── Homepage
│
├── Village
│   ├── Village Profile
│   ├── History
│   ├── Vision & Mission
│   ├── Organizational Structure
│   ├── Administrative Area
│   ├── Demographic Statistics
│   ├── Village Potential
│   └── Public Facilities
│
├── Tourism
│   ├── Tourism Explorer
│   ├── Destination Detail
│   ├── Visitor Registration
│   └── Registration Success
│
├── Interactive GIS
│
├── News
│   ├── News List
│   └── News Detail
│
├── Gallery
│   ├── Photo Gallery
│   ├── Video Gallery
│   └── Drone Gallery
│
├── Contact
│
├── Login
│
├── Tourism Officer
│
└── Administrator
```

---

# 8. Navigation Architecture

ExploreSantanaMekar menggunakan tiga area navigasi utama.

## Public Navigation

Digunakan oleh seluruh pengunjung.

Tidak memerlukan login.

Menu utama:

- Home
- Explore Tourism
- Interactive Map
- Village
- Statistics
- News
- Gallery
- Contact

CTA utama:

Login

---

## Tourism Officer Navigation

Menu:

- Dashboard
- Pending Registration
- Visitor History
- Daily Statistics
- Analytics
- Profile

---

## Administrator Navigation

Menu:

- Dashboard
- Tourism
- Village
- GIS
- Statistics
- News
- Gallery
- Users
- Tourism Officers
- Settings

---

# 9. URL Architecture

Seluruh URL harus bersifat SEO Friendly.

Gunakan slug.

Gunakan huruf kecil.

Gunakan tanda minus (-).

Tidak menggunakan underscore.

Contoh:

```
/tourism/batu-blek
```

Bukan

```
/tourism/Batu_Blek
```

---

## Public URLs

```
/

```

Homepage

```
/village
```

Profil Desa

```
/tourism
```

Daftar Wisata

```
/tourism/batu-blek
```

Detail Curug

```
/visit/batu-blek
```

Landing Registrasi

```
/news
```

Daftar Berita

```
/news/pelatihan-digital-desa
```

Detail Berita

```
/gallery
```

Galeri

```
/gis
```

Interactive GIS

```
/contact
```

Kontak

---

## Tourism Officer URLs

```
/officer/dashboard
```

```
/officer/registrations
```

```
/officer/registrations/{id}
```

```
/officer/statistics
```

```
/officer/profile
```

---

## Administrator URLs

```
/admin/dashboard
```

```
/admin/tourism
```

```
/admin/village
```

```
/admin/statistics
```

```
/admin/gis
```

```
/admin/news
```

```
/admin/gallery
```

```
/admin/users
```

```
/admin/settings
```

---

# 10. Navigation Hierarchy

Sistem menggunakan struktur navigasi maksimal empat level.

Contoh:

```
Homepage

↓

Tourism

↓

Destination Detail

↓

Visitor Registration
```

Tidak diperbolehkan membuat navigasi lebih dari empat level.

---

# 11. Desktop Navigation

Desktop menggunakan Top Navigation.

Komponen:

- Logo
- Main Menu
- Search
- Login Button

Navbar bersifat transparan pada Hero Section.

Navbar berubah menjadi solid ketika pengguna melakukan scroll.

Sticky Navigation wajib digunakan.

---

# 12. Mobile Navigation

Mobile menggunakan kombinasi:

- Bottom Navigation
- Side Drawer

Bottom Navigation berisi:

- Home
- Tourism
- Map
- News
- Profile / Login

Menu lainnya berada pada Drawer.

---

# 13. Footer Navigation

Footer dibagi menjadi lima kolom.

Kolom 1

Tentang Desa

Kolom 2

Wisata

Kolom 3

Informasi

Kolom 4

Kontak

Kolom 5

Media Sosial

Footer juga menampilkan:

- Copyright
- Logo
- Alamat
- Email
- Nomor Telepon

---

# 14. Breadcrumb Rules

Breadcrumb digunakan pada seluruh halaman selain Homepage.

Contoh:

```
Home

>

Tourism

>

Curug Batu Blek
```

Breadcrumb harus:

- Selalu terlihat.
- Responsif.
- Dapat diklik.
- Menggunakan separator konsisten.

---

# 15. Search Architecture

Website memiliki Global Search.

Search mampu mencari:

- Destinasi Wisata
- Berita
- Galeri
- Fasilitas Umum
- Dusun
- Kampung

Search menggunakan autocomplete.

Minimal menampilkan lima hasil.

---

# 16. Slug Convention

Seluruh halaman publik menggunakan slug.

Contoh:

```
curug-batu-blek
```

```
kampung-cibuntu
```

```
berita-festival-budaya
```

Slug harus:

- Unik
- SEO Friendly
- Huruf kecil
- Menggunakan "-"
- Tidak mengandung karakter khusus

---

# 17. Screen Entry Point

Pengguna dapat memasuki sistem melalui beberapa titik.

Primary Entry:

- Homepage

Secondary Entry:

- Detail Destinasi
- Berita
- GIS
- Gallery

External Entry:

- Google Search
- QR Code
- Media Sosial
- Shared Link

---

# 18. QR Navigation Architecture

Setiap destinasi wisata memiliki QR Code unik.

Contoh:

```
/visit/batu-blek
```

QR Code tidak langsung membuka formulir.

Alur yang digunakan:

```
QR Code

↓

Landing Destination

↓

Destination Information

↓

Visitor Registration

↓

Registration Success

↓

Waiting Validation
```

Pendekatan ini memastikan pengunjung memahami destinasi sebelum melakukan registrasi.

---

# 19. Cross Navigation Rules

Setiap halaman harus memiliki hubungan yang jelas dengan halaman lainnya.

Contoh hubungan:

Homepage

↓

Tourism Explorer

↓

Destination Detail

↓

Visitor Registration

↓

Registration Success

↓

Tourism Officer Dashboard

↓

Visitor Validation

↓

Realtime Analytics

↓

Tourism Command Center

Tidak diperbolehkan terdapat halaman yang terisolasi tanpa jalur navigasi yang jelas.

---

# 20. Information Discoverability

Seluruh informasi penting harus dapat ditemukan dengan mudah.

Aturan yang digunakan:

- Maksimal tiga klik dari Homepage.
- Seluruh menu utama selalu terlihat.
- Search selalu tersedia.
- CTA utama mudah ditemukan.
- Tidak ada informasi penting yang tersembunyi di dalam submenu yang terlalu dalam.

---

---

# 21. Screen Inventory

## 21.1 Purpose

Screen Inventory merupakan daftar seluruh halaman (screen) yang terdapat pada sistem ExploreSantanaMekar.

Dokumen ini bertujuan untuk:

- Mendefinisikan seluruh halaman yang akan dikembangkan.
- Memberikan identitas unik pada setiap halaman.
- Menjadi referensi bagi UI Designer, Frontend Developer, Backend Developer, QA Engineer, dan AI Agent.
- Menghindari duplikasi halaman.
- Menjadi dasar penyusunan Functional Requirements pada Tahap 3.

Seluruh screen wajib memiliki Screen ID yang unik dan permanen.

---

# 21.2 Screen Classification

Seluruh halaman dikelompokkan menjadi beberapa kategori.

| Module | Description |
|----------|-------------|
| Public Portal | Halaman publik |
| Village Information | Informasi desa |
| Tourism | Informasi wisata |
| GIS | Sistem informasi geografis |
| Visitor Registration | Registrasi pengunjung |
| Authentication | Login |
| Tourism Officer | Area petugas |
| Administration | Area admin |
| Analytics | Dashboard analitik |
| Command Center | Dashboard monitoring |

---

# 21.3 Public Portal Screens

| Screen ID | Screen Name | Priority | Actor |
|------------|-------------|----------|-------|
| SCR-001 | Homepage | Must Have | Guest |
| SCR-002 | Village Profile | Must Have | Guest |
| SCR-003 | Village Statistics | Must Have | Guest |
| SCR-004 | Tourism Explorer | Must Have | Guest |
| SCR-005 | Destination Detail | Must Have | Guest |
| SCR-006 | Interactive GIS | Must Have | Guest |
| SCR-007 | News List | Must Have | Guest |
| SCR-008 | News Detail | Must Have | Guest |
| SCR-009 | Gallery | Must Have | Guest |
| SCR-010 | Contact | Should Have | Guest |

---

# 21.4 Visitor Registration Screens

| Screen ID | Screen Name | Priority | Actor |
|------------|-------------|----------|-------|
| SCR-011 | Destination Landing Page | Must Have | Guest |
| SCR-012 | Visitor Registration Form | Must Have | Guest |
| SCR-013 | Registration Success | Must Have | Guest |

---

# 21.5 Authentication Screens

| Screen ID | Screen Name | Priority | Actor |
|------------|-------------|----------|-------|
| SCR-014 | Login | Must Have | Admin, Officer |
| SCR-015 | Forgot Password | Should Have | Admin, Officer |
| SCR-016 | Reset Password | Should Have | Admin, Officer |

---

# 21.6 Tourism Officer Screens

| Screen ID | Screen Name | Priority |
|------------|-------------|----------|
| SCR-017 | Officer Dashboard | Must Have |
| SCR-018 | Pending Registration | Must Have |
| SCR-019 | Registration Detail | Must Have |
| SCR-020 | Visitor History | Must Have |
| SCR-021 | Daily Statistics | Must Have |
| SCR-022 | Officer Profile | Should Have |

---

# 21.7 Administrator Screens

| Screen ID | Screen Name | Priority |
|------------|-------------|----------|
| SCR-023 | Admin Dashboard | Must Have |
| SCR-024 | Tourism Management | Must Have |
| SCR-025 | Destination Management | Must Have |
| SCR-026 | Village Profile Management | Must Have |
| SCR-027 | Village Statistics Management | Must Have |
| SCR-028 | GIS Layer Management | Must Have |
| SCR-029 | News Management | Must Have |
| SCR-030 | Gallery Management | Must Have |
| SCR-031 | Visitor Analytics | Must Have |
| SCR-032 | Tourism Officer Management | Must Have |
| SCR-033 | User Management | Must Have |
| SCR-034 | System Settings | Should Have |
| SCR-035 | Activity Log | Should Have |

---

# 21.8 Analytics Screens

| Screen ID | Screen Name | Priority |
|------------|-------------|----------|
| SCR-036 | Smart Visitor Analytics | Must Have |
| SCR-037 | Capacity Monitoring | Must Have |
| SCR-038 | Destination Performance | Must Have |

---

# 21.9 Command Center

| Screen ID | Screen Name | Priority |
|------------|-------------|----------|
| SCR-039 | Tourism Command Center | Must Have |

---

# 21.10 Error Screens

| Screen ID | Screen Name | Priority |
|------------|-------------|----------|
| SCR-040 | 403 Forbidden | Should Have |
| SCR-041 | 404 Not Found | Must Have |
| SCR-042 | 500 Internal Server Error | Should Have |
| SCR-043 | Maintenance Mode | Should Have |

---

# 22. Screen Relationship Diagram

Hubungan antar screen harus mengikuti pola navigasi berikut.

```text
Homepage
│
├── Village Profile
│
├── Tourism Explorer
│      │
│      ├── Destination Detail
│      │       │
│      │       ├── Visitor Registration
│      │       │        │
│      │       │        └── Registration Success
│      │
│      └── Interactive GIS
│
├── News
│      └── News Detail
│
├── Gallery
│
└── Contact
```

---

# 23. Entry Point Matrix

| Screen | Entry Point |
|----------|-------------|
| Homepage | Root URL |
| Tourism Explorer | Homepage |
| Destination Detail | Tourism Explorer, GIS, Search |
| Visitor Registration | Destination Detail |
| Registration Success | Registration Form |
| GIS | Homepage, Menu |
| News Detail | News List |
| Gallery | Homepage |
| Dashboard Officer | Login |
| Dashboard Admin | Login |

---

# 24. Exit Point Matrix

| Screen | Exit Destination |
|----------|------------------|
| Homepage | Semua halaman publik |
| Tourism Explorer | Destination Detail |
| Destination Detail | Registration |
| Registration | Success |
| Success | Homepage |
| GIS | Destination Detail |
| Dashboard Officer | Semua modul Officer |
| Dashboard Admin | Semua modul Admin |

---

# 25. Primary Call-To-Action (CTA)

Setiap screen harus memiliki satu CTA utama yang paling dominan.

| Screen | Primary CTA |
|----------|-------------|
| Homepage | Explore Tourism |
| Tourism Explorer | View Destination |
| Destination Detail | Daftar Kunjungan |
| Visitor Registration | Kirim Registrasi |
| Registration Success | Kembali ke Homepage |
| GIS | Lihat Detail Destinasi |
| News Detail | Baca Berita Lain |
| Gallery | Lihat Semua Foto |
| Contact | Hubungi Kami |

Tidak diperbolehkan terdapat dua CTA utama dengan bobot visual yang sama pada satu halaman.

---

# 26. Secondary Call-To-Action

Secondary CTA berfungsi sebagai aksi pendukung.

Contoh:

Homepage

- Lihat Peta
- Lihat Statistik

Destination Detail

- Lihat Rute
- Lihat Galeri
- Bagikan Destinasi

Registration Success

- Lihat Status
- Jelajahi Destinasi Lain

---

# 27. Screen Dependencies

Hubungan antar screen harus diperhatikan selama implementasi.

Contoh:

SCR-005 Destination Detail

Bergantung pada:

- Data Destinasi
- Data Galeri
- Data Cuaca
- Data Visitor Counter
- Data GIS
- Data Fasilitas

SCR-012 Visitor Registration

Bergantung pada:

- Destination Detail
- QR Code
- Master Data Wilayah
- Validasi Form

SCR-039 Tourism Command Center

Bergantung pada:

- Visitor Analytics
- GIS
- Realtime Event
- Capacity Monitoring

---

# 28. Screen Lifecycle

Seluruh screen mengikuti siklus berikut.

Planning

↓

Wireframe

↓

High Fidelity Design

↓

Frontend Development

↓

Backend Integration

↓

Testing

↓

Deployment

↓

Maintenance

Setiap screen tidak boleh langsung dikembangkan tanpa melalui tahapan di atas.

---

---

# 29. User Journey

## 29.1 Purpose

Bagian ini mendefinisikan perjalanan pengguna (User Journey) pada setiap aktor sistem.

User Journey digunakan untuk memastikan bahwa setiap interaksi pengguna memiliki tujuan yang jelas, pengalaman yang konsisten, serta menghasilkan alur penggunaan yang sederhana dan mudah dipahami.

User Journey berbeda dengan User Flow.

User Flow menjelaskan urutan halaman.

User Journey menjelaskan pengalaman pengguna sejak pertama kali mengenal sistem hingga menyelesaikan tujuannya.

---

# 30. Guest User Journey

## Objective

Mengenalkan potensi Desa Santanamekar dan mendorong pengguna untuk mengunjungi destinasi wisata.

---

### Stage 1 — Discover

User menemukan ExploreSantanaMekar melalui:

- Google Search
- Media Sosial
- QR Code
- Website Pemerintah
- Link dari teman

Target UX:

- Percaya terhadap website.
- Tertarik untuk menjelajah.

Halaman:

SCR-001 Homepage

---

### Stage 2 — Explore

User mulai melihat informasi.

Aktivitas:

- Membuka Tourism Explorer.
- Membuka Interactive GIS.
- Melihat statistik desa.
- Membaca berita.
- Melihat galeri.

Target UX:

- Rasa penasaran meningkat.
- Informasi mudah dipahami.

Halaman:

SCR-004

SCR-006

SCR-007

SCR-009

---

### Stage 3 — Compare

User mulai membandingkan beberapa destinasi.

Melihat:

- Foto
- Fasilitas
- Kesulitan tracking
- Estimasi waktu
- Jumlah pengunjung
- Lokasi

Target UX

Membantu pengguna memilih destinasi terbaik.

---

### Stage 4 — Decide

User memutuskan destinasi.

Halaman:

SCR-005 Destination Detail

Target UX

Memberikan keyakinan kepada pengguna.

---

### Stage 5 — Register

User mengisi formulir registrasi.

Halaman

SCR-012

Target UX

Proses cepat.

Tidak membingungkan.

Kurang dari satu menit.

---

### Stage 6 — Visit

User datang ke lokasi.

Petugas melakukan validasi.

Dashboard diperbarui.

Target UX

Proses masuk cepat.

Tidak ada antrean panjang.

---

### Stage 7 — Experience

User menikmati destinasi.

Tahapan ini berada di luar ruang lingkup sistem.

Namun sistem tetap menampilkan:

- Visitor Counter
- Cuaca
- Informasi destinasi

---

### Stage 8 — Return

User selesai berkunjung.

Pada versi berikutnya sistem dapat menyediakan:

- Rating
- Review
- Favorite
- Share Story

---

# 31. Tourism Officer Journey

## Objective

Memvalidasi registrasi dengan cepat dan akurat.

---

Stage 1

Login.

↓

Dashboard.

↓

Pending Registration.

↓

Registration Detail.

↓

Validation.

↓

Ticket Confirmation.

↓

Dashboard Update.

↓

Daily Statistics.

---

Target UX

Petugas dapat memvalidasi registrasi kurang dari 15 detik.

---

# 32. Administrator Journey

Administrator bertugas mengelola seluruh sistem.

Journey:

Login

↓

Dashboard

↓

Tourism Management

↓

GIS Management

↓

Village Management

↓

Analytics

↓

Report

↓

Settings

Target UX

Semua data dapat dikelola dari satu dashboard.

---

# 33. Screen Navigation Flow

## Guest

```text
Homepage

↓

Tourism Explorer

↓

Destination Detail

↓

Visitor Registration

↓

Registration Success

↓

Visit Destination
```

---

## Tourism Officer

```text
Login

↓

Dashboard

↓

Pending Registration

↓

Registration Detail

↓

Validation

↓

Daily Statistics
```

---

## Administrator

```text
Login

↓

Dashboard

↓

Management

↓

Analytics

↓

Reports

↓

Settings
```

---

# 34. Business Capability Mapping

Business Capability menjelaskan kemampuan utama sistem dari sudut pandang bisnis.

Capability menjadi dasar penyusunan modul Laravel, database, serta pengembangan di masa depan.

| Capability ID | Capability | Description |
|---------------|------------|-------------|
| CAP-001 | Village Information Management | Mengelola seluruh informasi desa |
| CAP-002 | Tourism Information Management | Mengelola data destinasi wisata |
| CAP-003 | Geographic Information System | Menampilkan seluruh data geografis |
| CAP-004 | Visitor Registration | Registrasi pengunjung |
| CAP-005 | Visitor Validation | Validasi registrasi |
| CAP-006 | Visitor Analytics | Analisis data pengunjung |
| CAP-007 | Capacity Monitoring | Monitoring kapasitas wisata |
| CAP-008 | News Management | Mengelola berita |
| CAP-009 | Gallery Management | Mengelola galeri |
| CAP-010 | User & Role Management | Mengelola pengguna sistem |
| CAP-011 | Dashboard & Reporting | Menampilkan dashboard dan laporan |
| CAP-012 | Reporting & Export | Menghasilkan laporan dalam berbagai format |

---

# 35. Business Capability Relationship

Hubungan antar capability.

```text
Village Information
        │
        ├──────────────┐
        │              │
        ▼              ▼
Tourism         Geographic Information
        │              │
        └──────┬───────┘
               ▼
Visitor Registration
               │
               ▼
Visitor Validation
               │
               ▼
Visitor Analytics
               │
               ▼
Capacity Monitoring
               │
               ▼
Dashboard & Reporting
```

Capability tidak boleh berdiri sendiri.

Seluruh capability harus saling terhubung.

---

# 36. User Goals

## Guest

- Menemukan destinasi wisata.
- Mendapatkan informasi yang lengkap.
- Registrasi dengan cepat.
- Mengetahui kondisi wisata sebelum datang.

---

## Tourism Officer

- Memvalidasi registrasi.
- Mengurangi antrean.
- Melihat statistik harian.
- Mengontrol kapasitas pengunjung.

---

## Administrator

- Mengelola seluruh data desa.
- Memantau perkembangan wisata.
- Mengambil keputusan berbasis data.
- Menghasilkan laporan.

---

# 37. UX Success Indicators

Keberhasilan Information Architecture diukur dari indikator berikut.

- Pengguna dapat menemukan informasi maksimal dalam tiga klik.
- Pengunjung mampu menyelesaikan registrasi kurang dari satu menit.
- Petugas mampu melakukan validasi kurang dari lima belas detik.
- Struktur navigasi konsisten di seluruh halaman.
- Tidak terdapat halaman yang terisolasi.
- Seluruh CTA mudah ditemukan.
- Semua halaman dapat diakses pada desktop, tablet, dan mobile.

---

---

# 38. Feature Architecture

## 38.1 Purpose

Bagian ini mendefinisikan seluruh fitur utama yang terdapat pada ExploreSantanaMekar beserta hubungan antar fitur.

Feature Architecture digunakan sebagai jembatan antara Information Architecture dan Functional Requirements.

Dokumen ini menjadi acuan utama bagi:

- UI Designer
- Frontend Developer
- Backend Developer
- Database Engineer
- QA Engineer
- AI Agent

Seluruh fitur harus memiliki tujuan bisnis yang jelas serta mendukung visi Smart Tourism Geographic Information System.

---

# 39. Feature Classification

Seluruh fitur pada ExploreSantanaMekar dikelompokkan menjadi beberapa domain.

| Domain | Description |
|---------|-------------|
| Public Information | Informasi publik desa |
| Tourism | Informasi wisata |
| Geographic Information | Informasi geografis |
| Visitor Management | Pengelolaan pengunjung |
| Analytics | Analisis data |
| Administration | Pengelolaan sistem |
| Security | Autentikasi dan otorisasi |
| Utilities | Fitur pendukung |

---

# 40. Public Information Features

## FEAT-001

Homepage

Purpose

Menjadi pintu masuk utama website.

Feature

- Hero Section
- Search
- Quick Statistics
- Featured Destination
- Interactive Map Preview
- Latest News
- Gallery Preview
- Call To Action

Priority

Must Have

---

## FEAT-002

Village Profile

Feature

- History
- Vision
- Mission
- Organizational Structure
- Administrative Area
- Village Potential

Priority

Must Have

---

## FEAT-003

Village Statistics

Feature

- Population
- Occupation
- Education
- Religion
- Administrative Statistics

Priority

Must Have

---

# 41. Tourism Features

## FEAT-004

Tourism Explorer

Feature

- Destination Card
- Category Filter
- Search
- Sort
- Map Integration

Priority

Must Have

---

## FEAT-005

Destination Detail

Feature

- Hero Image
- Gallery
- Description
- Facilities
- Route
- Weather
- Live Visitor Counter
- Capacity Status
- QR Registration
- Nearby Destination

Priority

Must Have

---

## FEAT-006

QR Visitor Registration

Feature

- QR Landing Page
- Registration Form
- Validation Status
- Success Page

Priority

Must Have

---

# 42. Geographic Information Features

## FEAT-007

Interactive GIS

Feature

- OpenStreetMap
- Leaflet
- Layer Control
- Marker Cluster
- Popup
- Search Location
- Fullscreen Mode

Priority

Must Have

---

## FEAT-008

Map Layer

Layer

- Curug
- Sungai
- Jalan
- Dusun
- Kampung
- Sekolah
- Tempat Ibadah
- Fasilitas Kesehatan
- Kantor Desa

Priority

Must Have

---

# 43. Visitor Management Features

## FEAT-009

Visitor Registration

Feature

- QR Registration
- Form Validation
- Pending Status

Priority

Must Have

---

## FEAT-010

Visitor Validation

Feature

- Approval
- Reject
- Activity Log

Priority

Must Have

---

## FEAT-011

Visitor History

Feature

- Search
- Filter
- Export

Priority

Must Have

---

# 44. Analytics Features

## FEAT-012

Smart Visitor Analytics

Feature

- Visitor Today
- Visitor Weekly
- Visitor Monthly
- Visitor Yearly
- Destination Ranking
- Peak Hour
- Peak Day
- Visitor Origin
- Gender
- Age
- Trend

Priority

Must Have

---

## FEAT-013

Capacity Monitoring

Feature

- Capacity Indicator
- Warning
- Status
- Remaining Capacity

Priority

Must Have

---

## FEAT-014

Tourism Performance

Feature

- Top Destination
- Visitor Growth
- Monthly Comparison
- Yearly Comparison

Priority

Must Have

---

## FEAT-015

Command Center

Feature

- Live Counter
- Live Map
- Activity Feed
- Capacity Dashboard
- Weather
- Clock
- Analytics Widget

Priority

Must Have

---

# 45. Administration Features

## FEAT-016

Tourism Management

Feature

- CRUD Destination
- Gallery
- Facility
- Ticket Price
- Operating Hour
- Status

Priority

Must Have

---

## FEAT-017

Village Management

Feature

- Village Profile
- Statistics
- Public Facility

Priority

Must Have

---

## FEAT-018

GIS Management

Feature

- Marker
- Polygon
- Layer
- Coordinate

Priority

Must Have

---

## FEAT-019

News Management

Feature

- CRUD
- Category
- Publish
- Draft

Priority

Must Have

---

## FEAT-020

Gallery Management

Feature

- Upload
- Album
- Photo
- Video

Priority

Must Have

---

## FEAT-021

User Management

Feature

- User
- Role
- Permission

Priority

Must Have

---

# 46. Security Features

## FEAT-022

Authentication

Feature

- Login
- Logout
- Forgot Password
- Reset Password

Priority

Must Have

---

## FEAT-023

Authorization

Feature

- Role
- Permission
- Middleware

Priority

Must Have

---

# 47. Utility Features

## FEAT-024

Global Search

Feature

- Autocomplete
- Search Destination
- Search News
- Search Village

Priority

Should Have

---

## FEAT-025

Notification

Feature

- Success Message
- Error Message
- Warning
- Information

Priority

Should Have

---

## FEAT-026

Reporting & Export

Feature

- Export PDF
- Export Excel
- Export CSV
- Monthly Report
- Yearly Report
- Print Report

Priority

Must Have

# 48. Feature Dependency Matrix

| Feature | Depends On |
|----------|------------|
| Destination Detail | Tourism Explorer |
| Visitor Registration | Destination Detail |
| Visitor Validation | Visitor Registration |
| Visitor Analytics | Visitor Validation |
| Capacity Monitoring | Visitor Analytics |
| Command Center | Visitor Analytics + GIS |
| GIS | Village Data |
| Gallery | Tourism |
| News | Administration |

---

# 49. Feature Priority Matrix

## Must Have

FEAT-001 sampai FEAT-023

Seluruh fitur wajib tersedia pada versi pertama sistem.

---

## Should Have

FEAT-024

FEAT-025

Dapat dikembangkan setelah seluruh fitur utama selesai.

---

## Could Have

Versi berikutnya dapat menambahkan:

- AI Recommendation
- Favorite Destination
- Review Destination
- Homestay
- Event Calendar
- Digital Ticket
- Mobile App

---

# 50. Feature Ownership

| Feature Domain | Owner |
|----------------|-------|
| Village Information | Administrator |
| Tourism | Administrator |
| GIS | Administrator |
| Visitor Registration | Guest |
| Visitor Validation | Tourism Officer |
| Visitor Analytics | Administrator |
| Command Center | Administrator |
| Authentication | System |
| Authorization | System |

---

---

# 51. System Interaction Architecture

## 51.1 Purpose

System Interaction Architecture mendefinisikan bagaimana setiap aktor, modul, fitur, dan data saling berinteraksi di dalam sistem ExploreSantanaMekar.

Bagian ini menjadi acuan utama dalam implementasi:

- Business Process
- Service Layer
- Event Broadcasting
- Laravel Reverb
- Queue
- Notification
- Dashboard Realtime

Setiap interaksi harus mengikuti alur yang telah ditentukan pada dokumen ini.

---

# 52. Interaction Principles

Seluruh interaksi sistem wajib mengikuti prinsip berikut.

## Single Source of Truth

Seluruh data hanya berasal dari database utama.

Tidak diperbolehkan menggunakan data statis pada dashboard.

---

## Event Driven

Perubahan data harus dipublikasikan menggunakan Event.

Dashboard tidak melakukan polling.

Gunakan Broadcast Event melalui Laravel Reverb.

---

## Validation Before Analytics

Seluruh data statistik berasal dari data yang telah divalidasi.

Registrasi dengan status Pending tidak boleh mempengaruhi statistik.

---

## Loose Coupling

Modul tidak boleh saling bergantung secara langsung.

Komunikasi dilakukan melalui Service Layer, Event, atau Repository.

---

## Auditability

Seluruh aktivitas penting harus dapat ditelusuri.

Minimal aktivitas berikut dicatat:

- Login
- Logout
- Registrasi
- Validasi
- Penolakan
- Perubahan data destinasi
- Perubahan data GIS

---

# 53. Actor Interaction Matrix

| Actor | Interaction |
|--------|-------------|
| Guest | Melihat informasi dan melakukan registrasi |
| Tourism Officer | Memvalidasi registrasi dan memantau statistik |
| Administrator | Mengelola seluruh data sistem |
| System | Mengolah data, menghitung statistik, dan mengirim event realtime |

---

# 54. Module Interaction Matrix

| Module | Berinteraksi Dengan |
|----------|--------------------|
| Public Portal | Tourism, GIS, News |
| Tourism | GIS, Visitor Management |
| GIS | Tourism, Analytics |
| Visitor Registration | Visitor Validation |
| Visitor Validation | Analytics |
| Analytics | Command Center |
| Administration | Seluruh Modul |

---

# 55. Visitor Registration Flow

Registrasi pengunjung merupakan proses utama sistem.

Flow bisnis:

```text
Guest

↓

Scan QR Code

↓

Landing Destination

↓

Destination Detail

↓

Klik "Daftar Kunjungan"

↓

Isi Form Registrasi

↓

Submit

↓

Status = Pending

↓

Menunggu Validasi Petugas
```

Output:

- Data registrasi tersimpan.
- Statistik belum berubah.
- Dashboard belum diperbarui.

---

# 56. Visitor Validation Flow

Setelah registrasi berhasil dilakukan, proses berikutnya menjadi tanggung jawab Tourism Officer.

```text
Tourism Officer

↓

Dashboard

↓

Pending Registration

↓

Pilih Registrasi

↓

Periksa Data

↓

Konfirmasi

↓

Status = Approved

↓

Berikan Tiket Fisik
```

Output:

- Registrasi menjadi valid.
- Event dipublikasikan.
- Dashboard diperbarui.
- Counter bertambah.

---

# 57. Realtime Event Flow

Seluruh perubahan statistik menggunakan Event Broadcasting.

Flow:

```text
Visitor Approved

↓

VisitorApproved Event

↓

Laravel Reverb

↓

Broadcast

↓

Homepage

↓

Destination Detail

↓

Analytics Dashboard

↓

Command Center

↓

Realtime Updated
```

Dashboard tidak boleh melakukan refresh halaman.

---

# 58. Analytics Update Flow

Analytics hanya menerima data dari registrasi yang telah divalidasi.

```text
Approved Registration

↓

Analytics Service

↓

Aggregation

↓

Update Summary

↓

Broadcast Event

↓

Dashboard
```

---

# 59. Capacity Monitoring Flow

Setiap destinasi memiliki kapasitas maksimum yang dapat diatur oleh Administrator.

Flow:

```text
Approved Visitor

↓

Current Visitor +1

↓

Calculate Capacity

↓

Update Capacity Status

↓

Broadcast Event

↓

Command Center
```

Status kapasitas:

Normal

Ramai

Hampir Penuh

Penuh

---

# 60. Tourism Officer Interaction

Tourism Officer hanya berinteraksi dengan modul berikut.

- Authentication
- Pending Registration
- Validation
- Daily Statistics
- Visitor History

Petugas tidak memiliki akses terhadap:

- Village Management
- User Management
- GIS Management
- System Settings

---

# 61. Administrator Interaction

Administrator memiliki akses terhadap seluruh modul.

Administrator bertanggung jawab terhadap:

- Master Data
- Destination Management
- GIS Management
- News
- Gallery
- Analytics
- Users
- Tourism Officers
- System Configuration

---

# 62. Public Portal Interaction

Pengunjung dapat mengakses:

Homepage

↓

Tourism Explorer

↓

Destination Detail

↓

Interactive GIS

↓

Gallery

↓

News

↓

Visitor Registration

Tanpa memerlukan akun.

---

# 63. Command Center Interaction

Command Center tidak menerima input pengguna.

Command Center hanya menerima data dari:

- Analytics
- GIS
- Capacity Monitoring
- Weather Service
- Broadcast Event

Command Center bersifat Read Only.

---

# 64. Cross Module Communication

Hubungan antar modul.

```text
Public Portal
        │
        ▼
Tourism Module
        │
        ▼
Visitor Registration
        │
        ▼
Visitor Validation
        │
        ▼
Analytics Engine
        │
        ▼
Capacity Monitoring
        │
        ▼
Command Center
```

Setiap modul hanya boleh berkomunikasi melalui Service Layer atau Event.

Tidak diperbolehkan mengakses modul lain secara langsung.

---

# 65. Event Catalog

| Event ID | Event Name | Trigger |
|-----------|------------|---------|
| EVT-001 | VisitorRegistered | Registrasi berhasil dikirim |
| EVT-002 | VisitorApproved | Registrasi disetujui |
| EVT-003 | VisitorRejected | Registrasi ditolak |
| EVT-004 | DestinationUpdated | Data destinasi diperbarui |
| EVT-005 | GISLayerUpdated | Layer GIS berubah |
| EVT-006 | NewsPublished | Berita dipublikasikan |
| EVT-007 | GalleryUpdated | Galeri diperbarui |
| EVT-008 | CapacityUpdated | Status kapasitas berubah |

---

# 66. Data Ownership

| Data | Owner |
|------|-------|
| Village Profile | Administrator |
| Destination | Administrator |
| GIS Layer | Administrator |
| Visitor Registration | Guest |
| Visitor Validation | Tourism Officer |
| Visitor Analytics | System |
| Capacity Status | System |
| Command Center | System |

---

# 67. Interaction Constraints

Untuk menjaga konsistensi sistem, berlaku aturan berikut.

- Guest tidak dapat mengubah data setelah registrasi dikirim.
- Statistik hanya dihitung dari data yang telah divalidasi.
- Tourism Officer tidak dapat menghapus data registrasi.
- Administrator tidak melakukan validasi registrasi kecuali dalam kondisi khusus.
- Dashboard harus selalu menggunakan data terbaru.
- Seluruh komunikasi realtime menggunakan Laravel Reverb.
- Tidak diperbolehkan menggunakan polling untuk pembaruan dashboard.

---

---

# 68. Interaction Rules & Navigation Rules

## 68.1 Purpose

Bagian ini mendefinisikan seluruh aturan interaksi pengguna dengan sistem ExploreSantanaMekar.

Interaction Rules bertujuan memastikan seluruh proses bisnis berjalan secara konsisten, aman, mudah dipahami, serta sesuai dengan kebutuhan operasional Desa Santanamekar.

Aturan pada bagian ini wajib menjadi acuan bagi:

- UI/UX Designer
- Frontend Developer
- Backend Developer
- QA Engineer
- AI Agent

---

# 69. General Navigation Rules

Seluruh halaman wajib mengikuti aturan berikut.

- Logo selalu mengarah ke Homepage.
- Menu utama maksimal terdiri dari delapan item.
- Breadcrumb wajib muncul pada halaman detail.
- Search selalu dapat diakses dari navbar.
- CTA utama harus terlihat pada area Above The Fold.
- Footer selalu konsisten pada seluruh halaman publik.

---

# 70. Homepage Navigation Rules

Homepage merupakan pusat navigasi sistem.

Homepage harus memberikan akses menuju:

- Tourism Explorer
- Interactive GIS
- Village Profile
- Village Statistics
- News
- Gallery
- Contact
- Login

Homepage tidak boleh langsung menampilkan formulir registrasi.

---

# 71. Tourism Navigation Rules

Pengunjung harus melewati tahapan berikut.

Homepage

↓

Tourism Explorer

↓

Destination Detail

↓

Visitor Registration

↓

Registration Success

↓

Validation

↓

Visit Destination

Pengunjung tidak dapat langsung mengakses halaman registrasi tanpa mengetahui destinasi yang akan dikunjungi.

---

# 72. QR Registration Rules

QR Code bersifat unik untuk setiap destinasi.

Contoh:

/visit/batu-blek

/visit/curug-putih

/visit/leuwi-hejo

QR Code hanya membuka halaman destinasi.

Registrasi dilakukan setelah pengguna menekan tombol:

Daftar Kunjungan

---

# 73. Registration Rules

Pengunjung wajib mengisi data secara mandiri.

Minimal data yang dikumpulkan:

- Nama Lengkap
- Nomor Telepon
- Asal Pengunjung
- Jumlah Tiket
- Jenis Kelamin
- Kelompok Usia
- Kategori Pengunjung
- Kendaraan
- Tanggal Kunjungan

Registrasi menghasilkan status:

Pending

Registrasi tidak langsung dihitung sebagai jumlah pengunjung.

---

# 74. Validation Rules

Petugas melakukan validasi.

Pilihan:

Approve

Reject

Jika Approve

↓

Status berubah menjadi Approved

↓

Visitor Counter bertambah

↓

Analytics diperbarui

↓

Capacity dihitung ulang

↓

Command Center diperbarui

Jika Reject

↓

Status menjadi Rejected

↓

Data tetap tersimpan

↓

Tidak masuk statistik

---

# 75. Live Counter Rules

Live Visitor Counter hanya menghitung:

Approved Visitor

Pending Visitor tidak boleh muncul pada counter.

Counter harus diperbarui otomatis menggunakan Laravel Reverb.

Tidak diperbolehkan menggunakan refresh halaman.

---

# 76. Capacity Rules

Setiap destinasi memiliki kapasitas maksimum.

Contoh:

Curug Batu Blek

Kapasitas Maksimum

250 Pengunjung

Status:

0–70%

Normal

71–90%

Ramai

91–99%

Hampir Penuh

100%

Penuh

Status kapasitas diperbarui secara realtime.

---

# 77. Dashboard Rules

Dashboard Tourism Officer menampilkan:

- Pending Registration
- Approved Visitor Today
- Rejected Registration
- Daily Statistics
- Capacity Status

Dashboard Administrator menampilkan:

- Village Statistics
- Tourism Statistics
- Visitor Analytics
- GIS Summary
- Activity Log
- Command Center Shortcut

---

# 78. Reporting & Export Rules

Sistem menyediakan fitur ekspor laporan untuk Tourism Officer dan Administrator.

Format ekspor yang didukung:

- PDF
- Microsoft Excel (.xlsx)
- CSV

Laporan dapat difilter berdasarkan:

- Rentang Tanggal
- Bulan
- Tahun
- Destinasi Wisata
- Asal Pengunjung
- Jenis Kelamin
- Kelompok Usia
- Status Registrasi

Administrator memiliki akses ke seluruh data.

Tourism Officer hanya dapat mengekspor laporan untuk destinasi yang menjadi tanggung jawabnya.

---

# 79. Report Types

Sistem minimal menyediakan laporan berikut.

## Visitor Report

Berisi:

- Total Pengunjung
- Pengunjung Disetujui
- Registrasi Ditolak
- Pending
- Asal Pengunjung
- Jenis Kelamin
- Kelompok Usia
- Kategori Pengunjung
- Kendaraan

---

## Destination Report

Berisi:

- Nama Destinasi
- Total Pengunjung
- Kapasitas
- Tingkat Kunjungan
- Persentase Kontribusi

---

## Monthly Analytics Report

Berisi:

- Grafik Pengunjung Harian
- Grafik Mingguan
- Grafik Bulanan
- Perbandingan Bulan Sebelumnya
- Top 5 Destinasi
- Peak Hour
- Peak Day

---

## Village Website Report

Berisi:

- Total Website Visitors
- Page Views
- Most Visited Page
- Device Distribution
- Browser Distribution
- Visitor Source
- Bounce Rate (jika diintegrasikan dengan analytics)

---

# 80. Export Data Fields

Minimal field laporan pengunjung wisata.

- Nomor Registrasi
- Tanggal Registrasi
- Tanggal Validasi
- Nama Pengunjung
- Nomor Telepon
- Asal Pengunjung
- Destinasi Wisata
- Jumlah Tiket
- Jenis Kelamin
- Kelompok Usia
- Kategori Pengunjung
- Kendaraan
- Status Registrasi
- Nama Petugas Validator

Seluruh field harus dapat diekspor ke PDF, Excel, maupun CSV.

---

# 81. Error Navigation Rules

Jika terjadi kesalahan.

Pengguna selalu diberikan pilihan:

- Kembali
- Homepage
- Hubungi Admin

Tidak boleh menampilkan pesan error sistem yang bersifat teknis kepada pengguna umum.

---

# 82. Empty State Rules

Jika tidak terdapat data.

Gunakan:

- Ilustrasi
- Judul yang informatif
- Penjelasan singkat
- Tombol CTA

Contoh:

"Belum ada data pengunjung pada periode ini."

---

# 83. Accessibility Rules

Navigasi wajib dapat digunakan menggunakan:

- Mouse
- Keyboard
- Screen Reader

Seluruh CTA harus memiliki ukuran area klik minimal 44 × 44 piksel.

---

---

# 84. Quality Gates

## 84.1 Purpose

Quality Gates merupakan standar kualitas yang harus dipenuhi sebelum suatu modul atau halaman dapat dinyatakan siap dikembangkan maupun selesai dikembangkan.

Quality Gates bertujuan menjaga konsistensi implementasi, kualitas kode, pengalaman pengguna, keamanan, serta performa sistem.

---

# 85. Definition of Ready (DoR)

Sebuah halaman atau fitur dinyatakan siap dikembangkan apabila memenuhi seluruh persyaratan berikut.

## Business

- Tujuan bisnis telah didefinisikan.
- Memiliki Business Capability.
- Memiliki Feature ID.
- Memiliki Screen ID.

---

## Functional

- User Flow telah selesai.
- Navigation telah ditentukan.
- Hak akses telah ditentukan.
- Dependency telah diketahui.

---

## UI / UX

- Layout telah didefinisikan.
- Komponen telah ditentukan.
- CTA telah ditentukan.
- Responsive behavior telah dirancang.

---

## Technical

- Data yang dibutuhkan telah diketahui.
- API requirement telah diketahui.
- Database dependency telah diketahui.

---

# 86. Definition of Done (DoD)

Suatu fitur dinyatakan selesai apabila memenuhi seluruh persyaratan berikut.

## Functional

- Berjalan sesuai PRD.
- Seluruh validasi berhasil.
- Tidak terdapat bug kritis.
- Seluruh alur bisnis berjalan.

---

## UI

- Responsive.
- Konsisten dengan Design Context.
- Tidak terdapat layout breaking.
- Mendukung Desktop, Tablet, dan Mobile.

---

## Performance

- Tidak menghasilkan N+1 Query.
- Menggunakan eager loading bila diperlukan.
- Lighthouse minimal 90.
- Waktu muat halaman kurang dari 3 detik.

---

## Security

- Authorization berjalan.
- Validation berjalan.
- CSRF aktif.
- Input tervalidasi.
- Tidak terdapat celah SQL Injection maupun XSS.

---

## Documentation

- Mengikuti AGENTS.md.
- Mengikuti PROJECT_CONTEXT.md.
- Mengikuti DESIGN_CONTEXT.md.
- Mengikuti seluruh PRD.

---

# 87. Information Architecture Acceptance Criteria

Information Architecture dianggap selesai apabila:

- Seluruh halaman memiliki Screen ID.
- Seluruh fitur memiliki Feature ID.
- Seluruh Business Capability telah didefinisikan.
- Seluruh hubungan antar modul telah terdokumentasi.
- Seluruh navigasi telah terdokumentasi.
- Tidak terdapat screen yang tidak memiliki tujuan bisnis.
- Tidak terdapat modul yang berdiri sendiri tanpa hubungan dengan modul lain.

---

# 88. Website Analytics Architecture

ExploreSantanaMekar tidak hanya melakukan analisis terhadap pengunjung wisata, tetapi juga terhadap performa website.

Analytics Website digunakan sebagai dasar evaluasi efektivitas promosi digital desa.

---

## Data Collection

Sistem mencatat informasi berikut.

### Visitor Metrics

- Total Website Visitors
- Unique Visitors
- Returning Visitors
- Session Duration
- Average Time on Page
- Bounce Rate
- Exit Rate

---

### Traffic Sources

- Google Search
- Direct Access
- QR Code
- Facebook
- Instagram
- WhatsApp
- External Website

---

### Device Analytics

- Desktop
- Mobile
- Tablet

---

### Browser Analytics

- Chrome
- Edge
- Firefox
- Safari
- Browser lainnya

---

### Operating System

- Windows
- Android
- iOS
- macOS
- Linux

---

### Geographic Analytics

Lokasi pengunjung berdasarkan:

- Negara
- Provinsi
- Kota

Sistem tidak menyimpan lokasi presisi pengguna.

---

### Content Analytics

Data yang dikumpulkan.

- Halaman yang paling sering dikunjungi.
- Destinasi paling banyak dibuka.
- Berita paling banyak dibaca.
- Galeri paling sering dilihat.

---

# 89. Reporting Strategy

Sistem menyediakan laporan operasional dan laporan strategis.

## Operational Report

Digunakan oleh Tourism Officer.

Meliputi:

- Registrasi Harian
- Validasi
- Pengunjung Hari Ini
- Kapasitas Destinasi

---

## Management Report

Digunakan oleh Administrator.

Meliputi:

- Laporan Bulanan
- Laporan Tahunan
- Analisis Pertumbuhan
- Analisis Destinasi
- Analisis Website
- Statistik Desa

---

## Export Format

Seluruh laporan mendukung format:

- PDF
- Microsoft Excel (.xlsx)
- CSV

Seluruh laporan harus dapat difilter berdasarkan periode, destinasi, kategori pengunjung, dan status registrasi.

---

# 90. Future Scalability

Arsitektur Information Architecture dirancang agar dapat dikembangkan tanpa mengubah struktur utama sistem.

Versi berikutnya dapat menambahkan modul berikut.

## Tourism

- Online Ticket Reservation
- Digital Payment
- Tour Guide Booking
- Homestay Reservation
- Event Management

---

## Village

- UMKM Marketplace
- Produk Desa
- Kalender Kegiatan
- Layanan Administrasi Desa

---

## Analytics

- AI Recommendation
- Visitor Prediction
- Forecasting
- Heatmap Analytics
- Tourism Trend Analysis

---

## Platform

- Android Application
- iOS Application
- Public API
- Open Data Portal
- Multi Village Support

---

# 91. Architecture Decision Record (ADR)

Keputusan arsitektur yang telah disepakati pada proyek ExploreSantanaMekar.

| ADR ID | Decision |
|---------|----------|
| ADR-001 | Laravel 13 digunakan sebagai framework utama |
| ADR-002 | PHP 8.3 digunakan sebagai runtime |
| ADR-003 | MySQL digunakan sebagai basis data |
| ADR-004 | Blade + Tailwind CSS 4 + Alpine.js digunakan sebagai frontend |
| ADR-005 | Leaflet + OpenStreetMap digunakan untuk GIS |
| ADR-006 | Laravel Reverb digunakan untuk komunikasi realtime |
| ADR-007 | Registrasi dilakukan oleh pengunjung melalui QR Code |
| ADR-008 | Validasi registrasi dilakukan oleh Tourism Officer |
| ADR-009 | Statistik hanya berasal dari registrasi yang telah divalidasi |
| ADR-010 | Curug Batu Blek menjadi destinasi utama (Highlight Destination) |
| ADR-011 | Seluruh halaman menggunakan Screen ID permanen |
| ADR-012 | Seluruh fitur menggunakan Feature ID permanen |
| ADR-013 | Dashboard menggunakan Event Broadcasting, bukan polling |
| ADR-014 | Website Analytics menjadi bagian dari modul Analytics |

---

# 92. Conclusion

Dokumen Information Architecture menjadi landasan utama dalam penyusunan seluruh modul ExploreSantanaMekar.

Seluruh implementasi frontend, backend, database, desain UI/UX, hingga AI Agent wajib mengacu pada dokumen ini.

Perubahan terhadap struktur informasi hanya dapat dilakukan apabila telah melalui proses evaluasi arsitektur dan pembaruan dokumen PRD.

---

# End of Phase 2

Status : Completed

Next Document

03_Functional_Requirements.md