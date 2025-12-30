# Deploy-Safe Change Checklist

Use this checklist to keep production changes safe and reversible.

## Safety Defaults

- Add feature flags with filters (e.g., `apply_filters( 'ship_ready_feature_enabled', true )`).
- Make hooks idempotent (safe to run multiple times).
- Avoid destructive operations on normal requests.

## Temporary Redirect Pattern

```php
add_action(
	'template_redirect',
	function () {
		if ( ! is_page( 'legacy' ) ) {
			return;
		}
		wp_safe_redirect( home_url( '/new-location/' ), 302 );
		exit;
	}
);
```

## Backfills and Migrations

- Use WP-CLI for batch updates.
- Track progress in an option or custom table for resumability.
- Provide `--dry-run` and confirmation prompts when destructive.

## Rollback Plan

- Document how to disable the change (feature flag or remove hook).
- Keep changes scoped and easy to revert in a single commit.
