<?php
/**
 * Audit admin view.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$processed = isset( $state['processed'] ) ? (int) $state['processed'] : 0;
$total     = isset( $state['total'] ) ? (int) $state['total'] : 0;
$status    = isset( $state['status'] ) ? (string) $state['status'] : 'idle';
$percent   = $total > 0 ? min( 100, (int) round( ( $processed / $total ) * 100 ) ) : 0;
$top_issue = ! empty( $issues ) ? $issues[0] : null;
?>

<div class="wrap kseo-wrap">
	<div class="kseo-hero">
		<div>
			<p class="kseo-eyebrow"><?php esc_html_e( 'Coverage & Quality Checks', 'kk-seo' ); ?></p>
			<h1><?php esc_html_e( 'Coverage', 'kk-seo' ); ?></h1>
			<p class="kseo-lede"><?php esc_html_e( 'Find missing SEO data, image alt gaps, schema exclusions, sitemap exclusions, generated fields needing review, and plugin conflicts.', 'kk-seo' ); ?></p>
			<div class="kseo-hero-actions">
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="kseo_start_audit" />
					<?php wp_nonce_field( 'kseo_start_audit' ); ?>
					<?php submit_button( __( 'Start coverage scan', 'kk-seo' ), 'primary', 'submit', false ); ?>
				</form>
				<?php if ( 'running' === $status ) : ?>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="kseo_run_audit_batch" />
						<?php wp_nonce_field( 'kseo_run_audit_batch' ); ?>
						<?php submit_button( __( 'Process next batch', 'kk-seo' ), 'secondary', 'submit', false ); ?>
					</form>
				<?php endif; ?>
			</div>
		</div>
		<div class="kseo-score-badge">
			<span><?php esc_html_e( 'Progress', 'kk-seo' ); ?></span>
			<strong><?php echo esc_html( (string) $percent ); ?>%</strong>
			<em><?php echo esc_html( ucfirst( $status ) ); ?></em>
		</div>
	</div>

	<?php if ( 'started' === $notice ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Coverage scan started and the first batch was processed.', 'kk-seo' ); ?></p></div>
	<?php elseif ( 'batch' === $notice ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Coverage batch processed.', 'kk-seo' ); ?></p></div>
	<?php elseif ( 'complete' === $notice ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Coverage scan completed.', 'kk-seo' ); ?></p></div>
	<?php endif; ?>

	<div class="kseo-dashboard-grid kseo-stat-grid">
		<div class="kseo-card kseo-card-blue">
			<h2><?php esc_html_e( 'Pages Scanned', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $summary['pages_scanned'] ); ?></p>
		</div>
		<div class="kseo-card kseo-card-coral">
			<h2><?php esc_html_e( 'Critical Gaps', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $summary['critical'] ); ?></p>
			<p><?php esc_html_e( 'High-risk coverage gaps.', 'kk-seo' ); ?></p>
		</div>
		<div class="kseo-card kseo-card-amber">
			<h2><?php esc_html_e( 'Review Queue', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $summary['warning'] ); ?></p>
			<p><?php esc_html_e( 'Automation or manual review recommended.', 'kk-seo' ); ?></p>
		</div>
		<div class="kseo-card kseo-card-jade">
			<h2><?php esc_html_e( 'Covered Checks', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $summary['passed'] ); ?></p>
			<p><?php esc_html_e( 'Coverage is already present.', 'kk-seo' ); ?></p>
		</div>
	</div>

	<div class="kseo-guidance">
		<h2><?php esc_html_e( 'Recommended next action', 'kk-seo' ); ?></h2>
		<?php if ( empty( $summary['pages_scanned'] ) ) : ?>
			<p><?php esc_html_e( 'Start a coverage scan. KK-SEO will process published content in batches and queue missing SEO fields for review.', 'kk-seo' ); ?></p>
		<?php elseif ( $top_issue ) : ?>
			<p>
				<strong><?php echo esc_html( $top_issue->message ); ?></strong>
				<?php echo esc_html( KSEO_Helpers::get_issue_explanation( $top_issue->issue_key ) ); ?>
			</p>
			<p class="kseo-next-action"><?php echo esc_html( KSEO_Helpers::get_issue_first_action( $top_issue->issue_key ) ); ?></p>
		<?php else : ?>
			<p><?php esc_html_e( 'No open coverage gaps were found in the latest scan.', 'kk-seo' ); ?></p>
		<?php endif; ?>
	</div>

	<div class="kseo-settings-panel kseo-scan-panel">
		<h2><?php esc_html_e( 'Scan Progress', 'kk-seo' ); ?></h2>
		<p>
			<?php
			printf(
				/* translators: 1: processed pages, 2: total pages, 3: status. */
				esc_html__( '%1$d of %2$d content items processed. Status: %3$s.', 'kk-seo' ),
				esc_html( (string) $processed ),
				esc_html( (string) $total ),
				esc_html( ucfirst( $status ) )
			);
			?>
		</p>
		<div class="kseo-progress" aria-hidden="true">
			<span style="width: <?php echo esc_attr( (string) $percent ); ?>%;"></span>
		</div>

		<div class="kseo-actions">
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="kseo_export_audit_csv" />
				<?php wp_nonce_field( 'kseo_export_audit_csv' ); ?>
				<?php
				$export_attributes = empty( $summary['pages_scanned'] ) ? array( 'disabled' => 'disabled' ) : array();
				submit_button( __( 'Export Coverage CSV', 'kk-seo' ), 'secondary', 'submit', false, $export_attributes );
				?>
			</form>
		</div>
	</div>

	<div class="kseo-settings-panel">
		<div class="kseo-section-heading">
			<div>
				<p class="kseo-eyebrow"><?php esc_html_e( 'Priority queue', 'kk-seo' ); ?></p>
				<h2><?php esc_html_e( 'Fields Needing Review', 'kk-seo' ); ?></h2>
			</div>
			<span><?php echo esc_html( (string) count( $issues ) ); ?> <?php esc_html_e( 'open', 'kk-seo' ); ?></span>
		</div>

		<?php if ( empty( $issues ) ) : ?>
			<div class="kseo-empty-state">
				<h3><?php esc_html_e( 'No queued coverage gaps.', 'kk-seo' ); ?></h3>
				<p><?php esc_html_e( 'Run a coverage scan to populate missing metadata, image, schema, sitemap, and conflict checks.', 'kk-seo' ); ?></p>
			</div>
		<?php else : ?>
			<div class="kseo-issue-list">
				<?php foreach ( $issues as $issue ) : ?>
					<article class="kseo-issue-card kseo-issue-<?php echo esc_attr( $issue->severity ); ?>">
						<header>
							<span class="kseo-severity kseo-severity-<?php echo esc_attr( $issue->severity ); ?>">
								<?php echo esc_html( KSEO_Helpers::get_severity_label( $issue->severity ) ); ?>
							</span>
							<h3><?php echo esc_html( $issue->message ); ?></h3>
						</header>
						<p class="kseo-issue-subtitle"><?php echo esc_html( $issue->url ); ?></p>
						<div class="kseo-explain-grid">
							<div>
								<strong><?php esc_html_e( 'Signal', 'kk-seo' ); ?></strong>
								<p><?php echo esc_html( KSEO_Helpers::get_issue_explanation( $issue->issue_key ) ); ?></p>
							</div>
							<div>
								<strong><?php esc_html_e( 'Action', 'kk-seo' ); ?></strong>
								<p><?php echo esc_html( KSEO_Helpers::get_issue_first_action( $issue->issue_key ) ); ?></p>
							</div>
							<div>
								<strong><?php esc_html_e( 'Priority', 'kk-seo' ); ?></strong>
								<p><?php echo esc_html( KSEO_Helpers::get_severity_help( $issue->severity ) ); ?></p>
							</div>
						</div>
						<footer>
							<a href="<?php echo esc_url( $issue->url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $issue->url ); ?></a>
							<?php if ( ! empty( $issue->post_id ) && get_edit_post_link( (int) $issue->post_id ) ) : ?>
								<a class="button button-small" href="<?php echo esc_url( get_edit_post_link( (int) $issue->post_id ) ); ?>">
									<?php esc_html_e( 'Review page', 'kk-seo' ); ?>
								</a>
							<?php endif; ?>
						</footer>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>

	<div class="kseo-settings-panel">
		<h2><?php esc_html_e( 'Latest Results', 'kk-seo' ); ?></h2>

		<table class="widefat striped kseo-audit-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'URL', 'kk-seo' ); ?></th>
					<th><?php esc_html_e( 'Type', 'kk-seo' ); ?></th>
					<th><?php esc_html_e( 'Score', 'kk-seo' ); ?></th>
					<th><?php esc_html_e( 'Critical', 'kk-seo' ); ?></th>
					<th><?php esc_html_e( 'Warnings', 'kk-seo' ); ?></th>
					<th><?php esc_html_e( 'Passed', 'kk-seo' ); ?></th>
					<th><?php esc_html_e( 'Scanned', 'kk-seo' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $results ) ) : ?>
					<tr>
						<td colspan="7"><?php esc_html_e( 'No audit results yet.', 'kk-seo' ); ?></td>
					</tr>
				<?php else : ?>
					<?php foreach ( $results as $result ) : ?>
						<tr>
							<td><a href="<?php echo esc_url( $result->url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $result->url ); ?></a></td>
							<td><?php echo esc_html( $result->object_type ); ?></td>
							<td>
								<strong><?php echo esc_html( (string) $result->score ); ?></strong>
								<span class="kseo-score-note"><?php echo esc_html( KSEO_Helpers::get_score_label( (int) $result->score ) ); ?></span>
							</td>
							<td><?php echo esc_html( (string) (int) $result->critical_count ); ?></td>
							<td><?php echo esc_html( (string) (int) $result->warning_count ); ?></td>
							<td><?php echo esc_html( (string) (int) $result->passed_count ); ?></td>
							<td><?php echo esc_html( $result->updated_at ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>
