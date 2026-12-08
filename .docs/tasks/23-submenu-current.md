---
id: "23"
title: Remove active state from Pelatihan dropdown items
status: done
agent: executor
depends_on: []
---

## Goal

"Sertifikasi" and "Non Sertifikasi" in the "Pelatihan" dropdown never look active. Both are anchors on the same page, so today both are highlighted together.

## Scope

- `functions.php` (`fc_nav_link_attributes`), `assets/css/layout.css`

## Requirements

- Submenu links that point to an anchor (URL contains `#`) get no `nav__sublink--current` class and no `aria-current`.
- Hover and focus styles stay.
- The parent "Pelatihan" link keeps its active state.

## Acceptance criteria

- [x] On `/pelatihan/` (desktop dropdown and mobile menu) neither item is styled or marked as current.
- [x] "Pelatihan" is still highlighted there.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. Anchor sublinks get no current class or aria-current; layout.css needed no change.
