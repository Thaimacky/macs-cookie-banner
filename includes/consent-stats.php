<?php
/**
 * Anonymous consent statistics (v1.5.0, ADR-49).
 *
 * Counts banner decisions as DAILY SUMS only: "all accepted", "necessary
 * only", "custom selection" (plus one counter per granted category) and
 * "closed without a decision" (banner shown, page left without choosing).
 * Nothing per visitor is stored: no IP address, no cookie, no ID, no user
 * agent, no URL - only (day, metric, count). Rows older than 13 months are
 * deleted. Read via WP-CLI: `wp mcb consent-stats`.
 *
 * The browser reports a decision with navigator.sendBeacon() to admin-ajax
 * (POST, never cached). No external request, nothing for third parties.
 *
 * @package MacsCookieBanner
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Daily consent counters.
 */
final class Macs_Cookie_Banner_Consent_Stats {
	/**
	 * Table name without the WordPress prefix.
	 */
	const TABLE = 'mcb_consent_stats';

	/**
	 * Schema version (option mcb_consent_stats_db).
	 */
	const DB_VERSION = '1';

	/**
	 * Retention: 13 months.
	 */
	const KEEP_DAYS = 396;

	/**
	 * All counters, in report order.
	 */
	const METRICS = array(
		'all',
		'necessary',
		'custom',
		'custom_statistics',
		'custom_marketing',
		'custom_external_media',
		'closed_without_decision',
	);

	/**
	 * Register hooks and the WP-CLI command.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'wp_ajax_mcb_consent_stat', array( __CLASS__, 'handle_ajax' ) );
		add_action( 'wp_ajax_nopriv_mcb_consent_stat', array( __CLASS__, 'handle_ajax' ) );

		if ( defined( 'WP_CLI' ) && WP_CLI && class_exists( 'WP_CLI' ) ) {
			WP_CLI::add_command( 'mcb consent-stats', array( __CLASS__, 'cli' ) );
		}
	}

	/**
	 * Full table name.
	 *
	 * @return string
	 */
	public static function table() {
		global $wpdb;
		return $wpdb->prefix . self::TABLE;
	}

	/**
	 * Create the table when missing or outdated (cheap option check).
	 *
	 * @return void
	 */
	public static function maybe_install() {
		if ( self::DB_VERSION === (string) get_option( 'mcb_consent_stats_db', '' ) ) {
			return;
		}

		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$table   = self::table();
		$charset = $wpdb->get_charset_collate();

		dbDelta(
			"CREATE TABLE {$table} (
				day date NOT NULL,
				metric varchar(32) NOT NULL,
				count int(10) unsigned NOT NULL DEFAULT 0,
				PRIMARY KEY  (day,metric)
			) {$charset};"
		);

		update_option( 'mcb_consent_stats_db', self::DB_VERSION, false );
	}

	/**
	 * Map a reported decision to the counters it increments.
	 *
	 * @param string $choice all | necessary | custom | dismissed.
	 * @param string $cats   Comma-separated granted categories (custom only).
	 * @return string[] Metrics, empty for invalid input.
	 */
	public static function metrics_for( $choice, $cats ) {
		$choice = sanitize_key( (string) $choice );

		if ( 'all' === $choice || 'necessary' === $choice ) {
			return array( $choice );
		}

		if ( 'dismissed' === $choice ) {
			return array( 'closed_without_decision' );
		}

		if ( 'custom' !== $choice ) {
			return array();
		}

		$metrics = array( 'custom' );

		foreach ( array_unique( array_map( 'sanitize_key', explode( ',', (string) $cats ) ) ) as $cat ) {
			if ( in_array( $cat, array( 'statistics', 'marketing', 'external_media' ), true ) ) {
				$metrics[] = 'custom_' . $cat;
			}
		}

		return $metrics;
	}

	/**
	 * Increment counters for today (site time zone).
	 *
	 * @param string[] $metrics Metrics.
	 * @return void
	 */
	public static function record( array $metrics ) {
		global $wpdb;

		self::maybe_install();

		$table = self::table();
		$day   = current_time( 'Y-m-d' );

		foreach ( $metrics as $metric ) {
			if ( ! in_array( $metric, self::METRICS, true ) ) {
				continue;
			}
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- atomic counter, own table.
			$wpdb->query(
				$wpdb->prepare(
					"INSERT INTO {$table} (day, metric, count) VALUES (%s, %s, 1) ON DUPLICATE KEY UPDATE count = count + 1", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					$day,
					$metric
				)
			);
		}

		self::maybe_prune( $day );
	}

	/**
	 * Delete rows older than 13 months, at most once per day.
	 *
	 * @param string $today Y-m-d.
	 * @return void
	 */
	private static function maybe_prune( $today ) {
		if ( get_option( 'mcb_consent_stats_pruned', '' ) === $today ) {
			return;
		}

		global $wpdb;
		$table  = self::table();
		$cutoff = gmdate( 'Y-m-d', strtotime( $today . ' -' . self::KEEP_DAYS . ' days' ) );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$table} WHERE day < %s", $cutoff ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		update_option( 'mcb_consent_stats_pruned', $today, false );
	}

	/**
	 * admin-ajax endpoint (sendBeacon). No nonce: pages are cached and the
	 * endpoint only increments anonymous counters from a fixed list.
	 *
	 * @return void
	 */
	public static function handle_ajax() {
		$options = Macs_Cookie_Banner::get_options();

		// phpcs:disable WordPress.Security.NonceVerification.Missing -- anonymous counter, see docblock.
		$choice = isset( $_POST['choice'] ) ? sanitize_key( wp_unslash( $_POST['choice'] ) ) : '';
		$cats   = isset( $_POST['cats'] ) ? sanitize_text_field( wp_unslash( $_POST['cats'] ) ) : '';
		// phpcs:enable

		if ( ! empty( $options['consent_stats'] ) ) {
			$metrics = self::metrics_for( $choice, $cats );
			if ( $metrics ) {
				self::record( $metrics );
			}
		}

		status_header( 204 );
		exit;
	}

	/**
	 * Daily rows between two dates (inclusive), every metric filled.
	 *
	 * @param string $from Y-m-d.
	 * @param string $to   Y-m-d.
	 * @return array<string, array<string, int>> day => metric => count.
	 */
	public static function rows( $from, $to ) {
		global $wpdb;

		self::maybe_install();
		$table = self::table();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$raw = $wpdb->get_results( $wpdb->prepare( "SELECT day, metric, count FROM {$table} WHERE day >= %s AND day <= %s ORDER BY day ASC", $from, $to ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared

		$rows = array();
		foreach ( (array) $raw as $r ) {
			$day = substr( (string) $r['day'], 0, 10 );
			if ( ! isset( $rows[ $day ] ) ) {
				$rows[ $day ] = array_fill_keys( self::METRICS, 0 );
			}
			if ( in_array( $r['metric'], self::METRICS, true ) ) {
				$rows[ $day ][ $r['metric'] ] = (int) $r['count'];
			}
		}

		return $rows;
	}

	/**
	 * Show anonymous consent counts per day.
	 *
	 * ## OPTIONS
	 *
	 * [--days=<days>]
	 * : Last n days including today. Default 30.
	 *
	 * [--from=<date>]
	 * : Start date (YYYY-MM-DD). Overrides --days.
	 *
	 * [--to=<date>]
	 * : End date (YYYY-MM-DD). Default today.
	 *
	 * [--summary]
	 * : One line with the totals of the period instead of one line per day.
	 *
	 * [--format=<format>]
	 * : table, csv, json or yaml. Default table.
	 *
	 * ## EXAMPLES
	 *
	 *     wp mcb consent-stats --days=7
	 *     wp mcb consent-stats --from=2026-11-01 --summary --format=json
	 *
	 * @param array $args       Positional args (unused).
	 * @param array $assoc_args Options.
	 * @return void
	 */
	public static function cli( $args, $assoc_args ) {
		unset( $args );

		$to   = isset( $assoc_args['to'] ) ? (string) $assoc_args['to'] : current_time( 'Y-m-d' );
		$days = isset( $assoc_args['days'] ) ? max( 1, (int) $assoc_args['days'] ) : 30;
		$from = isset( $assoc_args['from'] ) ? (string) $assoc_args['from'] : gmdate( 'Y-m-d', strtotime( $to . ' -' . ( $days - 1 ) . ' days' ) );

		foreach ( array( $from, $to ) as $date ) {
			if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
				WP_CLI::error( 'Datum im Format JJJJ-MM-TT angeben: ' . $date );
			}
		}

		$rows   = self::rows( $from, $to );
		$format = isset( $assoc_args['format'] ) ? (string) $assoc_args['format'] : 'table';
		$fields = array_merge( array( 'day' ), self::METRICS, array( 'decisions', 'accept_all_rate' ) );

		$out = array();
		foreach ( $rows as $day => $m ) {
			$out[] = self::line( $day, $m );
		}

		if ( isset( $assoc_args['summary'] ) ) {
			$sum = array_fill_keys( self::METRICS, 0 );
			foreach ( $rows as $m ) {
				foreach ( self::METRICS as $k ) {
					$sum[ $k ] += $m[ $k ];
				}
			}
			$out = array( self::line( $from . '..' . $to, $sum ) );
		}

		WP_CLI\Utils\format_items( $format, $out, $fields );
	}

	/**
	 * One report line incl. decisions and the share of "all accepted".
	 *
	 * @param string $day Day or period label.
	 * @param array  $m   Metric counts.
	 * @return array
	 */
	private static function line( $day, array $m ) {
		$decisions = $m['all'] + $m['necessary'] + $m['custom'];
		$total     = $decisions + $m['closed_without_decision'];

		return array_merge(
			array( 'day' => $day ),
			$m,
			array(
				'decisions'       => $decisions,
				'accept_all_rate' => $total > 0 ? round( 100 * $m['all'] / $total, 1 ) . '%' : '-',
			)
		);
	}
}
