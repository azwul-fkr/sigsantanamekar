# ExploreSantanaMekar

# Request Validation

---

# Document Information

| Attribute | Value |
|-----------|--------|
| Project | ExploreSantanaMekar |
| Document | Request Validation |
| Framework | Laravel 13 |
| PHP | 8.3 |
| Version | 1.0 |
| Status | Draft |

---

# 1. Purpose

Dokumen ini mendefinisikan seluruh Form Request Validation yang digunakan pada sistem ExploreSantanaMekar.

Validation dilakukan menggunakan Laravel Form Request.

Seluruh Business Rule tetap berada pada Service Layer.

Form Request hanya bertanggung jawab terhadap validasi data yang dikirim pengguna.

---

# 2. Validation Principles

Seluruh Request mengikuti prinsip berikut.

- Satu Request untuk satu aksi.
- Menggunakan Authorization().
- Menggunakan Rules().
- Menggunakan Custom Message.
- Menggunakan Attribute Translation.
- Tidak mengandung Business Logic.

---

# 3. Request Structure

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

---

# 4. Authentication Module

## LoginRequest

Digunakan oleh

AuthenticationController

Validasi.

- username → required
- password → required

Role.

- Administrator
- Tourism Officer

---

# 5. Village Module

## UpdateVillageRequest

Digunakan oleh

Admin/VillageController

Validasi.

- village_name
- village_head
- address
- district
- regency
- province
- postal_code
- latitude
- longitude
- area_km2
- population
- description

Semua mengikuti Database Specification.

---

## StoreHamletRequest

Validasi.

- hamlet_name
- head_name
- area_km2
- population
- description

---

## UpdateHamletRequest

Validasi sama seperti StoreHamletRequest.

---

# 6. Tourism Module

## StoreDestinationRequest

Validasi.

- name
- slug
- short_description
- description
- latitude
- longitude
- capacity
- operational_status
- featured_image

---

## UpdateDestinationRequest

Validasi sama dengan StoreDestinationRequest.

---

## UploadDestinationGalleryRequest

Validasi.

- image
- caption

---

# 7. Visitor Module

## StoreVisitorRegistrationRequest

Digunakan pada.

SCR-006

Field.

- visitor_name
- phone
- origin
- gender
- age_group
- total_ticket
- transportation
- visit_date

Business Flow

Guest

↓

Validation

↓

VisitorRegistrationService

↓

Status Pending

↓

Database

↓

Success

---

## ApproveVisitorRequest

Role

Tourism Officer

Business Flow

Pending

↓

Validation

↓

Policy

↓

VisitorValidationService

↓

Update Visitor Registration

↓

Insert Visitor Validation

↓

Realtime Counter

↓

Analytics

↓

Success

---

## RejectVisitorRequest

Role

Tourism Officer

Business Flow

Pending

↓

Validation

↓

Policy

↓

VisitorValidationService

↓

Rejected

---

# 8. GIS Module

## StoreGISRequest

Validasi.

- latitude
- longitude
- title
- layer_type

---

## UpdateGISRequest

Validasi sama.

---

# 9. Content Module

## StoreNewsRequest

Validasi.

- title
- slug
- summary
- content
- featured_image
- status

---

## UpdateNewsRequest

Sama.

---

## StoreGalleryRequest

Validasi.

- title
- image
- description

---

## UpdateGalleryRequest

Sama.

---

# 10. User Module

## StoreUserRequest

Validasi.

- name
- username
- email
- password
- role

---

## UpdateUserRequest

Validasi.

- name
- username
- email
- role

Password bersifat opsional saat pembaruan.

---

# 11. Setting Module

## UpdateSettingRequest

Validasi.

- site_name
- logo
- favicon
- email
- phone
- address
- timezone
- language

---

# 12. Main Action Mapping

| Action | Request | Service |
|----------|------------------------------|------------------------------|
| Login | LoginRequest | AuthenticationService |
| Update Village | UpdateVillageRequest | VillageService |
| Store Hamlet | StoreHamletRequest | HamletService |
| Update Hamlet | UpdateHamletRequest | HamletService |
| Store Destination | StoreDestinationRequest | DestinationService |
| Update Destination | UpdateDestinationRequest | DestinationService |
| Upload Destination Gallery | UploadDestinationGalleryRequest | DestinationGalleryService |
| Register Visitor | StoreVisitorRegistrationRequest | VisitorRegistrationService |
| Approve Visitor | ApproveVisitorRequest | VisitorValidationService |
| Reject Visitor | RejectVisitorRequest | VisitorValidationService |
| Store GIS | StoreGISRequest | GISService |
| Update GIS | UpdateGISRequest | GISService |
| Store News | StoreNewsRequest | NewsService |
| Update News | UpdateNewsRequest | NewsService |
| Store Gallery | StoreGalleryRequest | GalleryService |
| Update Gallery | UpdateGalleryRequest | GalleryService |
| Store User | StoreUserRequest | UserService |
| Update User | UpdateUserRequest | UserService |
| Update Settings | UpdateSettingRequest | SettingService |

---

# 13. Validation Error Response

Seluruh error validasi ditampilkan dalam Bahasa Indonesia.

Contoh.

- Nama wajib diisi.
- Email tidak valid.
- Nomor telepon tidak valid.
- Jumlah tiket minimal 1.
- Koordinat tidak valid.

Pesan kesalahan harus jelas dan mudah dipahami.

---

# 14. Validation Checklist

Pastikan.

- Setiap Form memiliki Form Request.
- Tidak terdapat Business Logic.
- Authorization aktif.
- Menggunakan Custom Message.
- Menggunakan Attribute Translation.
- Mengikuti Database Architecture.
- Mengikuti Business Rules.
- Mengikuti UI Specification.

---

# End of Request Validation