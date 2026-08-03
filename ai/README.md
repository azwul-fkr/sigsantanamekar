# ExploreSantanaMekar AI Operating System (AIOS)

## Overview

Folder `.ai` merupakan AI Operating System (AIOS) untuk proyek ExploreSantanaMekar.

AIOS berfungsi sebagai pusat instruksi, standar pengembangan, workflow, dan playbook yang digunakan oleh AI Assistant selama proses pengembangan aplikasi.

Folder ini **bukan bagian dari source code Laravel** dan tidak akan dipublikasikan ke production.

---

# Objectives

AIOS dibuat untuk memastikan bahwa setiap AI Agent:

- memahami konteks proyek,
- menghasilkan implementasi yang konsisten,
- mengikuti seluruh dokumentasi proyek,
- tidak membuat asumsi di luar kebutuhan,
- menghasilkan kode yang dapat dipelihara.

---

# Project Stack

- Laravel 13
- PHP 8.3
- MySQL 8+
- Blade
- Tailwind CSS 4
- Alpine.js
- Laravel Reverb
- ApexCharts
- Leaflet

---

# Project Documentation

Seluruh AI wajib menggunakan dokumentasi berikut sebagai sumber kebenaran.

```
docs/

01_PRD/
02_Database/
03_UI_UX/
04_Backend/
```

Dokumen tersebut memiliki prioritas lebih tinggi dibanding seluruh instruksi lain.

---

# AIOS Structure

```
.ai/

01_System/
02_Google_Stitch/
03_Antigravity/
04_Debugging/
05_Refactoring/
06_Workflow/
```

Setiap folder memiliki tanggung jawab yang berbeda.

---

# Development Principles

Seluruh implementasi harus mengikuti prinsip berikut.

- Documentation First
- Clean Architecture
- Single Source of Truth
- Modular Development
- Consistency Over Creativity
- Business Rules Driven Development

---

# General Workflow

Project Documentation

↓

AI System Rules

↓

Task Instruction

↓

Implementation

↓

Review

↓

Refactoring

---

# AI Priority

Apabila terjadi konflik antar dokumen, gunakan urutan berikut.

1. PRD
2. Database
3. UI/UX
4. Backend
5. AI Instructions

AI Instruction tidak boleh mengubah keputusan yang telah ditetapkan pada dokumentasi proyek.

---

# End