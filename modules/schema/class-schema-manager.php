<?php
/**
 * JSON-LD schema builder.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Builds basic schema graphs for the MVP.
 */
class KSEO_Schema_Manager {

	/**
	 * Determines whether schema may be output for the current page.
	 *
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	public static function can_output_for_post( $post_id ) {
		if ( ! KSEO_Helpers::is_module_enabled( 'schema' ) || ! $post_id ) {
			return false;
		}

		$settings = KSEO_Helpers::get_settings();
		if ( empty( $settings['schema']['enable_output'] ) ) {
			return false;
		}

		$values = KSEO_Meta_Manager::get_post_values( $post_id );
		if ( ! empty( $values['disable_schema'] ) ) {
			return false;
		}

		if ( ! empty( $values['override_output'] ) ) {
			return true;
		}

		if ( 'standalone' === $settings['mode'] ) {
			return true;
		}

		return ! KSEO_Helpers::is_major_seo_plugin_active();
	}

	/**
	 * Builds a schema graph for singular content.
	 *
	 * @param int $post_id Post ID.
	 * @return array<string,mixed>
	 */
	public static function build_graph( $post_id ) {
		$settings = KSEO_Helpers::get_settings();
		$graph    = array_filter(
			array(
				self::build_organization_schema( $settings ),
				self::build_website_schema(),
				self::build_webpage_schema( $post_id ),
				! empty( $settings['schema']['enable_breadcrumbs'] ) ? self::build_breadcrumb_schema( $post_id ) : null,
				self::build_faq_schema( $post_id ),
			)
		);

		return array(
			'@context' => 'https://schema.org',
			'@graph'   => array_values( $graph ),
		);
	}

	/**
	 * Builds Organization schema.
	 *
	 * @param array<string,mixed> $settings Plugin settings.
	 * @return array<string,mixed>
	 */
	private static function build_organization_schema( $settings ) {
		$home_url = home_url( '/' );
		$same_as  = self::parse_same_as( (string) $settings['schema']['same_as'] );
		$schema   = array(
			'@type' => 'Organization',
			'@id'   => trailingslashit( $home_url ) . '#organization',
			'name'  => $settings['schema']['organization_name'],
			'url'   => $settings['schema']['organization_url'],
		);

		if ( ! empty( $settings['schema']['organization_logo'] ) ) {
			$schema['logo'] = array(
				'@type' => 'ImageObject',
				'url'   => $settings['schema']['organization_logo'],
			);
		}

		if ( ! empty( $same_as ) ) {
			$schema['sameAs'] = $same_as;
		}

		return $schema;
	}

	/**
	 * Builds WebSite schema.
	 *
	 * @return array<string,mixed>
	 */
	private static function build_website_schema() {
		$home_url = home_url( '/' );

		return array(
			'@type'     => 'WebSite',
			'@id'       => trailingslashit( $home_url ) . '#website',
			'url'       => $home_url,
			'name'      => get_bloginfo( 'name' ),
			'publisher' => array(
				'@id' => trailingslashit( $home_url ) . '#organization',
			),
		);
	}

	/**
	 * Builds WebPage schema.
	 *
	 * @param int $post_id Post ID.
	 * @return array<string,mixed>
	 */
	private static function build_webpage_schema( $post_id ) {
		$url         = KSEO_Meta_Manager::get_canonical( $post_id );
		$title       = KSEO_Meta_Manager::get_title( $post_id );
		$description = KSEO_Meta_Manager::get_description( $post_id );
		$schema      = array(
			'@type'      => is_front_page() ? 'WebPage' : self::get_webpage_type( $post_id ),
			'@id'        => trailingslashit( $url ) . '#webpage',
			'url'        => $url,
			'name'       => $title,
			'isPartOf'   => array(
				'@id' => trailingslashit( home_url( '/' ) ) . '#website',
			),
			'about'      => array(
				'@id' => trailingslashit( home_url( '/' ) ) . '#organization',
			),
			'inLanguage' => get_bloginfo( 'language' ),
		);

		if ( '' !== $description ) {
			$schema['description'] = $description;
		}

		if ( 'post' === get_post_type( $post_id ) ) {
			$schema['datePublished'] = get_the_date( DATE_W3C, $post_id );
			$schema['dateModified']  = get_the_modified_date( DATE_W3C, $post_id );
			$schema['author']        = array(
				'@type' => 'Person',
				'name'  => get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $post_id ) ),
			);
		}

		return $schema;
	}

	/**
	 * Builds BreadcrumbList schema.
	 *
	 * @param int $post_id Post ID.
	 * @return array<string,mixed>
	 */
	private static function build_breadcrumb_schema( $post_id ) {
		$items = array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => __( 'Home', 'kk-seo' ),
				'item'     => home_url( '/' ),
			),
		);

		$position = 2;
		$parents  = array_reverse( get_post_ancestors( $post_id ) );

		foreach ( $parents as $parent_id ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $position,
				'name'     => get_the_title( $parent_id ),
				'item'     => get_permalink( $parent_id ),
			);
			$position++;
		}

		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $position,
			'name'     => get_the_title( $post_id ),
			'item'     => get_permalink( $post_id ),
		);

		return array(
			'@type'           => 'BreadcrumbList',
			'@id'             => trailingslashit( get_permalink( $post_id ) ) . '#breadcrumb',
			'itemListElement' => $items,
		);
	}

	/**
	 * Builds FAQ schema when FAQ-like headings and answers are detected.
	 *
	 * @param int $post_id Post ID.
	 * @return array<string,mixed>|null
	 */
	private static function build_faq_schema( $post_id ) {
		$post = get_post( $post_id );
		if ( ! $post ) {
			return null;
		}

		$content = do_blocks( $post->post_content );
		preg_match_all( '/<h[2-4][^>]*>([^<]+\?)<\/h[2-4]>\s*<p[^>]*>(.*?)<\/p>/is', $content, $matches, PREG_SET_ORDER );

		if ( empty( $matches ) ) {
			return null;
		}

		$entities = array();
		foreach ( array_slice( $matches, 0, 8 ) as $match ) {
			$question = trim( wp_strip_all_tags( $match[1] ) );
			$answer   = trim( wp_strip_all_tags( $match[2] ) );

			if ( '' === $question || '' === $answer ) {
				continue;
			}

			$entities[] = array(
				'@type'          => 'Question',
				'name'           => $question,
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $answer,
				),
			);
		}

		if ( empty( $entities ) ) {
			return null;
		}

		return array(
			'@type'      => 'FAQPage',
			'@id'        => trailingslashit( get_permalink( $post_id ) ) . '#faq',
			'mainEntity' => $entities,
		);
	}

	/**
	 * Gets a schema page type from post context.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	private static function get_webpage_type( $post_id ) {
		if ( 'post' === get_post_type( $post_id ) ) {
			return 'Article';
		}

		$slug = get_post_field( 'post_name', $post_id );
		if ( in_array( $slug, array( 'about', 'about-us' ), true ) ) {
			return 'AboutPage';
		}

		if ( in_array( $slug, array( 'contact', 'contact-us' ), true ) ) {
			return 'ContactPage';
		}

		return 'WebPage';
	}

	/**
	 * Parses newline-separated sameAs URLs.
	 *
	 * @param string $value Raw setting.
	 * @return array<int,string>
	 */
	private static function parse_same_as( $value ) {
		$urls = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $value ) ) );

		return array_values( array_filter( array_map( 'esc_url_raw', $urls ) ) );
	}
}
