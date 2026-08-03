# ExploreSantanaMekar

# Software Requirements Specification (SRS)

# Phase 3 — Functional Requirements

---

# Document Information

| Attribute | Value |
|-----------|--------|
| Project | ExploreSantanaMekar |
| Document | Functional Requirements |
| Framework | Laravel 13 |
| PHP | 8.3 |
| Database | MySQL 8+ |
| Version | 1.0 |
| Status | Draft |

---

# 1. Purpose

Dokumen ini mendefinisikan seluruh kebutuhan fungsional sistem ExploreSantanaMekar.

Setiap requirement menjadi acuan implementasi frontend, backend, database, dan pengujian.

---

# 2. Requirement Convention

Seluruh requirement menggunakan penamaan berikut.

| Prefix | Description |
|----------|-------------|
| MOD | Module |
| SCR | Screen |
| FEAT | Feature |
| CAP | Business Capability |
| ADR | Architecture Decision |
| FR | Functional Requirement |
| REQ | Requirement |

---

# 3. Priority

Menggunakan metode MoSCoW.

| Priority | Description |
|----------|-------------|
| Must | Wajib tersedia pada versi pertama |
| Should | Sangat disarankan tersedia |
| Could | Nilai tambah |
| Won't | Tidak termasuk ruang lingkup versi pertama |

---

# MOD-001 — Public Portal

---

## FR-001 Homepage

### Metadata

| Attribute | Value |
|-----------|--------|
| Screen ID | SCR-001 |
| Feature | FEAT-001 |
| Module | MOD-001 |
| Priority | Must |

---

### Purpose

Menjadi halaman utama ExploreSantanaMekar serta pintu masuk menuju seluruh informasi desa dan destinasi wisata.

---

### Components

- Hero Section
- Quick Statistics
- Featured Destination
- Interactive Map Preview
- Latest News
- Gallery Preview
- CTA Section
- Footer

---

### Requirements

REQ-001.1 Menampilkan Hero Section dengan gambar atau video berkualitas tinggi.

REQ-001.2 Menampilkan slogan dan deskripsi singkat Desa Santanamekar.

REQ-001.3 Menampilkan tombol "Jelajahi Wisata".

REQ-001.4 Menampilkan tombol "Peta Interaktif".

REQ-001.5 Menampilkan statistik desa secara dinamis.

REQ-001.6 Menampilkan statistik jumlah destinasi wisata.

REQ-001.7 Menampilkan statistik jumlah pengunjung wisata tahun berjalan.

REQ-001.8 Menampilkan maksimal tiga destinasi unggulan.

REQ-001.9 Curug Batu Blek wajib berada pada urutan pertama destinasi unggulan.

REQ-001.10 Menampilkan preview peta interaktif.

REQ-001.11 Menampilkan maksimal enam berita terbaru.

REQ-001.12 Menampilkan maksimal delapan foto galeri terbaru.

REQ-001.13 Seluruh CTA harus mengarah ke halaman yang sesuai.

REQ-001.14 Navbar berubah menjadi sticky setelah pengguna melakukan scroll.

REQ-001.15 Homepage harus dapat diakses tanpa login.

---

### Validation Rules

- Statistik berasal dari database.
- Destinasi unggulan berstatus Publish.
- Berita berstatus Publish.
- Gambar wajib memiliki alt text.
- Jika data kosong, tampilkan Empty State.

---

### Acceptance Criteria

- Homepage berhasil dimuat.
- Hero tampil dengan benar.
- Statistik tampil.
- Curug Batu Blek tampil sebagai destinasi utama.
- Preview GIS tampil.
- Berita tampil.
- Galeri tampil.
- Responsive pada Desktop, Tablet, dan Mobile.