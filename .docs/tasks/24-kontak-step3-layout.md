---
id: "24"
title: Reorder Kontak step 3 fields
status: todo
agent: executor
depends_on: []
---

## Goal

Step 3 on `/kontak/` reads: **Metode | Rencana Tanggal** in one row, then **Lokasi** across both columns, then Pesan.

## Scope

- `inc/forms.php` (`fc_form_schema`)
- `.docs/architecture.md` §7.2 field order (this task explicitly allows editing it)

## Requirements

- Move `tanggal` before `lokasi` in the schema and mark `lokasi` as `wide`. No new CSS needed.
- Field names, validation and stored data are unchanged.

## Acceptance criteria

- [ ] At 1440px step 3 shows the layout above; at 375px the order is Metode, Rencana Tanggal, Lokasi, Pesan.
- [ ] A full submission still stores all fields.
- [ ] §7.2 lists the new order.

## Log
