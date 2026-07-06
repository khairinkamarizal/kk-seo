<?php
/**
 * Reports admin page controller.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles report rendering and export actions.
 */
class KSEO_Reports_Page {

	/**
	 * Registers admin-post actions.
	 *
	 * @return void
	 */
	public function run() {
		add_action( 'admin_post_kseo_export_report_json', array( $this, 'handle_json_export' ) );
		add_action( 'admin_post_kseo_export_report_csv', array( $this, 'handle_csv_export' ) );
	}

	/**
	 * Renders reports page.
	 *
	 * @return void
	 */
	public function render() {
		if ( ! KSEO_Helpers::current_user_can_manage() ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'kk-seo' ) );
		}

		$report = KSEO_Report_Generator::build_report();

		require KSEO_PLUGIN_DIR . 'admin/views/reports.php';
	}

	/**
	 * Exports report as JSON.
	 *
	 * @return void
	 */
	public function handle_json_export() {
		$this->verify_action( 'kseo_export_report_json' );

		$report = KSEO_Report_Generator::build_report();

		nocache_headers();
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=kk-seo-report-' . gmdate( 'Y-m-d' ) . '.json' );

		echo wp_json_encode( $report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
		exit;
	}

	/**
	 * Exports developer fix list as CSV.
	 *
	 * @return void
	 */
	public function handle_csv_export() {
		$this->verify_action( 'kseo_export_report_csv' );

		$report = KSEO_Report_Generator::build_report();

		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=kk-seo-developer-fix-list-' . gmdate( 'Y-m-d' ) . '.csv' );

		$output = fopen( 'php://output', 'w' );

		if ( false !== $output ) {
			fputcsv( $output, array( 'Severity', 'Type', 'Issue', 'Recommendation', 'URL', 'Score' ) );

			foreach ( $report['issues'] as $issue ) {
				fputcsv(
					$output,
					array(
						$issue['severity'],
						$issue['type'],
						$issue['message'],
						$issue['recommendation'],
						$issue['url'],
						$issue['score'],
					)
				);
			}

			fclose( $output );
		}

		exit;
	}

	/**
	 * Verifies permissions and nonce.
	 *
	 * @param string $nonce_action Nonce action.
	 * @return void
	 */
	private function verify_action( $nonce_action ) {
		if ( ! KSEO_Helpers::current_user_can_manage() ) {
			wp_die( esc_html__( 'You do not have permission to run this action.', 'kk-seo' ) );
		}

		check_admin_referer( $nonce_action );
	}
}
