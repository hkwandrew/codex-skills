<?php

namespace ShipReady;

class Plugin {
	public function boot() {
		( new REST\Router() )->register();

		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			\WP_CLI::add_command( 'ship-ready', 'ShipReady\\CLI\\Command' );
		}
	}
}
