---
id: "19"
title: Set local site language to Indonesian
status: todo
agent: executor
depends_on: []
---

## Goal

The wp-env site runs in `id_ID`, so WordPress core titles and strings are Indonesian like the theme.

## Scope

- `.wp-env.json`
- `README.md`

## Requirements

- Extend the `afterStart` lifecycle script: `wp language core install id_ID --activate` (run through `wp-env run cli`), keeping the existing theme activation and permalink steps.
- Safe to run on every start.
- Note in README that the first start needs network access to download the language pack.

## Acceptance criteria

- [ ] After `npm start`, `npm run wp -- option get WPLANG` returns `id_ID`.
- [ ] The 404 and search page `<title>` are in Indonesian.
- [ ] Running `npm start` a second time succeeds without errors.

## Log
