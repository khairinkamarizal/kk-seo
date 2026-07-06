<?php
/**
 * Meta engine data and template handling.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Manages page-level SEO metadata.
 */
class KSEO_Meta_Manager {

	/**
	 * Post meta keys owned by KK-SEO.
	 *
	 * @return array<string,string>
	 */
	public static function get_meta_keys() {
		return array(
			'title'               => '_kseo_title',
			'description'         => '_kseo_description',
			'canonical'           => '_kseo_canonical',
			'robots'              => '_kseo_robots',
			'og_title'            => '_kseo_og_title',
			'og_description'      => '_kseo_og_description',
			'og_image'            => '_kseo_og_image',
			'twitter_title'       => '_kseo_twitter_title',
			'twitter_description' => '_kseo_twitter_description',
			'override_output'     => '_kseo_override_output',
			'disable_schema'      => '_kseo_disable_schema',
		);
	}

	/**
	 * Gets public post types that can use the SEO editor.
	 *
	 * @return array<int,string>
	 */
	public static function get_supported_post_types() {
		$post_types = get_post_types(
			array(
				'public' => true,
			),
			'names'
		);

		unset( $post_types['attachment'] );
		unset( $post_types['elementor_library'] );
		unset( $post_types['e-landing-page'] );
		unset( $post_types['wp_template'] );
		unset( $post_types['wp_template_part'] );
		unset( $post_types['wp_navigation'] );

		return array_values( $post_types );
	}

	/**
	 * Gets saved SEO values for a post.
	 *
	 * @param int $post_id Post ID.
	 * @return array<string,string>
	 */
	public static function get_post_values( $post_id ) {
		$keys   = self::get_meta_keys();
		$values = array();

		foreach ( $keys as $field => $meta_key ) {
			$values[ $field ] = (string) get_post_meta( $post_id, $meta_key, true );
		}

		if ( '' === $values['robots'] ) {
			$values['robots'] = 'index';
		}

		return $values;
	}

	/**
	 * Saves sanitized SEO values for a post.
	 *
	 * @param int   $post_id Post ID.
	 * @param array $input Raw input.
	 * @return void
	 */
	public static function save_post_values( $post_id, $input ) {
		$keys      = self::get_meta_keys();
		$sanitized = self::sanitize_post_values( is_array( $input ) ? $input : array() );

		foreach ( $keys as $field => $meta_key ) {
			if ( isset( $sanitized[ $field ] ) && '' !== $sanitized[ $field ] ) {
				update_post_meta( $post_id, $meta_key, $sanitized[ $field ] );
				continue;
			}

			delete_post_meta( $post_id, $meta_key );
		}
	}

	/**
	 * Sanitizes page-level SEO fields.
	 *
	 * @param array<string,mixed> $input Raw input.
	 * @return array<string,string>
	 */
	public static function sanitize_post_values( $input ) {
		$robots = isset( $input['robots'] ) ? sanitize_key( $input['robots'] ) : 'index';
		if ( ! in_array( $robots, array( 'index', 'noindex' ), true ) ) {
			$robots = 'index';
		}

		return array(
			'title'               => isset( $input['title'] ) ? sanitize_text_field( wp_unslash( $input['title'] ) ) : '',
			'description'         => isset( $input['description'] ) ? sanitize_textarea_field( wp_unslash( $input['description'] ) ) : '',
			'canonical'           => isset( $input['canonical'] ) ? esc_url_raw( wp_unslash( $input['canonical'] ) ) : '',
			'robots'              => $robots,
			'og_title'            => isset( $input['og_title'] ) ? sanitize_text_field( wp_unslash( $input['og_title'] ) ) : '',
			'og_description'      => isset( $input['og_description'] ) ? sanitize_textarea_field( wp_unslash( $input['og_description'] ) ) : '',
			'og_image'            => isset( $input['og_image'] ) ? esc_url_raw( wp_unslash( $input['og_image'] ) ) : '',
			'twitter_title'       => isset( $input['twitter_title'] ) ? sanitize_text_field( wp_unslash( $input['twitter_title'] ) ) : '',
			'twitter_description' => isset( $input['twitter_description'] ) ? sanitize_textarea_field( wp_unslash( $input['twitter_description'] ) ) : '',
			'override_output'     => isset( $input['override_output'] ) ? (string) KSEO_Helpers::sanitize_checkbox( $input['override_output'] ) : '',
			'disable_schema'      => isset( $input['disable_schema'] ) ? (string) KSEO_Helpers::sanitize_checkbox( $input['disable_schema'] ) : '',
		);
	}

	/**
	 * Determines whether KK-SEO may output metadata for a post.
	 *
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	public static function can_output_for_post( $post_id ) {
		if ( ! KSEO_Helpers::is_module_enabled( 'meta' ) || ! $post_id ) {
			return false;
		}

		if ( 'publish' !== get_post_status( $post_id ) ) {
			return false;
		}

		$values = self::get_post_values( $post_id );
		if ( ! empty( $values['override_output'] ) ) {
			return true;
		}

		$settings = KSEO_Helpers::get_settings();
		if ( 'standalone' === $settings['mode'] ) {
			return true;
		}

		return ! KSEO_Helpers::is_major_seo_plugin_active();
	}

	/**
	 * Gets the final SEO title for a post.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	public static function get_title( $post_id ) {
		$values = self::get_post_values( $post_id );
		if ( '' !== $values['title'] ) {
			return $values['title'];
		}

		$settings = KSEO_Helpers::get_settings();

		return self::render_template( $settings['meta']['default_title_template'], $post_id );
	}

	/**
	 * Gets the final SEO description for a post.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	public static function get_description( $post_id ) {
		$values = self::get_post_values( $post_id );
		if ( '' !== $values['description'] ) {
			return $values['description'];
		}

		$settings    = KSEO_Helpers::get_settings();
		$description = self::render_template( $settings['meta']['default_description_template'], $post_id );

		if ( '' === $description ) {
			$description = self::get_post_excerpt_fallback( $post_id );
		}

		return $description;
	}

	/**
	 * Generates a usable meta description from real page content.
	 *
	 * @param int $post_id Post ID.
	 * @param int $max_length Maximum character length.
	 * @return string
	 */
	public static function generate_description( $post_id, $max_length = 155 ) {
		$description = self::get_post_excerpt_fallback( $post_id );
		$description = preg_replace( '/\s+/', ' ', $description );
		$description = trim( (string) $description );

		if ( '' === $description ) {
			return '';
		}

		if ( strlen( $description ) <= $max_length ) {
			return $description;
		}

		$trimmed = substr( $description, 0, max( 40, $max_length - 1 ) );
		$trimmed = preg_replace( '/\s+\S*$/', '', $trimmed );

		return trim( (string) $trimmed );
	}

	/**
	 * Generates a usable SEO title from the configured title template.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	public static function generate_title( $post_id ) {
		$settings = KSEO_Helpers::get_settings();
		$title    = self::render_template( $settings['meta']['default_title_template'], $post_id );

		if ( '' === $title ) {
			$title = get_the_title( $post_id );
		}

		return trim( wp_strip_all_tags( (string) $title ) );
	}

	/**
	 * Gets the canonical URL for a post.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	public static function get_canonical( $post_id ) {
		$values = self::get_post_values( $post_id );

		return '' !== $values['canonical'] ? $values['canonical'] : (string) get_permalink( $post_id );
	}

	/**
	 * Gets final Open Graph and Twitter values.
	 *
	 * @param int $post_id Post ID.
	 * @return array<string,string>
	 */
	public static function get_social_values( $post_id ) {
		$values      = self::get_post_values( $post_id );
		$settings    = KSEO_Helpers::get_settings();
		$title       = self::get_title( $post_id );
		$description = self::get_description( $post_id );
		$image       = $values['og_image'];

		if ( '' === $image ) {
			$thumbnail_id = get_post_thumbnail_id( $post_id );
			$image        = $thumbnail_id ? (string) wp_get_attachment_image_url( $thumbnail_id, 'full' ) : '';
		}

		if ( '' === $image ) {
			$image = $settings['meta']['default_social_image'];
		}

		return array(
			'og_title'            => '' !== $values['og_title'] ? $values['og_title'] : $title,
			'og_description'      => '' !== $values['og_description'] ? $values['og_description'] : $description,
			'og_image'            => $image,
			'twitter_title'       => '' !== $values['twitter_title'] ? $values['twitter_title'] : $title,
			'twitter_description' => '' !== $values['twitter_description'] ? $values['twitter_description'] : $description,
		);
	}

	/**
	 * Renders a global template for a post.
	 *
	 * @param string $template Template string.
	 * @param int    $post_id Post ID.
	 * @return string
	 */
	public static function render_template( $template, $post_id ) {
		$post     = get_post( $post_id );
		$settings = KSEO_Helpers::get_settings();

		if ( ! $post ) {
			return '';
		}

		$replacements = array(
			'%site_name%'     => get_bloginfo( 'name' ),
			'%site_tagline%'  => get_bloginfo( 'description' ),
			'%sep%'           => $settings['meta']['title_separator'],
			'%post_title%'    => get_the_title( $post_id ),
			'%post_excerpt%'  => self::get_post_excerpt_fallback( $post_id ),
			'%post_category%' => self::get_primary_term_name( $post_id, 'category' ),
			'%post_tag%'      => self::get_primary_term_name( $post_id, 'post_tag' ),
			'%author_name%'   => get_the_author_meta( 'display_name', (int) $post->post_author ),
			'%current_year%'  => gmdate( 'Y' ),
			'%parent_title%'  => $post->post_parent ? get_the_title( $post->post_parent ) : '',
		);

		$output = strtr( $template, $replacements );
		$output = preg_replace( '/\s+/', ' ', $output );

		return trim( (string) $output );
	}

	/**
	 * Gets a clean excerpt even when no manual excerpt exists.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	private static function get_post_excerpt_fallback( $post_id ) {
		$post = get_post( $post_id );

		if ( ! $post ) {
			return '';
		}

		if ( has_excerpt( $post_id ) ) {
			return wp_strip_all_tags( get_the_excerpt( $post_id ) );
		}

		$content = strip_shortcodes( $post->post_content );
		$content = wp_strip_all_tags( $content );

		return wp_trim_words( $content, 28, '' );
	}

	/**
	 * Gets the first assigned term name for a taxonomy.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $taxonomy Taxonomy key.
	 * @return string
	 */
	private static function get_primary_term_name( $post_id, $taxonomy ) {
		$terms = get_the_terms( $post_id, $taxonomy );

		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			return '';
		}

		$term = reset( $terms );

		return $term ? $term->name : '';
	}
}
