---
name: wp-ship-ready
description: WordPress production shipping playbook for plugin/theme work with Classic Editor compatibility, ACF JSON workflows, WP Engine constraints, REST/AJAX endpoints, WP-CLI commands, admin pages, and deploy-safe changes. Use for requests like building REST endpoints, ACF field groups, temporary redirects, meta backfills, or any WordPress changes that must ship safely with secure hooks, explicit templates, and maintainable architecture.
---

# WP Ship Ready

## Overview

Provide WordPress-ready implementations that ship safely in production: Classic Editor first, ACF JSON in version control, WP Engine-aware changes, and maintainable plugin/theme structure.

## Workflow: Ship-Safe WordPress Changes

1. Confirm surface area (plugin vs theme, admin vs front-end, Classic Editor constraints, ACF presence).
2. Choose delivery path:
   - Template module (Classic Editor) -> `references/classic-editor-modules.md`.
   - Data layer (ACF JSON) -> `references/acf-json.md`.
   - API/automation -> `references/rest-ajax.md` or `references/wp-cli.md`.
   - Hotfix/redirect -> `references/deploy-safe.md` + `assets/snippets/temporary-redirect.php`.
3. Scaffold from assets:
   - Base plugin skeleton: `assets/plugin-skeleton/`.
   - Snippets: `assets/snippets/`.
4. Apply security defaults: capabilities, nonces, sanitization/validation, explicit return types.
5. Make deploy-safe: idempotent hooks, feature flags, rollbacks, no destructive changes by default.

## Defaults and Constraints

- Prefer Classic Editor-compatible templates and avoid block-only tooling unless explicitly requested.
- Keep ACF JSON in theme `acf-json/` (load/save filters) and commit JSON files.
- Use WP Engine-safe patterns (see `references/wpengine.md`).
- Keep REST/AJAX handlers thin; push business logic into service classes.
- Avoid runtime schema changes; use WP-CLI for backfills and migrations.

## References

- ACF JSON workflow and generator: `references/acf-json.md`
- Classic Editor module pattern: `references/classic-editor-modules.md`
- REST + AJAX scaffolding: `references/rest-ajax.md`
- WP-CLI command patterns: `references/wp-cli.md`
- WP Engine gotchas checklist: `references/wpengine.md`
- Deploy-safe/rollback checklist: `references/deploy-safe.md`

## Assets

- `assets/plugin-skeleton/` - namespaced autoloading plugin scaffold with activation/deactivation hooks.
- `assets/snippets/` - WP-CLI, REST, AJAX, ACF JSON, and redirect snippets.
