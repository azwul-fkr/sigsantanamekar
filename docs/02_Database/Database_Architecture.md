# ExploreSantanaMekar

# Database Architecture

---

# Document Information

| Attribute | Value |
|-----------|--------|
| Project | ExploreSantanaMekar |
| Document | Database Architecture |
| Framework | Laravel 13 |
| Database | MySQL 8+ |
| Version | 1.0 |
| Status | Draft |

---

# 1. Purpose

Dokumen ini mendefinisikan arsitektur basis data ExploreSantanaMekar sebagai acuan implementasi database MySQL pada Laravel 13.

Dokumen mencakup struktur data, relasi antar entitas, standar penamaan, strategi migrasi, serta aturan integritas data.

---

# 2. Database Design Principles

Database dirancang berdasarkan prinsip berikut.

- Normalisasi hingga minimal Third Normal Form (3NF).
- Menggunakan Foreign Key untuk menjaga integritas data.
- Menggunakan UUID pada seluruh entitas utama.
- Soft Delete diterapkan pada data utama.
- Timestamp (`created_at` dan `updated_at`) digunakan pada seluruh tabel operasional.
- Data historis tidak dihapus permanen.
- Mendukung pengembangan fitur baru tanpa perubahan struktur besar.

---

# 3. Database Modules

Database dibagi menjadi beberapa domain.

| Module | Description |
|---------|-------------|
| Authentication | Pengguna dan autentikasi |
| Village | Profil desa dan wilayah administratif |
| Tourism | Data destinasi wisata |
| Visitor | Registrasi dan validasi pengunjung |
| GIS | Informasi geografis |
| Content | Berita dan galeri |
| Analytics | Statistik dan snapshot |
| System | Log, audit, dan konfigurasi |

---

# 4. Naming Convention

## Table

- Menggunakan huruf kecil.
- Menggunakan snake_case.
- Menggunakan bentuk jamak.

Contoh:

- users
- tourism_destinations
- visitor_registrations

---

## Column

Menggunakan snake_case.

Contoh:

- destination_name
- created_by
- operational_status

---

## Primary Key

Seluruh tabel utama menggunakan:

- id (UUID)

---

## Foreign Key

Format:

<nama_tabel_tunggal>_id

Contoh:

- destination_id
- village_id
- user_id

---

# 5. Data Integrity Rules

- Seluruh Foreign Key wajib memiliki constraint.
- Tidak diperbolehkan orphan data.
- Relasi One-to-Many dan Many-to-Many harus menggunakan tabel relasi bila diperlukan.
- Data referensi tidak boleh diduplikasi.
- Soft Delete tidak menghapus relasi historis.

---

# 6. Database Standards

Character Set:

- utf8mb4

Collation:

- utf8mb4_unicode_ci

Engine:

- InnoDB

Timezone:

- Asia/Jakarta

Storage Engine:

- Transactional

---

# 7. Primary Key Strategy

ExploreSantanaMekar menggunakan UUID (Universally Unique Identifier) sebagai Primary Key pada seluruh entitas utama.

## UUID Version

Menggunakan UUID Version 7 apabila didukung oleh Laravel dan database.

Apabila tidak tersedia, menggunakan UUID Version 4 sebagai alternatif.

## Tabel yang Menggunakan UUID

- users
- villages
- hamlets
- tourism_destinations
- destination_galleries
- visitor_registrations
- news
- galleries
- map_layers
- public_facilities
- activity_logs
- audit_trails
- monthly_snapshots

Tabel pivot (many-to-many) diperbolehkan menggunakan BIGINT Auto Increment apabila tidak memerlukan identitas publik.

---

# 8. UUID Standards

Seluruh UUID dibuat oleh aplikasi Laravel.

Database tidak membuat UUID secara otomatis.

Primary Key menggunakan tipe:

CHAR(36)

atau

UUID Native apabila versi MySQL mendukung.

Seluruh relasi Foreign Key mengikuti tipe data yang sama.

---

# 9. Architecture Decision

| ADR ID | Decision | Status |
|---------|----------|--------|
| ADR-015 | Seluruh entitas utama menggunakan UUID sebagai Primary Key | Approved |
| ADR-016 | Seluruh URL publik menggunakan Slug, bukan UUID | Approved |
| ADR-017 | Seluruh konten publik mendukung SEO Metadata | Approved |
| ADR-018 | Seluruh konten publik menggunakan Content Lifecycle | Approved |

---

# 10. Public Identifier Strategy

Seluruh halaman yang dapat diakses oleh publik menggunakan **Slug** sebagai identifier pada URL.

UUID hanya digunakan sebagai Primary Key di dalam database dan tidak ditampilkan kepada pengguna.

---

## Public URL

Contoh URL.

Destinasi Wisata

/destination/curug-batu-blek

Berita

/news/festival-curug-batu-blek-2026

Galeri

/gallery/pesona-curug-putih

QR Registrasi

/visit/curug-batu-blek

---

## Slug Rules

Setiap slug harus memenuhi ketentuan berikut.

- Bersifat unik.
- Menggunakan huruf kecil.
- Menggunakan tanda minus (-) sebagai pemisah kata.
- Tidak boleh mengandung spasi.
- Tidak boleh berubah setelah dipublikasikan, kecuali dilakukan oleh Administrator.
- Dibuat otomatis saat data dibuat.
- Administrator dapat mengubah slug apabila diperlukan.

---

## Reserved Slug

Slug berikut tidak boleh digunakan.

- admin
- login
- dashboard
- api
- register
- visitor
- tourism
- destination
- news
- gallery
- gis
- map
- search
- profile
- contact

---

## Route Standard

Contoh route Laravel.

Route::get('/destination/{slug}')

Route::get('/visit/{slug}')

Route::get('/news/{slug}')

Route::get('/gallery/{slug}')

Route::get('/profile')

Route::get('/statistics')

---

## Database Standard

Seluruh tabel publik wajib memiliki kolom berikut.

- id (UUID)
- slug
- name
- created_at
- updated_at

Slug wajib memiliki Unique Index.
---

---

# 11. SEO Metadata Standard

Seluruh konten publik wajib mendukung Search Engine Optimization (SEO).

Metadata disimpan di dalam database sehingga dapat dikelola langsung oleh Administrator tanpa perubahan kode aplikasi.

---

## Supported Content

SEO Metadata diterapkan pada:

- Village Profile
- Tourism Destinations
- News
- Gallery
- Public Pages

---

## Standard Metadata Fields

| Field | Description |
|---------|-------------|
| meta_title | Judul SEO |
| meta_description | Deskripsi SEO |
| meta_keywords | Kata kunci |
| canonical_url | Canonical URL |
| og_title | Open Graph Title |
| og_description | Open Graph Description |
| og_image | Open Graph Image |
| robots | Aturan indexing |

---

## Default Behaviour

Apabila metadata belum diisi.

meta_title

↓

Nama Konten

meta_description

↓

Short Description

og_title

↓

Meta Title

og_description

↓

Meta Description

og_image

↓

Featured Image

robots

↓

index,follow

---

## Character Recommendation

Meta Title

50–60 karakter

Meta Description

120–160 karakter

Meta Keywords

Dipisahkan menggunakan koma.

---

## SEO Rules

Canonical URL wajib tersedia.

Open Graph wajib aktif.

Twitter Card mengikuti Open Graph.

Administrator dapat mengubah metadata kapan saja.

---

# 12. Content Lifecycle Standard

Seluruh konten publik memiliki siklus publikasi yang konsisten.

Status yang tersedia.

- Draft
- Review
- Published
- Archived

---

## Draft

Konten masih dalam proses penulisan.

Belum tampil pada website.

---

## Review

Konten sedang diperiksa.

Belum tampil pada website.

---

## Published

Konten tampil pada website.

Terindeks oleh Search Engine.

---

## Archived

Konten tidak tampil pada website.

Data tetap tersimpan sebagai arsip.

---

## Supported Modules

Content Lifecycle digunakan pada.

- Tourism Destinations
- News
- Gallery
- Village Profile
- Public Pages

---

## Rules

Hanya konten Published yang tampil pada halaman publik.

Status Archived tidak boleh dihapus secara permanen.

Perubahan status dicatat pada Audit Trail.

---

# 13. Standard Content Model

Seluruh tabel yang berisi konten publik mengikuti struktur yang seragam.

Field standar.

- id
- slug
- title atau name
- short_description atau excerpt
- description atau content
- featured_image
- status
- published_at
- created_by
- updated_by
- created_at
- updated_at
- deleted_at
- meta_title
- meta_description
- meta_keywords
- canonical_url
- og_title
- og_description
- og_image
- robots

Field dapat disesuaikan dengan karakteristik masing-masing tabel tanpa menghilangkan konsistensi struktur utama.

---

# 14. Entity Catalog & Data Dictionary

## Purpose

Entity Catalog mendefinisikan seluruh entitas utama yang digunakan pada sistem ExploreSantanaMekar beserta fungsi, kategori data, dan modul yang menggunakannya.

Dokumen ini menjadi dasar dalam pembuatan ERD, Migration Laravel, Model Eloquent, serta struktur Repository.

---

# 15. Entity Classification

Seluruh entitas dikelompokkan menjadi empat kategori.

| Category | Description |
|----------|-------------|
| Master Data | Data utama yang jarang berubah |
| Transaction Data | Data operasional yang terus bertambah |
| Content Data | Data yang ditampilkan pada website |
| System Data | Data internal sistem |

---

# 16. Entity Catalog

| Entity | Category | Module | Description |
|---------|----------|--------|-------------|
| users | Master Data | Authentication | Data Administrator dan Tourism Officer |
| villages | Master Data | Village | Profil Desa Santanamekar |
| hamlets | Master Data | Village | Data dusun/kampung |
| tourism_destinations | Master Data | Tourism | Data destinasi wisata |
| destination_galleries | Content Data | Tourism | Galeri foto destinasi wisata |
| village_facilities | Master Data | GIS | Data fasilitas desa |
| facility_categories | Master Data | GIS | Kategori fasilitas desa |
| map_layers | Master Data | GIS | Layer peta digital |
| news | Content Data | Content | Berita desa |
| galleries | Content Data | Content | Galeri umum desa |
| visitor_registrations | Transaction Data | Visitor | Registrasi pengunjung |
| visitor_validations | Transaction Data | Visitor | Hasil validasi registrasi |
| website_analytics | Transaction Data | Analytics | Statistik pengunjung website |
| monthly_snapshots | Transaction Data | Analytics | Rekap statistik bulanan |
| activity_logs | System Data | System | Riwayat aktivitas pengguna |
| audit_trails | System Data | System | Riwayat perubahan data |
| settings | System Data | System | Konfigurasi aplikasi |

---

# 17. Data Dictionary

## users

### Purpose

Menyimpan seluruh akun yang dapat mengakses sistem.

### Category

Master Data

### Owner

System

### CRUD

- Create : Administrator
- Read : Administrator
- Update : Administrator
- Delete : Soft Delete

---

## villages

### Purpose

Menyimpan profil Desa Santanamekar.

### Category

Master Data

### Owner

Administrator

### Expected Record

1 Data Desa

---

## hamlets

### Purpose

Menyimpan data dusun atau kampung yang berada di Desa Santanamekar.

### Category

Master Data

### Owner

Administrator

### Relation

1 Village

↓

N Hamlets

---

## tourism_destinations

### Purpose

Menyimpan seluruh informasi destinasi wisata.

### Category

Master Data

### Owner

Administrator

### Relation

1 Destination

↓

N Visitor Registrations

↓

N Destination Galleries

---

## destination_galleries

### Purpose

Menyimpan dokumentasi foto destinasi wisata.

### Category

Content Data

### Owner

Administrator

---

## village_facilities

### Purpose

Menyimpan seluruh fasilitas yang terdapat di Desa Santanamekar.

Contoh:

- Kantor Desa
- Puskesmas
- Posyandu
- Sekolah
- Tempat Ibadah
- Lapangan
- Balai Desa

### Category

Master Data

### Owner

Administrator

---

## facility_categories

### Purpose

Mengelompokkan jenis fasilitas desa.

Contoh:

- Pendidikan
- Kesehatan
- Pemerintahan
- Ibadah
- Olahraga
- Sosial

### Category

Master Data

### Owner

Administrator

---

## map_layers

### Purpose

Menyimpan layer yang digunakan pada peta interaktif.

Contoh Layer:

- Destinasi Wisata
- Sungai
- Jalan
- Dusun
- Batas Desa
- Fasilitas Desa

### Category

Master Data

### Owner

Administrator

---

## news

### Purpose

Menyimpan berita dan informasi desa.

### Category

Content Data

### Owner

Administrator

---

## galleries

### Purpose

Menyimpan galeri umum Desa Santanamekar.

### Category

Content Data

### Owner

Administrator

---

## visitor_registrations

### Purpose

Menyimpan data registrasi pengunjung sebelum dilakukan validasi oleh Tourism Officer.

### Category

Transaction Data

### Owner

Guest

### Status

- Pending
- Approved
- Rejected
- Expired

---

## visitor_validations

### Purpose

Menyimpan riwayat proses validasi registrasi pengunjung.

### Category

Transaction Data

### Owner

Tourism Officer

---

## website_analytics

### Purpose

Menyimpan data statistik kunjungan website.

Data yang dicatat meliputi:

- Device
- Browser
- Operating System
- Referrer
- Landing Page
- Session Duration

### Category

Transaction Data

### Owner

System

---

## monthly_snapshots

### Purpose

Menyimpan rekap statistik bulanan sebagai arsip permanen.

### Category

Transaction Data

### Owner

System

---

## activity_logs

### Purpose

Menyimpan aktivitas pengguna di dalam sistem.

Aktivitas meliputi:

- Login
- Logout
- Registrasi
- Validasi
- Export Laporan

### Category

System Data

### Owner

System

---

## audit_trails

### Purpose

Menyimpan seluruh riwayat perubahan data.

Audit Trail mencatat:

- Data sebelum perubahan
- Data sesudah perubahan
- Waktu perubahan
- Pengguna yang melakukan perubahan

### Category

System Data

### Owner

System

---

## settings

### Purpose

Menyimpan konfigurasi global aplikasi.

Contoh konfigurasi:

- Nama Website
- Logo Website
- Email
- Nomor Telepon
- Alamat Desa
- Koordinat Desa
- Link Google Maps
- Media Sosial
- Default Kapasitas Destinasi

### Category

System Data

### Owner

Administrator

---

# 18. Relationship Matrix

## Purpose

Relationship Matrix mendefinisikan hubungan antar entitas pada sistem ExploreSantanaMekar.

Dokumen ini menjadi acuan dalam pembuatan:

- Entity Relationship Diagram (ERD)
- Foreign Key
- Laravel Eloquent Relationship
- Database Migration

Seluruh relasi hanya dibuat apabila benar-benar dibutuhkan oleh proses bisnis.

---

# 19. Entity Relationship Matrix

| Parent Entity | Child Entity | Relationship | Description |
|---------------|--------------|--------------|-------------|
| villages | hamlets | 1 : N | Satu desa memiliki banyak dusun/kampung |
| users | tourism_destinations | 1 : N | Administrator membuat dan memperbarui data destinasi |
| tourism_destinations | destination_galleries | 1 : N | Satu destinasi memiliki banyak foto |
| facility_categories | village_facilities | 1 : N | Satu kategori memiliki banyak fasilitas |
| tourism_destinations | visitor_registrations | 1 : N | Satu destinasi memiliki banyak registrasi pengunjung |
| visitor_registrations | visitor_validations | 1 : 1 | Satu registrasi memiliki satu proses validasi |
| users | visitor_validations | 1 : N | Tourism Officer melakukan banyak validasi |
| users | news | 1 : N | Administrator membuat berita |
| users | galleries | 1 : N | Administrator mengunggah galeri |
| users | activity_logs | 1 : N | Setiap pengguna memiliki riwayat aktivitas |
| users | audit_trails | 1 : N | Setiap perubahan data dicatat berdasarkan pengguna |

---

# 20. Relationship Summary

## Village Module

villages

↓

hamlets

---

## Tourism Module

tourism_destinations

↓

destination_galleries

↓

visitor_registrations

↓

visitor_validations

---

## GIS Module

facility_categories

↓

village_facilities

---

## Content Module

users

↓

news

↓

galleries

---

## System Module

users

↓

activity_logs

↓

audit_trails

---

# 21. Laravel Relationship Mapping

## villages

hasMany(Hamlet)

---

## hamlets

belongsTo(Village)

---

## tourism_destinations

hasMany(DestinationGallery)

hasMany(VisitorRegistration)

---

## destination_galleries

belongsTo(TourismDestination)

---

## visitor_registrations

belongsTo(TourismDestination)

hasOne(VisitorValidation)

---

## visitor_validations

belongsTo(VisitorRegistration)

belongsTo(User)

---

## users

hasMany(TourismDestination)

hasMany(News)

hasMany(Gallery)

hasMany(VisitorValidation)

hasMany(ActivityLog)

hasMany(AuditTrail)

---

## news

belongsTo(User)

---

## galleries

belongsTo(User)

---

## village_facilities

belongsTo(FacilityCategory)

---

## facility_categories

hasMany(VillageFacility)

---

## activity_logs

belongsTo(User)

---

## audit_trails

belongsTo(User)

---

# 22. Relationship Constraints

Seluruh Foreign Key wajib menggunakan Referential Integrity.

Aturan yang digunakan:

- Parent tidak dapat dihapus apabila masih memiliki Child yang aktif.
- Soft Delete digunakan pada entitas utama.
- Child mengikuti status Parent apabila diperlukan oleh proses bisnis.
- Foreign Key menggunakan UUID sesuai standar sistem.

---

# 23. Cascade Strategy

| Parent | Child | On Update | On Delete |
|----------|--------|-----------|-----------|
| villages | hamlets | CASCADE | RESTRICT |
| tourism_destinations | destination_galleries | CASCADE | CASCADE |
| tourism_destinations | visitor_registrations | CASCADE | RESTRICT |
| visitor_registrations | visitor_validations | CASCADE | RESTRICT |
| facility_categories | village_facilities | CASCADE | RESTRICT |
| users | news | CASCADE | RESTRICT |
| users | galleries | CASCADE | RESTRICT |
| users | activity_logs | CASCADE | RESTRICT |
| users | audit_trails | CASCADE | RESTRICT |

---

# 24. Relationship Validation Rules

Seluruh relasi harus memenuhi ketentuan berikut.

- Tidak boleh terdapat orphan record.
- Foreign Key wajib mengacu pada Primary Key yang valid.
- UUID Parent dan Child harus menggunakan tipe data yang sama.
- Relasi harus mengikuti proses bisnis yang telah didefinisikan pada Phase 5 (Business Rules).
- Relasi tidak boleh dibuat apabila tidak memiliki kebutuhan bisnis yang jelas.

---

# 25. Entity Relationship Diagram (ERD)

## Purpose

Entity Relationship Diagram (ERD) menggambarkan struktur hubungan antar entitas pada sistem ExploreSantanaMekar.

ERD menjadi dasar implementasi:

- MySQL Database
- Laravel Migration
- Eloquent Model
- Repository Pattern

Dokumen ERD dibagi menjadi tiga tingkat agar mudah dipahami dan dipelihara.

---

# 26. Conceptual ERD

Conceptual ERD hanya menunjukkan hubungan antar entitas tanpa atribut.

```text
                    +----------------+
                    |    villages    |
                    +----------------+
                            │
                            │ 1
                            │
                            │ N
                    +----------------+
                    |    hamlets     |
                    +----------------+

                           

+----------------+          +-------------------------+
|     users      |─────────▶| tourism_destinations    |
+----------------+   1:N    +-------------------------+
        │                           │
        │                           │
        │                           │1
        │                           │
        │                           │N
        │                  +-------------------------+
        │                  | destination_galleries   |
        │                  +-------------------------+
        │
        │
        │                  +-------------------------+
        └─────────────────▶| news                    |
                           +-------------------------+

        │
        └─────────────────▶+-------------------------+
                            | galleries              |
                            +-------------------------+


+-------------------------+
| tourism_destinations    |
+-------------------------+
            │
            │1
            │
            │N
+---------------------------+
| visitor_registrations     |
+---------------------------+
            │
            │1
            │
            │1
+---------------------------+
| visitor_validations       |
+---------------------------+


+-------------------------+
| facility_categories     |
+-------------------------+
            │
            │1
            │
            │N
+-------------------------+
| village_facilities      |
+-------------------------+


+----------------+
| users          |
+----------------+
     │
     ├──────────────▶ activity_logs
     │
     └──────────────▶ audit_trails


website_analytics

monthly_snapshots

settings
```

---

# 27. Logical ERD

Logical ERD mulai memperlihatkan Primary Key dan Foreign Key.

## villages

PK

- id (UUID)

---

## hamlets

PK

- id

FK

- village_id

---

## users

PK

- id

---

## tourism_destinations

PK

- id

FK

- created_by

FK

- updated_by

---

## destination_galleries

PK

- id

FK

- destination_id

---

## facility_categories

PK

- id

---

## village_facilities

PK

- id

FK

- facility_category_id

---

## news

PK

- id

FK

- created_by

FK

- updated_by

---

## galleries

PK

- id

FK

- created_by

FK

- updated_by

---

## visitor_registrations

PK

- id

FK

- destination_id

---

## visitor_validations

PK

- id

FK

- registration_id

FK

- validated_by

---

## website_analytics

PK

- id

---

## monthly_snapshots

PK

- id

---

## activity_logs

PK

- id

FK

- user_id

---

## audit_trails

PK

- id

FK

- user_id

---

## settings

PK

- id

---

# 28. Physical ERD

Physical ERD diimplementasikan menggunakan MySQL 8+.

Standar yang digunakan:

Primary Key

UUID

Foreign Key

UUID

Charset

utf8mb4

Engine

InnoDB

Soft Delete

Ya (pada tabel utama)

Timestamp

Ya

Audit Trail

Ya

---

# 29. Cardinality

| Parent | Child | Cardinality |
|----------|--------|-------------|
| villages | hamlets | 1 : N |
| users | tourism_destinations | 1 : N |
| tourism_destinations | destination_galleries | 1 : N |
| tourism_destinations | visitor_registrations | 1 : N |
| visitor_registrations | visitor_validations | 1 : 1 |
| users | visitor_validations | 1 : N |
| facility_categories | village_facilities | 1 : N |
| users | news | 1 : N |
| users | galleries | 1 : N |
| users | activity_logs | 1 : N |
| users | audit_trails | 1 : N |

---

# 30. Database Normalization

Seluruh tabel dirancang mengikuti Third Normal Form (3NF).

Aturan yang diterapkan:

- Tidak terdapat repeating groups.
- Tidak terdapat partial dependency.
- Tidak terdapat transitive dependency.
- Data referensi dipisahkan ke tabel master.
- Data transaksi dipisahkan dari data master.
- Data historis dipisahkan dari data operasional.

---

# 31. ERD Validation Checklist

Sebelum implementasi migration Laravel, seluruh ERD harus memenuhi ketentuan berikut.

- Seluruh Primary Key menggunakan UUID.
- Seluruh Foreign Key menggunakan UUID.
- Tidak terdapat circular relationship.
- Tidak terdapat orphan relationship.
- Seluruh relasi mengikuti Business Rules.
- Seluruh relasi mengikuti Functional Requirements.
- Seluruh tabel mengikuti Naming Convention.
- Seluruh tabel mengikuti Content Model apabila termasuk konten publik.
- Seluruh tabel siap diimplementasikan menggunakan Laravel Migration.

---

# 32. Table Specification

## Purpose

Table Specification mendefinisikan struktur teknis setiap tabel yang akan diimplementasikan pada MySQL menggunakan Laravel Migration.

Spesifikasi meliputi:

- Nama Field
- Tipe Data
- Nullable
- Default Value
- Index
- Keterangan

Seluruh tabel mengikuti standar:

- UUID sebagai Primary Key
- Soft Delete pada tabel utama
- Timestamp Laravel
- utf8mb4
- InnoDB

---

# AUTHENTICATION MODULE

## users

### Purpose

Menyimpan akun Administrator dan Tourism Officer.

| Field | Type | Null | Index | Description |
|---------|------|------|-------|-------------|
| id | UUID | No | PK | Primary Key |
| name | VARCHAR(150) | No | - | Nama lengkap |
| username | VARCHAR(100) | No | UNIQUE | Username |
| email | VARCHAR(150) | No | UNIQUE | Email |
| password | VARCHAR(255) | No | - | Password Hash |
| role | ENUM | No | INDEX | administrator, tourism_officer |
| avatar | VARCHAR(255) | Yes | - | Foto profil |
| phone | VARCHAR(30) | Yes | - | Nomor telepon |
| last_login_at | TIMESTAMP | Yes | - | Login terakhir |
| remember_token | VARCHAR(100) | Yes | - | Laravel |
| created_at | TIMESTAMP | No | - | Timestamp |
| updated_at | TIMESTAMP | No | - | Timestamp |
| deleted_at | TIMESTAMP | Yes | INDEX | Soft Delete |

---

# VILLAGE MODULE

## villages

### Purpose

Menyimpan profil Desa Santanamekar.

Expected Record:

1

| Field | Type | Null | Index | Description |
|---------|------|------|-------|-------------|
| id | UUID | No | PK | Primary Key |
| slug | VARCHAR(150) | No | UNIQUE | URL |
| village_name | VARCHAR(200) | No | - | Nama Desa |
| village_head | VARCHAR(150) | Yes | - | Kepala Desa |
| address | TEXT | Yes | - | Alamat |
| district | VARCHAR(150) | Yes | - | Kecamatan |
| regency | VARCHAR(150) | Yes | - | Kabupaten |
| province | VARCHAR(150) | Yes | - | Provinsi |
| postal_code | VARCHAR(10) | Yes | - | Kode Pos |
| latitude | DECIMAL(10,8) | Yes | - | Latitude |
| longitude | DECIMAL(11,8) | Yes | - | Longitude |
| area_km2 | DECIMAL(10,2) | Yes | - | Luas Wilayah |
| population | INTEGER | Yes | - | Jumlah Penduduk |
| description | LONGTEXT | Yes | - | Profil Desa |
| featured_image | VARCHAR(255) | Yes | - | Gambar Utama |
| status | ENUM | No | INDEX | draft, review, published, archived |
| published_at | TIMESTAMP | Yes | - | Tanggal Publish |
| meta_title | VARCHAR(255) | Yes | - | SEO |
| meta_description | TEXT | Yes | - | SEO |
| meta_keywords | TEXT | Yes | - | SEO |
| canonical_url | VARCHAR(255) | Yes | - | SEO |
| og_title | VARCHAR(255) | Yes | - | Open Graph |
| og_description | TEXT | Yes | - | Open Graph |
| og_image | VARCHAR(255) | Yes | - | Open Graph |
| robots | VARCHAR(50) | No | - | index,follow |
| created_by_user_id | UUID | Yes | INDEX | User |
| updated_by_user_id | UUID | Yes | INDEX | User |
| created_at | TIMESTAMP | No | - | Timestamp |
| updated_at | TIMESTAMP | No | - | Timestamp |
| deleted_at | TIMESTAMP | Yes | INDEX | Soft Delete |

---

## hamlets

### Purpose

Menyimpan data dusun/kampung.

| Field | Type | Null | Index | Description |
|---------|------|------|-------|-------------|
| id | UUID | No | PK | Primary Key |
| village_id | UUID | No | INDEX | FK villages |
| hamlet_name | VARCHAR(150) | No | - | Nama Dusun |
| head_name | VARCHAR(150) | Yes | - | Kepala Dusun |
| area_km2 | DECIMAL(10,2) | Yes | - | Luas Wilayah |
| population | INTEGER | Yes | - | Jumlah Penduduk |
| description | TEXT | Yes | - | Deskripsi |
| created_at | TIMESTAMP | No | - | Timestamp |
| updated_at | TIMESTAMP | No | - | Timestamp |
| deleted_at | TIMESTAMP | Yes | INDEX | Soft Delete |

---

# 33. Migration Strategy

## Purpose

Migration Strategy mendefinisikan urutan pembuatan tabel pada Laravel 13 agar seluruh Foreign Key dapat dibuat tanpa menghasilkan dependency error.

Migration harus mengikuti urutan ini dan tidak boleh diubah tanpa perubahan pada arsitektur database.

---

# 34. Migration Principles

Seluruh migration mengikuti standar berikut.

- Menggunakan Laravel Migration.
- Menggunakan UUID sebagai Primary Key.
- Menggunakan Foreign Key Constraint.
- Menggunakan Soft Delete pada tabel utama.
- Menggunakan Timestamp Laravel.
- Menggunakan InnoDB.
- Menggunakan utf8mb4.

---

# 35. Migration Order

## Step 1 — Authentication

01_create_users_table

Keterangan:

Tidak memiliki dependency.

---

## Step 2 — Village

02_create_villages_table

03_create_hamlets_table

Dependency:

villages

↓

hamlets

---

## Step 3 — GIS

04_create_facility_categories_table

05_create_village_facilities_table

06_create_map_layers_table

Dependency:

facility_categories

↓

village_facilities

map_layers tidak memiliki dependency.

---

## Step 4 — Tourism

07_create_tourism_destinations_table

08_create_destination_galleries_table

Dependency:

tourism_destinations

↓

destination_galleries

---

## Step 5 — Content

09_create_news_table

10_create_galleries_table

Dependency:

users

↓

news

↓

galleries

---

## Step 6 — Visitor

11_create_visitor_registrations_table

12_create_visitor_validations_table

Dependency:

tourism_destinations

↓

visitor_registrations

↓

visitor_validations

---

## Step 7 — Analytics

13_create_website_analytics_table

14_create_monthly_snapshots_table

Dependency:

Tidak memiliki Foreign Key wajib.

---

## Step 8 — System

15_create_activity_logs_table

16_create_audit_trails_table

17_create_settings_table

Dependency:

users

↓

activity_logs

↓

audit_trails

settings tidak memiliki dependency.

---

# 36. Migration Dependency Graph

users
│
├──────────────► tourism_destinations
│                     │
│                     └────────► destination_galleries
│                     │
│                     └────────► visitor_registrations
│                                      │
│                                      ▼
│                              visitor_validations
│
├──────────────► news
│
├──────────────► galleries
│
├──────────────► activity_logs
│
└──────────────► audit_trails


villages
│
└──────────────► hamlets


facility_categories
│
└──────────────► village_facilities


website_analytics

monthly_snapshots

map_layers

settings

---

# 37. Migration Rules

Seluruh migration wajib memenuhi ketentuan berikut.

- UUID digunakan sebagai Primary Key.
- Foreign Key menggunakan UUID.
- Nama tabel menggunakan snake_case bentuk jamak.
- Nama kolom menggunakan snake_case.
- Foreign Key mengikuti format:

<nama_tabel_tunggal>_id

Contoh:

- village_id
- destination_id
- user_id

Kolom audit mengikuti standar:

- created_by_user_id
- updated_by_user_id
- validated_by_user_id

---

# 38. Rollback Strategy

Rollback dilakukan menggunakan urutan kebalikan dari migration.

Contoh:

17_create_settings_table

↓

16_create_audit_trails_table

↓

15_create_activity_logs_table

↓

...

↓

01_create_users_table

Hal ini bertujuan untuk menghindari kegagalan rollback akibat Foreign Key Constraint.

---

# 39. Migration Validation Checklist

Sebelum migration dijalankan, pastikan:

- Seluruh nama tabel sesuai Naming Convention.
- Seluruh Foreign Key mengacu pada tabel yang sudah dibuat.
- Tidak terdapat circular dependency.
- UUID diterapkan pada seluruh Primary Key utama.
- Seluruh tabel utama memiliki created_at dan updated_at.
- Soft Delete diterapkan pada tabel utama sesuai Database Architecture.
- Migration dapat dijalankan menggunakan:

php artisan migrate:fresh --seed

tanpa menghasilkan error.

---

# 40. Expected Migration Result

Apabila seluruh migration berhasil dijalankan, sistem akan menghasilkan:

- 17 tabel utama.
- Seluruh Foreign Key aktif.
- Seluruh Index aktif.
- Seluruh Constraint aktif.
- Database siap digunakan untuk proses seeding dan implementasi Laravel 13.

---

# 41. Seeder Strategy

## Purpose

Seeder Strategy mendefinisikan urutan dan jenis data awal yang harus tersedia setelah proses instalasi aplikasi ExploreSantanaMekar.

Seluruh Seeder dibuat menggunakan Laravel Seeder dan dijalankan melalui:

```bash
php artisan migrate:fresh --seed
```

Seeder tidak digunakan untuk menghasilkan data acak yang tidak diperlukan, tetapi untuk menyediakan data awal yang dibutuhkan agar sistem dapat langsung digunakan.

---

# 42. Seeder Principles

Seluruh Seeder mengikuti prinsip berikut.

- Data harus konsisten dengan Business Rules.
- Tidak menghasilkan data duplikat.
- Aman dijalankan berulang kali pada lingkungan development.
- Menggunakan UUID.
- Menggunakan data yang realistis.
- Tidak menyimpan password dalam bentuk plaintext.

---

# 43. Seeder Execution Order

Seeder dijalankan dengan urutan berikut.

| Order | Seeder | Description |
|--------|--------|-------------|
| 1 | UserSeeder | Administrator dan Tourism Officer |
| 2 | VillageSeeder | Profil Desa Santanamekar |
| 3 | HamletSeeder | Data dusun/kampung |
| 4 | FacilityCategorySeeder | Kategori fasilitas desa |
| 5 | VillageFacilitySeeder | Data fasilitas desa |
| 6 | TourismDestinationSeeder | Data destinasi wisata |
| 7 | DestinationGallerySeeder | Galeri destinasi |
| 8 | NewsSeeder | Berita awal |
| 9 | GallerySeeder | Galeri umum |
| 10 | SettingsSeeder | Konfigurasi aplikasi |

Seeder berikut tidak memiliki data awal dan akan terisi melalui aktivitas sistem.

- VisitorRegistrationSeeder
- VisitorValidationSeeder
- WebsiteAnalyticsSeeder
- MonthlySnapshotSeeder
- ActivityLogSeeder
- AuditTrailSeeder

---

# 44. Seeder Detail

## UserSeeder

Membuat akun awal sistem.

Data minimal.

- Administrator
- Tourism Officer

Password menggunakan Hash Laravel.

Role mengikuti Business Rules.

---

## VillageSeeder

Membuat data profil Desa Santanamekar.

Jumlah data.

1 Record.

---

## HamletSeeder

Mengisi seluruh dusun atau kampung di Desa Santanamekar.

Data disesuaikan dengan data resmi desa.

---

## FacilityCategorySeeder

Membuat kategori fasilitas.

Minimal.

- Pendidikan
- Kesehatan
- Pemerintahan
- Ibadah
- Olahraga
- Sosial

---

## VillageFacilitySeeder

Mengisi fasilitas desa berdasarkan data resmi.

Contoh.

- Kantor Desa
- Puskesmas
- Posyandu
- Sekolah
- Tempat Ibadah

---

## TourismDestinationSeeder

Mengisi seluruh destinasi wisata.

Minimal mencakup seluruh destinasi yang berada di Desa Santanamekar.

Curug Batu Blek ditetapkan sebagai destinasi unggulan.

Status awal.

Published

Status Operasional.

Open

---

## DestinationGallerySeeder

Mengisi dokumentasi awal setiap destinasi.

Minimal satu gambar untuk setiap destinasi.

---

## NewsSeeder

Mengisi berita awal.

Berita digunakan sebagai contoh tampilan website dan dapat diperbarui oleh Administrator.

---

## GallerySeeder

Mengisi galeri umum desa.

---

## SettingsSeeder

Mengisi konfigurasi awal aplikasi.

Meliputi.

- Nama Website
- Logo
- Favicon
- Email
- Nomor Telepon
- Alamat Desa
- Koordinat Desa
- Link Google Maps
- Media Sosial
- Default SEO
- Default Capacity
- Timezone
- Bahasa

---

# 45. Seeder Validation

Setelah seluruh Seeder dijalankan, sistem harus memenuhi kondisi berikut.

- Administrator dapat login.
- Tourism Officer dapat login.
- Profil Desa tersedia.
- Seluruh dusun tersedia.
- Seluruh kategori fasilitas tersedia.
- Seluruh destinasi wisata tersedia.
- Curug Batu Blek menjadi destinasi unggulan.
- Berita awal tersedia.
- Galeri awal tersedia.
- Konfigurasi aplikasi tersedia.

---

# 46. Production Rules

Pada lingkungan Production.

Seeder hanya digunakan untuk.

- Administrator
- Settings
- Data Referensi

Seeder tidak digunakan untuk.

- Registrasi Pengunjung
- Validasi Pengunjung
- Activity Log
- Audit Trail
- Website Analytics
- Monthly Snapshot

Data tersebut hanya dihasilkan oleh aktivitas sistem.

---

# 47. Development Rules

Pada lingkungan Development.

Seeder dapat digunakan untuk.

- Pengujian fitur.
- Demonstrasi sistem.
- Validasi relasi database.
- Pengujian dashboard.
- Pengujian laporan.

Apabila diperlukan data tambahan, gunakan Factory Laravel tanpa mengubah Seeder utama.

---

# 48. Database Initialization Checklist

Database dinyatakan siap digunakan apabila.

- Seluruh Migration berhasil dijalankan.
- Seluruh Seeder berhasil dijalankan.
- Tidak terdapat Foreign Key Error.
- Tidak terdapat Duplicate Data.
- Administrator dapat login.
- Tourism Officer dapat login.
- Seluruh data referensi tersedia.
- Website dapat menampilkan data awal tanpa error.

---

