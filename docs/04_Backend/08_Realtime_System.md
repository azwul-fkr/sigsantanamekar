# ExploreSantanaMekar

# Realtime System

---

# Document Information

| Attribute | Value |
|-----------|--------|
| Project | ExploreSantanaMekar |
| Document | Realtime System |
| Framework | Laravel 13 |
| PHP | 8.3 |
| Realtime Engine | Laravel Reverb |
| Version | 1.0 |
| Status | Draft |

---

# 1. Purpose

Dokumen ini mendefinisikan mekanisme komunikasi realtime pada sistem ExploreSantanaMekar.

Realtime digunakan untuk memastikan seluruh perubahan data penting dapat langsung terlihat tanpa melakukan refresh halaman.

---

# 2. Realtime Principles

Seluruh proses realtime mengikuti prinsip berikut.

- Event Driven.
- Server Push.
- Data Consistency.
- Low Latency.
- Single Source of Truth.

Perubahan data hanya dikirim setelah transaksi database berhasil diselesaikan.

---

# 3. Realtime Features

Sistem mendukung fitur realtime berikut.

- Live Visitor Counter.
- Dashboard Statistics.
- Pending Registration Count.
- Visitor Validation Status.
- Analytics Summary.

Tidak ada fitur realtime di luar daftar ini.

---

# 4. Realtime Architecture

Business Flow.

Visitor Registration

↓

Pending

↓

Officer Validation

↓

Database Transaction

↓

Commit

↓

Dispatch Event

↓

Laravel Reverb

↓

Broadcast

↓

Dashboard Update

↓

Live Visitor Counter Update

↓

Analytics Update

---

# 5. Realtime Components

## Live Visitor Counter

Lokasi.

- Homepage
- Destination Detail
- Administrator Dashboard
- Tourism Officer Dashboard

Update.

Setelah registrasi disetujui.

---

## Pending Registration Counter

Lokasi.

Tourism Officer Dashboard.

Update.

Setiap registrasi baru masuk.

Berkurang setelah registrasi divalidasi atau ditolak.

---

## Dashboard Statistics

Lokasi.

Administrator Dashboard.

Update.

- Total Pengunjung.
- Pengunjung Hari Ini.
- Pengunjung Bulan Ini.
- Pengunjung per Destinasi.

---

## Analytics Summary

Lokasi.

Dashboard Administrator.

Update.

- Grafik Pengunjung.
- Distribusi Asal Pengunjung.
- Distribusi Gender.
- Distribusi Kelompok Usia.

---

# 6. Event List

Seluruh komunikasi realtime menggunakan Event Laravel.

| Event | Trigger |
|--------|----------|
| VisitorRegistered | Registrasi berhasil dibuat |
| VisitorApproved | Registrasi disetujui |
| VisitorRejected | Registrasi ditolak |
| DestinationUpdated | Destinasi diperbarui |
| NewsPublished | Berita dipublikasikan |

Catatan:

Hanya event yang memengaruhi tampilan realtime yang dibroadcast.

---

# 7. Broadcast Strategy

Broadcast dilakukan menggunakan Laravel Reverb.

Broadcast hanya dikirim apabila.

- Database Transaction berhasil.
- Data telah tersimpan.
- Status telah diperbarui.

Broadcast tidak dilakukan apabila transaksi dibatalkan.

---

# 8. Live Visitor Counter Flow

Pengunjung

↓

Scan QR Code

↓

Membuka Halaman Registrasi

↓

Mengisi Form

↓

Store Visitor Registration

↓

Status = Pending

↓

Petugas Validasi

↓

Status = Approved

↓

Dispatch VisitorApproved Event

↓

Broadcast

↓

Counter Bertambah

↓

Dashboard Diperbarui

↓

Analytics Diperbarui

---

# 9. Dashboard Update Flow

VisitorApproved

↓

AnalyticsService

↓

WebsiteAnalytics

↓

MonthlySnapshot

↓

Broadcast Dashboard

↓

Dashboard Refresh Tanpa Reload

---

# 10. Realtime Performance Rules

Target performa.

- Broadcast < 1 detik setelah transaksi selesai.
- Dashboard diperbarui < 3 detik.
- Tidak terjadi data ganda.
- Tidak terjadi update apabila transaksi gagal.

---

# 11. Offline Synchronization

Apabila koneksi internet terputus.

- Form registrasi tetap dapat diisi oleh pengunjung menggunakan perangkat petugas.
- Data disimpan sementara pada browser menggunakan Local Storage.
- Sistem mencoba mengirim ulang secara otomatis ketika koneksi kembali tersedia.
- Selama status belum berhasil dikirim ke server, data tidak dihitung sebagai registrasi.

Data yang berhasil tersinkronisasi mengikuti alur validasi normal.

---

# 12. Failure Handling

Apabila Broadcast gagal.

- Data registrasi tetap tersimpan.
- Counter akan diperbarui saat koneksi Reverb kembali normal.
- Tidak ada kehilangan data.

Apabila validasi gagal.

- Counter tidak berubah.
- Dashboard tidak berubah.
- Analytics tidak berubah.

---

# 13. Logging

Seluruh aktivitas berikut dicatat.

- Registrasi dibuat.
- Registrasi disetujui.
- Registrasi ditolak.
- Broadcast gagal.
- Sinkronisasi offline berhasil.

---

# 14. Realtime Validation Checklist

Pastikan.

- Counter hanya bertambah setelah validasi.
- Dashboard diperbarui tanpa refresh.
- Analytics selalu konsisten dengan database.
- Broadcast hanya terjadi setelah transaksi berhasil.
- Offline Synchronization berjalan dengan baik.
- Tidak terdapat data ganda.
- Mengikuti Business Rules.
- Mengikuti Database Architecture.

---

# End of Realtime System