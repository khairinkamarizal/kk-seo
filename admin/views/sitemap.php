<?php
/**
 * Sitemap management view.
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
			<p class="kseo-eyebrow"><?php esc_html_e( 'XML Sitemap', 'kk-seo' ); ?></p>
			<h1><?php esc_html_e( 'Sitemap', 'kk-seo' ); ?></h1>
			<p class="kseo-lede"><?php esc_html_e( 'Generate a sitemap index, post type sitemaps, and robots.txt sitemap references while excluding noindex content.', 'kk-seo' ); ?></p>
			<div class="kseo-hero-actions">
				<a class="button button-primary" href="<?php echo esc_url( $sitemap_status['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open sitemap', 'kk-seo' ); ?></a>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="kseo_refresh_sitemap" />
					<?php wp_nonce_field( 'kseo_refresh_sitemap' ); ?>
					<?php submit_button( __( 'Refresh sitemap', 'kk-seo' ), 'secondary', 'submit', false ); ?>
				</form>
			</div>
		</div>
		<div class="kseo-score-badge">
			<span><?php esc_html_e( 'Excluded', 'kk-seo' ); ?></span>
			<strong><?php echo esc_html( (string) $coverage_summary['sitemap_excluded'] ); ?></strong>
			<em><?php esc_html_e( 'noindex', 'kk-seo' ); ?></em>
		</div>
	</div>

	<?php if ( 'sitemap_refreshed' === $notice ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Sitemap cache and rewrite rules refreshed.', 'kk-seo' ); ?></p></div>
	<?php endif; ?>

	<div class="kseo-dashboard-grid kseo-stat-grid">
		<div class="kseo-card kseo-card-jade">
			<h2><?php esc_html_e( 'Sitemap Status', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo ! empty( $sitemap_status['enabled'] ) ? esc_html__( 'On', 'kk-seo' ) : esc_html__( 'Off', 'kk-seo' ); ?></p>
		</div>
		<div class="kseo-card kseo-card-blue">
			<h2><?php esc_html_e( 'Sitemap URL', 'kk-seo' ); ?></h2>
			<p><a href="<?php echo esc_url( $sitemap_status['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $sitemap_status['url'] ); ?></a></p>
		</div>
		<div class="kseo-card kseo-card-amber">
			<h2><?php esc_html_e( 'Robots Disallow Rules', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) count( array_filter( preg_split( '/\r\n|\r|\n/', (string) $settings['sitemap']['robots_disallow'] ) ) ) ); ?></p>
		</div>
	</div>
</div>
