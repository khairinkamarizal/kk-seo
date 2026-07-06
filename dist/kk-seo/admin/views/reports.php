<?php
/**
 * Reports admin view.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$summary = $report['summary'];
?>

<div class="wrap kseo-wrap">
	<h1><?php esc_html_e( 'SEO Reports', 'kk-seo' ); ?></h1>
	<p class="kseo-lede"><?php esc_html_e( 'Client-friendly summary and developer fix list generated from the latest audit data.', 'kk-seo' ); ?></p>

	<div class="kseo-dashboard-grid">
		<div class="kseo-card">
			<h2><?php esc_html_e( 'Overall Score', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $summary['overall_score'] ); ?></p>
		</div>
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
			<p class="kseo-metric"><?php echo esc_html( (string) $summary['warnings'] ); ?></p>
		</div>
	</div>

	<div class="kseo-settings-panel">
		<h2><?php esc_html_e( 'Export', 'kk-seo' ); ?></h2>
		<div class="kseo-actions">
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="kseo_export_report_json" />
				<?php wp_nonce_field( 'kseo_export_report_json' ); ?>
				<?php submit_button( __( 'Export Full JSON Report', 'kk-seo' ), 'primary', 'submit', false ); ?>
			</form>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="kseo_export_report_csv" />
				<?php wp_nonce_field( 'kseo_export_report_csv' ); ?>
				<?php submit_button( __( 'Export Developer CSV', 'kk-seo' ), 'secondary', 'submit', false ); ?>
			</form>
		</div>
	</div>

	<div class="kseo-settings-panel">
		<h2><?php esc_html_e( 'Quick Wins', 'kk-seo' ); ?></h2>
		<?php if ( empty( $report['quick_wins'] ) ) : ?>
			<p><?php esc_html_e( 'No quick wins available yet. Run an audit first.', 'kk-seo' ); ?></p>
		<?php else : ?>
			<table class="widefat striped">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Issue', 'kk-seo' ); ?></th>
						<th><?php esc_html_e( 'Recommendation', 'kk-seo' ); ?></th>
						<th><?php esc_html_e( 'URL', 'kk-seo' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $report['quick_wins'] as $win ) : ?>
						<tr>
							<td><?php echo esc_html( $win['title'] ); ?></td>
							<td><?php echo esc_html( $win['recommendation'] ); ?></td>
							<td><a href="<?php echo esc_url( $win['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $win['url'] ); ?></a></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
	</div>

	<div class="kseo-settings-panel">
		<h2><?php esc_html_e( 'Report Details', 'kk-seo' ); ?></h2>
		<p>
			<strong><?php esc_html_e( 'Site:', 'kk-seo' ); ?></strong>
			<?php echo esc_html( $report['site']['name'] ); ?>
		</p>
		<p>
			<strong><?php esc_html_e( 'Prepared by:', 'kk-seo' ); ?></strong>
			<?php echo esc_html( $report['prepared_by'] ); ?>
		</p>
		<p>
			<strong><?php esc_html_e( 'Generated:', 'kk-seo' ); ?></strong>
			<?php echo esc_html( $report['generated_at'] ); ?>
		</p>
	</div>
</div>
