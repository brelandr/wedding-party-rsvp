<?php
/**
 * Neutralize spreadsheet formula injection in CSV exports.
 *
 * @package Wedding_Party_RSVP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'wgrsvp_csv_safe_cell' ) ) {
	/**
	 * Prefix formula-leading cells so spreadsheet apps treat them as text.
	 *
	 * @param mixed $value Cell value.
	 * @return string
	 */
	function wgrsvp_csv_safe_cell( $value ) {
		$value = is_scalar( $value ) ? (string) $value : '';
		if ( '' !== $value && preg_match( '/^[=+\-@\t\r]/', $value ) ) {
			return "'" . $value;
		}
		return $value;
	}
}

if ( ! function_exists( 'wgrsvp_fputcsv' ) ) {
	/**
	 * Write one CSV row after neutralizing formula cells.
	 *
	 * @param resource     $handle File handle.
	 * @param array<int|string,mixed> $row Row values.
	 * @return int|false
	 */
	function wgrsvp_fputcsv( $handle, array $row ) {
		$safe = array();
		foreach ( $row as $cell ) {
			$safe[] = wgrsvp_csv_safe_cell( $cell );
		}
		return fputcsv( $handle, $safe );
	}
}
