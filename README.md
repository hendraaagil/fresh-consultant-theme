# Fresh Consultant Theme

Classic WordPress theme for PT Fresh Galang Mandiri. No build step, no plugins.

## Local install (wp-env)

Requires [Docker](https://www.docker.com/products/docker-desktop/) (running) and Node.js 22.13+.

```bash
npm install
npm start
```

Open http://localhost:8888 (admin: http://localhost:8888/wp-admin, `admin` / `password`).
The theme is activated, permalinks are set and demo content is seeded automatically.

| Command                   | Does                                          |
| ------------------------- | --------------------------------------------- |
| `npm stop`                | Stop the containers                           |
| `npm run reset`           | **Delete the local database** and start fresh |
| `npm run wp -- <command>` | Run WP-CLI                                    |

## Install on an existing WordPress site

Requires PHP 8.2+.

1. Copy this folder to `wp-content/themes/fresh-consultant-theme`, without `node_modules`, `.git`, `.claude`, `.design` and `.docs`.
2. Activate **Fresh Consultant** under Appearance > Themes.
3. Under Settings > Permalinks, choose **Post name**.

**Note:** first activation adds demo trainings, pages and menus, and assigns those menus to the header and footer. Try it on a staging site first.

Form submissions appear under **Pendaftaran** in wp-admin and are emailed to the site admin address (email needs a working mail setup; wp-env has none).

## Docs

Design tokens, structure and behaviour: [`.docs/architecture.md`](.docs/architecture.md).
