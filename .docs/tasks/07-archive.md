---
id: "07"
title: Pelatihan archive page (Design 1.1)
status: done
agent: executor
depends_on: ["03", "04", "06"]
---

## Goal

`/pelatihan/` matching `.design/Design1.1.png`, with working search, filters and per-section pagination.

## Scope

- `archive-pelatihan.php`, `template-parts/card-pelatihan.php`
- `inc/pelatihan.php` (query helper only)
- `style.css`: `page-hero`, `filter-bar`, `card-grid`, `training-card`, `pagination`, `section--tint` rings
- `assets/js/main.js`: filter auto-submit

## Requirements

- `page-hero`: `hero-pelatihan.jpg` full-bleed under the overlay header, eyebrow "Program Pelatihan", title "Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional" with the left accent bar.
- `filter-bar` (GET form to the archive): rounded search input with icon (`q`) + "Cari Pelatihan" button; native `<select>` pills for Kategori, Metode, Lokasi (taxonomy terms), Sertifikasi (Semua / Sertifikasi / Non Sertifikasi → shows one or both sections), Urutkan (Terbaru, Tanggal terdekat, Judul A–Z). Selects auto-submit on change (JS); submit button still works without JS. Chips scroll horizontally on mobile. Active values preserved.
- Two sections: "Sertifikasi" (`id="sertifikasi"`, white) and "Non Sertifikasi" (`id="non-sertifikasi"`, `section--tint` with decorative rings bottom-right). Each runs its own `WP_Query` (12 per page) built by one helper `fc_pelatihan_query( $sertifikasi, $paged )` that applies the same filters. Main query must not 404 on `?hal_s=` / `?hal_n=`.
- `pagination`: circular prev/next (filled primary), numbers (outlined, current filled), `aria-current`, links keep other params and end with the section anchor. Hidden when 1 page.
- `training-card` (whole card is one `<a>`): thumbnail with metode badge ("Online"), title (2-line clamp), meta "Kategori | Lokasi", calendar icon + start date. Hover lift, shadow, image zoom. Thumbnail has `style="view-transition-name: pelatihan-{ID}"` (used in task 10).
- Empty state per section ("Belum ada pelatihan yang sesuai filter.") with reset link.
- Grid 1 → 2 (sm) → 3 (lg) columns.

## Acceptance criteria

- [x] Visual parity with Design 1.1 at 1440px (spacing, colors, card layout, pagination).
- [x] Search and each filter narrow results; params combine; Sertifikasi filter hides the other section.
- [x] Paging one section leaves the other's page unchanged.
- [x] 375px: no horizontal overflow, cards single column, filters usable.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. Archive with hero, filters, two sections and independent pagination. Choices to confirm: card badge shows "Tatap Muka" without "(Offline)"; "Tanggal terdekat" = upcoming first, then past. Reusable card: template-parts/card-pelatihan.php.
