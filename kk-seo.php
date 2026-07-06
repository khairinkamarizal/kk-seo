<?php
/**
 * Plugin Name: KK-SEO
 * Description: A WordPress SEO command center foundation with modular audits, metadata, schema, reports, and AI visibility controls.
 * Plugin URI: https://www.khairin.xyz
 * Version: 1.0.0
 * Author: Khairinkamarizal
 * Author URI: https://www.khair.ink
 * Text Domain: kk-seo
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 8.1
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KSEO_VERSION', '1.0.0' );
define( 'KSEO_DB_VERSION', '1.0.0' );
define( 'KSEO_PLUGIN_FILE', __FILE__ );
define( 'KSEO_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'KSEO_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'KSEO_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

require_once KSEO_PLUGIN_DIR . 'includes/class-plugin.php';

register_activation_hook( __FILE__, array( 'KSEO_Plugin', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'KSEO_Plugin', 'deactivate' ) );

/**
 * Boots the plugin.
 *
 * @return void
 */
function kseo_run_plugin() {
	$plugin = new KSEO_Plugin();
	$plugin->run();
}

kseo_run_plugin();
