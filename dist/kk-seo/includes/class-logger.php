<?php
/**
 * Lightweight logger wrapper.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Logs only when WordPress debug logging is enabled.
 */
class KSEO_Logger {

	/**
	 * Writes a debug message.
	 *
	 * @param string $message Message to log.
	 * @param array  $context Optional context.
	 * @return void
	 */
	public static function debug( $message, $context = array() ) {
		if ( ! defined( 'WP_DEBUG_LOG' ) || ! WP_DEBUG_LOG ) {
			return;
		}

		$line = '[KK-SEO] ' . sanitize_text_field( $message );

		if ( ! empty( $context ) ) {
			$line .= ' ' . wp_json_encode( $context );
		}

		error_log( $line ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
	}
}
