# Fresh Consultant Theme — Architecture

Classic (PHP template) WordPress theme for **PT Fresh Galang Mandiri / Fresh Consultant**, built from the mockups in `.design/`:

| Mockup          | Screen                                         | Template                |
| --------------- | ---------------------------------------------- | ----------------------- |
| `Design1.1.png` | Pelatihan list (Sertifikasi + Non Sertifikasi) | `archive-pelatihan.php` |
| `Design1.2.png` | Pelatihan detail + registration form           | `single-pelatihan.php`  |
| `Design1.3.png` | Kontak — 3-step "Pendaftaran Pelatihan" form   | `page-kontak.php`       |

No build step, no npm runtime dependency, no plugin dependency. Vanilla PHP, CSS and JS.

---

## 1. Running locally (wp-env)

```bash
npm install          # installs @wordpress/env (dev only)
npm start            # wp-env start → http://localhost:8888  (admin / password)
npm stop
npm run reset        # wipe the database and start again
```

`.wp-env.json` maps the repo root as a theme. The `afterStart` lifecycle script activates the theme, sets
pretty permalinks (`/%postname%/`), installs and activates the `id_ID` language (the first start needs network access)
and sets the site name to "Fresh Consultant". On first page load after activation the theme seeds demo content (see §8).

| URL                  | Screen                   |
| -------------------- | ------------------------ |
| `/pelatihan/`        | Pelatihan list           |
| `/pelatihan/<slug>/` | Pelatihan detail         |
| `/kontak/`           | Kontak (multi-step form) |

### Theme metadata

The theme header at the top of `style.css` is the source of the version, requirements and license. `Requires at least`
is 6.3 (the `strategy` argument of `wp_enqueue_script()`); raise it when a newer API is used. `Text Domain` must equal
the theme folder name (`fresh-consultant-theme`).

---

## 2. Design tokens

All tokens live as CSS custom properties on `:root` at the top of `assets/css/base.css`. Values were sampled from the mockups.

### 2.1 Color

| Token                    | Value     | Use                                                                     |
| ------------------------ | --------- | ----------------------------------------------------------------------- |
| `--color-primary`        | `#1D4EA3` | Buttons, links, active states, badges, icon circles, accent bar         |
| `--color-primary-dark`   | `#163C80` | Button hover / pressed                                                  |
| `--color-primary-light`  | `#E8EEF8` | Tinted section bg (Non Sertifikasi), info chips, active pagination ring |
| `--color-navy`           | `#000D27` | Footer bg, Kontak side panel top                                        |
| `--color-ink`            | `#141B34` | Headings, table header bg                                               |
| `--color-text`           | `#3F4657` | Body copy                                                               |
| `--color-muted`          | `#9AA1AE` | Card meta, placeholders, step caption                                   |
| `--color-border`         | `#E2E8F0` | Inputs, cards, dividers                                                 |
| `--color-surface`        | `#FFFFFF` | Cards, header, form panels                                              |
| `--color-bg`             | `#F8FAFC` | Page bg, accordion bg, info bar                                         |
| `--color-success`        | `#22C55E` | Progress bar (done), success feedback                                   |
| `--color-danger`         | `#E11D48` | Required asterisk, field errors                                         |
| `--color-footer-heading` | `#6F8FD0` | Footer column headings                                                  |

### 2.2 Typography

Loaded from Google Fonts (`display=swap`).

| Role                                                  | Family         | Weights       |
| ----------------------------------------------------- | -------------- | ------------- |
| Headings, eyebrow, card titles, footer contact titles | **Montserrat** | 500, 600, 700 |
| Body, nav, forms, buttons, meta                       | **Inter**      | 400, 500, 600 |

Fluid type scale (`clamp()`, mobile → desktop):

| Token          | Size      | Use                                                 |
| -------------- | --------- | --------------------------------------------------- |
| `--fs-display` | 28 → 40px | Archive hero title                                  |
| `--fs-h1`      | 24 → 36px | Detail title, Kontak panel title                    |
| `--fs-h2`      | 22 → 32px | Section titles ("Sertifikasi", "Tentang Pelatihan") |
| `--fs-h3`      | 18 → 24px | Form title, step title                              |
| `--fs-body`    | 15px      | Body                                                |
| `--fs-sm`      | 14px      | Nav, buttons, form labels                           |
| `--fs-xs`      | 12px      | Card meta, badges, captions                         |

Line height 1.6 body / 1.25 headings.

### 2.3 Spacing, radius, shadow, motion

| Token                                                           | Value                                          |
| --------------------------------------------------------------- | ---------------------------------------------- |
| Spacing                                                         | 4px scale: `--space-1` (4) … `--space-24` (96) |
| `--radius-sm` / `--radius-md` / `--radius-lg` / `--radius-pill` | 8 / 12 / 20 / 999px                            |
| `--shadow-card`                                                 | `0 4px 24px rgb(20 27 52 / .08)`               |
| `--shadow-card-hover`                                           | `0 12px 32px rgb(20 27 52 / .14)`              |
| `--container`                                                   | 1280px max, `--gutter` 16px → 24px             |
| `--ease`                                                        | `cubic-bezier(.2, .8, .2, 1)`                  |
| `--dur-fast` / `--dur` / `--dur-slow`                           | 150 / 250 / 400ms                              |

Inputs and buttons are pill-shaped (`--radius-pill`), cards `--radius-md`, large panels `--radius-lg`.

### 2.4 Breakpoints (mobile-first, `min-width`)

| Name | Width  | Changes                                                                                                          |
| ---- | ------ | ---------------------------------------------------------------------------------------------------------------- |
| sm   | 640px  | Card grid → 2 cols, form rows → 2 cols                                                                           |
| md   | 768px  | Info bar inline, footer → 2 cols                                                                                 |
| lg   | 1024px | Desktop nav (burger hidden), card grid → 3 cols, detail 2-col layout with sticky form, Kontak side panel visible |
| xl   | 1280px | Container max width reached                                                                                      |

---

## 3. File structure

```
fresh-consultant-theme/
├── .wp-env.json             wp-env config (theme = repo root)
├── package.json             npm scripts for wp-env
├── style.css                Theme header only (no rules, not enqueued)
├── functions.php            Setup, enqueue, menus (BEM filters), icons, helpers
├── inc/
│   ├── pelatihan.php        CPT + taxonomies + meta box + getters
│   ├── forms.php            Form schema, field renderer, submit handler, `pendaftaran` CPT
│   └── seed.php             Demo content on theme activation (idempotent)
├── header.php / footer.php
├── index.php / page.php     Generic fallbacks
├── archive-pelatihan.php    Design 1.1
├── single-pelatihan.php     Design 1.2
├── page-kontak.php          Design 1.3 (auto-used for page slug `kontak`)
├── 404.php                  Not found
├── search.php               Core search results (`?s=`)
├── searchform.php           Site search form (`get_search_form()`)
├── template-parts/
│   └── card-pelatihan.php   Training card (list, related)
├── languages/               Translation template (§7.6)
└── assets/
    ├── css/
    │   ├── base.css             Tokens, reset, container, btn, icon, section, prose, reduced motion
    │   ├── layout.css           site-header, nav, search-popover, site-footer
    │   ├── components.css       card-grid, training-card, pagination, form
    │   ├── motion.css           Cross-document view transitions
    │   ├── archive.css          page-hero, filter-bar (pelatihan list, 404, search)
    │   ├── single-pelatihan.css Detail-only blocks, incl. form-card
    │   ├── kontak.css           register (Kontak only)
    │   └── utility-pages.css    search-form, search-group, search-result, not-found (404, search)
    ├── js/main.js           All interactivity (no deps)
    └── img/                 Assets cropped from the mockups
```

---

## 4. Content model

### 4.1 `pelatihan` (custom post type, public, archive at `/pelatihan/`)

Supports: title, editor (→ "Tentang Pelatihan"), excerpt, thumbnail (fallback `assets/img/training.jpg`).

**Taxonomies** (hierarchical, admin column shown):

| Taxonomy             | Example terms                | Shown as                         |
| -------------------- | ---------------------------- | -------------------------------- |
| `kategori_pelatihan` | K3 & Safety                  | Card meta, filter, related query |
| `metode_pelatihan`   | Online, Tatap Muka (Offline) | Card badge, info bar, filter     |
| `lokasi_pelatihan`   | Yogyakarta, Jakarta          | Card meta, info bar, filter      |

**Meta box "Detail Pelatihan"** (plain inputs/textareas, one item per line — no plugin):

| Meta key                         | Input    | Format                                                         |
| -------------------------------- | -------- | -------------------------------------------------------------- |
| `_fc_sertifikasi`                | checkbox | `1` = listed under "Sertifikasi", else "Non Sertifikasi"       |
| `_fc_date_start`, `_fc_date_end` | date     | `Y-m-d`; shown as "2 - 4 September 2026" (Indonesian months)   |
| `_fc_cert_note`                  | text     | Highlight chip under the title                                 |
| `_fc_modules`                    | textarea | Line starting with `# ` opens a group; other lines are modules |
| `_fc_requirements`               | textarea | One per line                                                   |
| `_fc_facilities`                 | textarea | One per line                                                   |
| `_fc_methods`                    | textarea | One per line                                                   |
| `_fc_schedule`                   | textarea | `Tanggal \| Tempat \| Kota` per line                           |

### 4.2 `pendaftaran` (private CPT, admin-only)

Every form submission is stored as a `pendaftaran` post (title "Nama — Perusahaan", content = all fields, each field also saved as meta) and
an email is sent to the site admin via `wp_mail()`. Storing first means nothing is lost when mail is not configured (wp-env has no mail server).

---

## 5. Templates & components (BEM)

Naming: `block__element--modifier`, one block per component, no nesting of blocks in selectors (max specificity: one class + state).
JS hooks use the same BEM classes or `data-*` attributes; state is expressed with modifier classes or ARIA attributes (`aria-expanded`, `aria-invalid`, `aria-current`).

All CSS goes in `assets/css/`, one file per block (§3). `base` → `layout` → `components` → `motion` load on every page,
then at most one page file. The exception is 404 and search, which load `archive.css` (to reuse `filter-bar`) and then
`utility-pages.css`. Overrides of a block (media queries, reduced motion) go in that block's file, because an earlier
file loses to a later one at equal specificity.

| Block                                                                   | Where            | Notes                                                                                                                                                                                 |
| ----------------------------------------------------------------------- | ---------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `site-header`                                                           | all              | `--overlay` (transparent over hero, white logo), `--scrolled` (solid + shadow), `--open` (mobile menu)                                                                                |
| `nav`                                                                   | header           | WP menu output re-classed to BEM via `nav_menu_css_class` / `nav_menu_link_attributes` / `nav_menu_submenu_css_class` filters; submenu toggle button injected for items with children |
| `search-popover`                                                        | header           | Native `popover` attribute — no JS                                                                                                                                                    |
| `btn`                                                                   | all              | `--primary`, `--outline`, `--icon`, `--block`, `--loading`                                                                                                                            |
| `page-hero`                                                             | archive          | Photo + eyebrow + title with accent bar                                                                                                                                               |
| `filter-bar`                                                            | archive          | GET form: search + native `<select>` pills (Kategori, Metode, Sertifikasi, Lokasi, Urutkan), auto-submit on change                                                                    |
| `section`                                                               | all              | `--tint` (light-blue bg + decorative rings)                                                                                                                                           |
| `card-grid`, `training-card`                                            | archive, related | Whole card is a link; badge = metode                                                                                                                                                  |
| `pagination`                                                            | archive          | Independent per section (`?hal_s=`, `?hal_n=`)                                                                                                                                        |
| `training-hero`, `info-bar`, `tabs`                                     | detail           | Tabs are sticky anchor links with scroll-spy + sliding indicator                                                                                                                      |
| `content-section`, `accordion`, `check-list`, `schedule-table`, `prose` | detail           | Accordion = native `<details>`                                                                                                                                                        |
| `form`, `form-card`                                                     | detail, kontak   | Shared field markup from schema                                                                                                                                                       |
| `register`                                                              | kontak           | Side panel + progress + steps                                                                                                                                                         |
| `site-footer`                                                           | all              | Brand, badges, nav menu, contacts, socials                                                                                                                                            |
| `search-form`                                                           | 404, search      | `searchform.php`; input and button reuse `filter-bar__*` from `archive.css`                                                                                                           |
| `search-group`, `search-result`                                         | search           | Pelatihan results in `card-grid`, other post types as a list; also uses `pagination`                                                                                                  |
| `not-found`                                                             | 404              | Large code, search form, links to home and the pelatihan list                                                                                                                         |

### Responsive behaviour

- **Header**: < lg → burger opens a slide-down panel; submenu opens via toggle button. ≥ lg → inline nav, submenu on hover/focus-within.
- **Archive**: filter chips wrap / scroll horizontally on mobile; card grid 1 → 2 → 3 columns.
- **Detail**: single column on mobile (form after content, CTA scrolls to it); ≥ lg two columns with sticky form. Tabs bar scrolls horizontally; schedule table becomes stacked rows on mobile.
- **Kontak**: side panel collapses to a short banner on mobile; form rows stack.
- **Footer**: 1 → 2 → 3 columns.

---

## 6. Interaction, motion & page transitions

| Interaction     | Effect                                                                                                                                                                                                                                                                                                                                                                                            |
| --------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Page navigation | Cross-document **View Transition API** (`@view-transition { navigation: auto }`): root cross-fades with a small slide; header is pinned (`view-transition-name: site-header`); training card image and title morph into the detail hero image and `h1` (`view-transition-name: pelatihan-<id>` / `pelatihan-title-<id>`; the title scales uniformly). Browsers without support navigate normally. |
| Multi-step form | Step change wrapped in `document.startViewTransition()` (same-document) when available, else CSS fade/slide. Progress bars fill with a transition.                                                                                                                                                                                                                                                |
| Buttons         | Hover darken + lift 1px, active press scale(.98), focus-visible ring.                                                                                                                                                                                                                                                                                                                             |
| Cards           | Hover lift + stronger shadow, image zoom 1.05.                                                                                                                                                                                                                                                                                                                                                    |
| Nav             | Underline grows on hover; submenu fades/slides in; burger morphs to ✕.                                                                                                                                                                                                                                                                                                                            |
| Search popover  | Fade + scale in (`@starting-style`).                                                                                                                                                                                                                                                                                                                                                              |
| Accordion       | Height animates (`interpolate-size` + `::details-content`, progressive), chevron rotates.                                                                                                                                                                                                                                                                                                         |
| Tabs            | Indicator slides to active tab; smooth scroll to section.                                                                                                                                                                                                                                                                                                                                         |
| Form errors     | Field border turns red, message slides in, field shakes once; first invalid field receives focus.                                                                                                                                                                                                                                                                                                 |
| Submit          | Button shows spinner (`btn--loading`), success panel scales in with check icon.                                                                                                                                                                                                                                                                                                                   |

Page transition timing: `pagereveal` fires at the first rendering opportunity, so its listener (with the `pageswap` one,
which keeps only the paired card named) is an inline parser-blocking script in `<head>` (`fc_transition_script()`), the
one exception to "all JS in `main.js`". `<link rel="expect" href="#fc-parsed">` (marker printed in `wp_footer`) holds the first frame until the cards are parsed.

All motion is disabled under `prefers-reduced-motion: reduce`.

---

## 7. Forms & validation

Single source of truth: `fc_form_schema()` in `inc/forms.php` defines every field (label, type, placeholder, required, min/max, pattern, message).
It drives both the HTML attributes (`required`, `type`, `pattern`, `min`, `minlength`…) and the server-side validator.

### 7.1 Detail page form (`form=detail`)

Nama Lengkap\*, Nama Perusahaan\*, Email\*, No Hp\*, Judul Pelatihan\* (prefilled with the training title), Pesan\*.

### 7.2 Kontak 3-step form (`form=kontak`)

| Step | Title (caption)                           | Fields                                                                                             |
| ---- | ----------------------------------------- | -------------------------------------------------------------------------------------------------- |
| 1    | Informasi Pelatihan (Kebutuhan Pelatihan) | Judul Pelatihan, Jumlah Peserta (1–1000), Nama Perusahaan\*                                        |
| 2    | Kontak Person (Data Kontak)               | Nama Lengkap\*, Jabatan, Email\*, No HP\*                                                          |
| 3    | Detail Kebutuhan (Detail & Kirim)         | Metode (Online / Tatap Muka / In-House), Rencana Tanggal (≥ today), Lokasi, Pesan\* (min 10 chars) |

"Selanjutnya" validates only the current step; "Kembali" never validates. Without JS all steps render at once and the form still submits.

### 7.3 Rules

| Rule                                | Message (Indonesian)                                     |
| ----------------------------------- | -------------------------------------------------------- |
| required                            | "{Label} wajib diisi."                                   |
| email                               | "Format email tidak valid, contoh: nama@perusahaan.com." |
| phone `(\+62\|62\|0)8[0-9 -]{7,14}` | "Nomor HP tidak valid, contoh: 0812 3456 7890."          |
| number min/max                      | "{Label} minimal {min}." / "{Label} maksimal {max}."     |
| minlength                           | "{Label} minimal {n} karakter."                          |
| date ≥ today                        | "Tanggal tidak boleh sebelum hari ini."                  |

### 7.4 Feedback UX

- `novalidate` on the form; the Constraint Validation API is used for checks, messages are ours.
- Validate on blur; once a field is invalid it re-validates on every input (error clears as soon as it's fixed).
- Error: `aria-invalid="true"`, message in `.form__error` linked by `aria-describedby`, red border + shake, first invalid field focused.
- Valid & touched: subtle green border.
- Server errors (JSON `{ errors: { field: msg } }`) are mapped back onto the same fields; on the Kontak form the form jumps to the first step containing an error.
- Network / unknown failure: banner `.form__status--error` with retry hint.

### 7.5 Security

Nonce (`fc_submit`), honeypot field, `sanitize_*` per type, server-side re-validation, `esc_*` on all output.
JS submits via `fetch` to `admin-ajax.php`; without JS the form posts to `admin-post.php` and redirects back with a status flag.

### 7.6 Translations

Source strings are Indonesian and the site is Indonesian-only; they are wrapped in WordPress i18n functions with the
`fresh-consultant-theme` text domain, so another language can be added without touching code: put `<locale>.po` / `.mo`
(e.g. `en_US.mo`, no domain prefix) in `languages/`, next to the `.pot`. Demo
content (`inc/seed.php`), slugs, meta keys and form option values are data and are not translated.

`assets/js/main.js` holds no UI text: global strings come from `fcData.i18n`, per-field messages and step captions from
`data-messages` / `data-caption` printed by PHP. After changing a string, regenerate the template:

```bash
npx wp-env run cli --env-cwd=wp-content/themes/fresh-consultant-theme wp i18n make-pot . languages/fresh-consultant-theme.pot --exclude=node_modules,.docs,.design,.claude
```

---

## 8. Demo content (`inc/seed.php`)

Runs once on `after_switch_theme` (guarded by option `fc_seeded`):

- Terms for the three taxonomies.
- 24 `pelatihan` posts (12 Sertifikasi incl. the TKBT detail from the mockup, 12 Non Sertifikasi).
- Pages: Tentang Kami, Artikel, Aktivitas, Kontak.
- Menus `primary` (with Pelatihan → Sertifikasi / Non Sertifikasi submenu) and `footer`, assigned to their locations.

## 9. Images

Cropped from the mockups (`.design/`) with alpha extraction / inpainting to remove baked-in text. Replace with originals when available:
`logo.png`, `logo-white.png`, `hero-pelatihan.jpg`, `training.jpg`, `kontak-panel.jpg`, `badge-*.png`, `icon-*.png` (footer contacts & socials).
UI icons (search, chevrons, calendar, pin, check…) are inline SVG from `fc_icon()`.

## 10. Accessibility

Skip link, landmark elements, visible focus rings, `aria-expanded` on toggles, `aria-current` for nav/pagination/tabs, labels for every input,
live region for form status, AA contrast for text on `--color-primary` and `--color-navy`.
