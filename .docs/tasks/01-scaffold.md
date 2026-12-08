---
id: "01"
title: Project scaffold, design tokens & base styles
status: done
agent: executor
depends_on: []
---

## Goal

Runnable empty theme under wp-env with all design tokens and shared base styles in place.

## Scope

- `.wp-env.json`, `package.json`, `.gitignore` (`node_modules/`)
- `style.css`: theme header, tokens, reset/base, shared blocks
- `functions.php`: setup, enqueue, `require` of `inc/*.php` (guard with `file_exists` until those tasks land), helpers
- `index.php`, `page.php` (generic fallbacks), `assets/js/main.js` (empty module shell)

## Requirements

- architecture §1: wp-env scripts `start`, `stop`, `reset`, `wp`; `afterStart` activates `fresh-consultant-theme` and sets `/%postname%/` permalinks; PHP 8.2; `WP_DEBUG` on.
- architecture §2: every token from §2.1–§2.3 as CSS custom properties on `:root`; fluid type with `clamp()`; mobile-first breakpoints from §2.4.
- Theme supports: `title-tag`, `post-thumbnails`, `html5`; menu locations `primary`, `footer`.
- Enqueue Google Fonts (Inter 400/500/600, Montserrat 500/600/700, `display=swap`) with preconnect hints, `style.css`, `main.js` (`defer`), and `fcData.ajaxUrl` via `wp_localize_script`.
- Helpers: `fc_icon( $name, $class = '' )` inline SVG set from architecture §9 (search, chevron-down/left/right, calendar, map-pin, book, badge-check, menu, x, alert, check); `fc_img( $file )`; `fc_date_id( $start, $end = '' )` → Indonesian date range ("2 - 4 September 2026", cross-month/year handled).
- Shared BEM blocks in CSS: `container`, `btn` (`--primary`, `--outline`, `--icon`, `--block`, `--loading` spinner), `icon`, `section` (+ `--tint`, `__title`), `prose`, skip link, focus-visible ring, `prefers-reduced-motion` reset.

## Acceptance criteria

- [x] `npm install && npm start` brings up http://localhost:8888 with the theme active and pretty permalinks.
- [x] No PHP notices/warnings with `WP_DEBUG` on (`wp-env run cli php -l` passes on every PHP file).
- [x] All tokens from architecture §2 present in `:root`; no hard-coded colors outside `:root`.
- [x] `fc_date_id('2026-09-02','2026-09-04')` → `2 - 4 September 2026`; `fc_date_id('2026-08-30','2026-09-02')` → `30 Agustus - 2 September 2026`.
- [x] All class names are BEM.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. Scaffold, tokens, helpers and base blocks; header.php/footer.php are minimal stubs for task 03 (which should also override focus ring colour on navy footer).
