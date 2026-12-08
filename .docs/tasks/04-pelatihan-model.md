---
id: "04"
title: Pelatihan content model
status: done
agent: executor
depends_on: ["01"]
---

## Goal

Register the `pelatihan` content type and give editors a plain-WordPress UI for every field the detail page needs.

## Scope

- `inc/pelatihan.php`

## Requirements

- architecture §4.1: CPT `pelatihan` (public, `has_archive` → `/pelatihan/`, supports title/editor/excerpt/thumbnail, `show_in_rest`, Indonesian labels).
- Taxonomies `kategori_pelatihan`, `metode_pelatihan`, `lokasi_pelatihan`: hierarchical, `show_admin_column`.
- Meta box "Detail Pelatihan" with every key in the §4.1 table, nonce, capability check, autosave skip, sanitize per type (`Y-m-d` dates, `sanitize_textarea_field` for lists, `'1'`/delete for checkbox). Short help text under each textarea explaining the line format.
- Getters so templates never parse meta directly:
  - `fc_lines( $post_id, $key ): string[]` (trimmed, empties dropped)
  - `fc_modules( $post_id ): array<{title, items[]}>` (`# ` lines open a group; items before any group go into a "Modul" group)
  - `fc_schedule( $post_id ): array<{tanggal, tempat, kota}>` (missing cells → `-`)
  - `fc_term( $post_id, $tax ): string` (first term name or `''`)
  - `fc_thumb_url( $post_id, $size )` (featured image or `fc_img('training.jpg')`)
  - `fc_is_sertifikasi( $post_id ): bool`
- Flush rewrite rules on theme switch.

## Acceptance criteria

- [x] `/pelatihan/` and a single pelatihan URL resolve (no 404) after theme activation.
- [x] Meta box saves and reloads all fields; invalid dates are dropped.
- [x] `fc_modules()` returns 3 groups for the TKBT example in task 06.
- [x] No PHP notices.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. CPT, 3 taxonomies, meta box and getters. For task 07: GET params named like the taxonomies filter the main query automatically; fc_term() returns "&amp;" encoded names.
