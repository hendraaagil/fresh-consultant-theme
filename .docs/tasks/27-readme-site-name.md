---
id: "27"
title: Mention site name step in README
status: done
agent: executor
depends_on: []
---

## Goal

README "Local install" lists everything `npm start` sets up.

## Scope

- `README.md`
- `.docs/architecture.md` §1, only if it also omits the step (this task explicitly allows editing it)

## Requirements

- Add that the site name is set to "Fresh Consultant" (local environment only).

## Acceptance criteria

- [x] README (and §1) match the `afterStart` script in `.wp-env.json`.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. README Local install mentions the site name step; architecture §1 already did.
