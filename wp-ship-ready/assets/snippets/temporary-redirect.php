<?php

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
