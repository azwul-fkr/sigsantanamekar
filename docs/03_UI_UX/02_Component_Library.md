# ExploreSantanaMekar

# Component Library

---

# Document Information

| Attribute | Value |
|-----------|--------|
| Project | ExploreSantanaMekar |
| Document | Component Library |
| Framework | Laravel 13 |
| Frontend | Blade + Tailwind CSS 4 + Alpine.js |
| Version | 1.0 |
| Status | Draft |

---

# 1. Purpose

Component Library mendefinisikan seluruh komponen antarmuka yang digunakan pada sistem ExploreSantanaMekar.

Seluruh halaman wajib menggunakan komponen yang terdapat pada dokumen ini.

Komponen baru hanya boleh dibuat apabila benar-benar dibutuhkan oleh proses bisnis.

---

# 2. Component Principles

Seluruh komponen harus memenuhi prinsip berikut.

- Reusable
- Consistent
- Responsive
- Accessible
- Lightweight
- Easy to Maintain

---

# 3. Global Components

Komponen berikut dapat digunakan pada seluruh halaman.

| Component | Usage |
|-----------|-------|
| Logo | Branding |
| Navbar | Navigasi |
| Footer | Informasi Website |
| Button | Aksi |
| Card | Menampilkan informasi |
| Badge | Status |
| Alert | Notifikasi |
| Modal | Dialog |
| Dropdown | Pilihan |
| Tooltip | Bantuan singkat |
| Breadcrumb | Navigasi halaman |
| Pagination | Navigasi data |
| Empty State | Tidak ada data |
| Loading State | Proses memuat |
| Error State | Kesalahan |

---

# 4. Button Component

Jenis tombol.

- Primary
- Secondary
- Outline
- Ghost
- Danger

Ukuran.

- Small
- Medium
- Large

State.

- Default
- Hover
- Active
- Disabled
- Loading

---

# 5. Input Component

Komponen input.

- Text
- Number
- Email
- Password
- Phone
- Date
- Textarea
- Select
- Checkbox
- Radio Button
- Toggle Switch

Seluruh input wajib memiliki.

- Label
- Placeholder
- Validation Message
- Helper Text (opsional)

---

# 6. Card Component

Jenis Card.

- Information Card
- Destination Card
- Statistic Card
- News Card
- Gallery Card
- Facility Card

Seluruh Card memiliki struktur.

- Header
- Content
- Footer (opsional)

---

# 7. Table Component

Digunakan pada Dashboard.

Fitur.

- Search
- Sort
- Pagination
- Empty State
- Loading State

---

# 8. KPI Card

Digunakan pada Dashboard.

Isi.

- Icon
- Title
- Value
- Description
- Trend Indicator (opsional)

---

# 9. Chart Component

Jenis grafik.

- Line Chart
- Bar Chart
- Pie Chart
- Donut Chart

Library.

ApexCharts

---

# 10. GIS Components

Komponen GIS.

- Interactive Map
- Marker
- Popup
- Legend
- Layer Control
- Location Information

Library.

Leaflet

---

# 11. Destination Components

Komponen khusus wisata.

- Destination Card
- Destination Gallery
- Destination Information
- Destination Status Badge
- Visitor Counter
- Register Button

---

# 12. Visitor Components

Komponen registrasi.

- Registration Form
- Validation Status
- QR Information
- Success Message
- Failed Message

---

# 13. Dashboard Components

Komponen Dashboard.

- Sidebar
- Topbar
- Statistic Card
- Activity Table
- Recent Registration
- Analytics Chart

---

# 14. Notification Components

Jenis notifikasi.

- Success
- Warning
- Error
- Information

Posisi.

Top Right.

Menggunakan Toast Notification.

---

# 15. Component Rules

Seluruh komponen harus.

- Mengikuti Design System.
- Responsive.
- Memiliki Hover State.
- Memiliki Focus State.
- Memiliki Disabled State apabila diperlukan.
- Tidak menggunakan warna di luar Design System.

---

# 16. Accessibility Rules

Komponen wajib mendukung.

- Keyboard Navigation
- Screen Reader
- Focus Indicator
- ARIA Label apabila diperlukan

---

# 17. Component Validation Checklist

Pastikan.

- Konsisten dengan Design System.
- Mudah digunakan.
- Tidak duplikat.
- Responsive.
- Mudah diimplementasikan menggunakan Blade Component.
- Siap digunakan pada Google Stitch.
- Siap diimplementasikan menggunakan Tailwind CSS.

---
