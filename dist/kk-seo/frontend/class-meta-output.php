<?php
/**
 * Frontend metadata output.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Outputs metadata for singular content when allowed.
 */
class KSEO_Meta_Output {

	/**
	 * Registers output hooks.
	 *
	 * @return void
	 */
	public function run() {
		add_filter( 'pre_get_document_title', array( $this, 'filter_document_title' ), 20 );
		add_action( 'wp_head', array( $this, 'output_meta_tags' ), 1 );
	}

	/**
	 * Filters the WordPress document title.
	 *
	 * @param string $title Existing title.
	 * @return string
	 */
	public function filter_document_title( $title ) {
		$post_id = $this->get_current_post_id();

		if ( ! $post_id || ! KSEO_Meta_Manager::can_output_for_post( $post_id ) ) {
			return $title;
		}

		$seo_title = KSEO_Meta_Manager::get_title( $post_id );

		return '' !== $seo_title ? $seo_title : $title;
	}

	/**
	 * Outputs meta, canonical, Open Graph, and Twitter/X tags.
	 *
	 * @return void
	 */
	public function output_meta_tags() {
		$post_id = $this->get_current_post_id();

		if ( ! $post_id || ! KSEO_Meta_Manager::can_output_for_post( $post_id ) ) {
			return;
		}

		$settings    = KSEO_Helpers::get_settings();
		$values      = KSEO_Meta_Manager::get_post_values( $post_id );
		$title       = KSEO_Meta_Manager::get_title( $post_id );
		$description = KSEO_Meta_Manager::get_description( $post_id );
		$canonical   = KSEO_Meta_Manager::get_canonical( $post_id );
		$social      = KSEO_Meta_Manager::get_social_values( $post_id );

		remove_action( 'wp_head', 'rel_canonical' );

		echo "\n" . '<!-- KK-SEO meta output -->' . "\n";

		if ( '' !== $description ) {
			printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $description ) );
		}

		if ( 'noindex' === $values['robots'] ) {
			echo '<meta name="robots" content="noindex, nofollow" />' . "\n";
		}

		if ( '' !== $canonical ) {
			printf( '<link rel="canonical" href="%s" />' . "\n", esc_url( $canonical ) );
		}

		if ( ! empty( $settings['meta']['enable_open_graph'] ) ) {
			$this->output_open_graph_tags( $post_id, $title, $description, $canonical, $social );
		}

		if ( ! empty( $settings['meta']['enable_twitter_cards'] ) ) {
			$this->output_twitter_tags( $social );
		}
	}

	/**
	 * Outputs Open Graph tags.
	 *
	 * @param int                  $post_id Post ID.
	 * @param string               $title SEO title.
	 * @param string               $description SEO description.
	 * @param string               $canonical Canonical URL.
	 * @param array<string,string> $social Social values.
	 * @return void
	 */
	private function output_open_graph_tags( $post_id, $title, $description, $canonical, $social ) {
		printf( '<meta property="og:type" content="%s" />' . "\n", esc_attr( 'post' === get_post_type( $post_id ) ? 'article' : 'website' ) );

		if ( '' !== $social['og_title'] ) {
			printf( '<meta property="og:title" content="%s" />' . "\n", esc_attr( $social['og_title'] ) );
		} elseif ( '' !== $title ) {
			printf( '<meta property="og:title" content="%s" />' . "\n", esc_attr( $title ) );
		}

		if ( '' !== $social['og_description'] ) {
			printf( '<meta property="og:description" content="%s" />' . "\n", esc_attr( $social['og_description'] ) );
		} elseif ( '' !== $description ) {
			printf( '<meta property="og:description" content="%s" />' . "\n", esc_attr( $description ) );
		}

		if ( '' !== $canonical ) {
			printf( '<meta property="og:url" content="%s" />' . "\n", esc_url( $canonical ) );
		}

		printf( '<meta property="og:site_name" content="%s" />' . "\n", esc_attr( get_bloginfo( 'name' ) ) );

		if ( '' !== $social['og_image'] ) {
			printf( '<meta property="og:image" content="%s" />' . "\n", esc_url( $social['og_image'] ) );
		}
	}

	/**
	 * Outputs Twitter/X Card tags.
	 *
	 * @param array<string,string> $social Social values.
	 * @return void
	 */
	private function output_twitter_tags( $social ) {
		echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";

		if ( '' !== $social['twitter_title'] ) {
			printf( '<meta name="twitter:title" content="%s" />' . "\n", esc_attr( $social['twitter_title'] ) );
		}

		if ( '' !== $social['twitter_description'] ) {
			printf( '<meta name="twitter:description" content="%s" />' . "\n", esc_attr( $social['twitter_description'] ) );
		}

		if ( '' !== $social['og_image'] ) {
			printf( '<meta name="twitter:image" content="%s" />' . "\n", esc_url( $social['og_image'] ) );
		}
	}

	/**
	 * Gets the current singular post ID.
	 *
	 * @return int
	 */
	private function get_current_post_id() {
		if ( ! is_singular() ) {
			return 0;
		}

		return (int) get_queried_object_id();
	}
}
