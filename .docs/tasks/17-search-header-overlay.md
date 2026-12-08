---
id: "17"
title: Fix transparent header on pelatihan search results
status: todo
agent: executor
depends_on: []
---

## Goal

`/?s=x&post_type=pelatihan` has a solid header. Today it gets the transparent white-logo header on a light page, because `is_post_type_archive( 'pelatihan' )` is also true for that search.

## Scope

- `functions.php`

## Requirements

- `fc_body_class()` adds `has-hero` only when the page really renders the hero (exclude `is_search()`).
- Check the other `is_post_type_archive( 'pelatihan' )` uses (e.g. CSS enqueue) for the same problem and fix them in the same way if the search page is affected.

## Acceptance criteria

- [ ] `/?s=k3&post_type=pelatihan` has no `has-hero` body class and the header is readable.
- [ ] `/pelatihan/` (with and without filters) still has the overlay header.

## Log
