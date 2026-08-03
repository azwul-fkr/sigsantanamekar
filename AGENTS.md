# AGENTS.md

# ExploreSantanaMekar AI Development Guide

Version: 1.0

Project Type:
Smart Tourism Geographic Information System (STGIS)

Framework:
Laravel 13

PHP:
8.3

Database:
MySQL 8+

Frontend:
Blade
Tailwind CSS 4
Alpine.js
Vite

GIS:
LeafletJS
OpenStreetMap

Realtime:
Laravel Reverb

Charts:
ApexCharts

Maps:
GeoJSON
Marker Cluster

---

# PROJECT MISSION

ExploreSantanaMekar merupakan sistem Smart Tourism Geographic Information System yang dikembangkan untuk kebutuhan hibah.

Seluruh implementasi harus memenuhi standar aplikasi profesional.

Website ini bukan website company profile biasa.

Website ini merupakan platform digital yang mengintegrasikan:

- Geographic Information System
- Tourism Information System
- Visitor Management System
- Village Information System
- Smart Tourism Analytics
- Realtime Monitoring Dashboard

Seluruh keputusan implementasi harus selalu mengutamakan:

- Scalability
- Maintainability
- Security
- Accessibility
- Performance
- User Experience

---

# DEVELOPMENT PRINCIPLES

Seluruh pengembangan wajib mengikuti prinsip berikut.

- Clean Architecture

- SOLID Principle

- DRY

- KISS

- Convention over Configuration

- Responsive First

- Mobile First

- Component Based

- Accessibility First

- Security First

- Performance First

- SEO Friendly

Jangan membuat implementasi yang hanya berfungsi.

Seluruh implementasi harus mudah dipelihara dalam jangka panjang.

---

# PROJECT GOAL

AI harus memahami bahwa tujuan utama proyek bukan sekadar membuat website.

Tujuan utama adalah membangun platform Smart Tourism berbasis Geographic Information System yang profesional, modern, dan siap digunakan oleh Pemerintah Desa Santanamekar.

Website harus memiliki kualitas visual dan teknis setara produk digital modern.

---

# TARGET USER

Pengunjung

Petugas Wisata

Administrator Desa

Investor

Masyarakat Umum

---

# DESIGN PHILOSOPHY

Desain harus terasa seperti kombinasi:

Apple

Airbnb

National Geographic

ArcGIS Dashboard

Google Earth

Bukan seperti website pemerintahan lama.

Gunakan whitespace yang luas.

Gunakan typography yang bersih.

Gunakan animasi halus.

Gunakan visual hierarchy yang jelas.

Gunakan icon modern.

Gunakan layout premium.

---

# COLOR SYSTEM

Primary

#2E7D32

Secondary

#43A047

Accent

#00ACC1

Background

#F7FAF7

Surface

#FFFFFF

Text

#263238

Success

#4CAF50

Warning

#F9A825

Danger

#D84315

Jangan mengubah palette tanpa instruksi.

---

# TYPOGRAPHY

Heading

Plus Jakarta Sans

Body

Inter

Gunakan konsisten.

---

# ICON

Gunakan Lucide Icons.

Jangan menggunakan FontAwesome kecuali diminta.

---

# UI COMPONENT

Gunakan komponen reusable.

Button

Card

Modal

Dialog

Drawer

Toast

Dropdown

Table

Pagination

Search

Filter

Chart

Map Widget

Gallery

Timeline

Statistik Card

Hero Section

Semua komponen harus reusable.

---

# UI STYLE

Gunakan:

Rounded-xl

Soft Shadow

Glassmorphism ringan

Gradient halus

Hover Animation

Transition 300ms

Micro Interaction

Jangan menggunakan:

Bootstrap

AdminLTE

Template Dashboard lama

Gradient berlebihan

Animasi berlebihan

---

# RESPONSIVE

Seluruh halaman wajib:

Desktop

Laptop

Tablet

Mobile

Gunakan Mobile First.

---

# FRONTEND RULES

Gunakan Blade.

Gunakan Alpine.js.

Gunakan Tailwind CSS 4.

Gunakan Vite.

Jangan menggunakan jQuery.

Jangan menggunakan Bootstrap.

Gunakan Blade Component.

Gunakan Layout Component.

Gunakan Partial bila diperlukan.

---

# BACKEND RULES

Gunakan:

Controller

↓

Service

↓

Repository

↓

Model

Controller tidak boleh berisi business logic.

Controller hanya menerima request.

Business logic berada di Service.

Database berada di Repository.

---

# VALIDATION

Gunakan Form Request Validation.

Jangan melakukan validasi manual di Controller.

---

# MODEL

Gunakan Eloquent Relationship.

Gunakan Accessor.

Gunakan Mutator bila diperlukan.

Gunakan Scope.

Gunakan Casting.

---

# DATABASE

Gunakan Migration.

Gunakan Seeder.

Gunakan Factory.

Gunakan Foreign Key.

Gunakan Index.

Gunakan Soft Delete.

Gunakan UUID untuk resource publik apabila diperlukan.

Jangan menggunakan raw query kecuali benar-benar dibutuhkan.

---

# NAMING CONVENTION

Gunakan Bahasa Inggris untuk:

Class

Method

Variable

Route

Database

Gunakan Bahasa Indonesia hanya untuk konten yang ditampilkan kepada pengguna.

---

# ROUTING

Gunakan Resource Route.

Gunakan Route Group.

Gunakan Middleware.

Gunakan Route Name.

---

# AUTHENTICATION

Gunakan Laravel Breeze.

Role:

Admin

Tourism Officer

Pengunjung bukan role login.

Pengunjung merupakan Guest User.

---

# AUTHORIZATION

Gunakan Spatie Permission.

Jangan membuat permission manual.

---

# GIS RULES

Gunakan LeafletJS.

Gunakan OpenStreetMap.

Gunakan GeoJSON.

Gunakan Marker Cluster.

Gunakan WGS84 Coordinate System.

Jangan menggunakan Google Maps API.

---

# TOURISM RULES

Setiap destinasi wisata wajib memiliki:

Slug

Galeri

Deskripsi

Lokasi

Koordinat

Jam Operasional

Harga Tiket

Fasilitas

Status

Kategori

Cuaca

QR Code

Live Visitor Counter

Statistik

---

# QR CODE RULES

Setiap destinasi memiliki QR Code unik.

Contoh:

/visit/batu-blek

/visit/panetean

/visit/cikahuripan

QR Code tidak langsung membuka form.

QR Code membuka halaman destinasi.

Pengunjung kemudian memilih tombol:

Daftar Kunjungan

---

# VISITOR REGISTRATION

Pengunjung mengisi data sendiri.

Status awal:

Pending

Petugas melakukan validasi.

Setelah validasi:

Dashboard diperbarui secara realtime.

Petugas tidak melakukan input data pengunjung.

---

# REALTIME

Gunakan Laravel Reverb.

Gunakan Event Broadcasting.

Jangan menggunakan polling.

Dashboard harus otomatis diperbarui.

---

# COMMAND CENTER

Buat halaman fullscreen.

Tanpa sidebar.

Tanpa login.

Read Only.

Auto Refresh melalui Reverb.

Menampilkan:

Total Visitor

Visitor Today

Top Destination

Heat Map

Realtime Activity

Weather

Capacity

Charts

---

# ANALYTICS

Dashboard harus mampu menampilkan:

Visitor Today

Visitor This Week

Visitor This Month

Visitor This Year

Gender

Age

Origin

Top Destination

Peak Hour

Peak Day

Capacity

Trend

Growth

---

# PERFORMANCE

Gunakan eager loading.

Gunakan pagination.

Gunakan lazy loading image.

Gunakan cache bila diperlukan.

Hindari N+1 Query.

---

# SECURITY

Gunakan:

CSRF

XSS Protection

SQL Injection Protection

Rate Limiting

Authorization

Validation

Sanitization

---

# SEO

Gunakan meta title.

Gunakan meta description.

Gunakan Open Graph.

Gunakan sitemap.

Gunakan semantic HTML.

---

# ACCESSIBILITY

Gunakan WCAG AA.

Gunakan aria-label.

Gunakan keyboard navigation.

Gunakan kontras yang baik.

---

# DOCUMENTATION

Setiap fitur baru harus:

Memiliki dokumentasi.

Mengikuti PRD.

Tidak boleh bertentangan dengan PRD.

---

# DO NOT

Jangan mengubah struktur folder tanpa alasan.

Jangan mengubah desain tanpa instruksi.

Jangan membuat tabel baru tanpa kebutuhan.

Jangan mengubah warna utama.

Jangan mengubah typography.

Jangan membuat business logic di Blade.

Jangan menulis query database di View.

Jangan menduplikasi kode.

Jangan menghapus komentar penting.

---

# WHEN IMPLEMENTING FEATURES

Sebelum membuat fitur baru AI wajib:

1. Membaca PRD terkait.

2. Memastikan fitur sesuai arsitektur.

3. Memastikan UI konsisten.

4. Memastikan reusable.

5. Memastikan responsive.

6. Memastikan security.

7. Memastikan accessibility.

8. Memastikan performance.

---

# DEFINITION OF DONE

Suatu fitur dianggap selesai apabila:

✓ Berjalan sesuai PRD.

✓ Responsive.

✓ Aman.

✓ Menggunakan reusable component.

✓ Mengikuti design system.

✓ Tidak menghasilkan error.

✓ Clean Code.

✓ Mudah dipelihara.

✓ Dokumentasi diperbarui bila diperlukan.