# ExploreSantanaMekar

# Routing Specification

---

# Document Information

| Attribute | Value |
|-----------|--------|
| Project | ExploreSantanaMekar |
| Document | Routing Specification |
| Framework | Laravel 13 |
| PHP | 8.3 |
| Version | 1.0 |
| Status | Draft |

---

# 1. Purpose

Dokumen ini mendefinisikan seluruh Routing pada sistem ExploreSantanaMekar.

Routing menjadi acuan implementasi Laravel Route, Controller, Middleware, Authorization, dan Navigation.

Seluruh Route harus mengacu pada PRD, Database Architecture, UI Specification, serta Business Rules.

---

# 2. Routing Principles

Seluruh Route mengikuti prinsip berikut.

- RESTful Routing.
- URL menggunakan kebab-case.
- Public Route menggunakan Slug.
- Internal Route menggunakan UUID.
- Route dikelompokkan berdasarkan Role.
- Controller dipisahkan berdasarkan Namespace.
- Menggunakan Route Name yang konsisten.
- Seluruh Route dilindungi Middleware sesuai hak akses.

---

# 3. Controller Namespace

Controller dipisahkan berdasarkan area aplikasi.

```text
app/
└── Http/
    └── Controllers/
        ├── Public/
        ├── Admin/
        └── Officer/
```

Administrator dan Tourism Officer tidak berbagi Controller.

---

# 4. Route Groups

| Group | Prefix | Middleware |
|--------|--------|------------|
| Public | - | web |
| Authentication | - | web |
| Administrator | admin | web, auth, administrator |
| Tourism Officer | officer | web, auth, tourism_officer |

---

# 5. Public Routes

## Homepage

| Screen | Method | URI | Controller | Action | Route Name |
|---------|--------|-----|------------|--------|------------|
| SCR-001 | GET | / | Public/HomeController | index | home |

---

## Village

| Screen | Method | URI | Controller | Action | Route Name |
|---------|--------|-----|------------|--------|------------|
| SCR-002 | GET | /village | Public/VillageController | show | village.show |

---

## Statistics

| Screen | Method | URI | Controller | Action | Route Name |
|---------|--------|-----|------------|--------|------------|
| SCR-003 | GET | /statistics | Public/StatisticsController | index | statistics.index |

---

## Tourism Destinations

| Screen | Method | URI | Controller | Action | Route Name |
|---------|--------|-----|------------|--------|------------|
| SCR-004 | GET | /destinations | Public/DestinationController | index | destinations.index |
| SCR-005 | GET | /destinations/{slug} | Public/DestinationController | show | destinations.show |

---

## Interactive GIS

| Screen | Method | URI | Controller | Action | Route Name |
|---------|--------|-----|------------|--------|------------|
| SCR-007 | GET | /gis | Public/GISController | index | gis.index |

---

## Visitor Registration

| Screen | Method | URI | Controller | Action | Route Name |
|---------|--------|-----|------------|--------|------------|
| SCR-006 | GET | /visit/{slug} | Public/VisitorRegistrationController | create | visitor.create |
| SCR-006 | POST | /visit/{slug} | Public/VisitorRegistrationController | store | visitor.store |

---

## News

| Screen | Method | URI | Controller | Action | Route Name |
|---------|--------|-----|------------|--------|------------|
| SCR-001 | GET | /news | Public/NewsController | index | news.index |
| SCR-001 | GET | /news/{slug} | Public/NewsController | show | news.show |

---

## Gallery

| Screen | Method | URI | Controller | Action | Route Name |
|---------|--------|-----|------------|--------|------------|
| SCR-001 | GET | /gallery | Public/GalleryController | index | gallery.index |

---

## Contact

| Screen | Method | URI | Controller | Action | Route Name |
|---------|--------|-----|------------|--------|------------|
| SCR-001 | GET | /contact | Public/ContactController | index | contact.index |

---

# 6. Authentication Routes

| Screen | Method | URI | Controller | Action | Route Name |
|---------|--------|-----|------------|--------|------------|
| SCR-010 | GET | /login | AuthController | create | login |
| SCR-010 | POST | /login | AuthController | store | login.store |
| - | POST | /logout | AuthController | destroy | logout |

---

# 7. Administrator Routes

Prefix

/admin

Middleware

- web
- auth
- administrator

---

## Dashboard

| Method | URI | Controller | Action | Route Name |
|---------|-----|------------|--------|------------|
| GET | /admin/dashboard | Admin/DashboardController | index | admin.dashboard |

---

## Village

| Method | URI | Controller | Action | Route Name |
|---------|-----|------------|--------|------------|
| GET | /admin/village | Admin/VillageController | edit | admin.village.edit |
| PUT | /admin/village | Admin/VillageController | update | admin.village.update |

---

## Hamlets

Resource Controller

URI

/admin/hamlets

Route Name

admin.hamlets.*

Controller

Admin/HamletController

---

## Tourism Destinations

Resource Controller

URI

/admin/destinations

Route Name

admin.destinations.*

Controller

Admin/DestinationController

---

## Village Facilities

Resource Controller

URI

/admin/facilities

Route Name

admin.facilities.*

Controller

Admin/FacilityController

---

## GIS

Resource Controller

URI

/admin/gis

Route Name

admin.gis.*

Controller

Admin/GISController

---

## News

Resource Controller

URI

/admin/news

Route Name

admin.news.*

Controller

Admin/NewsController

---

## Gallery

Resource Controller

URI

/admin/gallery

Route Name

admin.gallery.*

Controller

Admin/GalleryController

---

## Users

Resource Controller

URI

/admin/users

Route Name

admin.users.*

Controller

Admin/UserController

---

## Analytics

| Method | URI | Controller | Action | Route Name |
|---------|-----|------------|--------|------------|
| GET | /admin/analytics | Admin/AnalyticsController | index | admin.analytics.index |

---

## Reports

| Method | URI | Controller | Action | Route Name |
|---------|-----|------------|--------|------------|
| GET | /admin/reports | Admin/ReportController | index | admin.reports.index |
| GET | /admin/reports/export | Admin/ReportController | export | admin.reports.export |

---

## Settings

| Method | URI | Controller | Action | Route Name |
|---------|-----|------------|--------|------------|
| GET | /admin/settings | Admin/SettingController | edit | admin.settings.edit |
| PUT | /admin/settings | Admin/SettingController | update | admin.settings.update |

---

# 8. Tourism Officer Routes

Prefix

/officer

Middleware

- web
- auth
- tourism_officer

---

## Dashboard

| Method | URI | Controller | Action | Route Name |
|---------|-----|------------|--------|------------|
| GET | /officer/dashboard | Officer/DashboardController | index | officer.dashboard |

---

## Visitor Registrations

| Method | URI | Controller | Action | Route Name |
|---------|-----|------------|--------|------------|
| GET | /officer/registrations | Officer/RegistrationController | index | officer.registrations.index |
| GET | /officer/registrations/{uuid} | Officer/RegistrationController | show | officer.registrations.show |
| PUT | /officer/registrations/{uuid}/approve | Officer/RegistrationController | approve | officer.registrations.approve |
| PUT | /officer/registrations/{uuid}/reject | Officer/RegistrationController | reject | officer.registrations.reject |

---

## Reports

| Method | URI | Controller | Action | Route Name |
|---------|-----|------------|--------|------------|
| GET | /officer/reports | Officer/ReportController | index | officer.reports.index |
| GET | /officer/reports/export | Officer/ReportController | export | officer.reports.export |

---

# 9. Route Model Binding

| Resource | Public | Internal |
|----------|--------|----------|
| Destination | Slug | UUID |
| News | Slug | UUID |
| Gallery | Slug | UUID |
| Visitor Registration | - | UUID |
| User | - | UUID |

---

# 10. Security Rules

Seluruh Route wajib:

- Menggunakan Middleware sesuai Role.
- Menggunakan CSRF Protection.
- Menggunakan Form Request Validation.
- Menggunakan Laravel Policy.
- Tidak mengakses Resource tanpa Authorization.
- Tidak mengekspos UUID pada URL publik.

---

# 11. Route Naming Convention

Seluruh Route mengikuti pola berikut.

Public

module.action

Contoh.

- destinations.index
- destinations.show
- news.index
- news.show

Administrator

admin.module.action

Contoh.

- admin.dashboard
- admin.destinations.index
- admin.destinations.store
- admin.news.update

Tourism Officer

officer.module.action

Contoh.

- officer.dashboard
- officer.registrations.index
- officer.registrations.approve

---

# 12. Routing Validation Checklist

Sebelum implementasi backend.

Pastikan.

- Seluruh Route memiliki Screen ID.
- Seluruh Route memiliki Controller.
- Seluruh Route memiliki Middleware.
- Seluruh Route memiliki Authorization.
- Seluruh Route memiliki Route Name.
- Tidak terdapat Route duplikat.
- Tidak terdapat bentrokan URI.
- Mengikuti PRD.
- Mengikuti Database Architecture.
- Mengikuti UI Specification.

---

# End of Routing Specification