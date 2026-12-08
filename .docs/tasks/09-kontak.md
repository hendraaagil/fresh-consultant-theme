---
id: "09"
title: Kontak multi-step page (Design 1.3)
status: done
agent: executor
depends_on: ["03", "05", "06"]
---

## Goal

`/kontak/` matching `.design/Design1.3.png`: a 3-step "Pendaftaran Pelatihan" form with step-scoped validation.

## Scope

- `page-kontak.php`
- `style.css`: `register` block
- `assets/js/main.js`: step controller (uses `validateFields` from task 05)

## Requirements

- `register` card on `--color-bg` page: left panel (`kontak-panel.jpg` as cover background, navy → primary gradient fallback) with title "Pendaftaran Pelatihan" and subtitle "Lengkapi data secara bertahap"; right body with title "Daftarkan kebutuhan pelatihan Anda".
- Progress: 3 bars (done = success green, current = green, upcoming = grey, width transition), caption "Langkah N dari 3" left and step caption right (architecture §7.2).
- Steps per §7.2, each a `<fieldset>` with blue step title + divider; two-column rows ≥ sm. Buttons: "Kembali" (outline, hidden on step 1), "Selanjutnya ›" (primary), last step "Kirim Pendaftaran".
- "Selanjutnya" validates only the current step's fields; "Kembali" never validates. Step change animates (`document.startViewTransition` when available, else CSS fade/slide), focuses the new step title, updates `aria-live` caption.
- Server errors jump to the first step containing an error.
- Success replaces the form body with the success panel (task 05) + "Kembali ke Pelatihan" link.
- No JS: all fieldsets visible in sequence, progress hidden, single submit button.
- Mobile: left panel becomes a short banner above the form; rows stack.

## Acceptance criteria

- [x] Visual parity with Design 1.3 at 1440px (step 1).
- [x] Cannot advance with an invalid step; errors are shown inline on that step only.
- [x] Back/forward keeps entered values; final submit creates a `pendaftaran` post with all 3 steps' data.
- [x] 375px: usable, no overflow.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. 3-step Kontak form with step validation, server-error step jump and no-JS fallback. Note: no-JS error redirect loses input (task 05 behaviour); Metode select arrow sits tight to the pill edge.
