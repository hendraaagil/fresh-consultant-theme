---
id: "20"
title: Update install docs (language step, release zip)
status: done
agent: executor
depends_on: []
---

## Goal

Architecture §1 and README describe how the site is actually started and installed.

## Scope

- `.docs/architecture.md` §1 (this task explicitly allows editing it)
- `README.md`

## Requirements

- §1: the `afterStart` script also installs and activates `id_ID` (first start needs network).
- §1: fix the demo content reference "see §7" → "see §8".
- README "Install on an existing WordPress site": make the release zip the first option (link to the "Release" section, don't repeat its steps). Keep copying the folder as the alternative.

## Acceptance criteria

- [x] §1 matches the `afterStart` script in `.wp-env.json` and points to §8.
- [x] README install section points to the release zip, with no duplicated instructions.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. Architecture §1 matches afterStart and points to §8; README lists release zip first.
