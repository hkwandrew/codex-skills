<?php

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
					return rest_ensure_response( array( 'entitlements' => array() ) );
				},
			)
		);
	}
);
