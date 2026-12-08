---
id: "24"
title: Reorder Kontak step 3 fields
status: done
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

- [x] At 1440px step 3 shows the layout above; at 375px the order is Metode, Rencana Tanggal, Lokasi, Pesan.
- [x] A full submission still stores all fields.
- [x] §7.2 lists the new order.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. Step 3 order is Metode, Rencana Tanggal, wide Lokasi, Pesan; architecture §7.2 updated.
