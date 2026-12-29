<?php
/**
 * One-time HMAC export stream for hub studio console (?wsb_export=).
 *
 * @package Wedding_Party_RSVP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Streams guest/meal/dietary CSV or check-in PDF; never stores on hub.
 */
final class WGRSVP_Planner_Export {

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'maybe_stream' ), 2 );
	}

	public static function maybe_stream(): void {
		if ( empty( $_GET['wsb_export'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			return;
		}

		$raw  = sanitize_text_field( wp_unslash( (string) $_GET['wsb_export'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$type = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( (string) $_GET['type'] ) ) : 'guests'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! in_array( $type, array( 'guests', 'meals', 'dietary', 'checkin' ), true ) ) {
			$type = 'guests';
		}
		if ( '' === $raw || false === strpos( $raw, '.' ) ) {
			wp_die( esc_html__( 'Invalid export token.', 'wedding-party-rsvp' ), '', array( 'response' => 403 ) );
		}

		$secret = (string) get_option( 'wsb_ops_staff_login_secret', '' );
		$prev   = (string) get_option( 'wsb_ops_staff_login_secret_prev', '' );
		if ( '' === $secret && '' === $prev ) {
			wp_die( esc_html__( 'Export is not configured.', 'wedding-party-rsvp' ), '', array( 'response' => 403 ) );
		}

		$parts = explode( '.', $raw, 2 );
		$b64   = (string) ( $parts[0] ?? '' );
		$sig   = (string) ( $parts[1] ?? '' );
		$pad   = strlen( $b64 ) % 4;
		$b64p  = $b64 . ( $pad ? str_repeat( '=', 4 - $pad ) : '' );
		$json  = base64_decode( strtr( $b64p, '-_', '+/' ), true );
		if ( false === $json ) {
			wp_die( esc_html__( 'Invalid export token.', 'wedding-party-rsvp' ), '', array( 'response' => 403 ) );
		}
		$data = json_decode( $json, true );
		if ( ! is_array( $data ) ) {
			wp_die( esc_html__( 'Invalid export token.', 'wedding-party-rsvp' ), '', array( 'response' => 403 ) );
		}

		$host   = strtolower( (string) ( $data['host'] ?? '' ) );
		$etype  = strtolower( (string) ( $data['type'] ?? '' ) );
		$exp    = (int) ( $data['exp'] ?? 0 );
		$jti    = (string) ( $data['jti'] ?? '' );
		$actor  = (string) ( $data['actor'] ?? '' );
		$tenant = (string) ( $data['tenant'] ?? '' );
		if ( '' === $host || '' === $etype || '' === $jti || $exp < 1 ) {
			wp_die( esc_html__( 'Invalid export token.', 'wedding-party-rsvp' ), '', array( 'response' => 403 ) );
		}
		if ( $etype !== $type ) {
			wp_die( esc_html__( 'Export type mismatch.', 'wedding-party-rsvp' ), '', array( 'response' => 403 ) );
		}

		$canonical = $host . '|' . $etype . '|' . $exp . '|' . $jti . '|' . $actor . '|' . $tenant;
		$ok_sig    = false;
		foreach ( array_filter( array( $secret, $prev ) ) as $try_secret ) {
			$expect = hash_hmac( 'sha256', $canonical, $try_secret );
			if ( hash_equals( $expect, $sig ) ) {
				$ok_sig = true;
				break;
			}
		}
		if ( ! $ok_sig ) {
			wp_die( esc_html__( 'Export signature failed.', 'wedding-party-rsvp' ), '', array( 'response' => 403 ) );
		}
		if ( time() > $exp ) {
			wp_die( esc_html__( 'Export link expired.', 'wedding-party-rsvp' ), '', array( 'response' => 403 ) );
		}

		$site_host = strtolower( (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST ) );
		$platform  = strtolower( (string) get_option( 'wsb_platform_hostname', '' ) );
		$allowed   = array_filter( array( $site_host, $platform ) );
		if ( ! in_array( $host, $allowed, true ) ) {
			wp_die( esc_html__( 'Export host mismatch.', 'wedding-party-rsvp' ), '', array( 'response' => 403 ) );
		}

		$jti_key = 'wsb_export_jti_' . md5( $jti );
		if ( get_transient( $jti_key ) ) {
			wp_die( esc_html__( 'Export link already used.', 'wedding-party-rsvp' ), '', array( 'response' => 403 ) );
		}
		set_transient( $jti_key, 1, 600 );

		self::record_consume_audit( $type, $jti, $actor, $tenant );

		nocache_headers();
		header( 'Cache-Control: no-store' );

		if ( 'checkin' === $type ) {
			self::stream_checkin_pdf();
			exit;
		}
		if ( 'meals' === $type ) {
			self::stream_meals_csv();
			exit;
		}
		if ( 'dietary' === $type ) {
			self::stream_dietary_csv();
			exit;
		}
		self::stream_guests_csv();
		exit;
	}

	/**
	 * One-shot consume audit (no guest PII — type / jti / tenant / actor hash only).
	 */
	private static function record_consume_audit( string $type, string $jti, string $actor, string $tenant ): void {
		$row = array(
			'ts'     => gmdate( 'c' ),
			'type'   => $type,
			'jti'    => substr( $jti, 0, 64 ),
			'tenant' => substr( $tenant, 0, 40 ),
			'actor'  => $actor !== '' ? hash_hmac( 'sha256', $actor, wp_salt( 'auth' ) ) : '',
		);
		$log = get_option( 'wgrsvp_planner_export_audit', array() );
		if ( ! is_array( $log ) ) {
			$log = array();
		}
		$log[] = $row;
		if ( count( $log ) > 50 ) {
			$log = array_slice( $log, -50 );
		}
		update_option( 'wgrsvp_planner_export_audit', $log, false );
		/**
		 * Fires when a hub studio one-shot export token is consumed.
		 *
		 * @param array{ts:string,type:string,jti:string,tenant:string,actor:string} $row Audit row.
		 */
		do_action( 'wgrsvp_planner_export_consumed', $row );
	}

	private static function stream_guests_csv(): void {
		global $wpdb;
		$table = $wpdb->prefix . 'wedding_rsvps';
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="wedding-guests-export.csv"' );
		$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen -- stream to browser.
		if ( false === $out ) {
			exit;
		}
		wgrsvp_fputcsv( $out, array( 'id', 'party_id', 'guest_name', 'email', 'rsvp_status', 'menu_choice', 'dietary_restrictions', 'allergies' ) );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$rows = $wpdb->get_results( $wpdb->prepare( 'SELECT id, party_id, guest_name, email, rsvp_status, menu_choice, dietary_restrictions, allergies FROM %i ORDER BY id ASC LIMIT 5000', $table ), ARRAY_A );
		if ( is_array( $rows ) ) {
			foreach ( $rows as $row ) {
				wgrsvp_fputcsv(
					$out,
					array(
						(string) ( $row['id'] ?? '' ),
						(string) ( $row['party_id'] ?? '' ),
						(string) ( $row['guest_name'] ?? '' ),
						(string) ( $row['email'] ?? '' ),
						(string) ( $row['rsvp_status'] ?? '' ),
						(string) ( $row['menu_choice'] ?? '' ),
						(string) ( $row['dietary_restrictions'] ?? '' ),
						(string) ( $row['allergies'] ?? '' ),
					)
				);
			}
		}
		fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
	}

	private static function stream_meals_csv(): void {
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="wedding-meals-export.csv"' );
		$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen
		if ( false === $out ) {
			exit;
		}
		wgrsvp_fputcsv( $out, array( 'menu_choice', 'count' ) );
		$agg = array();
		if ( isset( $GLOBALS['wgrsvp_wedding_rsvp_instance'] ) && is_object( $GLOBALS['wgrsvp_wedding_rsvp_instance'] ) ) {
			$inst = $GLOBALS['wgrsvp_wedding_rsvp_instance'];
			if ( method_exists( $inst, 'get_aggregated_rsvp_stats' ) ) {
				$agg = $inst->get_aggregated_rsvp_stats();
			}
		}
		if ( ! empty( $agg['menu_stats_adult'] ) && is_array( $agg['menu_stats_adult'] ) ) {
			foreach ( $agg['menu_stats_adult'] as $row ) {
				if ( ! is_object( $row ) ) {
					continue;
				}
				wgrsvp_fputcsv(
					$out,
					array(
						(string) ( $row->menu_choice ?? '' ),
						(string) (int) ( $row->count ?? 0 ),
					)
				);
			}
		}
		fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
	}

	private static function stream_dietary_csv(): void {
		global $wpdb;
		$table = $wpdb->prefix . 'wedding_rsvps';
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="wedding-dietary-export.csv"' );
		$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen
		if ( false === $out ) {
			exit;
		}
		wgrsvp_fputcsv( $out, array( 'guest_name', 'dietary_restrictions', 'allergies', 'rsvp_status' ) );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				'SELECT guest_name, dietary_restrictions, allergies, rsvp_status FROM %i
				WHERE (dietary_restrictions IS NOT NULL AND TRIM(COALESCE(dietary_restrictions, \'\')) <> \'\')
				   OR (allergies IS NOT NULL AND TRIM(COALESCE(allergies, \'\')) <> \'\')
				ORDER BY id ASC LIMIT 5000',
				$table
			),
			ARRAY_A
		);
		if ( is_array( $rows ) ) {
			foreach ( $rows as $row ) {
				wgrsvp_fputcsv(
					$out,
					array(
						(string) ( $row['guest_name'] ?? '' ),
						(string) ( $row['dietary_restrictions'] ?? '' ),
						(string) ( $row['allergies'] ?? '' ),
						(string) ( $row['rsvp_status'] ?? '' ),
					)
				);
			}
		}
		fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
	}

	/**
	 * Reuse WGRSVP_Checkin_PDF builder (same desk sheet as admin export).
	 */
	private static function stream_checkin_pdf(): void {
		global $wpdb;
		$table = $wpdb->prefix . 'wedding_rsvps';
		require_once __DIR__ . '/class-wgrsvp-checkin-pdf.php';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$rows = $wpdb->get_results(
			$wpdb->prepare( 'SELECT * FROM %i ORDER BY id ASC LIMIT 5000', $table ),
			ARRAY_A
		);
		if ( ! is_array( $rows ) ) {
			$rows = array();
		}
		if ( class_exists( 'WGRSVP_Checkin_PDF', false ) ) {
			WGRSVP_Checkin_PDF::stream_rows( $rows );
		}
		wp_die( esc_html__( 'PDF export is unavailable.', 'wedding-party-rsvp' ), '', array( 'response' => 500 ) );
	}
}
