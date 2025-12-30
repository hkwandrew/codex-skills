# WP-CLI Command Patterns

Use WP-CLI for backfills, migrations, and bulk updates instead of running on page load.

## Command Class Skeleton

```php
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'ship-ready', 'ShipReady\\CLI\\Command' );
}
```

```php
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

		$progress = \WP_CLI\Utils\make_progress_bar( 'Backfilling', 1 );

		// Fetch posts in batches and update meta here.
		if ( $dry_run ) {
			\WP_CLI::log( 'Dry run: no writes performed.' );
		}

		$progress->finish();
		\WP_CLI::success( 'Backfill complete.' );
	}
}
```

## Notes

- Add `--dry-run` for safety.
- Use batches and progress bars for large datasets.
- Keep the command idempotent and resumable when possible.
