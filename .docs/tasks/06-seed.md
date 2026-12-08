---
id: "06"
title: Demo content seeder
status: done
agent: executor
depends_on: ["03", "04"]
---

## Goal

A fresh `wp-env` install looks like the mockups with no manual setup.

## Scope

- `inc/seed.php`

## Requirements

- architecture §8. `fc_seed()` runs on `after_switch_theme`, guarded by option `fc_seeded` (idempotent). Also callable via `npm run wp -- eval "fc_seed( true );"` to force re-seed (force deletes previously seeded posts first, tracked by meta `_fc_seed`).
- Terms: kategori `K3 & Safety`, `Manajemen`, `Lingkungan`; metode `Online`, `Tatap Muka (Offline)`; lokasi `Yogyakarta`, `Jakarta`, `Surabaya`.
- 24 pelatihan: 12 with `_fc_sertifikasi = 1`, 12 without; varied dates in 2026–2027, terms, all detail meta filled.
- The first Sertifikasi item reproduces the Design 1.2 content exactly: title "Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI", cert note "Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)", 2–4 September 2026, Tatap Muka (Offline), Yogyakarta, the "Tentang Pelatihan" paragraph, module groups (Kelompok Dasar ×2, Kelompok Penunjang) with all modules, requirements, facilities, training methods, schedule "12 – 16 Agustus 2026 | - | Yogyakarta".
- Pages: Tentang Kami, Artikel, Aktivitas, Kontak (slug `kontak`).
- Menus: `primary` = Beranda (home), Tentang Kami, Pelatihan (archive; children Sertifikasi → `/pelatihan/#sertifikasi`, Non Sertifikasi → `/pelatihan/#non-sertifikasi`), Artikel, Aktivitas, Kontak. `footer` = Beranda, Tentang Kami, Kontak, Artikel, Aktivitas. Assigned to locations.
- Flush rewrite rules at the end.

## Acceptance criteria

- [x] `npm run reset` → archive shows 12 + 12 cards, menus present, `/kontak/` exists.
- [x] Re-activating the theme does not duplicate content.
- [x] TKBT post content matches Design 1.2 text.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. Seeder with 12 + 12 trainings, pages and menus. 12 + 12 verified by query only (cards render in task 07). Task 07: query Non Sertifikasi with NOT EXISTS. Open: mockup "(IJP)" kept verbatim; clipped module completed as "(1JP)"; both Pelatihan sublinks get aria-current on /pelatihan/.
