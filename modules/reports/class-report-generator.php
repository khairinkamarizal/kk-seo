<?php
/**
 * Report data generator.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Builds report data from audit results.
 */
class KSEO_Report_Generator {

	/**
	 * Builds the current SEO report payload.
	 *
	 * @return array<string,mixed>
	 */
	public static function build_report() {
		$summary  = KSEO_Audit_Engine::get_summary();
		$issues   = KSEO_Audit_Engine::get_recent_issues( 100 );
		$settings = KSEO_Helpers::get_settings();

		return array(
			'generated_at' => current_time( 'mysql' ),
			'site'         => array(
				'name' => get_bloginfo( 'name' ),
				'url'  => home_url( '/' ),
			),
			'prepared_by'  => $settings['reporting']['agency_name'],
			'footer_text'  => $settings['reporting']['footer_text'],
			'summary'      => array(
				'overall_score' => self::calculate_overall_score(),
				'pages_scanned' => $summary['pages_scanned'],
				'critical'      => $summary['critical'],
				'warnings'      => $summary['warning'],
				'notices'       => $summary['notice'],
				'passed'        => $summary['passed'],
			),
			'quick_wins'   => self::get_quick_wins( $issues ),
			'issues'       => self::normalize_issues( $issues ),
		);
	}

	/**
	 * Calculates average score across scanned pages.
	 *
	 * @return int
	 */
	public static function calculate_overall_score() {
		global $wpdb;

		$tables = KSEO_Schema::get_table_names();
		$score  = $wpdb->get_var( "SELECT AVG(score) FROM {$tables['audit_results']}" );

		return null === $score ? 0 : (int) round( (float) $score );
	}

	/**
	 * Gets top actionable issues.
	 *
	 * @param array<int,object> $issues Issue rows.
	 * @return array<int,array<string,string>>
	 */
	private static function get_quick_wins( $issues ) {
		$wins = array();

		foreach ( $issues as $issue ) {
			if ( 'warning' === $issue->severity || 'critical' === $issue->severity ) {
				$wins[] = array(
					'title'          => $issue->message,
					'recommendation' => $issue->recommendation,
					'url'            => $issue->url,
				);
			}

			if ( count( $wins ) >= 10 ) {
				break;
			}
		}

		return $wins;
	}

	/**
	 * Normalizes issue objects for output.
	 *
	 * @param array<int,object> $issues Issue rows.
	 * @return array<int,array<string,mixed>>
	 */
	private static function normalize_issues( $issues ) {
		$normalized = array();

		foreach ( $issues as $issue ) {
			$normalized[] = array(
				'severity'       => $issue->severity,
				'type'           => $issue->issue_type,
				'key'            => $issue->issue_key,
				'message'        => $issue->message,
				'recommendation' => $issue->recommendation,
				'url'            => $issue->url,
				'score'          => (int) $issue->score,
			);
		}

		return $normalized;
	}
}
