<?php

namespace ShipReady\CLI;

class Command extends \WP_CLI_Command {
	/**
	 * Example backfill command.
	 *
	 * ## OPTIONS
	 * [--dry-run] : Preview changes without writing.
	 */
	public function backfill( $args, $assoc_args ) {
		$dry_run = \WP_CLI\Utils\get_flag_value( $assoc_args, 'dry-run', false );

		if ( $dry_run ) {
			\WP_CLI::log( 'Dry run: no writes performed.' );
		}

		\WP_CLI::success( 'Backfill complete.' );
	}
}
