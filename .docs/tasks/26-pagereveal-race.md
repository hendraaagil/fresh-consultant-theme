---
id: "26"
title: Fix pagereveal timing race in view transitions
status: done
agent: executor
depends_on: []
---

## Goal

Arriving on a list page by view transition, only the paired card morphs, every time.

## Problem

`main.js` loads with `defer`. `pagereveal` fires at the first rendering opportunity, which can come before deferred scripts run. The listener is then missed, all cards keep their `view-transition-name`, so unpaired cards fade in on their own and a card image or title can cover the badge.

## Scope

- `assets/js/main.js` (view transition block), `functions.php`
- `.docs/architecture.md` §6 if the loading approach needs recording (this task explicitly allows editing it)

## Requirements

- Register the `pagereveal` listener from a parser-blocking script in `<head>`, e.g. `wp_add_inline_script( 'fc-main', …, 'before' )`. Keep `main.js` deferred.
- Keep one copy of the `keepOnly` logic, shared by `pageswap` and `pagereveal`.
- Check the case where `pagereveal` fires before all cards are parsed. If unnamed-card cleanup can miss late cards, fix that too (e.g. names applied by CSS/JS only for the paired card).
- Unsupported browsers and reduced motion behave as today.

## Acceptance criteria

- [x] Reproduce first (CPU and network throttling), then show it no longer happens over at least 20 detail → list navigations under the same throttling.
- [x] List → detail and related card → detail still morph image and title.
- [x] No console errors.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. Transition listeners moved to an inline head script and first paint waits for #fc-parsed (rel="expect"); throttled detail to list went from 25/25 failing (executor) to 0/20 on rerun.
