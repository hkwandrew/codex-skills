<?php

add_action( 'wp_ajax_ship_ready_action', 'ship_ready_handle_action' );

function ship_ready_handle_action() {
	check_ajax_referer( 'ship_ready_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => 'Unauthorized.' ), 403 );
	}

	wp_send_json_success( array( 'ok' => true ) );
}
