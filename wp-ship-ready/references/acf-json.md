# ACF JSON Workflow

## Save/Load to Theme

Keep ACF JSON in the active theme so it travels with deploys and supports Classic Editor templates.

```php
add_filter(
	'acf/settings/save_json',
	function ( $path ) {
		return get_stylesheet_directory() . '/acf-json';
	}
);

add_filter(
	'acf/settings/load_json',
	function ( $paths ) {
		$paths[] = get_stylesheet_directory() . '/acf-json';
		return $paths;
	}
);
```

If a plugin needs to ship defaults, append a plugin path in `load_json` without removing the theme path.

## Generator Workflow (Manual)

1. Create or edit the field group in the ACF UI.
2. Set location rules (CPT, options page, template, etc.).
3. Save and verify a new JSON file appears in `acf-json/`.
4. Commit the JSON file and deploy.
5. Use the ACF "Sync" UI only when you intentionally want to update JSON from the DB.

## Notes

- Use `get_stylesheet_directory()` to support child themes; use `get_template_directory()` only if child themes are not used.
- Avoid editing JSON `key` values manually; treat them as stable identifiers.
- Keep JSON files versioned so field group changes are visible in code review.
