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
		add_action( 'admin_post_kseo_apply_metadata_generation', array( $this, 'handle_apply_metadata_generation' ) );
		add_action( 'admin_post_kseo_apply_image_alt_generation', array( $this, 'handle_apply_image_alt_generation' ) );
		add_action( 'admin_post_kseo_refresh_sitemap', array( $this, 'handle_refresh_sitemap' ) );
		add_action( 'save_post', array( 'KSEO_Automation_Engine', 'maybe_generate_description_on_save' ), 20, 2 );
		add_action( 'add_attachment', array( 'KSEO_Automation_Engine', 'maybe_generate_alt_on_upload' ) );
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

		$automation_hook = add_submenu_page(
			'kk-seo',
			__( 'KK-SEO Automation', 'kk-seo' ),
			__( 'Automation', 'kk-seo' ),
			'manage_options',
			'kk-seo-automation',
			array( $this, 'render_automation' )
		);

		$metadata_hook = add_submenu_page(
			'kk-seo',
			__( 'KK-SEO Metadata', 'kk-seo' ),
			__( 'Metadata', 'kk-seo' ),
			'manage_options',
			'kk-seo-metadata',
			array( $this, 'render_metadata' )
		);

		$schema_hook = add_submenu_page(
			'kk-seo',
			__( 'KK-SEO Schema', 'kk-seo' ),
			__( 'Schema', 'kk-seo' ),
			'manage_options',
			'kk-seo-schema',
			array( $this, 'render_schema' )
		);

		$images_hook = add_submenu_page(
			'kk-seo',
			__( 'KK-SEO Images', 'kk-seo' ),
			__( 'Images', 'kk-seo' ),
			'manage_options',
			'kk-seo-images',
			array( $this, 'render_images' )
		);

		$sitemap_hook = add_submenu_page(
			'kk-seo',
			__( 'KK-SEO Sitemap', 'kk-seo' ),
			__( 'Sitemap', 'kk-seo' ),
			'manage_options',
			'kk-seo-sitemap',
			array( $this, 'render_sitemap' )
		);

		$llms_hook = add_submenu_page(
			'kk-seo',
			__( 'KK-SEO llms.txt', 'kk-seo' ),
			__( 'llms.txt', 'kk-seo' ),
			'manage_options',
			'kk-seo-llms',
			array( $this, 'render_llms' )
		);

		$audit_hook = add_submenu_page(
			'kk-seo',
			__( 'KK-SEO Coverage & Quality Checks', 'kk-seo' ),
			__( 'Coverage', 'kk-seo' ),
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

		$this->page_hooks = array_filter(
			array(
				$dashboard_hook,
				$automation_hook,
				$metadata_hook,
				$schema_hook,
				$images_hook,
				$sitemap_hook,
				$llms_hook,
				$audit_hook,
				$settings_hook,
				$reports_hook,
			)
		);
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
			'automation' => array(
				'auto_fill_on_upload'       => isset( $input['automation']['auto_fill_on_upload'] )
					? KSEO_Helpers::sanitize_checkbox( $input['automation']['auto_fill_on_upload'] )
					: 0,
				'auto_description_on_save'  => isset( $input['automation']['auto_description_on_save'] )
					? KSEO_Helpers::sanitize_checkbox( $input['automation']['auto_description_on_save'] )
					: 0,
				'description_max_length'    => isset( $input['automation']['description_max_length'] )
					? min( 320, max( 80, absint( $input['automation']['description_max_length'] ) ) )
					: $defaults['automation']['description_max_length'],
				'image_alt_template'        => isset( $input['automation']['image_alt_template'] )
					? sanitize_text_field( wp_unslash( $input['automation']['image_alt_template'] ) )
					: $defaults['automation']['image_alt_template'],
				'overwrite_existing_values' => isset( $input['automation']['overwrite_existing_values'] )
					? KSEO_Helpers::sanitize_checkbox( $input['automation']['overwrite_existing_values'] )
					: 0,
			),
			'sitemap'   => array(
				'enabled_post_types' => isset( $input['sitemap']['enabled_post_types'] ) && is_array( $input['sitemap']['enabled_post_types'] )
					? array_values( array_map( 'sanitize_key', wp_unslash( $input['sitemap']['enabled_post_types'] ) ) )
					: $defaults['sitemap']['enabled_post_types'],
				'robots_disallow'    => isset( $input['sitemap']['robots_disallow'] )
					? sanitize_textarea_field( wp_unslash( $input['sitemap']['robots_disallow'] ) )
					: $defaults['sitemap']['robots_disallow'],
			),
			'llms'      => array(
				'site_summary'    => isset( $input['llms']['site_summary'] )
					? sanitize_textarea_field( wp_unslash( $input['llms']['site_summary'] ) )
					: $defaults['llms']['site_summary'],
				'important_pages' => isset( $input['llms']['important_pages'] )
					? sanitize_text_field( wp_unslash( $input['llms']['important_pages'] ) )
					: '',
				'crawler_policy'  => isset( $input['llms']['crawler_policy'] )
					? sanitize_textarea_field( wp_unslash( $input['llms']['crawler_policy'] ) )
					: $defaults['llms']['crawler_policy'],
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
		if ( ! $this->should_enqueue_assets( $hook_suffix ) ) {
			return;
		}

		$asset_path    = KSEO_PLUGIN_DIR . 'assets/admin.css';
		$asset_version = file_exists( $asset_path ) ? (string) filemtime( $asset_path ) : KSEO_VERSION;

		wp_enqueue_style(
			'kseo-admin',
			KSEO_PLUGIN_URL . 'assets/admin.css',
			array(),
			$asset_version
		);
	}

	/**
	 * Determines whether admin assets should load.
	 *
	 * @param string $hook_suffix Current admin hook suffix.
	 * @return bool
	 */
	private function should_enqueue_assets( $hook_suffix ) {
		if ( in_array( $hook_suffix, $this->page_hooks, true ) ) {
			return true;
		}

		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		if ( str_starts_with( $page, 'kk-seo' ) ) {
			return true;
		}

		return in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true );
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

		$settings         = KSEO_Helpers::get_settings();
		$modules          = KSEO_Helpers::get_modules();
		$audit_summary    = KSEO_Audit_Engine::get_summary();
		$coverage_summary = KSEO_Automation_Engine::get_coverage_summary();
		$sitemap_status   = KSEO_Sitemap_Manager::get_status();
		$overall_score    = KSEO_Report_Generator::calculate_overall_score();

		require KSEO_PLUGIN_DIR . 'admin/views/dashboard.php';
	}

	/**
	 * Renders Automation screen.
	 *
	 * @return void
	 */
	public function render_automation() {
		$this->verify_admin_page_access();

		$settings            = KSEO_Helpers::get_settings();
		$coverage_summary    = KSEO_Automation_Engine::get_coverage_summary();
		$metadata_candidates = KSEO_Automation_Engine::get_metadata_candidates( 12 );
		$image_candidates    = KSEO_Automation_Engine::get_image_candidates( 12 );
		$recent_generated    = KSEO_Automation_Engine::get_recent_generated();
		$notice              = isset( $_GET['kseo_notice'] ) ? sanitize_key( wp_unslash( $_GET['kseo_notice'] ) ) : '';
		$count               = isset( $_GET['kseo_count'] ) ? absint( $_GET['kseo_count'] ) : 0;

		require KSEO_PLUGIN_DIR . 'admin/views/automation.php';
	}

	/**
	 * Renders Metadata screen.
	 *
	 * @return void
	 */
	public function render_metadata() {
		$this->verify_admin_page_access();

		$settings            = KSEO_Helpers::get_settings();
		$coverage_summary    = KSEO_Automation_Engine::get_coverage_summary();
		$metadata_candidates = KSEO_Automation_Engine::get_metadata_candidates( 50 );
		$notice              = isset( $_GET['kseo_notice'] ) ? sanitize_key( wp_unslash( $_GET['kseo_notice'] ) ) : '';
		$count               = isset( $_GET['kseo_count'] ) ? absint( $_GET['kseo_count'] ) : 0;

		require KSEO_PLUGIN_DIR . 'admin/views/metadata.php';
	}

	/**
	 * Renders Schema screen.
	 *
	 * @return void
	 */
	public function render_schema() {
		$this->verify_admin_page_access();

		$settings         = KSEO_Helpers::get_settings();
		$coverage_summary = KSEO_Automation_Engine::get_coverage_summary();
		$sample_post_id   = $this->get_sample_post_id();
		$schema_preview   = $sample_post_id ? KSEO_Schema_Manager::build_graph( $sample_post_id ) : array();

		require KSEO_PLUGIN_DIR . 'admin/views/schema.php';
	}

	/**
	 * Renders Images screen.
	 *
	 * @return void
	 */
	public function render_images() {
		$this->verify_admin_page_access();

		$settings         = KSEO_Helpers::get_settings();
		$coverage_summary = KSEO_Automation_Engine::get_coverage_summary();
		$image_candidates = KSEO_Automation_Engine::get_image_candidates( 50 );
		$notice           = isset( $_GET['kseo_notice'] ) ? sanitize_key( wp_unslash( $_GET['kseo_notice'] ) ) : '';
		$count            = isset( $_GET['kseo_count'] ) ? absint( $_GET['kseo_count'] ) : 0;

		require KSEO_PLUGIN_DIR . 'admin/views/images.php';
	}

	/**
	 * Renders Sitemap screen.
	 *
	 * @return void
	 */
	public function render_sitemap() {
		$this->verify_admin_page_access();

		$settings         = KSEO_Helpers::get_settings();
		$sitemap_status   = KSEO_Sitemap_Manager::get_status();
		$coverage_summary = KSEO_Automation_Engine::get_coverage_summary();
		$notice           = isset( $_GET['kseo_notice'] ) ? sanitize_key( wp_unslash( $_GET['kseo_notice'] ) ) : '';

		require KSEO_PLUGIN_DIR . 'admin/views/sitemap.php';
	}

	/**
	 * Renders llms.txt screen.
	 *
	 * @return void
	 */
	public function render_llms() {
		$this->verify_admin_page_access();

		$settings = KSEO_Helpers::get_settings();
		$llms_url = home_url( '/llms.txt' );

		require KSEO_PLUGIN_DIR . 'admin/views/llms.php';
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
		$post_types  = KSEO_Meta_Manager::get_supported_post_types();

		require KSEO_PLUGIN_DIR . 'admin/views/settings.php';
	}

	/**
	 * Applies selected generated metadata.
	 *
	 * @return void
	 */
	public function handle_apply_metadata_generation() {
		$this->verify_admin_action( 'kseo_apply_metadata_generation' );

		$post_ids = isset( $_POST['post_ids'] ) && is_array( $_POST['post_ids'] ) ? wp_unslash( $_POST['post_ids'] ) : array();
		$count    = KSEO_Automation_Engine::apply_metadata_generation( array_map( 'absint', $post_ids ) );
		$redirect = isset( $_POST['redirect_page'] ) ? sanitize_key( wp_unslash( $_POST['redirect_page'] ) ) : 'kk-seo-automation';

		$this->redirect_with_notice( $redirect, 'metadata_applied', $count );
	}

	/**
	 * Applies selected generated image alt text.
	 *
	 * @return void
	 */
	public function handle_apply_image_alt_generation() {
		$this->verify_admin_action( 'kseo_apply_image_alt_generation' );

		$attachment_ids = isset( $_POST['attachment_ids'] ) && is_array( $_POST['attachment_ids'] ) ? wp_unslash( $_POST['attachment_ids'] ) : array();
		$count          = KSEO_Automation_Engine::apply_image_alt_generation( array_map( 'absint', $attachment_ids ) );
		$redirect       = isset( $_POST['redirect_page'] ) ? sanitize_key( wp_unslash( $_POST['redirect_page'] ) ) : 'kk-seo-automation';

		$this->redirect_with_notice( $redirect, 'image_alt_applied', $count );
	}

	/**
	 * Clears sitemap cache and refreshes rewrite rules.
	 *
	 * @return void
	 */
	public function handle_refresh_sitemap() {
		$this->verify_admin_action( 'kseo_refresh_sitemap' );

		$sitemap_manager = new KSEO_Sitemap_Manager();
		$sitemap_manager->clear_cache();
		flush_rewrite_rules();

		$this->redirect_with_notice( 'kk-seo-sitemap', 'sitemap_refreshed', 0 );
	}

	/**
	 * Verifies admin page access.
	 *
	 * @return void
	 */
	private function verify_admin_page_access() {
		if ( ! KSEO_Helpers::current_user_can_manage() ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'kk-seo' ) );
		}
	}

	/**
	 * Verifies an admin-post action.
	 *
	 * @param string $nonce_action Nonce action.
	 * @return void
	 */
	private function verify_admin_action( $nonce_action ) {
		if ( ! KSEO_Helpers::current_user_can_manage() ) {
			wp_die( esc_html__( 'You do not have permission to run this action.', 'kk-seo' ) );
		}

		check_admin_referer( $nonce_action );
	}

	/**
	 * Redirects to a KK-SEO page with a notice.
	 *
	 * @param string $page Page slug.
	 * @param string $notice Notice key.
	 * @param int    $count Count.
	 * @return void
	 */
	private function redirect_with_notice( $page, $notice, $count ) {
		wp_safe_redirect(
			add_query_arg(
				array(
					'page'        => sanitize_key( $page ),
					'kseo_notice' => sanitize_key( $notice ),
					'kseo_count'  => absint( $count ),
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	/**
	 * Gets one published post for schema preview.
	 *
	 * @return int
	 */
	private function get_sample_post_id() {
		$query = new WP_Query(
			array(
				'post_type'              => KSEO_Meta_Manager::get_supported_post_types(),
				'post_status'            => 'publish',
				'posts_per_page'         => 1,
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);

		return ! empty( $query->posts ) ? (int) $query->posts[0] : 0;
	}
}
