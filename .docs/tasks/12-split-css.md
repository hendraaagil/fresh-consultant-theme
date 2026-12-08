---
id: "12"
title: Split CSS into files and load per page
status: done
agent: executor
depends_on: []
---

## Goal

Replace the single ~2,500-line `style.css` with focused files under `assets/css/`, loading page-specific CSS only where it's used. Visual output must stay identical.

## Scope

- `style.css` (theme header comment only, no rules)
- `assets/css/*.css` (new)
- `functions.php` (enqueue)
- `.docs/architecture.md` (§2 intro, §3 file structure, §5 "All CSS goes in…" wording)
- `.claude/agents/executor.md` (line "All CSS goes in `style.css`…" → new layout)

## Requirements

- Split by existing BEM blocks. Move rules without rewriting them:
  - `assets/css/base.css`: tokens (`:root`), reset/base, skip link, focus ring, `container`, `btn`, `icon`, `section`, `prose`, reduced-motion reset
  - `assets/css/layout.css`: `site-header`, `nav`, `search-popover`, `site-footer`
  - `assets/css/components.css`: blocks used on more than one page (`card-grid`, `training-card`, `pagination`, `form`, `form-card`, …)
  - `assets/css/archive.css`: `page-hero`, `filter-bar`, archive-only rules
  - `assets/css/single-pelatihan.css`: `training-hero`, `info-bar`, `tabs`, `training-layout`, `content-section`, `accordion`, `check-list`, `schedule-table`
  - `assets/css/kontak.css`: `register`
  - `assets/css/motion.css`: `@view-transition`, view-transition pseudo-elements, shared keyframes
  Adjust the split if a block's real usage differs. A block lives in exactly one file.
- Enqueue: base → layout → components → motion everywhere; page files only on their page (`is_post_type_archive('pelatihan')`, `is_singular('pelatihan')`, `is_page_template`/`is_page('kontak')`). Dependencies set so order is guaranteed. Version with `filemtime()` for cache busting.
- `style.css` remains the theme header file but is no longer enqueued (no empty request).
- `@view-transition` must load on every page (cross-document VT needs it on both sides).

## Acceptance criteria

- [x] Every rule from the old `style.css` exists in exactly one new file. Check with a script that diffs the sorted rule sets before and after, and report the result.
- [x] Archive, detail, Kontak and a generic page look unchanged at 375px and 1440px (before/after screenshots).
- [x] Each page loads only its own page CSS file (check the `<link>` tags).
- [x] View transitions still work archive → detail.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. style.css split into 7 files in assets/css/, page CSS loaded per page; form-card moved to single-pelatihan.css (only used there), block reduced-motion overrides moved to their block files.
