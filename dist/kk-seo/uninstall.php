<?php
/**
 * Uninstall cleanup.
 *
 * @package KK_SEO
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'kseo_settings' );
delete_option( 'kseo_version' );
delete_option( 'kseo_db_version' );
