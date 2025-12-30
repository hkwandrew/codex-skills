<?php

namespace ShipReady\REST;

class Router {
	public function register() {
		add_action( 'rest_api_init', array( $this, 'routes' ) );
	}

	public function routes() {
		register_rest_route(
			'ship-ready/v1',
			'/example',
			array(
				'methods'             => \WP_REST_Server::READABLE,
				'permission_callback' => array( $this, 'can_read' ),
				'callback'            => array( $this, 'get_example' ),
			)
		);
	}

	public function can_read() {
		return current_user_can( 'manage_options' );
	}

	public function get_example() {
		return rest_ensure_response( array( 'ok' => true ) );
	}
}
