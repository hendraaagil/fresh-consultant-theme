---
id: "03"
title: Header, navigation & footer
status: done
agent: executor
depends_on: ["01", "02"]
---

## Goal

Site chrome shared by every page, matching the header and footer in all three mockups.

## Scope

- `header.php`, `footer.php`
- `functions.php`: BEM filters for `wp_nav_menu`, `has-hero` body class on the Pelatihan archive
- `style.css`: `site-header`, `nav`, `search-popover`, `site-footer`
- `assets/js/main.js`: header scroll state, mobile menu, submenu toggles

## Requirements

- Header: logo (`logo.png`, `logo-white.png` when `site-header--overlay`), primary menu, search icon button, "Hubungi Kami" CTA → `/kontak/`.
- `site-header--overlay` when `body.has-hero`: transparent, white text, white logo. Switches to `--scrolled` (solid white + shadow) after scrolling; non-hero pages are always solid.
- Menu: `wp_nav_menu( [ 'theme_location' => 'primary', 'bem' => 'nav', … ] )`. Filters `nav_menu_css_class`, `nav_menu_item_id`, `nav_menu_link_attributes`, `nav_menu_submenu_css_class` re-class output to `nav__item`, `nav__item--has-children`, `nav__link`, `nav__link--current`, `nav__submenu`, `nav__subitem`, `nav__sublink`. `walker_nav_menu_start_el` injects a `nav__toggle` button (`aria-expanded`) for items with children. Other menus are untouched.
- Desktop (≥ lg): inline nav, submenu on hover/focus-within with fade/slide, underline grows on hover.
- Mobile (< lg): burger (`aria-expanded`, `aria-controls`) morphs to ✕, slide-down panel; submenu opens via toggle; Esc closes; body scroll locked while open.
- Search: native `popover` with a GET form to the Pelatihan archive (`?q=`), fade/scale in via `@starting-style`.
- Footer (architecture §5): white logo, "PT FRESH GALANG MANDIRI", address, "Terdaftar di" ALPK3 pill + "Tersertifikasi" ISO circles, "Navigasi" (`footer` menu, plain), "Butuh bantuan?" phone `(0274) 422-1986` + email `fresh_consultant@yahoo.com` (`tel:` / `mailto:` links, icon circles), divider, copyright `Copyright {year}. PT FRESH GALANG MANDIRI`, 5 social icon circles with hover lift. Columns 1 → 2 → 3.
- Skip link to `#main`; `<main id="main">` opened in `header.php` and closed in `footer.php`.

## Acceptance criteria

- [x] Header and footer match the mockups at 1440px.
- [x] At 375px: burger menu opens/closes with animation, submenu works by tap and keyboard, nothing overflows horizontally.
- [x] Overlay header readable over the hero; solid after scroll; solid on non-hero pages.
- [x] Menu markup contains only BEM classes (no `menu-item-*` classes or ids).
- [x] Keyboard: every control reachable, visible focus, Esc closes menu and popover.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. Header, nav, search popover and footer. CTA sits in burger panel below 640px. Open: nav 14px (architecture) vs ~16px (mockup); social URLs are "#". Overlay on real archive to re-check once CPT exists; task 07 must keep hero top dark.
