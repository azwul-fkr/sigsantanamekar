# PROJECT_CONTEXT.md

# ExploreSantanaMekar

## Project Identity

Project Name:
ExploreSantanaMekar

Product Type:
Smart Tourism Geographic Information System (STGIS)

Project Status:
Planning & Development

Version:
1.0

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

Map Engine:
LeafletJS
OpenStreetMap

Realtime:
Laravel Reverb

Charts:
ApexCharts

---

# Project Purpose

ExploreSantanaMekar merupakan platform Smart Tourism Geographic Information System (STGIS) yang dikembangkan untuk mendukung transformasi digital Desa Santanamekar.

Platform ini berfungsi sebagai pusat informasi desa sekaligus sistem monitoring wisata yang mampu menampilkan data geografis, informasi desa, potensi wisata, serta statistik pengunjung secara realtime.

Sistem dikembangkan sebagai bagian dari program hibah sehingga seluruh implementasi harus memenuhi standar profesional baik dari sisi arsitektur perangkat lunak, pengalaman pengguna, keamanan, maupun performa.

Website ini tidak hanya berfungsi sebagai media informasi, tetapi juga sebagai pusat analisis data yang membantu pemerintah desa dalam mengambil keputusan berbasis data.

---

# Vision

Menjadi platform digital resmi Desa Santanamekar yang mengintegrasikan informasi geografis, potensi wisata, data desa, dan analisis kunjungan wisata secara realtime dalam satu ekosistem digital yang modern.

---

# Mission

- Mendigitalisasi informasi Desa Santanamekar.
- Memperkenalkan potensi wisata desa kepada masyarakat luas.
- Menyediakan Geographic Information System yang mudah digunakan.
- Menyediakan dashboard analitik wisata secara realtime.
- Membantu pemerintah desa mengambil keputusan berdasarkan data.
- Mendukung promosi wisata berbasis teknologi digital.

---

# Product Positioning

ExploreSantanaMekar bukan website profil desa biasa.

Platform ini merupakan gabungan dari:

- Village Information System
- Geographic Information System (GIS)
- Tourism Information System
- Visitor Management System
- Business Intelligence Dashboard
- Smart Tourism Platform

---

# Core Values

Semua pengembangan harus mempertahankan nilai berikut.

- Geographic
- Interactive
- Realtime
- Eco Tourism
- Data Driven
- Accessibility
- Sustainability

---

# Project Scope

Platform mencakup:

- Homepage
- Village Profile
- Interactive GIS Map
- Tourism Explorer
- Tourism Detail
- QR Visitor Registration
- Visitor Validation
- Smart Visitor Analytics
- Tourism Command Center
- News
- Gallery
- Village Statistics
- Admin Dashboard
- Tourism Officer Dashboard

---

# User Roles

## Guest Visitor

Tidak memerlukan akun.

Dapat:

- Melihat seluruh informasi publik.
- Melihat GIS.
- Melihat destinasi wisata.
- Membaca berita.
- Melihat galeri.
- Mengakses halaman destinasi.
- Melakukan registrasi kunjungan melalui QR Code.

---

## Tourism Officer

Memiliki akun.

Dapat:

- Login.
- Melihat registrasi pengunjung.
- Memvalidasi registrasi.
- Menolak registrasi.
- Melihat statistik harian.
- Melihat aktivitas destinasi yang menjadi tanggung jawabnya.

Petugas tidak melakukan input data pengunjung.

---

## Administrator

Memiliki akses penuh.

Mengelola seluruh data desa.

---

# Visitor Registration Concept

Setiap destinasi wisata memiliki QR Code unik.

Contoh:

/visit/batu-blek

/visit/panetean

/visit/curug-putih

QR Code membuka halaman destinasi.

Pengunjung mempelajari informasi destinasi.

Kemudian memilih tombol:

Daftar Kunjungan

Pengunjung mengisi formulir secara mandiri.

Status registrasi:

Pending

Petugas melakukan validasi.

Setelah validasi berhasil:

- Statistik bertambah.
- Dashboard diperbarui.
- Counter pengunjung bertambah.
- Analitik diperbarui.

---

# Geographic Information

Seluruh data geografis menggunakan:

- OpenStreetMap
- LeafletJS
- GeoJSON
- WGS84 Coordinate System

Setiap lokasi memiliki koordinat geografis yang valid.

---

# Tourism Concept

Fokus utama sistem adalah wisata alam.

Destinasi unggulan:

Curug Batu Blek

Curug Batu Blek merupakan ikon utama ExploreSantanaMekar dan menjadi destinasi yang paling banyak ditampilkan pada halaman utama, materi promosi, serta dashboard analitik.

Destinasi lain memiliki perlakuan yang sama dari sisi fitur, tetapi Curug Batu Blek menjadi highlight utama.

---

# Smart Visitor Analytics

Dashboard analitik harus mampu menampilkan:

- Jumlah pengunjung hari ini.
- Jumlah pengunjung mingguan.
- Jumlah pengunjung bulanan.
- Jumlah pengunjung tahunan.
- Statistik per destinasi.
- Statistik berdasarkan jenis kelamin.
- Statistik berdasarkan kelompok usia.
- Statistik berdasarkan asal pengunjung.
- Jam kunjungan terpadat.
- Hari kunjungan terpadat.
- Destinasi paling populer.
- Tren pertumbuhan pengunjung.

---

# Tourism Command Center

Sistem menyediakan halaman khusus Command Center.

Halaman ini digunakan sebagai pusat monitoring seluruh destinasi wisata secara realtime.

Halaman harus dapat ditampilkan pada layar monitor besar.

Command Center menampilkan:

- Total pengunjung.
- Pengunjung aktif.
- Status kapasitas.
- Peta GIS.
- Aktivitas terbaru.
- Grafik realtime.
- Top destinasi.
- Informasi cuaca.

---

# User Experience Goals

Pengguna harus dapat:

- Menemukan informasi dengan cepat.
- Menjelajahi peta secara interaktif.
- Mendaftar kunjungan dalam waktu singkat.
- Menggunakan website dengan nyaman di semua perangkat.

Website harus terasa modern, ringan, profesional, dan premium.

---

# Design Inspiration

Desain terinspirasi oleh:

- Apple
- Airbnb
- National Geographic
- ArcGIS Dashboard
- Google Earth

Website tidak boleh terlihat seperti website pemerintahan lama.

---

# Long-Term Vision

ExploreSantanaMekar dirancang agar dapat dikembangkan menjadi platform digital desa yang lebih luas.

Versi berikutnya dapat menambahkan:

- Reservasi wisata.
- Pembayaran tiket digital.
- Sistem homestay.
- Marketplace UMKM.
- Kalender event desa.
- Dashboard investasi.
- Mobile Application Android.
- Mobile Application iOS.
- AI Recommendation System.

Arsitektur sistem harus mendukung pengembangan jangka panjang tanpa perlu melakukan perubahan besar pada struktur aplikasi.

---

# AI Context

Seluruh AI Agent yang bekerja pada proyek ini harus memahami bahwa:

- PRD adalah sumber utama kebutuhan sistem.
- AGENTS.md adalah aturan implementasi teknis.
- PROJECT_CONTEXT.md adalah sumber informasi mengenai identitas dan tujuan proyek.

Apabila terjadi konflik, urutan prioritas adalah:

1. PRD
2. AGENTS.md
3. PROJECT_CONTEXT.md

AI tidak boleh mengubah visi, ruang lingkup, atau identitas proyek tanpa persetujuan pengguna.