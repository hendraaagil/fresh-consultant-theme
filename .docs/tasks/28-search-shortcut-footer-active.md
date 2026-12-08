---
id: "28"
title: Search keyboard shortcut and no active state in footer nav
status: done
agent: executor
depends_on: []
---

## Goal

Ctrl+K (Windows/Linux) or Cmd+K (macOS) opens the header search dialog, and the footer navigation no longer highlights the current page.

## Scope

- `assets/js/main.js`
- `assets/css/layout.css`
- `.docs/architecture.md` (`search-popover` row only; this task explicitly allows editing it)

## Requirements

- One `keydown` listener on `document`: when `(ctrlKey || metaKey)` and the key is `k` (case-insensitive), without Shift or Alt, call `preventDefault()` (the browser otherwise focuses its own search bar) and `togglePopover()` on `#fc-search`.
- It works from anywhere on the page, including while a form field has focus.
- Reuse the native popover: focus comes from the existing `autofocus`, Esc and outside click already close it. No new markup and no visible shortcut hint.
- Footer nav: remove the `.site-footer__link--current` styling so the current page looks like any other link. Hover underline stays. Keep `aria-current` in the markup for screen readers.
- Header navigation active state is unchanged.
- Architecture: the `search-popover` row says "no JS"; update it to mention that JS only adds the Ctrl/Cmd+K shortcut.

## Acceptance criteria

- [x] Ctrl+K and Cmd+K open the search dialog with the input focused, on every page.
- [x] Pressing the shortcut again, or Esc, closes it.
- [x] The header search button still works.
- [x] On `/kontak/` and `/tentang-kami/`, the matching footer link is not underlined, and underlines on hover.
- [x] Header nav still marks the current page.
- [x] No console errors.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. Added Ctrl/Cmd+K search shortcut and removed footer nav current-page underline; browser behaviour checked by executor, dispatcher checked diff, JS syntax and served markup.
