<?php
/**
 * Plugin activation tasks.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once KSEO_PLUGIN_DIR . 'includes/class-helpers.php';
require_once KSEO_PLUGIN_DIR . 'database/class-schema.php';
require_once KSEO_PLUGIN_DIR . 'modules/sitemap/class-sitemap-manager.php';

/**
 * Handles activation.
 */
class KSEO_Activator {

	/**
	 * Installs defaults and database tables.
	 *
	 * @return void
	 */
	public static function activate() {
		if ( false === get_option( 'kseo_settings', false ) ) {
			add_option( 'kseo_settings', KSEO_Helpers::get_default_settings(), '', false );
		}

		KSEO_Schema::install();

		update_option( 'kseo_version', KSEO_VERSION, false );

		$sitemap_manager = new KSEO_Sitemap_Manager();
		$sitemap_manager->register_rewrites();
		flush_rewrite_rules();
	}
}
