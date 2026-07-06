<?php
/**
 * Frontend JSON-LD output.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Outputs schema when allowed.
 */
class KSEO_Schema_Output {

	/**
	 * Registers hooks.
	 *
	 * @return void
	 */
	public function run() {
		add_action( 'wp_head', array( $this, 'output_schema' ), 20 );
	}

	/**
	 * Outputs JSON-LD for singular pages.
	 *
	 * @return void
	 */
	public function output_schema() {
		if ( ! is_singular() ) {
			return;
		}

		$post_id = (int) get_queried_object_id();
		if ( ! KSEO_Schema_Manager::can_output_for_post( $post_id ) ) {
			return;
		}

		$schema = KSEO_Schema_Manager::build_graph( $post_id );
		$json   = wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );

		if ( empty( $json ) ) {
			return;
		}

		echo "\n" . '<script type="application/ld+json" class="kseo-schema">' . $json . '</script>' . "\n";
	}
}
