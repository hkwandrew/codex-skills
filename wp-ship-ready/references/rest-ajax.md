# REST + AJAX Scaffolding

Prefer REST for modern admin pages and front-end apps. Use admin-ajax only when required.

## REST Route Pattern

```php
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'ship-ready/v1',
			'/entitlements',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
				'callback'            => function ( WP_REST_Request $request ) {
					$payload = array( 'entitlements' => array() );
					return rest_ensure_response( $payload );
				},
			)
		);
	}
);
```

## AJAX Handler Pattern

```php
add_action( 'wp_ajax_ship_ready_action', 'ship_ready_handle_action' );

function ship_ready_handle_action() {
	check_ajax_referer( 'ship_ready_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => 'Unauthorized.' ), 403 );
	}

	wp_send_json_success( array( 'ok' => true ) );
}
```

## Notes

- Keep permission checks explicit (`current_user_can`).
- Validate and sanitize input before use.
- Prefer REST for admin screens that fetch data asynchronously.
