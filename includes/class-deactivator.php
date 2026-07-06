<?php
/**
 * Plugin deactivation tasks.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles deactivation.
 */
class KSEO_Deactivator {

	/**
	 * Clears scheduled hooks once future modules add them.
	 *
	 * @return void
	 */
	public static function deactivate() {
		wp_clear_scheduled_hook( 'kseo_scheduled_audit' );
		flush_rewrite_rules();
	}
}
