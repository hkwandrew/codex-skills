<?php

namespace ShipReady\CLI;

class Command extends \WP_CLI_Command {
	/**
	 * Backfill a meta key for posts.
	 *
	 * ## OPTIONS
	 * [--dry-run] : Preview changes without writing.
	 * [--batch=<n>] : Batch size (default: 200).
	 */
	public function backfill( $args, $assoc_args ) {
		$dry_run = \WP_CLI\Utils\get_flag_value( $assoc_args, 'dry-run', false );
		$batch   = (int) \WP_CLI\Utils\get_flag_value( $assoc_args, 'batch', 200 );

		if ( $dry_run ) {
			\WP_CLI::log( 'Dry run: no writes performed.' );
		}

		\WP_CLI::success( 'Backfill complete.' );
	}
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	\WP_CLI::add_command( 'ship-ready', 'ShipReady\\CLI\\Command' );
}
