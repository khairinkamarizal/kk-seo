<?php
/**
 * Audit admin page controller.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles audit screen actions and rendering.
 */
class KSEO_Audit_Page {

	/**
	 * Registers admin-post actions.
	 *
	 * @return void
	 */
	public function run() {
		add_action( 'admin_post_kseo_start_audit', array( $this, 'handle_start_scan' ) );
		add_action( 'admin_post_kseo_run_audit_batch', array( $this, 'handle_run_batch' ) );
		add_action( 'admin_post_kseo_export_audit_csv', array( $this, 'handle_csv_export' ) );
	}

	/**
	 * Starts a fresh audit and processes the first batch.
	 *
	 * @return void
	 */
	public function handle_start_scan() {
		$this->verify_action( 'kseo_start_audit' );

		KSEO_Audit_Engine::start_scan();
		KSEO_Audit_Engine::run_next_batch();

		$this->redirect_with_notice( 'started' );
	}

	/**
	 * Processes the next audit batch.
	 *
	 * @return void
	 */
	public function handle_run_batch() {
		$this->verify_action( 'kseo_run_audit_batch' );

		$state  = KSEO_Audit_Engine::run_next_batch();
		$notice = 'complete' === $state['status'] ? 'complete' : 'batch';

		$this->redirect_with_notice( $notice );
	}

	/**
	 * Streams audit issues as CSV.
	 *
	 * @return void
	 */
	public function handle_csv_export() {
		$this->verify_action( 'kseo_export_audit_csv' );

		$rows = KSEO_Audit_Engine::get_export_issues();

		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=kk-seo-audit-issues-' . gmdate( 'Y-m-d' ) . '.csv' );

		$output = fopen( 'php://output', 'w' );

		if ( false !== $output ) {
			fputcsv(
				$output,
				array(
					'Severity',
					'Issue Type',
					'Issue Key',
					'Message',
					'Recommendation',
					'Status',
					'URL',
					'Score',
					'Object Type',
					'Created At',
				)
			);

			foreach ( $rows as $row ) {
				fputcsv(
					$output,
					array(
						$row->severity,
						$row->issue_type,
						$row->issue_key,
						$row->message,
						$row->recommendation,
						$row->status,
						$row->url,
						$row->score,
						$row->object_type,
						$row->created_at,
					)
				);
			}

			fclose( $output );
		}

		exit;
	}

	/**
	 * Renders the Audit page.
	 *
	 * @return void
	 */
	public function render() {
		if ( ! KSEO_Helpers::current_user_can_manage() ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'kk-seo' ) );
		}

		$state   = KSEO_Audit_Engine::get_scan_state();
		$summary = KSEO_Audit_Engine::get_summary();
		$results = KSEO_Audit_Engine::get_results( 50 );
		$issues  = KSEO_Audit_Engine::get_recent_issues( 50 );
		$notice  = isset( $_GET['kseo_notice'] ) ? sanitize_key( wp_unslash( $_GET['kseo_notice'] ) ) : '';

		require KSEO_PLUGIN_DIR . 'admin/views/audit.php';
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

	/**
	 * Redirects back to audit screen.
	 *
	 * @param string $notice Notice key.
	 * @return void
	 */
	private function redirect_with_notice( $notice ) {
		wp_safe_redirect(
			add_query_arg(
				array(
					'page'        => 'kk-seo-audit',
					'kseo_notice' => sanitize_key( $notice ),
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}
}
