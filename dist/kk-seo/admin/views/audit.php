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
?>

<div class="wrap kseo-wrap">
	<h1><?php esc_html_e( 'SEO Audit', 'kk-seo' ); ?></h1>

	<?php if ( 'started' === $notice ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Audit started and the first batch was processed.', 'kk-seo' ); ?></p></div>
	<?php elseif ( 'batch' === $notice ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Audit batch processed.', 'kk-seo' ); ?></p></div>
	<?php elseif ( 'complete' === $notice ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Audit completed.', 'kk-seo' ); ?></p></div>
	<?php endif; ?>

	<div class="kseo-dashboard-grid">
		<div class="kseo-card">
			<h2><?php esc_html_e( 'Pages Scanned', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $summary['pages_scanned'] ); ?></p>
		</div>
		<div class="kseo-card">
			<h2><?php esc_html_e( 'Critical Issues', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $summary['critical'] ); ?></p>
		</div>
		<div class="kseo-card">
			<h2><?php esc_html_e( 'Warnings', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $summary['warning'] ); ?></p>
		</div>
		<div class="kseo-card">
			<h2><?php esc_html_e( 'Passed Checks', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $summary['passed'] ); ?></p>
		</div>
	</div>

	<div class="kseo-settings-panel">
		<h2><?php esc_html_e( 'Scan Progress', 'kk-seo' ); ?></h2>
		<p>
			<?php
			printf(
				/* translators: 1: processed pages, 2: total pages, 3: status. */
				esc_html__( '%1$d of %2$d pages processed. Status: %3$s.', 'kk-seo' ),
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
				<input type="hidden" name="action" value="kseo_start_audit" />
				<?php wp_nonce_field( 'kseo_start_audit' ); ?>
				<?php submit_button( __( 'Start Fresh Audit', 'kk-seo' ), 'primary', 'submit', false ); ?>
			</form>

			<?php if ( 'running' === $status ) : ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="kseo_run_audit_batch" />
					<?php wp_nonce_field( 'kseo_run_audit_batch' ); ?>
					<?php submit_button( __( 'Process Next Batch', 'kk-seo' ), 'secondary', 'submit', false ); ?>
				</form>
			<?php endif; ?>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="kseo_export_audit_csv" />
				<?php wp_nonce_field( 'kseo_export_audit_csv' ); ?>
				<?php
				$export_attributes = empty( $summary['pages_scanned'] ) ? array( 'disabled' => 'disabled' ) : array();
				submit_button( __( 'Export Issues CSV', 'kk-seo' ), 'secondary', 'submit', false, $export_attributes );
				?>
			</form>
		</div>
	</div>

	<div class="kseo-settings-panel">
		<h2><?php esc_html_e( 'Open Issues', 'kk-seo' ); ?></h2>

		<table class="widefat striped kseo-audit-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Severity', 'kk-seo' ); ?></th>
					<th><?php esc_html_e( 'Issue', 'kk-seo' ); ?></th>
					<th><?php esc_html_e( 'Recommendation', 'kk-seo' ); ?></th>
					<th><?php esc_html_e( 'URL', 'kk-seo' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $issues ) ) : ?>
					<tr>
						<td colspan="4"><?php esc_html_e( 'No open issues yet.', 'kk-seo' ); ?></td>
					</tr>
				<?php else : ?>
					<?php foreach ( $issues as $issue ) : ?>
						<tr>
							<td><span class="kseo-severity kseo-severity-<?php echo esc_attr( $issue->severity ); ?>"><?php echo esc_html( ucfirst( $issue->severity ) ); ?></span></td>
							<td><?php echo esc_html( $issue->message ); ?></td>
							<td><?php echo esc_html( $issue->recommendation ); ?></td>
							<td><a href="<?php echo esc_url( $issue->url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $issue->url ); ?></a></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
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
							<td><strong><?php echo esc_html( (string) $result->score ); ?></strong></td>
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
