---
id: "16"
title: GitHub Action to release an installable theme zip on tag
status: done
agent: executor
depends_on: ["11", "12", "14", "15"]
---

## Goal

Every tag pushed to GitHub (from the CLI or created on github.com) builds `fresh-consultant-theme-<version>.zip` with only the files WordPress needs and attaches it to a GitHub Release, ready for Appearance → Themes → Add New → Upload.

## Scope

- `.github/workflows/release.yml` (new)
- `.distignore` (new)
- `README.md` (release section)

## Requirements

- Trigger: `on: push: tags: ['*']`. This fires both for `git push origin v1.2.0` and for a tag created via the GitHub "Draft a new release" UI. Do not also trigger on `release`, which would build twice.
- `permissions: contents: write`. Use the preinstalled `gh` CLI with `GITHUB_TOKEN`. No third-party actions other than `actions/checkout`.
- Version: tag name with a leading `v` stripped (`v1.2.0` → `1.2.0`). Fail with a clear message if it is not `X.Y.Z`.
- Build steps:
  1. Copy the repo into `build/fresh-consultant-theme/` excluding everything in `.distignore` (`rsync --exclude-from=.distignore`).
  2. In the **copy only**, set `Version:` in `style.css` to the tag version (`sed`). The repo stays untouched.
  3. Zip so the archive root is the folder `fresh-consultant-theme/` (WordPress requires a single theme folder): `cd build && zip -r ../fresh-consultant-theme-<version>.zip fresh-consultant-theme`.
  4. Sanity check: the zip contains `fresh-consultant-theme/style.css`, `functions.php`, `index.php`, `screenshot.png`, and nothing matched by `.distignore`. Fail otherwise.
- Release: if a release for the tag exists (created in the UI), `gh release upload <tag> <zip> --clobber`; otherwise `gh release create <tag> <zip> --title <tag> --generate-notes`.
- `.distignore` (WordPress convention, one pattern per line): `.git`, `.github`, `.gitignore`, `.distignore`, `.docs`, `.design`, `.claude`, `.wp-env.json`, `.wp-env.override.json`, `node_modules`, `package.json`, `package-lock.json`, `README.md`, `build`, `*.zip`, `*.log`, OS junk (`.DS_Store`, `Thumbs.db`).
- README "Release" section: how to cut a release (`git tag v1.0.1 && git push origin v1.0.1`, or the GitHub UI), where the zip appears, how to install it.

## Acceptance criteria

- [x] Workflow YAML is valid (`actionlint` if available, otherwise a careful review) and uses only `actions/checkout` plus shell/`gh`.
- [x] Running the build steps locally in bash with version `1.0.0`, in a scratch directory outside the repo, produces a zip whose listing (`unzip -l`) contains only theme files under `fresh-consultant-theme/`. Paste the listing in the report.
- [x] The extracted zip passes `php -l` on every PHP file and its `style.css` shows `Version: 1.0.0`. **Do not** `wp theme install` it into wp-env: the theme folder there is the mounted repo, and `--force` would overwrite the working tree.
- [x] Nothing is pushed or tagged by the agent. The user triggers the first real run.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. Added tag-triggered release workflow, .distignore and README section; real gh release calls untested until first tag.
