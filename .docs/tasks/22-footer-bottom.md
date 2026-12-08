---
id: "22"
title: Keep footer at the bottom on short pages
status: todo
agent: executor
depends_on: []
---

## Goal

On short pages the footer sits at the bottom of the viewport, with no white gap below it.

## Scope

- `assets/css/base.css` / `assets/css/layout.css`

## Requirements

- `body` is a flex column with `min-height: 100vh` (then `100dvh`), `main` grows (`flex: 1`). Prefer this over `min-height: 100vh` on `main`, which would push the footer below the fold on every short page.
- Account for the WordPress admin bar (no extra scroll when logged in).
- `main` children keep their current widths and layout; the overlay header and sticky elements are unaffected.

## Acceptance criteria

- [ ] A short page (e.g. `/tentang-kami/`, 404) at 1440×900 and a tall viewport: footer bottom equals viewport bottom, no scroll added when content plus footer fit.
- [ ] Long pages (archive, detail, Kontak) look unchanged at 375px and 1440px.

## Log
