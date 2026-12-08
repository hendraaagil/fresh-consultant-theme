---
id: "18"
title: Add 404 and search files to architecture doc
status: done
agent: executor
depends_on: []
---

## Goal

`.docs/architecture.md` matches the files added in task 13.

## Scope

- `.docs/architecture.md` (this task explicitly allows editing it)

## Requirements

- §3 file structure: add `404.php`, `search.php`, `searchform.php`, `assets/css/utility-pages.css`.
- §5 blocks table: add the blocks those templates introduced (read the files for the real names).
- Note that 404 and search also load `archive.css` to reuse `filter-bar`.

## Acceptance criteria

- [x] Every PHP template and CSS file in the repo is listed in §3.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. Architecture §3 and §5 now cover 404 and search.
