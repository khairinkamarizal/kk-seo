<?php
/**
 * Schema automation view.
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
			<p class="kseo-eyebrow"><?php esc_html_e( 'Schema Automation', 'kk-seo' ); ?></p>
			<h1><?php esc_html_e( 'Schema', 'kk-seo' ); ?></h1>
			<p class="kseo-lede"><?php esc_html_e( 'KK-SEO generates Organization, WebSite, WebPage, Article, and Breadcrumb JSON-LD while avoiding duplicate output in Companion Mode.', 'kk-seo' ); ?></p>
			<div class="kseo-hero-actions">
				<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=kk-seo-settings' ) ); ?>"><?php esc_html_e( 'Edit schema settings', 'kk-seo' ); ?></a>
			</div>
		</div>
		<div class="kseo-score-badge">
			<span><?php esc_html_e( 'Coverage', 'kk-seo' ); ?></span>
			<strong><?php echo esc_html( (string) $coverage_summary['schema_coverage'] ); ?>%</strong>
			<em><?php esc_html_e( 'schema', 'kk-seo' ); ?></em>
		</div>
	</div>

	<div class="kseo-dashboard-grid kseo-stat-grid">
		<div class="kseo-card kseo-card-jade">
			<h2><?php esc_html_e( 'JSON-LD Output', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo ! empty( $settings['schema']['enable_output'] ) ? esc_html__( 'On', 'kk-seo' ) : esc_html__( 'Off', 'kk-seo' ); ?></p>
		</div>
		<div class="kseo-card kseo-card-blue">
			<h2><?php esc_html_e( 'Breadcrumb Schema', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo ! empty( $settings['schema']['enable_breadcrumbs'] ) ? esc_html__( 'On', 'kk-seo' ) : esc_html__( 'Off', 'kk-seo' ); ?></p>
		</div>
		<div class="kseo-card kseo-card-amber">
			<h2><?php esc_html_e( 'Disabled Per Page', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $coverage_summary['schema_disabled'] ); ?></p>
		</div>
	</div>

	<section class="kseo-settings-panel">
		<div class="kseo-section-heading">
			<div>
				<p class="kseo-eyebrow"><?php esc_html_e( 'Preview JSON-LD', 'kk-seo' ); ?></p>
				<h2><?php esc_html_e( 'Sample Schema Graph', 'kk-seo' ); ?></h2>
			</div>
		</div>
		<?php if ( empty( $schema_preview ) ) : ?>
			<div class="kseo-empty-state"><p><?php esc_html_e( 'No published content is available for schema preview.', 'kk-seo' ); ?></p></div>
		<?php else : ?>
			<pre class="kseo-code-block"><?php echo esc_html( wp_json_encode( $schema_preview, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ); ?></pre>
		<?php endif; ?>
	</section>
</div>
