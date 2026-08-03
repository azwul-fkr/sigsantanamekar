# ExploreSantanaMekar

# Model Specification

---

# Document Information

| Attribute | Value |
|-----------|--------|
| Project | ExploreSantanaMekar |
| Document | Model Specification |
| Framework | Laravel 13 |
| PHP | 8.3 |
| Version | 1.0 |
| Status | Draft |

---

# 1. Purpose

Dokumen ini mendefinisikan seluruh Eloquent Model yang digunakan pada sistem ExploreSantanaMekar.

Model bertanggung jawab untuk:

- Merepresentasikan tabel database.
- Mendefinisikan relasi antar entitas.
- Mendefinisikan Attribute Casting.
- Mendefinisikan Accessor dan Mutator apabila diperlukan.
- Menjadi penghubung antara Service Layer dan Database.

Model tidak diperbolehkan menyimpan Business Logic.

---

# 2. Model Principles

Seluruh Model mengikuti prinsip berikut.

- One Model One Table.
- Menggunakan UUID sebagai Primary Key.
- Menggunakan Soft Delete pada tabel utama.
- Menggunakan Eloquent Relationship.
- Tidak mengandung Business Logic.
- Tidak melakukan Query yang kompleks.

---

# 3. Model List

| Model | Table |
|---------|-------------------------|
| User | users |
| Village | villages |
| Hamlet | hamlets |
| TourismDestination | tourism_destinations |
| DestinationGallery | destination_galleries |
| FacilityCategory | facility_categories |
| VillageFacility | village_facilities |
| MapLayer | map_layers |
| News | news |
| Gallery | galleries |
| VisitorRegistration | visitor_registrations |
| VisitorValidation | visitor_validations |
| WebsiteAnalytics | website_analytics |
| MonthlySnapshot | monthly_snapshots |
| ActivityLog | activity_logs |
| AuditTrail | audit_trails |
| Setting | settings |

---

# 4. Common Model Standards

Seluruh Model menggunakan standar berikut.

Primary Key

- UUID

Incrementing

false

Key Type

string

Timestamp

true

Soft Delete

Sesuai Database Architecture.

---

# 5. Relationship Summary

## User

hasMany

- TourismDestination
- News
- Gallery
- VisitorValidation
- ActivityLog
- AuditTrail

---

## Village

hasMany

- Hamlet

---

## Hamlet

belongsTo

- Village

---

## TourismDestination

hasMany

- DestinationGallery
- VisitorRegistration

belongsTo

- User (created_by_user_id)
- User (updated_by_user_id)

---

## DestinationGallery

belongsTo

- TourismDestination

---

## FacilityCategory

hasMany

- VillageFacility

---

## VillageFacility

belongsTo

- FacilityCategory

---

## News

belongsTo

- User (created_by_user_id)

---

## Gallery

belongsTo

- User (created_by_user_id)

---

## VisitorRegistration

belongsTo

- TourismDestination

hasOne

- VisitorValidation

---

## VisitorValidation

belongsTo

- VisitorRegistration

belongsTo

- User (validated_by_user_id)

---

## ActivityLog

belongsTo

- User

---

## AuditTrail

belongsTo

- User

---

# 6. Attribute Casting

Standar Casting.

| Field | Cast |
|---------|------|
| published_at | datetime |
| created_at | datetime |
| updated_at | datetime |
| deleted_at | datetime |
| latitude | decimal:8 |
| longitude | decimal:8 |
| area_km2 | decimal:2 |
| population | integer |

---

# 7. Fillable Strategy

Seluruh Model menggunakan Fillable.

Guarded tidak digunakan.

Mass Assignment hanya diperbolehkan pada field yang telah ditentukan.

---

# 8. Hidden Attributes

Field berikut tidak dikirim ke View.

User

- password
- remember_token

---

# 9. Route Model Binding

Public Resource

Menggunakan Slug.

Internal Resource

Menggunakan UUID.

---

# 10. Model Validation Checklist

Pastikan.

- Seluruh Model memiliki relasi.
- Seluruh Model menggunakan UUID.
- Seluruh Model sesuai Database Architecture.
- Tidak terdapat Business Logic.
- Tidak terdapat Query Builder di dalam Model.
- Attribute Casting telah didefinisikan.
- Fillable telah ditentukan.
- Hidden Attribute telah ditentukan.

---

# End of Model Specification