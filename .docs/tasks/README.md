# Tasks

Breakdown of [`../architecture.md`](../architecture.md) into ordered, independently verifiable tasks.
One file per task: `NN-slug.md`.

## Workflow

```bash
claude --agent dispatcher
> work on task 03          # or: "work on next task", "status"
```

The **dispatcher** (`.claude/agents/dispatcher.md`) picks the task, checks dependencies, hands it to the
**executor** (`.claude/agents/executor.md`), verifies the result against the acceptance criteria, updates the
task status and commits on the current branch. Both agents run on Sonnet.

## Task file format

```markdown
---
id: "03"
title: Header, navigation & footer
status: todo            # todo | in-progress | done | blocked
agent: executor         # agent doing the work
depends_on: ["01", "02"]
---
## Goal / ## Scope / ## Requirements / ## Acceptance criteria / ## Log
```

- Only the dispatcher changes `status` and writes to `## Log`.
- `blocked` must come with a Log line saying why.
- A task is `done` only when every acceptance criterion is checked (`- [x]`).
- QA is manual by the user after all tasks are done; revisions become new tasks (next free number) in the same format.

## Order

| ID | Task | Depends on |
| --- | --- | --- |
| 01 | Project scaffold, design tokens & base styles | — |
| 02 | Image assets from mockups | — |
| 03 | Header, navigation & footer | 01, 02 |
| 04 | Pelatihan content model | 01 |
| 05 | Forms: schema, handler & validation | 01 |
| 06 | Demo content seeder | 03, 04 |
| 07 | Pelatihan archive page (Design 1.1) | 03, 04, 06 |
| 08 | Pelatihan detail page (Design 1.2) | 05, 07 |
| 09 | Kontak multi-step page (Design 1.3) | 03, 05, 06 |
| 10 | View transitions & motion polish | 07, 08, 09 |
| 11 | Complete theme header metadata | — |
| 12 | Split CSS into files and load per page | — |
| 13 | 404 and search results templates | 12 |
| 14 | Make theme strings translatable | 11, 13 |
| 15 | Theme screenshot | 13 |
| 16 | GitHub Action to release an installable theme zip on tag | 11, 12, 14, 15 |
| 17 | Fix transparent header on pelatihan search results | — |
| 18 | Add 404 and search files to architecture doc | — |
| 19 | Set local site language to Indonesian | — |
| 20 | Update install docs (language step, release zip) | — |
| 21 | Set local site name | — |
| 22 | Keep footer at the bottom on short pages | — |
| 23 | Remove active state from Pelatihan dropdown items | — |
| 24 | Reorder Kontak step 3 fields | — |
| 25 | Morph training title in list to detail view transition | — |
| 26 | Fix pagereveal timing race in view transitions | — |
| 27 | Mention site name step in README | — |
| 28 | Search keyboard shortcut and no active state in footer nav | — |
