# Classic Editor Module Pattern

Use Classic Editor-compatible modules that behave like blocks but render through template parts.

## Pattern

1. Store module data in ACF fields or post meta.
2. Render via a template part that accepts explicit data.
3. Insert with a shortcode or `the_content` filter.

## Template Part Renderer

```php
function ship_ready_render_module( $slug, array $data = array() ) {
	$templates = array(
		'template-parts/modules/' . $slug . '.php',
		'template-parts/' . $slug . '.php',
	);

	ob_start();
	set_query_var( 'module_data', $data );
	locate_template( $templates, true, false );
	return ob_get_clean();
}
```

## Shortcode Insertion

```php
add_shortcode(
	'ship_ready_module',
	function ( $atts ) {
		$atts = shortcode_atts( array( 'slug' => '' ), $atts );
		if ( ! $atts['slug'] ) {
			return '';
		}
		return ship_ready_render_module( $atts['slug'], array() );
	}
);
```

## Automatic Insertion (Optional)

```php
add_filter(
	'the_content',
	function ( $content ) {
		if ( ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		$module = ship_ready_render_module( 'example', array() );
		return $content . $module;
	},
	20
);
```

## Notes

- Keep HTML in template parts and pass data explicitly.
- Use `ob_start()` to return strings for shortcodes and filters.
- Avoid block-only APIs unless the user explicitly requests block editor output.
