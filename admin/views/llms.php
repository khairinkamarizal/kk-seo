<?php
/**
 * llms.txt management view.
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
			<p class="kseo-eyebrow"><?php esc_html_e( 'AI Visibility', 'kk-seo' ); ?></p>
			<h1><?php esc_html_e( 'llms.txt', 'kk-seo' ); ?></h1>
			<p class="kseo-lede"><?php esc_html_e( 'Publish a machine-readable site summary, crawler policy, and important page list for AI systems.', 'kk-seo' ); ?></p>
			<div class="kseo-hero-actions">
				<a class="button button-primary" href="<?php echo esc_url( $llms_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open llms.txt', 'kk-seo' ); ?></a>
				<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=kk-seo-settings' ) ); ?>"><?php esc_html_e( 'Edit llms settings', 'kk-seo' ); ?></a>
			</div>
		</div>
		<div class="kseo-score-badge">
			<span><?php esc_html_e( 'Module', 'kk-seo' ); ?></span>
			<strong><?php echo ! empty( $settings['modules']['llm'] ) ? esc_html__( 'On', 'kk-seo' ) : esc_html__( 'Off', 'kk-seo' ); ?></strong>
			<em><?php esc_html_e( 'AI file', 'kk-seo' ); ?></em>
		</div>
	</div>

	<section class="kseo-settings-panel">
		<div class="kseo-section-heading">
			<div>
				<p class="kseo-eyebrow"><?php esc_html_e( 'Preview', 'kk-seo' ); ?></p>
				<h2><?php esc_html_e( 'Current llms.txt Inputs', 'kk-seo' ); ?></h2>
			</div>
		</div>
		<div class="kseo-readout-grid">
			<div>
				<strong><?php esc_html_e( 'Site Summary', 'kk-seo' ); ?></strong>
				<p><?php echo esc_html( $settings['llms']['site_summary'] ); ?></p>
			</div>
			<div>
				<strong><?php esc_html_e( 'Crawler Policy', 'kk-seo' ); ?></strong>
				<p><?php echo esc_html( $settings['llms']['crawler_policy'] ); ?></p>
			</div>
			<div>
				<strong><?php esc_html_e( 'Important Page IDs', 'kk-seo' ); ?></strong>
				<p><?php echo '' !== $settings['llms']['important_pages'] ? esc_html( $settings['llms']['important_pages'] ) : esc_html__( 'Auto-selected from published pages', 'kk-seo' ); ?></p>
			</div>
		</div>
	</section>
</div>
