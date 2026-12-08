---
id: "15"
title: Theme screenshot
status: done
agent: executor
depends_on: ["13"]
---

## Goal

`screenshot.png` so the theme has a real thumbnail in Appearance → Themes.

## Scope

- `screenshot.png` (repo root)

## Requirements

- 1200 × 900 px PNG (WordPress standard 4:3), under 500 KB (compress losslessly if needed).
- Capture the live `/pelatihan/` page from wp-env with seeded content at a 1200 × 900 viewport, no scaling: top of page (whatever fits; a card row is not required). Use headless Chrome/Playwright, whichever is available. Do not use the `.design/` mockups.
- No browser UI, no scrollbars, no cookie/admin bar (log out or capture as a visitor).

## Acceptance criteria

- [x] `screenshot.png` is 1200 × 900 and under 500 KB.
- [x] Shows in Appearance → Themes.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: waiting on user. Requirements conflict: a 1200px viewport shows no cards in a 1200x900 frame. Current screenshot.png was captured at 1680x1260 and scaled down; not committed.
- 2026-12-08 dispatcher: user chose strict 1200px viewport; card row dropped from requirements. Re-capturing.
- 2026-12-08 dispatcher: done. Added 1200x900 screenshot.png captured from /pelatihan/ at a true 1200px viewport.
