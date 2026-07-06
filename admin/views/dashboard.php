<?php
/**
 * Admin dashboard view.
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
			<p class="kseo-eyebrow"><?php esc_html_e( 'SEO Automation Console', 'kk-seo' ); ?></p>
			<h1><?php esc_html_e( 'KK-SEO', 'kk-seo' ); ?></h1>
			<p class="kseo-lede"><?php esc_html_e( 'Standalone SEO automation for metadata, schema, Open Graph, Twitter/X tags, image alt text, XML sitemaps, robots.txt, and llms.txt.', 'kk-seo' ); ?></p>
			<div class="kseo-hero-actions">
				<a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=kk-seo-automation' ) ); ?>"><?php esc_html_e( 'Open Automation', 'kk-seo' ); ?></a>
				<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=kk-seo-audit' ) ); ?>"><?php esc_html_e( 'Coverage checks', 'kk-seo' ); ?></a>
				<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=kk-seo-sitemap' ) ); ?>"><?php esc_html_e( 'Sitemap status', 'kk-seo' ); ?></a>
			</div>
		</div>
		<div class="kseo-score-badge">
			<span><?php esc_html_e( 'Automation Status', 'kk-seo' ); ?></span>
			<strong><?php echo esc_html( ucfirst( $settings['mode'] ) ); ?></strong>
			<em><?php esc_html_e( 'mode', 'kk-seo' ); ?></em>
		</div>
	</div>

	<div class="kseo-dashboard-grid kseo-stat-grid">
		<div class="kseo-card kseo-card-blue">
			<h2><?php esc_html_e( 'Metadata Coverage', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $coverage_summary['metadata_coverage'] ); ?>%</p>
			<p><?php printf( esc_html__( '%d descriptions missing.', 'kk-seo' ), esc_html( (string) $coverage_summary['missing_descriptions'] ) ); ?></p>
		</div>
		<div class="kseo-card kseo-card-jade">
			<h2><?php esc_html_e( 'Schema Coverage', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $coverage_summary['schema_coverage'] ); ?>%</p>
			<p><?php printf( esc_html__( '%d pages have schema disabled.', 'kk-seo' ), esc_html( (string) $coverage_summary['schema_disabled'] ) ); ?></p>
		</div>
		<div class="kseo-card kseo-card-amber">
			<h2><?php esc_html_e( 'Image Alt Coverage', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $coverage_summary['missing_image_alt'] ); ?></p>
			<p><?php esc_html_e( 'Images missing alt text.', 'kk-seo' ); ?></p>
		</div>
		<div class="kseo-card kseo-card-coral">
			<h2><?php esc_html_e( 'Pages Needing Review', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $coverage_summary['pages_needing_review'] ); ?></p>
			<p><?php esc_html_e( 'Coverage gaps detected across metadata, images, and schema.', 'kk-seo' ); ?></p>
		</div>
		<div class="kseo-card kseo-card-sky">
			<h2><?php esc_html_e( 'Sitemap Status', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo ! empty( $sitemap_status['enabled'] ) ? esc_html__( 'On', 'kk-seo' ) : esc_html__( 'Off', 'kk-seo' ); ?></p>
			<p><a href="<?php echo esc_url( $sitemap_status['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open sitemap index', 'kk-seo' ); ?></a></p>
		</div>
		<div class="kseo-card kseo-card-ink">
			<h2><?php esc_html_e( 'llms.txt Status', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo ! empty( $settings['modules']['llm'] ) ? esc_html__( 'On', 'kk-seo' ) : esc_html__( 'Off', 'kk-seo' ); ?></p>
			<p><a href="<?php echo esc_url( home_url( '/llms.txt' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open llms.txt', 'kk-seo' ); ?></a></p>
		</div>
		<div class="kseo-card kseo-card-blue">
			<h2><?php esc_html_e( 'Generated This Week', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $coverage_summary['generated_this_week'] ); ?></p>
			<p><?php esc_html_e( 'Automation fields applied recently.', 'kk-seo' ); ?></p>
		</div>
		<div class="kseo-card kseo-card-jade">
			<h2><?php esc_html_e( 'Coverage Checks', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $audit_summary['pages_scanned'] ); ?></p>
			<p><?php esc_html_e( 'Pages scanned by the quality checker.', 'kk-seo' ); ?></p>
		</div>
	</div>

	<div class="kseo-settings-panel">
		<div class="kseo-section-heading">
			<div>
				<p class="kseo-eyebrow"><?php esc_html_e( 'Primary Controls', 'kk-seo' ); ?></p>
				<h2><?php esc_html_e( 'Automation Workflow', 'kk-seo' ); ?></h2>
			</div>
		</div>
		<div class="kseo-action-grid">
			<a class="kseo-action-tile" href="<?php echo esc_url( admin_url( 'admin.php?page=kk-seo-metadata' ) ); ?>"><strong><?php esc_html_e( 'Generate missing descriptions', 'kk-seo' ); ?></strong><span><?php esc_html_e( 'Preview and apply metadata in bulk.', 'kk-seo' ); ?></span></a>
			<a class="kseo-action-tile" href="<?php echo esc_url( admin_url( 'admin.php?page=kk-seo-images' ) ); ?>"><strong><?php esc_html_e( 'Generate image alt text', 'kk-seo' ); ?></strong><span><?php esc_html_e( 'Fill Media Library alt gaps.', 'kk-seo' ); ?></span></a>
			<a class="kseo-action-tile" href="<?php echo esc_url( admin_url( 'admin.php?page=kk-seo-schema' ) ); ?>"><strong><?php esc_html_e( 'Generate schema', 'kk-seo' ); ?></strong><span><?php esc_html_e( 'Preview JSON-LD coverage.', 'kk-seo' ); ?></span></a>
			<a class="kseo-action-tile" href="<?php echo esc_url( admin_url( 'admin.php?page=kk-seo-sitemap' ) ); ?>"><strong><?php esc_html_e( 'Refresh sitemap', 'kk-seo' ); ?></strong><span><?php esc_html_e( 'Review XML and robots.txt integration.', 'kk-seo' ); ?></span></a>
			<a class="kseo-action-tile" href="<?php echo esc_url( admin_url( 'admin.php?page=kk-seo-llms' ) ); ?>"><strong><?php esc_html_e( 'Update llms.txt', 'kk-seo' ); ?></strong><span><?php esc_html_e( 'Control AI visibility metadata.', 'kk-seo' ); ?></span></a>
			<a class="kseo-action-tile" href="<?php echo esc_url( admin_url( 'admin.php?page=kk-seo-audit' ) ); ?>"><strong><?php esc_html_e( 'Run coverage checks', 'kk-seo' ); ?></strong><span><?php esc_html_e( 'Find fields needing review.', 'kk-seo' ); ?></span></a>
		</div>
	</div>

	<h2><?php esc_html_e( 'Module Status', 'kk-seo' ); ?></h2>
	<div class="kseo-module-grid">
		<?php foreach ( $modules as $module_key => $module_label ) : ?>
			<div class="kseo-module">
				<span><?php echo esc_html( $module_label ); ?></span>
				<strong class="<?php echo ! empty( $settings['modules'][ $module_key ] ) ? 'is-enabled' : 'is-disabled'; ?>">
					<?php echo ! empty( $settings['modules'][ $module_key ] ) ? esc_html__( 'Enabled', 'kk-seo' ) : esc_html__( 'Disabled', 'kk-seo' ); ?>
				</strong>
			</div>
		<?php endforeach; ?>
	</div>
</div>
