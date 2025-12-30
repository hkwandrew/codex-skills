<?php
/**
 * Plugin Name: Ship Ready Example
 * Description: Production-safe WordPress plugin scaffold.
 * Version: 0.1.0
 * Author: Example
 * Text Domain: ship-ready
 */

defined( 'ABSPATH' ) || exit;

define( 'SHIP_READY_FILE', __FILE__ );
define( 'SHIP_READY_PATH', plugin_dir_path( __FILE__ ) );
define( 'SHIP_READY_URL', plugin_dir_url( __FILE__ ) );
define( 'SHIP_READY_VER', '0.1.0' );

spl_autoload_register(
	function ( $class ) {
		if ( strpos( $class, 'ShipReady\\' ) !== 0 ) {
			return;
		}
		$rel  = str_replace( '\\', '/', substr( $class, strlen( 'ShipReady\\' ) ) );
		$file = SHIP_READY_PATH . 'src/' . $rel . '.php';
		if ( is_readable( $file ) ) {
			require $file;
		}
	}
);

register_activation_hook( __FILE__, array( 'ShipReady\\Activation', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'ShipReady\\Deactivation', 'deactivate' ) );

add_action(
	'plugins_loaded',
	function () {
		( new ShipReady\\Plugin() )->boot();
	}
);
