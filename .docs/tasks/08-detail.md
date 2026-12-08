---
id: "08"
title: Pelatihan detail page (Design 1.2)
status: done
agent: executor
depends_on: ["05", "07"]
---

## Goal

Single pelatihan page matching `.design/Design1.2.png`, including the registration form and related trainings.

## Scope

- `single-pelatihan.php`
- `style.css`: `training-hero`, `info-bar`, `tabs`, `training-layout`, `content-section`, `accordion`, `check-list`, `schedule-table`
- `assets/js/main.js`: tabs scroll-spy

## Requirements

- `training-hero`: title, cert note chip (`badge-check` icon, tinted bg) only if set, "Daftar Pelatihan Sekarang" button → `#daftar`, image right with large radius + shadow; image carries `view-transition-name: pelatihan-{ID}`.
- `info-bar` (light bg): calendar + date range (`fc_date_id`), book + metode, map-pin + lokasi. Stacked on mobile, inline ≥ md.
- `tabs`: sticky under the header, links Overview, Kurikulum, Persyaratan, Fasilitas, Training Method, Jadwal → section anchors. Scroll-spy via `IntersectionObserver` sets `aria-current` and slides the underline indicator; smooth scroll with offset for the sticky bars; horizontal scroll on mobile with active tab kept in view. Tabs for empty sections are omitted.
- Main column sections: "Tentang Pelatihan" (post content, `prose`), "Modul yang Dipelajari" (one `<details open>` accordion per group, chevron rotates, height animates), "Persyaratan Peserta", "Fasilitas", "Training Method" (`check-list` in a light card with dividers), "Jadwal Pelatihan Tersedia" (`schedule-table`: dark ink header row; stacked label/value rows on mobile).
- Aside (`id="daftar"`): `form-card` with the `detail` form from task 05, Judul Pelatihan prefilled with the post title, hidden `pelatihan_id`. Sticky ≥ lg; after the content on mobile.
- "Pelatihan yang Mungkin Anda Butuhkan": `section--tint`-like light bg, 3 cards (same kategori, excluding current, fallback latest) using `template-parts/card-pelatihan.php`.

## Acceptance criteria

- [x] Visual parity with Design 1.2 at 1440px.
- [x] Tabs highlight the section in view while scrolling; clicking scrolls to the heading without it hiding under the sticky bars.
- [x] Accordions open/close with animation; keyboard operable.
- [x] Form validates and submits (stores `pelatihan_id`).
- [x] 375px: single column, table readable, no overflow.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. Detail page with hero, info bar, tabs, accordions, schedule, sticky form and related cards; forms.php now stores a validated pelatihan_id. Open: TKBT date (2-4 Sep) and schedule (12-16 Agu) conflict in the mockup itself.
