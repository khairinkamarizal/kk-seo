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
	<div class="kseo-hero">
		<div>
			<p class="kseo-eyebrow"><?php esc_html_e( 'Coverage Report', 'kk-seo' ); ?></p>
			<h1><?php esc_html_e( 'Reports', 'kk-seo' ); ?></h1>
			<p class="kseo-lede"><?php esc_html_e( 'Export coverage status, review queues, and generated SEO infrastructure signals for clients, developers, or operations teams.', 'kk-seo' ); ?></p>
			<div class="kseo-hero-actions">
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="kseo_export_report_json" />
					<?php wp_nonce_field( 'kseo_export_report_json' ); ?>
					<?php submit_button( __( 'Export JSON report', 'kk-seo' ), 'primary', 'submit', false ); ?>
				</form>

				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="kseo_export_report_csv" />
					<?php wp_nonce_field( 'kseo_export_report_csv' ); ?>
					<?php submit_button( __( 'Export developer CSV', 'kk-seo' ), 'secondary', 'submit', false ); ?>
				</form>
			</div>
		</div>
		<div class="kseo-score-badge">
			<span><?php esc_html_e( 'Overall Score', 'kk-seo' ); ?></span>
			<strong><?php echo esc_html( (string) $summary['overall_score'] ); ?></strong>
			<em><?php echo esc_html( KSEO_Helpers::get_score_label( (int) $summary['overall_score'] ) ); ?></em>
		</div>
	</div>

	<div class="kseo-guidance">
		<h2><?php esc_html_e( 'Report summary', 'kk-seo' ); ?></h2>
		<p><?php echo esc_html( KSEO_Helpers::get_score_help( (int) $summary['overall_score'] ) ); ?></p>
		<?php if ( ! empty( $summary['critical'] ) ) : ?>
			<p class="kseo-next-action"><?php esc_html_e( 'Priority: resolve critical coverage gaps first.', 'kk-seo' ); ?></p>
		<?php elseif ( ! empty( $summary['warnings'] ) ) : ?>
			<p class="kseo-next-action"><?php esc_html_e( 'Priority: process the review queue through automation or manual approval.', 'kk-seo' ); ?></p>
		<?php endif; ?>
	</div>

	<div class="kseo-dashboard-grid kseo-stat-grid">
		<div class="kseo-card kseo-card-blue">
			<h2><?php esc_html_e( 'Pages Scanned', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $summary['pages_scanned'] ); ?></p>
			<p><?php esc_html_e( 'Content included in the latest coverage scan.', 'kk-seo' ); ?></p>
		</div>
		<div class="kseo-card kseo-card-coral">
			<h2><?php esc_html_e( 'Critical Gaps', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $summary['critical'] ); ?></p>
			<p><?php esc_html_e( 'Resolve first.', 'kk-seo' ); ?></p>
		</div>
		<div class="kseo-card kseo-card-amber">
			<h2><?php esc_html_e( 'Review Queue', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $summary['warnings'] ); ?></p>
			<p><?php esc_html_e( 'Ready for review.', 'kk-seo' ); ?></p>
		</div>
		<div class="kseo-card kseo-card-jade">
			<h2><?php esc_html_e( 'Covered Checks', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $summary['passed'] ); ?></p>
			<p><?php esc_html_e( 'Coverage present.', 'kk-seo' ); ?></p>
		</div>
	</div>

	<div class="kseo-settings-panel">
		<div class="kseo-section-heading">
			<div>
				<p class="kseo-eyebrow"><?php esc_html_e( 'Action plan', 'kk-seo' ); ?></p>
				<h2><?php esc_html_e( 'Quick Wins', 'kk-seo' ); ?></h2>
			</div>
			<span><?php echo esc_html( (string) count( $report['quick_wins'] ) ); ?> <?php esc_html_e( 'items', 'kk-seo' ); ?></span>
		</div>
		<?php if ( empty( $report['quick_wins'] ) ) : ?>
			<p><?php esc_html_e( 'No quick wins available yet. Run a coverage scan first.', 'kk-seo' ); ?></p>
		<?php else : ?>
			<div class="kseo-quick-win-list">
				<?php foreach ( $report['quick_wins'] as $win ) : ?>
					<div class="kseo-quick-win">
						<h3><?php echo esc_html( $win['title'] ); ?></h3>
						<p><?php echo esc_html( $win['recommendation'] ); ?></p>
						<a href="<?php echo esc_url( $win['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $win['url'] ); ?></a>
					</div>
				<?php endforeach; ?>
			</div>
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
