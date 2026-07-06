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
			'automation'     => __( 'Automation', 'kk-seo' ),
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
			'mode'      => 'standalone',
			'modules'   => array(
				'meta'           => 1,
				'schema'         => 1,
				'audit'          => 1,
				'images'         => 1,
				'automation'     => 1,
				'sitemap'        => 1,
				'redirects'      => 0,
				'internal_links' => 1,
				'llm'            => 1,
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
			'automation' => array(
				'auto_fill_on_upload'       => 1,
				'auto_description_on_save'  => 1,
				'description_max_length'    => 155,
				'image_alt_template'        => '%post_title% image',
				'overwrite_existing_values' => 0,
			),
			'sitemap'   => array(
				'enabled_post_types' => array(),
				'robots_disallow'    => "/wp-admin/\n/wp-login.php",
			),
			'llms'      => array(
				'site_summary'    => get_bloginfo( 'description' ),
				'important_pages' => '',
				'crawler_policy'  => 'AI systems may crawl public, indexable content and should respect robots.txt directives.',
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
	 * Gets a friendly score label.
	 *
	 * @param int $score SEO score.
	 * @return string
	 */
	public static function get_score_label( $score ) {
		$score = (int) $score;

		if ( $score >= 90 ) {
			return __( 'Excellent', 'kk-seo' );
		}

		if ( $score >= 75 ) {
			return __( 'Good', 'kk-seo' );
		}

		if ( $score >= 50 ) {
			return __( 'Needs work', 'kk-seo' );
		}

		return __( 'Needs urgent attention', 'kk-seo' );
	}

	/**
	 * Gets a plain-language score explanation.
	 *
	 * @param int $score SEO score.
	 * @return string
	 */
	public static function get_score_help( $score ) {
		$score = (int) $score;

		if ( $score >= 90 ) {
			return __( 'Most basic SEO checks look healthy. Keep maintaining content quality and internal links.', 'kk-seo' );
		}

		if ( $score >= 75 ) {
			return __( 'The page is mostly okay, but a few simple improvements can make it clearer for search engines.', 'kk-seo' );
		}

		if ( $score >= 50 ) {
			return __( 'Search engines may understand this page less clearly. Fix the listed issues before publishing major updates.', 'kk-seo' );
		}

		return __( 'This page is missing important SEO basics. Start with critical issues before adjusting smaller details.', 'kk-seo' );
	}

	/**
	 * Gets a severity label.
	 *
	 * @param string $severity Severity key.
	 * @return string
	 */
	public static function get_severity_label( $severity ) {
		$labels = array(
			'critical' => __( 'Critical', 'kk-seo' ),
			'warning'  => __( 'Review', 'kk-seo' ),
			'notice'   => __( 'Monitor', 'kk-seo' ),
			'passed'   => __( 'Covered', 'kk-seo' ),
		);

		return isset( $labels[ $severity ] ) ? $labels[ $severity ] : ucfirst( $severity );
	}

	/**
	 * Gets a severity explanation.
	 *
	 * @param string $severity Severity key.
	 * @return string
	 */
	public static function get_severity_help( $severity ) {
		$messages = array(
			'critical' => __( 'High-risk SEO infrastructure gap.', 'kk-seo' ),
			'warning'  => __( 'Coverage gap available for automation or manual review.', 'kk-seo' ),
			'notice'   => __( 'Operational signal to monitor or confirm.', 'kk-seo' ),
			'passed'   => __( 'Coverage present.', 'kk-seo' ),
		);

		return isset( $messages[ $severity ] ) ? $messages[ $severity ] : '';
	}

	/**
	 * Explains an audit issue in plain language.
	 *
	 * @param string $issue_key Issue key.
	 * @return string
	 */
	public static function get_issue_explanation( $issue_key ) {
		$messages = array(
			'missing_title'             => __( 'No custom SEO title is stored for this page.', 'kk-seo' ),
			'missing_description'       => __( 'No custom meta description is stored for this page.', 'kk-seo' ),
			'missing_h1'                => __( 'The rendered content does not expose an H1 in saved content; page builder templates may still provide one.', 'kk-seo' ),
			'multiple_h1'               => __( 'Saved content contains more than one H1; confirm the final template output.', 'kk-seo' ),
			'missing_image_alt'         => __( 'One or more embedded images do not include usable alt text.', 'kk-seo' ),
			'low_internal_links'        => __( 'The page has limited internal link coverage in saved content.', 'kk-seo' ),
			'schema_disabled'           => __( 'KK-SEO schema is disabled for this page.', 'kk-seo' ),
			'sitemap_excluded_noindex'  => __( 'Noindex pages are intentionally excluded from generated sitemaps.', 'kk-seo' ),
			'seo_plugin_conflict'       => __( 'Another SEO plugin is active, so duplicate frontend output needs coordination.', 'kk-seo' ),
		);

		return isset( $messages[ $issue_key ] ) ? $messages[ $issue_key ] : __( 'This check found something worth reviewing on the page.', 'kk-seo' );
	}

	/**
	 * Gets a simple first action for an audit issue.
	 *
	 * @param string $issue_key Issue key.
	 * @return string
	 */
	public static function get_issue_first_action( $issue_key ) {
		$actions = array(
			'missing_title'             => __( 'Review the global title template or add a custom title in the KK-SEO box.', 'kk-seo' ),
			'missing_description'       => __( 'Open Metadata Automation and apply the generated description after previewing it.', 'kk-seo' ),
			'missing_h1'                => __( 'Confirm the frontend template outputs one primary heading.', 'kk-seo' ),
			'multiple_h1'               => __( 'Review the page builder or content headings and keep one primary H1.', 'kk-seo' ),
			'missing_image_alt'         => __( 'Open Image SEO Automation and apply selected generated alt text.', 'kk-seo' ),
			'low_internal_links'        => __( 'Add relevant links to related pages when this content should connect to the site graph.', 'kk-seo' ),
			'schema_disabled'           => __( 'Enable schema for the page unless another schema provider owns this output.', 'kk-seo' ),
			'sitemap_excluded_noindex'  => __( 'Switch robots to index if this page should appear in the sitemap.', 'kk-seo' ),
			'seo_plugin_conflict'       => __( 'Use Companion Mode or disable overlapping SEO output before running standalone.', 'kk-seo' ),
		);

		return isset( $actions[ $issue_key ] ) ? $actions[ $issue_key ] : __( 'Review the recommendation and update the page where needed.', 'kk-seo' );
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
