---
id: "15"
title: Theme screenshot
status: todo
agent: executor
depends_on: ["13"]
---

## Goal

`screenshot.png` so the theme has a real thumbnail in Appearance → Themes.

## Scope

- `screenshot.png` (repo root)

## Requirements

- 1200 × 900 px PNG (WordPress standard 4:3), under 500 KB (compress losslessly if needed).
- Capture the live `/pelatihan/` page from wp-env with seeded content at a 1200px wide viewport: top of page (header, hero, filter bar, first card row). Use headless Chrome/Playwright, whichever is available. Do not use the `.design/` mockups.
- No browser UI, no scrollbars, no cookie/admin bar (log out or capture as a visitor).

## Acceptance criteria

- [ ] `screenshot.png` is 1200 × 900 and under 500 KB.
- [ ] Shows in Appearance → Themes.

## Log
