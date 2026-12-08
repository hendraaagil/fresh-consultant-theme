# Fresh Consultant Theme

## Local install (wp-env)

Requires [Docker](https://www.docker.com/products/docker-desktop/) (running) and Node.js 22.13+.

```bash
npm install
npm start
```

Open http://localhost:8888 (admin: http://localhost:8888/wp-admin, `admin` / `password`).
The theme is activated, permalinks are set, demo content is seeded, the site language is set to Indonesian (`id_ID`) and the site name is set to "Fresh Consultant" (local environment only) automatically.
The first start needs network access to download the language pack.

| Command                   | Does                                          |
| ------------------------- | --------------------------------------------- |
| `npm stop`                | Stop the containers                           |
| `npm run reset`           | **Delete the local database** and start fresh |
| `npm run wp -- <command>` | Run WP-CLI                                    |

## Install on an existing WordPress site

Requires PHP 8.2+.

**Release zip (recommended):** download it from the [Releases page](https://github.com/hendraaagil/fresh-consultant-theme/releases) and upload it as described under [Release](#release).

**Or copy the folder:**

1. Copy this folder to `wp-content/themes/fresh-consultant-theme`, without `node_modules`, `.git`, `.claude`, `.design` and `.docs`.
2. Activate **Fresh Consultant** under Appearance > Themes.
3. Under Settings > Permalinks, choose **Post name**.

**Note:** first activation adds demo trainings, pages and menus, and assigns those menus to the header and footer. Try it on a staging site first.

Form submissions appear under **Pendaftaran** in wp-admin and are emailed to the site admin address (email needs a working mail setup; wp-env has none).

## Release

Push a version tag (`X.Y.Z` or `vX.Y.Z`):

```bash
git tag v1.0.1 && git push origin v1.0.1
```

Or on GitHub: Releases > Draft a new release > create a new tag > Publish release.

The **Release** workflow attaches `fresh-consultant-theme-<version>.zip` to that tag's release on the [Releases page](https://github.com/hendraaagil/fresh-consultant-theme/releases), usually within a minute (follow it under Actions). The version in the zip's `style.css` comes from the tag; the repository file is not changed.

To install, download that zip (not "Source code"), then in wp-admin go to Appearance > Themes > Add New Theme > Upload Theme, install and activate. Then set permalinks to **Post name** and note the demo content warning above.

## Roles

**My role**

- Provided the page designs (`.design/`) and requirements: classic theme, mobile responsive, BEM, wp-env, animations and view transitions, clear form validation feedback.
- Made the decisions: content model, where form submissions go, form steps, image source, agent setup and git workflow.
- Reviewed the architecture and task breakdown before they were committed.
- Tested the result manually and gave feedback, which became new tasks.

**AI role (Claude Code)**

- Wrote the architecture document and broke it into tasks (`.docs/`).
- Implemented the tasks through two Sonnet agents (`.claude/agents/`):
  - **dispatcher**: picks a task, checks dependencies, verifies the result, updates status and commits.
  - **executor**: implements one task and reports how each acceptance criterion was checked.
- Extracted the image assets from the design mockups.

## Docs

Design tokens, structure and behaviour: [`.docs/architecture.md`](.docs/architecture.md).
