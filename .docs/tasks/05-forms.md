---
id: "05"
title: "Forms: schema, handler & validation"
status: done
agent: executor
depends_on: ["01"]
---

## Goal

One form system shared by the detail-page form (task 08) and the Kontak multi-step form (task 09): schema-driven fields, client + server validation with clear feedback, submissions stored and emailed.

## Scope

- `inc/forms.php`
- `style.css`: `form`, `form-card` blocks (field, label, required asterisk, input/select/textarea, error, status banner, success panel)
- `assets/js/main.js`: validation + AJAX submit for any `form[data-fc-form]`

## Requirements

- architecture §4.2, §7 in full.
- `fc_form_schema( $form )` for `detail` and `kontak` (fields from §7.1 / §7.2, each with label, type, placeholder, required, min/max/minlength/pattern, `step` for kontak).
- `fc_field( $form, $name, $args = [] )` renders label + control + empty `<p class="form__error" id="…">` with `aria-describedby` wired; HTML validation attributes come from the schema. `fc_form_open( $form, $extra_hidden = [] )` / `fc_form_close()` output `novalidate`, `action` = `admin-post.php`, hidden `action=fc_submit`, `form`, nonce, honeypot.
- Handler `fc_handle_submit()` on `wp_ajax_fc_submit`, `wp_ajax_nopriv_fc_submit`, `admin_post_fc_submit`, `admin_post_nopriv_fc_submit`: verify nonce, reject honeypot, sanitize, validate with the same rules/messages as §7.3, then insert a `pendaftaran` post (private CPT, `show_ui`, no front-end) with fields as meta and readable content, then `wp_mail()` to `admin_email` (failure ignored). AJAX → `wp_send_json_success( [ 'message' ] )` / `wp_send_json_error( [ 'errors' => [ field => msg ], 'message' ] )` with 422. No-JS → redirect back with `?fc_status=success|error`, shown as a status banner.
- JS (§7.4): Constraint Validation API with own Indonesian messages from §7.3; blur validates, then live re-validation after first error; `aria-invalid`, red border + one shake, first invalid field focused; green border when valid and touched; submit button `btn--loading` while pending; server `errors` mapped onto fields; network failure → `.form__status--error` banner; success → `form__success` panel (scale-in check). Expose `validateFields( fields ): boolean` for task 09's step navigation.
- Date `min` = today (server checks too).

## Acceptance criteria

- [x] Submitting empty → every required field shows its message; fixing a field clears its error live.
- [x] Invalid email / phone / number / short message show the §7.3 messages, identical client- and server-side (verify by disabling JS validation).
- [x] Valid submission creates a `pendaftaran` post visible in wp-admin with all fields.
- [x] Bad nonce or filled honeypot is rejected without creating a post.
- [x] Works without JS (posts and redirects with a status banner).

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. Schema-driven forms, handler, private pendaftaran CPT, client validation. Tasks 08/09: use fc_form_open/fc_field/fc_form_close, window.fcValidateFields and the fc:invalid event; success replaces form contents. Task 06: consider timezone Asia/Jakarta (UTC now). Paused here at user request.
