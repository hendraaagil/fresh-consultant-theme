---
id: "25"
title: Morph training title in list to detail view transition
status: done
agent: executor
depends_on: []
---

## Goal

Navigating from a training card to its detail page morphs the title as well as the image.

## Scope

- `template-parts/card-pelatihan.php`, `single-pelatihan.php`, `assets/css/motion.css`
- `.docs/architecture.md` §6 (this task explicitly allows editing it)

## Requirements

- Give the card title and the detail `h1` a shared `view-transition-name: pelatihan-title-{ID}`, with the same duration and easing as the image morph.
- Text must not stretch or squash while morphing between sizes and line counts (control `::view-transition-old/new` height and `object-fit`). The card title is line-clamped, the detail title is not.
- No duplicate names on one page (related cards vs. hero).
- Reverse navigation (detail → list) morphs too when the card is on the page.
- Reduced motion and unsupported browsers behave as today.

## Acceptance criteria

- [x] Chrome: list → detail morphs image and title, without visible distortion (check with slowed animations).
- [x] Related card → another detail page also morphs both.
- [x] No console errors (a duplicate name would abort the transition).

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. Card title and detail h1 morph with uniform scaling; also edited assets/js/main.js (outside Scope) so only the paired card title keeps its name. Open: existing pagereveal timing race in main.js, not fixed.
