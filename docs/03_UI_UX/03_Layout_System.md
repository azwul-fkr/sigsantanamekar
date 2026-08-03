# ExploreSantanaMekar

# Layout System

---

# Document Information

| Attribute | Value |
|-----------|--------|
| Project | ExploreSantanaMekar |
| Document | Layout System |
| Framework | Laravel 13 |
| Frontend | Blade + Tailwind CSS 4 + Alpine.js |
| Version | 1.0 |
| Status | Draft |

---

# 1. Purpose

Layout System mendefinisikan struktur tata letak seluruh halaman pada sistem ExploreSantanaMekar.

Dokumen ini memastikan seluruh halaman memiliki pola tata letak yang konsisten sehingga pengalaman pengguna tetap seragam pada seluruh perangkat.

---

# 2. Layout Principles

Seluruh halaman mengikuti prinsip berikut.

- Consistent
- Responsive
- Clean
- Spacious
- Easy Navigation
- Content First

---

# 3. Responsive Breakpoints

Mengikuti standar Tailwind CSS.

| Device | Width |
|----------|-----------|
| Mobile | < 640 px |
| Tablet | ≥ 640 px |
| Laptop | ≥ 1024 px |
| Desktop | ≥ 1280 px |
| Wide Screen | ≥ 1536 px |

---

# 4. Container Width

| Device | Max Width |
|----------|------------|
| Mobile | Full Width |
| Tablet | 768 px |
| Laptop | 1024 px |
| Desktop | 1280 px |
| Wide Screen | 1440 px |

Seluruh halaman publik menggunakan Container agar konten tetap nyaman dibaca.

---

# 5. Public Layout Structure

Digunakan pada:

- Homepage
- Profil Desa
- Statistik
- Wisata
- Detail Wisata
- Berita
- Galeri
- Kontak

Struktur halaman.

Header

↓

Navbar

↓

Hero (jika ada)

↓

Main Content

↓

CTA Section (opsional)

↓

Footer

---

# 6. Dashboard Layout Structure

Digunakan pada:

- Dashboard Administrator
- Dashboard Tourism Officer

Struktur.

Sidebar

↓

Topbar

↓

Content Area

↓

Footer (opsional)

Sidebar tetap (fixed) pada Desktop.

Sidebar berubah menjadi Drawer pada Mobile.

---

# 7. Grid System

Desktop

12 Columns

Tablet

8 Columns

Mobile

4 Columns

Grid mengikuti Tailwind CSS Grid.

---

# 8. Page Spacing

Jarak antar section.

64 px

Jarak antar card.

24 px

Jarak antar komponen.

16 px

Padding Container.

24 px

Seluruh spacing mengikuti Design System.

---

# 9. Sidebar Layout

Hanya digunakan pada Dashboard.

Lebar.

280 px

Isi.

- Logo
- Navigation
- Divider
- Logout

Sidebar dapat di-collapse pada Desktop.

---

# 10. Topbar Layout

Topbar berisi.

- Page Title
- Search (jika diperlukan)
- Notification
- User Menu

Topbar selalu berada di atas Content Area.

---

# 11. Card Layout

Seluruh card memiliki struktur.

Header

↓

Content

↓

Footer (opsional)

Card tidak boleh memiliki tinggi yang berbeda apabila berada dalam satu baris.

---

# 12. Form Layout

Form menggunakan satu kolom pada Mobile.

Dua kolom pada Desktop apabila memungkinkan.

Label selalu berada di atas Input.

Validation Message berada di bawah Input.

---

# 13. Table Layout

Desktop.

Table penuh.

Mobile.

Responsive Scroll.

Table tidak boleh memotong informasi penting.

---

# 14. GIS Layout

Halaman GIS terdiri dari.

Toolbar

↓

Map Area

↓

Information Panel

↓

Legend

Map menjadi fokus utama halaman.

---

# 15. Dashboard Analytics Layout

Dashboard Analytics terdiri dari.

Row 1

- KPI Card
- KPI Card
- KPI Card
- KPI Card

Row 2

- Visitor Chart
- Destination Chart

Row 3

- Recent Activity
- Recent Registration

---

# 16. Tourism Explorer Layout

Urutan.

Hero

↓

Filter

↓

Search

↓

Destination Grid

↓

Pagination

Destination menggunakan Grid.

Desktop.

3 Card per baris.

Tablet.

2 Card per baris.

Mobile.

1 Card per baris.

---

# 17. Destination Detail Layout

Urutan.

Hero Image

↓

Quick Information

↓

Description

↓

Gallery

↓

Location Map

↓

Visitor Counter

↓

Registration CTA

---

# 18. Registration Layout

Urutan.

Destination Summary

↓

Registration Form

↓

Confirmation

↓

Success Page

Form dibuat sederhana agar cepat diisi oleh pengunjung.

---

# 19. Empty Space Guidelines

Gunakan White Space secukupnya.

Jangan memenuhi halaman dengan terlalu banyak elemen.

Fokus utama adalah kemudahan membaca informasi.

---

# 20. Responsive Rules

Pada Mobile.

- Sidebar berubah menjadi Drawer.
- Grid menjadi satu kolom.
- Card memenuhi lebar layar.
- Button memiliki lebar penuh apabila diperlukan.

Pada Tablet.

- Grid menyesuaikan dua kolom.
- Sidebar dapat disembunyikan.

Pada Desktop.

- Layout penuh.
- Sidebar tetap.
- Dashboard menggunakan Grid 12 Kolom.

---

# 21. Layout Validation Checklist

Pastikan.

- Konsisten pada seluruh halaman.
- Mengikuti Grid System.
- Responsive.
- Tidak terdapat Overflow.
- Tidak terdapat Horizontal Scroll.
- Sidebar berfungsi dengan baik.
- Layout siap diterjemahkan ke Blade Layout.
- Layout siap digunakan oleh Google Stitch.

---
