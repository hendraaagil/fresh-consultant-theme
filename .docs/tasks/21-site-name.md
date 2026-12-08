---
id: "21"
title: Set local site name
status: todo
agent: executor
depends_on: []
---

## Goal

Local page titles end in "Fresh Consultant" instead of the default `fresh-consultant-theme`.

## Scope

- `.wp-env.json`

## Requirements

- Add `wp option update blogname "Fresh Consultant"` (through `wp-env run cli`) to the `afterStart` script, keeping the existing steps. Escape quotes so it works from both Windows and POSIX shells.
- Local environment only: the theme must not change the site name on a real install.

## Acceptance criteria

- [ ] After `npm start`, `npm run wp -- option get blogname` returns `Fresh Consultant`.
- [ ] `/pelatihan/` `<title>` ends in "Fresh Consultant".

## Log
