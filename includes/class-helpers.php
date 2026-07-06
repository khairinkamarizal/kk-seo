<?php
/**
 * Shared helpers.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Utility methods used across the plugin foundation.
 */
class KSEO_Helpers {

	/**
	 * Returns supported module keys and labels.
	 *
	 * @return array<string,string>
	 */
	public static function get_modules() {
		return array(
			'meta'           => __( 'Meta Engine', 'kk-seo' ),
			'schema'         => __( 'Schema Engine', 'kk-seo' ),
			'audit'          => __( 'Audit Engine', 'kk-seo' ),
			'images'         => __( 'Image SEO', 'kk-seo' ),
			'sitemap'        => __( 'Sitemap', 'kk-seo' ),
			'redirects'      => __( 'Redirects & 404', 'kk-seo' ),
			'internal_links' => __( 'Internal Links', 'kk-seo' ),
			'llm'            => __( 'LLM Visibility', 'kk-seo' ),
			'reports'        => __( 'Reports', 'kk-seo' ),
			'elementor'      => __( 'Elementor', 'kk-seo' ),
			'woocommerce'    => __( 'WooCommerce', 'kk-seo' ),
		);
	}

	/**
	 * Returns default plugin settings.
	 *
	 * @return array<string,mixed>
	 */
	public static function get_default_settings() {
		return array(
			'mode'      => 'companion',
			'modules'   => array(
				'meta'           => 1,
				'schema'         => 1,
				'audit'          => 1,
				'images'         => 1,
				'sitemap'        => 0,
				'redirects'      => 0,
				'internal_links' => 1,
				'llm'            => 0,
				'reports'        => 1,
				'elementor'      => 0,
				'woocommerce'    => 0,
			),
			'audit'     => array(
				'batch_size' => 10,
			),
			'meta'      => array(
				'title_separator'              => '|',
				'default_title_template'       => '%post_title% %sep% %site_name%',
				'default_description_template' => '%post_excerpt%',
				'enable_open_graph'            => 1,
				'enable_twitter_cards'         => 1,
				'default_social_image'         => '',
			),
			'schema'    => array(
				'enable_output'      => 1,
				'enable_breadcrumbs' => 1,
				'organization_name'  => get_bloginfo( 'name' ),
				'organization_url'   => home_url( '/' ),
				'organization_logo'  => '',
				'same_as'            => '',
			),
			'reporting' => array(
				'agency_name' => 'Khairinkamarizal',
				'footer_text' => 'Prepared by KK-SEO',
			),
		);
	}

	/**
	 * Returns merged plugin settings.
	 *
	 * @return array<string,mixed>
	 */
	public static function get_settings() {
		$settings = get_option( 'kseo_settings', array() );

		return self::merge_settings( self::get_default_settings(), is_array( $settings ) ? $settings : array() );
	}

	/**
	 * Checks if a module is enabled.
	 *
	 * @param string $module Module key.
	 * @return bool
	 */
	public static function is_module_enabled( $module ) {
		$settings = self::get_settings();

		return ! empty( $settings['modules'][ $module ] );
	}

	/**
	 * Verifies that the current user can manage KK-SEO settings.
	 *
	 * @return bool
	 */
	public static function current_user_can_manage() {
		return current_user_can( 'manage_options' );
	}

	/**
	 * Sanitizes checkbox-ish values to 1 or 0.
	 *
	 * @param mixed $value Value to sanitize.
	 * @return int
	 */
	public static function sanitize_checkbox( $value ) {
		return empty( $value ) ? 0 : 1;
	}

	/**
	 * Gets SEO plugins that are currently active.
	 *
	 * @return array<string,string>
	 */
	public static function get_active_seo_plugins() {
		if ( ! function_exists( 'is_plugin_active' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$known_plugins = array(
			'wordpress-seo/wp-seo.php'                 => __( 'Yoast SEO', 'kk-seo' ),
			'seo-by-rank-math/rank-math.php'           => __( 'Rank Math', 'kk-seo' ),
			'wp-seopress/seopress.php'                 => __( 'SEOPress', 'kk-seo' ),
			'all-in-one-seo-pack/all_in_one_seo_pack.php' => __( 'AIOSEO', 'kk-seo' ),
			'autodescription/autodescription.php'      => __( 'The SEO Framework', 'kk-seo' ),
		);

		$active = array();

		foreach ( $known_plugins as $plugin_file => $plugin_name ) {
			$is_active = is_plugin_active( $plugin_file );

			if ( is_multisite() && function_exists( 'is_plugin_active_for_network' ) ) {
				$is_active = $is_active || is_plugin_active_for_network( $plugin_file );
			}

			if ( $is_active ) {
				$active[ $plugin_file ] = $plugin_name;
			}
		}

		return $active;
	}

	/**
	 * Checks whether a major SEO plugin is active.
	 *
	 * @return bool
	 */
	public static function is_major_seo_plugin_active() {
		return ! empty( self::get_active_seo_plugins() );
	}

	/**
	 * Recursively merges settings while preserving new defaults.
	 *
	 * @param array<string,mixed> $defaults Default settings.
	 * @param array<string,mixed> $settings Saved settings.
	 * @return array<string,mixed>
	 */
	private static function merge_settings( $defaults, $settings ) {
		foreach ( $defaults as $key => $value ) {
			if ( is_array( $value ) ) {
				$settings[ $key ] = self::merge_settings(
					$value,
					isset( $settings[ $key ] ) && is_array( $settings[ $key ] ) ? $settings[ $key ] : array()
				);
				continue;
			}

			if ( ! array_key_exists( $key, $settings ) ) {
				$settings[ $key ] = $value;
			}
		}

		return $settings;
	}
}
