<?php
/**
 * Image SEO automation view.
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
			<p class="kseo-eyebrow"><?php esc_html_e( 'Image SEO Automation', 'kk-seo' ); ?></p>
			<h1><?php esc_html_e( 'Images', 'kk-seo' ); ?></h1>
			<p class="kseo-lede"><?php esc_html_e( 'Scan the Media Library for missing alt text and generate context-aware suggestions from attachment titles, parent pages, and filenames.', 'kk-seo' ); ?></p>
		</div>
		<div class="kseo-score-badge">
			<span><?php esc_html_e( 'Missing Alt', 'kk-seo' ); ?></span>
			<strong><?php echo esc_html( (string) $coverage_summary['missing_image_alt'] ); ?></strong>
			<em><?php esc_html_e( 'images', 'kk-seo' ); ?></em>
		</div>
	</div>

	<?php if ( 'image_alt_applied' === $notice ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php printf( esc_html__( '%d image alt records generated.', 'kk-seo' ), esc_html( (string) $count ) ); ?></p></div>
	<?php endif; ?>

	<section class="kseo-settings-panel">
		<div class="kseo-section-heading">
			<div>
				<p class="kseo-eyebrow"><?php esc_html_e( 'Preview Changes', 'kk-seo' ); ?></p>
				<h2><?php esc_html_e( 'Generated Alt Text', 'kk-seo' ); ?></h2>
			</div>
			<span><?php echo esc_html( (string) count( $image_candidates ) ); ?> <?php esc_html_e( 'pending', 'kk-seo' ); ?></span>
		</div>
		<?php require KSEO_PLUGIN_DIR . 'admin/views/partials/image-candidates.php'; ?>
	</section>
</div>
