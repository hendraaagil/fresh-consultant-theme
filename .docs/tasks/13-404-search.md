---
id: "13"
title: 404 and search results templates
status: done
agent: executor
depends_on: ["12"]
---

## Goal

Dedicated `404.php` and `search.php` in the theme's visual language instead of the generic `index.php` fallback. No mockup exists, so build them only from existing tokens and blocks.

## Scope

- `404.php`, `search.php`, `searchform.php`
- `assets/css/` (new rules in the right file per task 12, e.g. `assets/css/utility-pages.css` enqueued on `is_404() || is_search()`)
- `functions.php` (enqueue only)

## Requirements

- **404**: `section` with a big muted "404", title "Halaman tidak ditemukan", one-line explanation, the search form, buttons "Kembali ke Beranda" (primary) and "Lihat Pelatihan" (outline). Return a real 404 status (WordPress default; don't break it).
- **search.php** (core `?s=` search, all public post types):
  - Header: "Hasil pencarian untuk "{query}"" + result count.
  - `pelatihan` results rendered with `template-parts/card-pelatihan.php` in a `card-grid`. Pages/posts as a simple `search-result` list (title link + excerpt).
  - Empty state: message + search form + link to `/pelatihan/`.
  - Core pagination styled with the existing `pagination` block (same markup approach as the archive).
- `searchform.php` (used by `get_search_form()`): BEM `search-form` reusing the `filter-bar` search look (pill input + icon + primary button), with a proper label (visually hidden).
- Mobile-first, no horizontal overflow at 375px; all copy Indonesian.

## Acceptance criteria

- [x] `/halaman-tidak-ada/` shows the 404 page with HTTP status 404.
- [x] `/?s=k3` shows pelatihan cards; `/?s=kontak` shows the page in the list; `/?s=zzzz` shows the empty state.
- [x] Pagination works on search with more than 10 results.
- [x] Only BEM classes; tokens only; no console or PHP errors.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. Added 404.php, search.php, searchform.php and utility-pages.css; 404/search also load archive.css to reuse filter-bar. Open: has-hero still applies on ?s=&post_type=pelatihan; architecture.md does not list the new files.
