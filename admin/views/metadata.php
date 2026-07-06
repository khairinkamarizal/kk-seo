<?php
/**
 * Metadata automation view.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="wrap kseo-wrap">
	<div class="kseo-hero kseo-hero-console">
		<div>
			<p class="kseo-eyebrow"><?php esc_html_e( 'Metadata Automation', 'kk-seo' ); ?></p>
			<h1><?php esc_html_e( 'Metadata', 'kk-seo' ); ?></h1>
			<p class="kseo-lede"><?php esc_html_e( 'Preview generated meta descriptions and social descriptions before applying them. Existing values stay untouched unless overwrite is enabled.', 'kk-seo' ); ?></p>
		</div>
		<div class="kseo-score-badge">
			<span><?php esc_html_e( 'Coverage', 'kk-seo' ); ?></span>
			<strong><?php echo esc_html( (string) $coverage_summary['metadata_coverage'] ); ?>%</strong>
			<em><?php esc_html_e( 'metadata', 'kk-seo' ); ?></em>
		</div>
	</div>

	<?php if ( 'metadata_applied' === $notice ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php printf( esc_html__( '%d metadata records generated.', 'kk-seo' ), esc_html( (string) $count ) ); ?></p></div>
	<?php endif; ?>

	<div class="kseo-dashboard-grid kseo-stat-grid">
		<div class="kseo-card kseo-card-coral">
			<h2><?php esc_html_e( 'Missing Descriptions', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $coverage_summary['missing_descriptions'] ); ?></p>
		</div>
		<div class="kseo-card kseo-card-amber">
			<h2><?php esc_html_e( 'Missing SEO Titles', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $coverage_summary['missing_titles'] ); ?></p>
		</div>
		<div class="kseo-card kseo-card-blue">
			<h2><?php esc_html_e( 'Overwrite Existing', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo ! empty( $settings['automation']['overwrite_existing_values'] ) ? esc_html__( 'On', 'kk-seo' ) : esc_html__( 'Off', 'kk-seo' ); ?></p>
			<p><?php esc_html_e( 'Configured in Settings.', 'kk-seo' ); ?></p>
		</div>
	</div>

	<section class="kseo-settings-panel">
		<div class="kseo-section-heading">
			<div>
				<p class="kseo-eyebrow"><?php esc_html_e( 'Preview Changes', 'kk-seo' ); ?></p>
				<h2><?php esc_html_e( 'Generated Descriptions', 'kk-seo' ); ?></h2>
			</div>
			<span><?php echo esc_html( (string) count( $metadata_candidates ) ); ?> <?php esc_html_e( 'pending', 'kk-seo' ); ?></span>
		</div>
		<?php require KSEO_PLUGIN_DIR . 'admin/views/partials/metadata-candidates.php'; ?>
	</section>
</div>
