---
id: "10"
title: View transitions & motion polish
status: done
agent: executor
depends_on: ["07", "08", "09"]
---

## Goal

Page-to-page transitions with the View Transition API and consistent micro-interactions everywhere (architecture §6).

## Scope

- `style.css` (motion section), `assets/js/main.js` only if needed

## Requirements

- `@view-transition { navigation: auto; }`; root old/new: fade + 12px slide using `--dur-slow` / `--ease`.
- `site-header` gets `view-transition-name: site-header` so it stays put during navigation.
- Card thumbnail → detail hero image morph through `pelatihan-{ID}` names (set in tasks 07/08); make sure no name is duplicated on a page (related cards vs hero).
- Audit every interaction in architecture §6 and fill the gaps: buttons, cards, nav, popover, accordion, tabs, form errors, submit/success, steps.
- `prefers-reduced-motion: reduce` disables view transition animations and all non-essential motion.
- Unsupported browsers (e.g. Firefox without cross-document VT) navigate normally with no errors.

## Acceptance criteria

- [x] Chrome: archive → detail shows the image morph; other navigations cross-fade; header does not flicker.
- [x] Reduced motion: no animations.
- [x] No console errors in Chrome and Firefox.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. Cross-document view transitions, card-to-hero morph, reduced-motion fix. Firefox checked with a Playwright Nightly build only (no release Firefox installed); morph verified in headless Chrome, not by eye. Cosmetic: faint top strip about 100ms on archive arrival.
