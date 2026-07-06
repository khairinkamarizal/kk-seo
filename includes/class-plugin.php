<?php
/**
 * Main plugin bootstrap.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Loads dependencies and wires the Phase 1 plugin foundation.
 */
class KSEO_Plugin {

	/**
	 * Admin controller instance.
	 *
	 * @var KSEO_Admin
	 */
	private $admin;

	/**
	 * Frontend controller instance.
	 *
	 * @var KSEO_Frontend
	 */
	private $frontend;

	/**
	 * Initializes dependencies.
	 */
	public function __construct() {
		$this->load_dependencies();
		$this->admin    = new KSEO_Admin();
		$this->frontend = new KSEO_Frontend();
	}

	/**
	 * Registers runtime hooks.
	 *
	 * @return void
	 */
	public function run() {
		add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );

		if ( is_admin() ) {
			$this->admin->run();
		}

		$this->frontend->run();
	}

	/**
	 * Activation callback.
	 *
	 * @return void
	 */
	public static function activate() {
		require_once KSEO_PLUGIN_DIR . 'includes/class-activator.php';
		KSEO_Activator::activate();
	}

	/**
	 * Deactivation callback.
	 *
	 * @return void
	 */
	public static function deactivate() {
		require_once KSEO_PLUGIN_DIR . 'includes/class-deactivator.php';
		KSEO_Deactivator::deactivate();
	}

	/**
	 * Loads translation files.
	 *
	 * @return void
	 */
	public function load_textdomain() {
		load_plugin_textdomain( 'kk-seo', false, dirname( KSEO_PLUGIN_BASENAME ) . '/languages' );
	}

	/**
	 * Requires plugin classes.
	 *
	 * @return void
	 */
	private function load_dependencies() {
		require_once KSEO_PLUGIN_DIR . 'includes/class-helpers.php';
		require_once KSEO_PLUGIN_DIR . 'includes/class-logger.php';
		require_once KSEO_PLUGIN_DIR . 'database/class-schema.php';
		require_once KSEO_PLUGIN_DIR . 'modules/meta/class-meta-manager.php';
		require_once KSEO_PLUGIN_DIR . 'modules/meta/class-meta-box.php';
		require_once KSEO_PLUGIN_DIR . 'modules/automation/class-automation-engine.php';
		require_once KSEO_PLUGIN_DIR . 'modules/audit/class-audit-engine.php';
		require_once KSEO_PLUGIN_DIR . 'modules/schema/class-schema-manager.php';
		require_once KSEO_PLUGIN_DIR . 'modules/sitemap/class-sitemap-manager.php';
		require_once KSEO_PLUGIN_DIR . 'modules/reports/class-report-generator.php';
		require_once KSEO_PLUGIN_DIR . 'frontend/class-meta-output.php';
		require_once KSEO_PLUGIN_DIR . 'frontend/class-schema-output.php';
		require_once KSEO_PLUGIN_DIR . 'frontend/class-frontend.php';
		require_once KSEO_PLUGIN_DIR . 'admin/class-audit-page.php';
		require_once KSEO_PLUGIN_DIR . 'admin/class-reports-page.php';
		require_once KSEO_PLUGIN_DIR . 'admin/class-admin.php';
	}
}
