<?php
/**
 * Basic page audit scanner.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Runs the MVP audit checks and persists results.
 */
class KSEO_Audit_Engine {

	const STATE_OPTION = 'kseo_audit_scan_state';

	/**
	 * Starts a new site audit.
	 *
	 * @return array<string,mixed>
	 */
	public static function start_scan() {
		self::clear_latest_results();

		$state = array(
			'status'     => 'running',
			'offset'     => 0,
			'total'      => self::count_scan_posts(),
			'processed'  => 0,
			'started_at' => current_time( 'mysql' ),
			'updated_at' => current_time( 'mysql' ),
		);

		update_option( self::STATE_OPTION, $state, false );

		return $state;
	}

	/**
	 * Processes the next configured batch.
	 *
	 * @return array<string,mixed>
	 */
	public static function run_next_batch() {
		$state = self::get_scan_state();

		if ( empty( $state ) || 'complete' === $state['status'] ) {
			$state = self::start_scan();
		}

		$settings   = KSEO_Helpers::get_settings();
		$batch_size = max( 1, (int) $settings['audit']['batch_size'] );
		$post_ids   = self::get_scan_post_ids( (int) $state['offset'], $batch_size );

		foreach ( $post_ids as $post_id ) {
			self::scan_post( $post_id );
		}

		$processed_count     = count( $post_ids );
		$state['offset']    = (int) $state['offset'] + $processed_count;
		$state['processed'] = min( (int) $state['total'], (int) $state['processed'] + $processed_count );
		$state['updated_at'] = current_time( 'mysql' );

		if ( 0 === $processed_count || (int) $state['processed'] >= (int) $state['total'] ) {
			$state['status']       = 'complete';
			$state['completed_at'] = current_time( 'mysql' );
		}

		update_option( self::STATE_OPTION, $state, false );

		return $state;
	}

	/**
	 * Gets current scan state.
	 *
	 * @return array<string,mixed>
	 */
	public static function get_scan_state() {
		$state = get_option( self::STATE_OPTION, array() );

		return is_array( $state ) ? $state : array();
	}

	/**
	 * Gets summary counts from the latest scan.
	 *
	 * @return array<string,int>
	 */
	public static function get_summary() {
		global $wpdb;

		$tables = KSEO_Schema::get_table_names();

		return array(
			'pages_scanned' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$tables['audit_results']}" ),
			'critical'      => (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$tables['audit_issues']} WHERE severity = %s", 'critical' ) ),
			'warning'       => (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$tables['audit_issues']} WHERE severity = %s", 'warning' ) ),
			'notice'        => (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$tables['audit_issues']} WHERE severity = %s", 'notice' ) ),
			'passed'        => (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$tables['audit_issues']} WHERE severity = %s", 'passed' ) ),
		);
	}

	/**
	 * Gets recent audit results with issue counts.
	 *
	 * @param int $limit Number of rows.
	 * @return array<int,object>
	 */
	public static function get_results( $limit = 50 ) {
		global $wpdb;

		$tables = KSEO_Schema::get_table_names();
		$limit  = max( 1, absint( $limit ) );

		return $wpdb->get_results(
			$wpdb->prepare(
				"SELECT r.*,
					(SELECT COUNT(*) FROM {$tables['audit_issues']} i WHERE i.audit_id = r.id AND i.severity = 'critical') AS critical_count,
					(SELECT COUNT(*) FROM {$tables['audit_issues']} i WHERE i.audit_id = r.id AND i.severity = 'warning') AS warning_count,
					(SELECT COUNT(*) FROM {$tables['audit_issues']} i WHERE i.audit_id = r.id AND i.severity = 'notice') AS notice_count,
					(SELECT COUNT(*) FROM {$tables['audit_issues']} i WHERE i.audit_id = r.id AND i.severity = 'passed') AS passed_count
				FROM {$tables['audit_results']} r
				ORDER BY r.updated_at DESC
				LIMIT %d",
				$limit
			)
		);
	}

	/**
	 * Gets recent issues from the latest scan.
	 *
	 * @param int $limit Number of rows.
	 * @return array<int,object>
	 */
	public static function get_recent_issues( $limit = 50 ) {
		global $wpdb;

		$tables = KSEO_Schema::get_table_names();
		$limit  = max( 1, absint( $limit ) );

		return $wpdb->get_results(
			$wpdb->prepare(
				"SELECT i.*, r.url, r.score
				FROM {$tables['audit_issues']} i
				INNER JOIN {$tables['audit_results']} r ON r.id = i.audit_id
				WHERE i.severity <> 'passed'
				ORDER BY CASE i.severity WHEN 'critical' THEN 1 WHEN 'warning' THEN 2 WHEN 'notice' THEN 3 ELSE 4 END, i.created_at DESC
				LIMIT %d",
				$limit
			)
		);
	}

	/**
	 * Gets issue rows for CSV export.
	 *
	 * @return array<int,object>
	 */
	public static function get_export_issues() {
		global $wpdb;

		$tables = KSEO_Schema::get_table_names();

		return $wpdb->get_results(
			"SELECT i.severity, i.issue_type, i.issue_key, i.message, i.recommendation, i.status, r.url, r.score, r.object_type, i.created_at
			FROM {$tables['audit_issues']} i
			INNER JOIN {$tables['audit_results']} r ON r.id = i.audit_id
			ORDER BY FIELD(i.severity, 'critical', 'warning', 'notice', 'passed'), i.created_at DESC"
		);
	}

	/**
	 * Scans and saves a single post.
	 *
	 * @param int $post_id Post ID.
	 * @return int Audit result ID.
	 */
	public static function scan_post( $post_id ) {
		global $wpdb;

		$post = get_post( $post_id );
		if ( ! $post ) {
			return 0;
		}

		$issues = self::run_checks( $post );
		$score  = self::calculate_score( $issues );
		$now    = current_time( 'mysql' );
		$tables = KSEO_Schema::get_table_names();

		$wpdb->insert(
			$tables['audit_results'],
			array(
				'post_id'         => $post_id,
				'url'             => get_permalink( $post_id ),
				'object_type'     => $post->post_type,
				'score'           => $score,
				'status'          => 'complete',
				'issues'          => wp_json_encode( $issues ),
				'recommendations' => wp_json_encode( wp_list_pluck( $issues, 'recommendation' ) ),
				'scan_hash'       => hash( 'sha256', $post->post_modified_gmt . '|' . $post->post_content ),
				'created_at'      => $now,
				'updated_at'      => $now,
			),
			array( '%d', '%s', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%s' )
		);

		$audit_id = (int) $wpdb->insert_id;

		foreach ( $issues as $issue ) {
			$wpdb->insert(
				$tables['audit_issues'],
				array(
					'audit_id'       => $audit_id,
					'post_id'        => $post_id,
					'issue_key'      => $issue['key'],
					'issue_type'     => $issue['type'],
					'severity'       => $issue['severity'],
					'message'        => $issue['message'],
					'recommendation' => $issue['recommendation'],
					'status'         => 'passed' === $issue['severity'] ? 'passed' : 'open',
					'created_at'     => $now,
					'updated_at'     => $now,
				),
				array( '%d', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
			);
		}

		return $audit_id;
	}

	/**
	 * Runs coverage and quality checks for one post.
	 *
	 * @param WP_Post $post Post object.
	 * @return array<int,array<string,string>>
	 */
	private static function run_checks( $post ) {
		$post_id     = (int) $post->ID;
		$content     = (string) $post->post_content;
		$issues      = array();
		$values      = KSEO_Meta_Manager::get_post_values( $post_id );
		$title       = $values['title'];
		$description = $values['description'];
		$h1_count    = self::count_h1_tags( $content );
		$missing_alt = self::count_missing_image_alt( $content );
		$link_count  = self::count_internal_links( $content );

		if ( '' === trim( $title ) ) {
			$issues[] = self::issue( 'missing_title', 'metadata', 'warning', __( 'SEO title missing: can auto-generate from template', 'kk-seo' ), __( 'Preview a generated title or add a custom title before publishing.', 'kk-seo' ) );
		} else {
			$issues[] = self::issue( 'title_present', 'metadata', 'passed', __( 'SEO title present', 'kk-seo' ), __( 'No action needed.', 'kk-seo' ) );
		}

		if ( '' === trim( $description ) ) {
			$issues[] = self::issue( 'missing_description', 'metadata', 'warning', __( 'Meta description missing: can auto-generate', 'kk-seo' ), __( 'Generate a description from the page content and review it before applying.', 'kk-seo' ) );
		} else {
			$issues[] = self::issue( 'description_present', 'metadata', 'passed', __( 'Meta description present', 'kk-seo' ), __( 'No action needed.', 'kk-seo' ) );
		}

		if ( 0 === $h1_count ) {
			$issues[] = self::issue( 'missing_h1', 'content', 'notice', __( 'Primary heading not detected: review content structure', 'kk-seo' ), __( 'Confirm the template or page builder outputs one primary visible heading.', 'kk-seo' ) );
		} elseif ( $h1_count > 1 ) {
			$issues[] = self::issue( 'multiple_h1', 'content', 'notice', __( 'Multiple primary headings detected: review template output', 'kk-seo' ), __( 'Confirm only one H1 represents the page topic.', 'kk-seo' ) );
		} else {
			$issues[] = self::issue( 'h1_present', 'content', 'passed', __( 'Primary heading detected', 'kk-seo' ), __( 'No action needed.', 'kk-seo' ) );
		}

		if ( $missing_alt > 0 ) {
			$issues[] = self::issue(
				'missing_image_alt',
				'image',
				'warning',
				sprintf(
					/* translators: %d: missing image alt count. */
					_n( '%d image alt text missing: can auto-fill', '%d image alt texts missing: can auto-fill', $missing_alt, 'kk-seo' ),
					$missing_alt
				),
				__( 'Generate alt text from image, page, and filename context.', 'kk-seo' )
			);
		} else {
			$issues[] = self::issue( 'image_alt_ok', 'image', 'passed', __( 'Image alt coverage present', 'kk-seo' ), __( 'No action needed.', 'kk-seo' ) );
		}

		if ( $link_count < 1 ) {
			$issues[] = self::issue( 'low_internal_links', 'internal_links', 'notice', __( 'Internal link coverage low: review page connections', 'kk-seo' ), __( 'Add relevant internal links when this page should pass authority to related content.', 'kk-seo' ) );
		} else {
			$issues[] = self::issue( 'internal_links_present', 'internal_links', 'passed', __( 'Internal links present', 'kk-seo' ), __( 'No action needed.', 'kk-seo' ) );
		}

		if ( ! empty( $values['disable_schema'] ) ) {
			$issues[] = self::issue( 'schema_disabled', 'schema', 'warning', __( 'Schema missing: page-level schema output is disabled', 'kk-seo' ), __( 'Enable schema for this page or confirm another plugin owns JSON-LD output.', 'kk-seo' ) );
		} else {
			$issues[] = self::issue( 'schema_available', 'schema', 'passed', __( 'Schema coverage available', 'kk-seo' ), __( 'No action needed.', 'kk-seo' ) );
		}

		if ( 'noindex' === $values['robots'] ) {
			$issues[] = self::issue( 'sitemap_excluded_noindex', 'sitemap', 'notice', __( 'Excluded from sitemap: noindex is enabled', 'kk-seo' ), __( 'Keep excluded if intentional, or switch robots to index before refreshing the sitemap.', 'kk-seo' ) );
		} else {
			$issues[] = self::issue( 'sitemap_eligible', 'sitemap', 'passed', __( 'Sitemap eligible', 'kk-seo' ), __( 'No action needed.', 'kk-seo' ) );
		}

		if ( KSEO_Helpers::is_major_seo_plugin_active() ) {
			$settings = KSEO_Helpers::get_settings();
			$severity = 'standalone' === $settings['mode'] ? 'warning' : 'notice';
			$issues[] = self::issue( 'seo_plugin_conflict', 'plugin_conflict', $severity, __( 'SEO plugin conflict detected: duplicate output review recommended', 'kk-seo' ), __( 'Use Companion Mode to avoid duplicate tags, or disable the overlapping SEO plugin before using Standalone Mode.', 'kk-seo' ) );
		}

		return $issues;
	}

	/**
	 * Builds a normalized issue row.
	 *
	 * @param string $key Issue key.
	 * @param string $type Issue type.
	 * @param string $severity Severity.
	 * @param string $message Message.
	 * @param string $recommendation Recommendation.
	 * @return array<string,string>
	 */
	private static function issue( $key, $type, $severity, $message, $recommendation ) {
		return array(
			'key'            => $key,
			'type'           => $type,
			'severity'       => $severity,
			'message'        => $message,
			'recommendation' => $recommendation,
		);
	}

	/**
	 * Calculates a page score.
	 *
	 * @param array<int,array<string,string>> $issues Issues.
	 * @return int
	 */
	private static function calculate_score( $issues ) {
		$score = 100;

		foreach ( $issues as $issue ) {
			if ( 'critical' === $issue['severity'] ) {
				$score -= 10;
			} elseif ( 'warning' === $issue['severity'] ) {
				$score -= 4;
			} elseif ( 'notice' === $issue['severity'] ) {
				$score -= 1;
			}
		}

		return max( 0, min( 100, $score ) );
	}

	/**
	 * Counts H1 tags in post content.
	 *
	 * @param string $content Post content.
	 * @return int
	 */
	private static function count_h1_tags( $content ) {
		preg_match_all( '/<h1\b[^>]*>/i', $content, $matches );

		return count( $matches[0] );
	}

	/**
	 * Counts images that do not have useful alt text.
	 *
	 * @param string $content Post content.
	 * @return int
	 */
	private static function count_missing_image_alt( $content ) {
		preg_match_all( '/<img\b[^>]*>/i', $content, $matches );

		$count = 0;

		foreach ( $matches[0] as $image_tag ) {
			if ( ! preg_match( '/\balt\s*=\s*([\'"])(.*?)\1/i', $image_tag, $alt_match ) || '' === trim( wp_strip_all_tags( $alt_match[2] ) ) ) {
				$count++;
			}
		}

		return $count;
	}

	/**
	 * Counts same-site links in post content.
	 *
	 * @param string $content Post content.
	 * @return int
	 */
	private static function count_internal_links( $content ) {
		preg_match_all( '/<a\b[^>]*href\s*=\s*([\'"])(.*?)\1/i', $content, $matches );

		$count     = 0;
		$site_host = wp_parse_url( home_url(), PHP_URL_HOST );

		foreach ( $matches[2] as $url ) {
			$url = trim( html_entity_decode( $url ) );

			if ( '' === $url || str_starts_with( $url, '#' ) || str_starts_with( $url, 'mailto:' ) || str_starts_with( $url, 'tel:' ) ) {
				continue;
			}

			$host = wp_parse_url( $url, PHP_URL_HOST );

			if ( empty( $host ) || $host === $site_host ) {
				$count++;
			}
		}

		return $count;
	}

	/**
	 * Counts posts eligible for scanning.
	 *
	 * @return int
	 */
	private static function count_scan_posts() {
		$post_types = KSEO_Meta_Manager::get_supported_post_types();
		if ( empty( $post_types ) ) {
			return 0;
		}

		$query = new WP_Query(
			array(
				'post_type'      => $post_types,
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);

		return (int) $query->found_posts;
	}

	/**
	 * Gets post IDs for a scan batch.
	 *
	 * @param int $offset Offset.
	 * @param int $limit Limit.
	 * @return array<int,int>
	 */
	private static function get_scan_post_ids( $offset, $limit ) {
		$post_types = KSEO_Meta_Manager::get_supported_post_types();
		if ( empty( $post_types ) ) {
			return array();
		}

		$query = new WP_Query(
			array(
				'post_type'              => $post_types,
				'post_status'            => 'publish',
				'posts_per_page'         => $limit,
				'offset'                 => max( 0, $offset ),
				'orderby'                => 'ID',
				'order'                  => 'ASC',
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);

		return array_map( 'absint', $query->posts );
	}

	/**
	 * Clears latest audit rows.
	 *
	 * @return void
	 */
	private static function clear_latest_results() {
		global $wpdb;

		$tables = KSEO_Schema::get_table_names();

		$wpdb->query( "DELETE FROM {$tables['audit_issues']}" );
		$wpdb->query( "DELETE FROM {$tables['audit_results']}" );
	}
}
