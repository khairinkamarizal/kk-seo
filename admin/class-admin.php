<?php
/**
 * WordPress admin integration.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers MVP admin screens and settings.
 */
class KSEO_Admin {

	/**
	 * Plugin admin page hook suffixes.
	 *
	 * @var array<int,string>
	 */
	private $page_hooks = array();

	/**
	 * Audit page controller.
	 *
	 * @var KSEO_Audit_Page
	 */
	private $audit_page;

	/**
	 * Reports page controller.
	 *
	 * @var KSEO_Reports_Page
	 */
	private $reports_page;

	/**
	 * Registers admin hooks.
	 *
	 * @return void
	 */
	public function run() {
		$this->audit_page = new KSEO_Audit_Page();
		$this->audit_page->run();
		$this->reports_page = new KSEO_Reports_Page();
		$this->reports_page->run();

		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_filter( 'plugin_action_links_' . KSEO_PLUGIN_BASENAME, array( $this, 'add_plugin_action_links' ) );

		$meta_box = new KSEO_Meta_Box();
		$meta_box->run();
	}

	/**
	 * Adds admin menu and settings submenu.
	 *
	 * @return void
	 */
	public function register_menu() {
		$dashboard_hook = add_menu_page(
			__( 'KK-SEO', 'kk-seo' ),
			__( 'KK-SEO', 'kk-seo' ),
			'manage_options',
			'kk-seo',
			array( $this, 'render_dashboard' ),
			'dashicons-chart-line',
			58
		);

		$audit_hook = add_submenu_page(
			'kk-seo',
			__( 'KK-SEO Audit', 'kk-seo' ),
			__( 'Audit', 'kk-seo' ),
			'manage_options',
			'kk-seo-audit',
			array( $this->audit_page, 'render' )
		);

		$settings_hook = add_submenu_page(
			'kk-seo',
			__( 'KK-SEO Settings', 'kk-seo' ),
			__( 'Settings', 'kk-seo' ),
			'manage_options',
			'kk-seo-settings',
			array( $this, 'render_settings' )
		);

		$reports_hook = add_submenu_page(
			'kk-seo',
			__( 'KK-SEO Reports', 'kk-seo' ),
			__( 'Reports', 'kk-seo' ),
			'manage_options',
			'kk-seo-reports',
			array( $this->reports_page, 'render' )
		);

		$this->page_hooks = array_filter( array( $dashboard_hook, $audit_hook, $settings_hook, $reports_hook ) );
	}

	/**
	 * Registers plugin settings.
	 *
	 * @return void
	 */
	public function register_settings() {
		register_setting(
			'kseo_settings_group',
			'kseo_settings',
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_settings' ),
				'default'           => KSEO_Helpers::get_default_settings(),
			)
		);
	}

	/**
	 * Sanitizes submitted settings.
	 *
	 * @param mixed $input Raw settings.
	 * @return array<string,mixed>
	 */
	public function sanitize_settings( $input ) {
		if ( ! KSEO_Helpers::current_user_can_manage() ) {
			return KSEO_Helpers::get_settings();
		}

		$input    = is_array( $input ) ? $input : array();
		$defaults = KSEO_Helpers::get_default_settings();
		$modules  = KSEO_Helpers::get_modules();

		$mode = isset( $input['mode'] ) ? sanitize_key( $input['mode'] ) : $defaults['mode'];
		if ( ! in_array( $mode, array( 'companion', 'standalone' ), true ) ) {
			$mode = $defaults['mode'];
		}

		$batch_size = isset( $input['audit']['batch_size'] ) ? absint( $input['audit']['batch_size'] ) : 10;
		if ( ! in_array( $batch_size, array( 5, 10, 25, 50 ), true ) ) {
			$batch_size = 10;
		}

		$sanitized = array(
			'mode'      => $mode,
			'modules'   => array(),
			'audit'     => array(
				'batch_size' => $batch_size,
			),
			'meta'      => array(
				'title_separator'              => isset( $input['meta']['title_separator'] )
					? sanitize_text_field( wp_unslash( $input['meta']['title_separator'] ) )
					: $defaults['meta']['title_separator'],
				'default_title_template'       => isset( $input['meta']['default_title_template'] )
					? sanitize_text_field( wp_unslash( $input['meta']['default_title_template'] ) )
					: $defaults['meta']['default_title_template'],
				'default_description_template' => isset( $input['meta']['default_description_template'] )
					? sanitize_text_field( wp_unslash( $input['meta']['default_description_template'] ) )
					: $defaults['meta']['default_description_template'],
				'enable_open_graph'            => isset( $input['meta']['enable_open_graph'] )
					? KSEO_Helpers::sanitize_checkbox( $input['meta']['enable_open_graph'] )
					: 0,
				'enable_twitter_cards'         => isset( $input['meta']['enable_twitter_cards'] )
					? KSEO_Helpers::sanitize_checkbox( $input['meta']['enable_twitter_cards'] )
					: 0,
				'default_social_image'         => isset( $input['meta']['default_social_image'] )
					? esc_url_raw( wp_unslash( $input['meta']['default_social_image'] ) )
					: '',
			),
			'schema'    => array(
				'enable_output'      => isset( $input['schema']['enable_output'] )
					? KSEO_Helpers::sanitize_checkbox( $input['schema']['enable_output'] )
					: 0,
				'enable_breadcrumbs' => isset( $input['schema']['enable_breadcrumbs'] )
					? KSEO_Helpers::sanitize_checkbox( $input['schema']['enable_breadcrumbs'] )
					: 0,
				'organization_name'  => isset( $input['schema']['organization_name'] )
					? sanitize_text_field( wp_unslash( $input['schema']['organization_name'] ) )
					: $defaults['schema']['organization_name'],
				'organization_url'   => isset( $input['schema']['organization_url'] )
					? esc_url_raw( wp_unslash( $input['schema']['organization_url'] ) )
					: $defaults['schema']['organization_url'],
				'organization_logo'  => isset( $input['schema']['organization_logo'] )
					? esc_url_raw( wp_unslash( $input['schema']['organization_logo'] ) )
					: '',
				'same_as'            => isset( $input['schema']['same_as'] )
					? sanitize_textarea_field( wp_unslash( $input['schema']['same_as'] ) )
					: '',
			),
			'reporting' => array(
				'agency_name' => isset( $input['reporting']['agency_name'] )
					? sanitize_text_field( wp_unslash( $input['reporting']['agency_name'] ) )
					: $defaults['reporting']['agency_name'],
				'footer_text' => isset( $input['reporting']['footer_text'] )
					? sanitize_text_field( wp_unslash( $input['reporting']['footer_text'] ) )
					: $defaults['reporting']['footer_text'],
			),
		);

		foreach ( $modules as $module_key => $module_label ) {
			$sanitized['modules'][ $module_key ] = isset( $input['modules'][ $module_key ] )
				? KSEO_Helpers::sanitize_checkbox( $input['modules'][ $module_key ] )
				: 0;
		}

		return $sanitized;
	}

	/**
	 * Enqueues assets only on plugin admin pages.
	 *
	 * @param string $hook_suffix Current admin hook suffix.
	 * @return void
	 */
	public function enqueue_assets( $hook_suffix ) {
		if ( ! in_array( $hook_suffix, $this->page_hooks, true ) ) {
			return;
		}

		wp_enqueue_style(
			'kseo-admin',
			KSEO_PLUGIN_URL . 'assets/admin.css',
			array(),
			KSEO_VERSION
		);
	}

	/**
	 * Adds a direct settings link on the Plugins screen.
	 *
	 * @param array<int,string> $links Existing links.
	 * @return array<int,string>
	 */
	public function add_plugin_action_links( $links ) {
		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'admin.php?page=kk-seo-settings' ) ),
			esc_html__( 'Settings', 'kk-seo' )
		);

		array_unshift( $links, $settings_link );

		return $links;
	}

	/**
	 * Renders dashboard screen.
	 *
	 * @return void
	 */
	public function render_dashboard() {
		if ( ! KSEO_Helpers::current_user_can_manage() ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'kk-seo' ) );
		}

		$settings = KSEO_Helpers::get_settings();
		$modules  = KSEO_Helpers::get_modules();
		$audit_summary = KSEO_Audit_Engine::get_summary();

		require KSEO_PLUGIN_DIR . 'admin/views/dashboard.php';
	}

	/**
	 * Renders settings screen.
	 *
	 * @return void
	 */
	public function render_settings() {
		if ( ! KSEO_Helpers::current_user_can_manage() ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'kk-seo' ) );
		}

		$settings    = KSEO_Helpers::get_settings();
		$modules     = KSEO_Helpers::get_modules();
		$batch_sizes = array( 5, 10, 25, 50 );
		$seo_plugins = KSEO_Helpers::get_active_seo_plugins();

		require KSEO_PLUGIN_DIR . 'admin/views/settings.php';
	}
}
