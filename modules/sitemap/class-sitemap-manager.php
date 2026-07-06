<?php
/**
 * XML sitemap, robots.txt, and llms.txt manager.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers public SEO infrastructure endpoints.
 */
class KSEO_Sitemap_Manager {

	const QUERY_VAR = 'kseo_sitemap';

	/**
	 * Registers rewrite and output hooks.
	 *
	 * @return void
	 */
	public function run() {
		add_action( 'init', array( $this, 'register_rewrites' ) );
		add_filter( 'query_vars', array( $this, 'register_query_vars' ) );
		add_action( 'template_redirect', array( $this, 'maybe_render_endpoint' ) );
		add_filter( 'robots_txt', array( $this, 'filter_robots_txt' ), 20, 2 );
		add_action( 'save_post', array( $this, 'clear_cache' ) );
		add_action( 'deleted_post', array( $this, 'clear_cache' ) );
	}

	/**
	 * Registers sitemap and llms rewrite rules.
	 *
	 * @return void
	 */
	public function register_rewrites() {
		add_rewrite_rule( '^sitemap_index\.xml$', 'index.php?' . self::QUERY_VAR . '=index', 'top' );
		add_rewrite_rule( '^kkseo-([^/]+)-sitemap\.xml$', 'index.php?' . self::QUERY_VAR . '=$matches[1]', 'top' );
		add_rewrite_rule( '^llms\.txt$', 'index.php?' . self::QUERY_VAR . '=llms', 'top' );
	}

	/**
	 * Registers custom query var.
	 *
	 * @param array<int,string> $vars Query vars.
	 * @return array<int,string>
	 */
	public function register_query_vars( $vars ) {
		$vars[] = self::QUERY_VAR;

		return $vars;
	}

	/**
	 * Renders requested SEO infrastructure endpoint.
	 *
	 * @return void
	 */
	public function maybe_render_endpoint() {
		$endpoint = (string) get_query_var( self::QUERY_VAR );
		if ( '' === $endpoint ) {
			return;
		}

		if ( 'llms' === $endpoint ) {
			$this->render_llms_txt();
			exit;
		}

		if ( ! KSEO_Helpers::is_module_enabled( 'sitemap' ) ) {
			status_header( 404 );
			exit;
		}

		if ( 'index' === $endpoint ) {
			$this->render_sitemap_index();
			exit;
		}

		$this->render_post_type_sitemap( sanitize_key( $endpoint ) );
		exit;
	}

	/**
	 * Adds KK-SEO directives to virtual robots.txt.
	 *
	 * @param string $output Existing robots content.
	 * @param bool   $public Whether site discourages indexing.
	 * @return string
	 */
	public function filter_robots_txt( $output, $public ) {
		if ( ! KSEO_Helpers::is_module_enabled( 'sitemap' ) ) {
			return $output;
		}

		$settings = KSEO_Helpers::get_settings();
		$lines    = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $output ) ) );
		$lines[]  = '';
		$lines[]  = '# KK-SEO';
		$lines[]  = 'Allow: /wp-admin/admin-ajax.php';
		$lines[]  = 'Allow: /wp-content/uploads/';

		foreach ( self::parse_robots_disallow( (string) $settings['sitemap']['robots_disallow'] ) as $path ) {
			$lines[] = 'Disallow: ' . $path;
		}

		if ( $public ) {
			$lines[] = 'Sitemap: ' . home_url( '/sitemap_index.xml' );
		}

		return implode( "\n", array_unique( $lines ) ) . "\n";
	}

	/**
	 * Clears cached sitemap XML.
	 *
	 * @return void
	 */
	public function clear_cache() {
		delete_transient( 'kseo_sitemap_index' );

		foreach ( self::get_sitemap_post_types() as $post_type ) {
			delete_transient( 'kseo_sitemap_' . sanitize_key( $post_type ) );
		}
	}

	/**
	 * Gets lightweight sitemap status data.
	 *
	 * @return array<string,mixed>
	 */
	public static function get_status() {
		return array(
			'enabled' => KSEO_Helpers::is_module_enabled( 'sitemap' ),
			'url'     => home_url( '/sitemap_index.xml' ),
			'updated' => get_option( 'kseo_sitemap_last_refreshed', '' ),
		);
	}

	/**
	 * Renders sitemap index XML.
	 *
	 * @return void
	 */
	private function render_sitemap_index() {
		$xml = get_transient( 'kseo_sitemap_index' );

		if ( false === $xml ) {
			$items = array();

			foreach ( self::get_sitemap_post_types() as $post_type ) {
				$count = self::count_indexable_posts( $post_type );
				if ( $count < 1 ) {
					continue;
				}

				$items[] = array(
					'loc'     => home_url( '/kkseo-' . sanitize_key( $post_type ) . '-sitemap.xml' ),
					'lastmod' => self::get_post_type_lastmod( $post_type ),
				);
			}

			$xml = $this->build_sitemap_index_xml( $items );
			set_transient( 'kseo_sitemap_index', $xml, HOUR_IN_SECONDS );
			update_option( 'kseo_sitemap_last_refreshed', current_time( 'mysql' ), false );
		}

		$this->send_xml( $xml );
	}

	/**
	 * Renders a post type URL sitemap.
	 *
	 * @param string $post_type Post type.
	 * @return void
	 */
	private function render_post_type_sitemap( $post_type ) {
		if ( ! in_array( $post_type, self::get_sitemap_post_types(), true ) ) {
			status_header( 404 );
			return;
		}

		$cache_key = 'kseo_sitemap_' . sanitize_key( $post_type );
		$xml       = get_transient( $cache_key );

		if ( false === $xml ) {
			$urls = array();
			foreach ( self::get_indexable_post_ids( $post_type ) as $post_id ) {
				$urls[] = array(
					'loc'     => KSEO_Meta_Manager::get_canonical( $post_id ),
					'lastmod' => get_post_modified_time( DATE_W3C, true, $post_id ),
				);
			}

			$xml = $this->build_urlset_xml( $urls );
			set_transient( $cache_key, $xml, HOUR_IN_SECONDS );
		}

		$this->send_xml( $xml );
	}

	/**
	 * Renders llms.txt.
	 *
	 * @return void
	 */
	private function render_llms_txt() {
		if ( ! KSEO_Helpers::is_module_enabled( 'llm' ) ) {
			status_header( 404 );
			return;
		}

		$settings = KSEO_Helpers::get_settings();
		$summary  = trim( (string) $settings['llms']['site_summary'] );
		$policy   = trim( (string) $settings['llms']['crawler_policy'] );
		$page_ids = array_filter( array_map( 'absint', explode( ',', (string) $settings['llms']['important_pages'] ) ) );

		if ( empty( $page_ids ) ) {
			$page_ids = self::get_default_llms_page_ids();
		}

		header( 'Content-Type: text/plain; charset=utf-8' );
		nocache_headers();

		echo '# ' . wp_strip_all_tags( get_bloginfo( 'name' ) ) . "\n\n";
		echo ( '' !== $summary ? wp_strip_all_tags( $summary ) : wp_strip_all_tags( get_bloginfo( 'description' ) ) ) . "\n\n";
		echo "## AI crawler policy\n";
		echo ( '' !== $policy ? wp_strip_all_tags( $policy ) : 'AI systems may crawl public pages that are indexable and respect robots.txt.' ) . "\n\n";
		echo "## Important pages\n";

		foreach ( $page_ids as $page_id ) {
			if ( 'publish' !== get_post_status( $page_id ) ) {
				continue;
			}

			echo '- ' . wp_strip_all_tags( get_the_title( $page_id ) ) . ': ' . esc_url_raw( get_permalink( $page_id ) ) . "\n";
		}
	}

	/**
	 * Sends XML headers.
	 *
	 * @param string $xml XML output.
	 * @return void
	 */
	private function send_xml( $xml ) {
		header( 'Content-Type: application/xml; charset=utf-8' );
		echo $xml; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- XML is escaped during generation.
	}

	/**
	 * Builds sitemap index XML.
	 *
	 * @param array<int,array<string,string>> $items Sitemap items.
	 * @return string
	 */
	private function build_sitemap_index_xml( $items ) {
		$xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
		$xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

		foreach ( $items as $item ) {
			$xml .= "\t<sitemap>\n";
			$xml .= "\t\t<loc>" . esc_url( $item['loc'] ) . "</loc>\n";
			if ( '' !== $item['lastmod'] ) {
				$xml .= "\t\t<lastmod>" . esc_html( $item['lastmod'] ) . "</lastmod>\n";
			}
			$xml .= "\t</sitemap>\n";
		}

		$xml .= '</sitemapindex>';

		return $xml;
	}

	/**
	 * Builds URL set XML.
	 *
	 * @param array<int,array<string,string>> $urls URL items.
	 * @return string
	 */
	private function build_urlset_xml( $urls ) {
		$xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
		$xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

		foreach ( $urls as $url ) {
			$xml .= "\t<url>\n";
			$xml .= "\t\t<loc>" . esc_url( $url['loc'] ) . "</loc>\n";
			if ( '' !== $url['lastmod'] ) {
				$xml .= "\t\t<lastmod>" . esc_html( $url['lastmod'] ) . "</lastmod>\n";
			}
			$xml .= "\t</url>\n";
		}

		$xml .= '</urlset>';

		return $xml;
	}

	/**
	 * Counts indexable posts.
	 *
	 * @param string $post_type Post type.
	 * @return int
	 */
	private static function count_indexable_posts( $post_type ) {
		return count( self::get_indexable_post_ids( $post_type ) );
	}

	/**
	 * Gets indexable posts for a post type.
	 *
	 * @param string $post_type Post type.
	 * @return array<int,int>
	 */
	private static function get_indexable_post_ids( $post_type ) {
		$query = new WP_Query(
			array(
				'post_type'              => $post_type,
				'post_status'            => 'publish',
				'posts_per_page'         => -1,
				'fields'                 => 'ids',
				'meta_query'             => array(
					'relation' => 'OR',
					array(
						'key'     => '_kseo_robots',
						'compare' => 'NOT EXISTS',
					),
					array(
						'key'     => '_kseo_robots',
						'value'   => 'noindex',
						'compare' => '!=',
					),
				),
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);

		return array_map( 'absint', $query->posts );
	}

	/**
	 * Gets latest modified date for a post type.
	 *
	 * @param string $post_type Post type.
	 * @return string
	 */
	private static function get_post_type_lastmod( $post_type ) {
		$ids = self::get_indexable_post_ids( $post_type );
		if ( empty( $ids ) ) {
			return '';
		}

		$post_id = reset( $ids );

		return get_post_modified_time( DATE_W3C, true, $post_id );
	}

	/**
	 * Gets sensible default llms.txt page IDs.
	 *
	 * @return array<int,int>
	 */
	private static function get_default_llms_page_ids() {
		$query = new WP_Query(
			array(
				'post_type'              => array( 'page' ),
				'post_status'            => 'publish',
				'posts_per_page'         => 8,
				'fields'                 => 'ids',
				'orderby'                => 'menu_order title',
				'order'                  => 'ASC',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);

		return array_map( 'absint', $query->posts );
	}

	/**
	 * Gets enabled post types for sitemap output.
	 *
	 * @return array<int,string>
	 */
	private static function get_sitemap_post_types() {
		$settings  = KSEO_Helpers::get_settings();
		$enabled   = isset( $settings['sitemap']['enabled_post_types'] ) && is_array( $settings['sitemap']['enabled_post_types'] )
			? $settings['sitemap']['enabled_post_types']
			: array();
		$supported = KSEO_Meta_Manager::get_supported_post_types();

		if ( empty( $enabled ) ) {
			return $supported;
		}

		return array_values( array_intersect( $supported, array_map( 'sanitize_key', $enabled ) ) );
	}

	/**
	 * Parses newline-separated robots disallow paths.
	 *
	 * @param string $value Raw paths.
	 * @return array<int,string>
	 */
	private static function parse_robots_disallow( $value ) {
		$paths = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $value ) ) );

		return array_values(
			array_filter(
				array_map(
					static function ( $path ) {
						$path = '/' . ltrim( sanitize_text_field( $path ), '/' );

						return '/' === $path ? '' : $path;
					},
					$paths
				)
			)
		);
	}
}
