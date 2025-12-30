<?php

add_action(
	'admin_menu',
	function () {
		add_menu_page(
			'Ship Ready',
			'Ship Ready',
			'manage_options',
			'ship-ready',
			'ship_ready_render_admin_page',
			'dashicons-admin-generic'
		);
	}
);

function ship_ready_render_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>Ship Ready</h1></div>';
}
