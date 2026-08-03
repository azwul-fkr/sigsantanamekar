# ExploreSantanaMekar

# Authorization

---

# Document Information

| Attribute | Value |
|-----------|--------|
| Project | ExploreSantanaMekar |
| Document | Authorization |
| Framework | Laravel 13 |
| PHP | 8.3 |
| Version | 1.0 |
| Status | Draft |

---

# 1. Purpose

Dokumen ini mendefinisikan hak akses seluruh pengguna pada sistem ExploreSantanaMekar.

Authorization menggunakan kombinasi:

- Middleware
- Laravel Policy
- Service Layer Validation

Authorization merupakan lapisan keamanan kedua setelah Authentication.

---

# 2. Authorization Principles

Seluruh hak akses mengikuti prinsip berikut.

- Least Privilege.
- Role Based Access Control (RBAC).
- Policy Based Authorization.
- Default Deny.
- Audit Friendly.

Apabila suatu aksi tidak didefinisikan pada dokumen ini, maka aksi tersebut dianggap tidak diperbolehkan.

---

# 3. User Roles

Sistem memiliki dua role.

## Administrator

Memiliki hak penuh terhadap seluruh data master, konfigurasi, konten, dan laporan.

---

## Tourism Officer

Memiliki hak untuk mengelola operasional registrasi dan validasi pengunjung wisata serta melihat laporan yang berkaitan dengan operasional wisata.

Tidak memiliki hak mengubah data master desa maupun konfigurasi sistem.

---

# 4. Authorization Flow

HTTP Request

↓

Authentication

↓

Middleware

↓

Policy

↓

Service Layer

↓

Database

Apabila salah satu tahapan gagal maka proses dihentikan dan sistem mengembalikan HTTP 403 Forbidden.

---

# 5. Resource Permission Matrix

| Resource | Administrator | Tourism Officer |
|----------|---------------|-----------------|
| Dashboard | View | View |
| Village | View, Update | View |
| Hamlet | CRUD | View |
| Tourism Destination | CRUD | View |
| Destination Gallery | CRUD | View |
| GIS Layer | CRUD | View |
| Village Facility | CRUD | View |
| News | CRUD | View |
| Gallery | CRUD | View |
| User | CRUD | - |
| Website Analytics | View | View |
| Visitor Registration | View | View |
| Visitor Validation | View | Approve, Reject |
| Reports | Export | Export (Wisata) |
| Settings | Update | - |
| Activity Log | View | - |
| Audit Trail | View | - |

---

# 6. Policy List

| Policy | Resource |
|---------|----------|
| VillagePolicy | Village |
| HamletPolicy | Hamlet |
| TourismDestinationPolicy | TourismDestination |
| DestinationGalleryPolicy | DestinationGallery |
| GISPolicy | MapLayer |
| FacilityPolicy | VillageFacility |
| NewsPolicy | News |
| GalleryPolicy | Gallery |
| UserPolicy | User |
| VisitorRegistrationPolicy | VisitorRegistration |
| VisitorValidationPolicy | VisitorValidation |
| ReportPolicy | Report |
| SettingPolicy | Setting |

---

# 7. Policy Rules

## Administrator

Administrator diperbolehkan:

- View
- Create
- Update
- Delete
- Publish
- Archive
- Export

Pada seluruh Resource sesuai Business Rules.

---

## Tourism Officer

Tourism Officer diperbolehkan:

- View Dashboard
- View Destinations
- View Visitor Registrations
- Approve Registration
- Reject Registration
- Export Monthly Tourism Report

Tidak diperbolehkan:

- Mengubah data desa.
- Mengubah data wisata.
- Mengubah GIS.
- Mengubah berita.
- Mengubah galeri.
- Mengubah pengguna.
- Mengubah pengaturan sistem.

---

# 8. Authorization Matrix by Screen

| Screen | Administrator | Tourism Officer |
|---------|---------------|-----------------|
| SCR-001 Homepage | View | View |
| SCR-002 Village Profile | View | View |
| SCR-003 Village Statistics | View | View |
| SCR-004 Tourism Explorer | View | View |
| SCR-005 Destination Detail | View | View |
| SCR-006 Visitor Registration | Public | Public |
| SCR-007 Interactive GIS | View | View |
| SCR-008 Officer Dashboard | - | View |
| SCR-009 Admin Dashboard | View | - |
| SCR-010 Login | Public | Public |

---

# 9. Middleware Mapping

| Middleware | Role |
|-------------|------|
| auth | Administrator, Tourism Officer |
| administrator | Administrator |
| tourism_officer | Tourism Officer |

---

# 10. Security Rules

Seluruh aksi berikut wajib melewati Policy.

- Create
- Update
- Delete
- Publish
- Archive
- Approve
- Reject
- Export
- Update Settings

Policy tidak diterapkan pada halaman publik.

---

# 11. Audit Rules

Setiap aksi berikut wajib dicatat pada Activity Log dan Audit Trail.

- Login
- Logout
- Create
- Update
- Delete
- Publish
- Archive
- Approve Registration
- Reject Registration
- Export Report
- Update Settings

---

# 12. Authorization Validation Checklist

Pastikan.

- Seluruh Resource memiliki Policy.
- Seluruh Route menggunakan Middleware.
- Tidak terdapat hak akses yang bertentangan.
- Tourism Officer tidak dapat mengakses Resource Administrator.
- Seluruh aksi penting tercatat pada Audit Trail.
- Mengikuti PRD.
- Mengikuti Business Rules.
- Mengikuti Routing Specification.

---

# End of Authorization