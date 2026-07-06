<?php
/**
 * Automation console view.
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
			<h1><?php esc_html_e( 'Automation', 'kk-seo' ); ?></h1>
			<p class="kseo-lede"><?php esc_html_e( 'Generate missing metadata, image alt text, social fields, schema coverage, sitemap files, robots rules, and llms.txt from one operational queue.', 'kk-seo' ); ?></p>
			<div class="kseo-hero-actions">
				<a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=kk-seo-metadata' ) ); ?>"><?php esc_html_e( 'Generate missing descriptions', 'kk-seo' ); ?></a>
				<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=kk-seo-images' ) ); ?>"><?php esc_html_e( 'Generate image alt text', 'kk-seo' ); ?></a>
				<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=kk-seo-schema' ) ); ?>"><?php esc_html_e( 'Preview schema', 'kk-seo' ); ?></a>
			</div>
		</div>
		<div class="kseo-score-badge">
			<span><?php esc_html_e( 'Pending Review', 'kk-seo' ); ?></span>
			<strong><?php echo esc_html( (string) $coverage_summary['pages_needing_review'] ); ?></strong>
			<em><?php esc_html_e( 'fields', 'kk-seo' ); ?></em>
		</div>
	</div>

	<?php if ( 'metadata_applied' === $notice ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php printf( esc_html__( '%d metadata records generated.', 'kk-seo' ), esc_html( (string) $count ) ); ?></p></div>
	<?php elseif ( 'image_alt_applied' === $notice ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php printf( esc_html__( '%d image alt records generated.', 'kk-seo' ), esc_html( (string) $count ) ); ?></p></div>
	<?php endif; ?>

	<div class="kseo-dashboard-grid kseo-stat-grid">
		<div class="kseo-card kseo-card-blue">
			<h2><?php esc_html_e( 'Metadata Coverage', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $coverage_summary['metadata_coverage'] ); ?>%</p>
			<p><?php esc_html_e( 'Published content with descriptions present.', 'kk-seo' ); ?></p>
		</div>
		<div class="kseo-card kseo-card-jade">
			<h2><?php esc_html_e( 'Schema Coverage', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $coverage_summary['schema_coverage'] ); ?>%</p>
			<p><?php esc_html_e( 'Published content eligible for JSON-LD output.', 'kk-seo' ); ?></p>
		</div>
		<div class="kseo-card kseo-card-amber">
			<h2><?php esc_html_e( 'Image Alt Coverage Gap', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $coverage_summary['missing_image_alt'] ); ?></p>
			<p><?php esc_html_e( 'Media library images missing alt text.', 'kk-seo' ); ?></p>
		</div>
		<div class="kseo-card kseo-card-ink">
			<h2><?php esc_html_e( 'Generated This Week', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $coverage_summary['generated_this_week'] ); ?></p>
			<p><?php esc_html_e( 'Automation updates applied in the last seven days.', 'kk-seo' ); ?></p>
		</div>
	</div>

	<div class="kseo-console-grid">
		<section class="kseo-settings-panel">
			<div class="kseo-section-heading">
				<div>
					<p class="kseo-eyebrow"><?php esc_html_e( 'Generate Missing SEO', 'kk-seo' ); ?></p>
					<h2><?php esc_html_e( 'Metadata Queue', 'kk-seo' ); ?></h2>
				</div>
				<span><?php echo esc_html( (string) count( $metadata_candidates ) ); ?> <?php esc_html_e( 'ready', 'kk-seo' ); ?></span>
			</div>
			<?php require KSEO_PLUGIN_DIR . 'admin/views/partials/metadata-candidates.php'; ?>
		</section>

		<section class="kseo-settings-panel">
			<div class="kseo-section-heading">
				<div>
					<p class="kseo-eyebrow"><?php esc_html_e( 'Apply Selected Changes', 'kk-seo' ); ?></p>
					<h2><?php esc_html_e( 'Image Alt Queue', 'kk-seo' ); ?></h2>
				</div>
				<span><?php echo esc_html( (string) count( $image_candidates ) ); ?> <?php esc_html_e( 'ready', 'kk-seo' ); ?></span>
			</div>
			<?php require KSEO_PLUGIN_DIR . 'admin/views/partials/image-candidates.php'; ?>
		</section>
	</div>

	<section class="kseo-settings-panel">
		<div class="kseo-section-heading">
			<div>
				<p class="kseo-eyebrow"><?php esc_html_e( 'Recently Generated', 'kk-seo' ); ?></p>
				<h2><?php esc_html_e( 'Automation Activity', 'kk-seo' ); ?></h2>
			</div>
		</div>
		<?php if ( empty( $recent_generated ) ) : ?>
			<div class="kseo-empty-state"><p><?php esc_html_e( 'No generated changes have been applied yet.', 'kk-seo' ); ?></p></div>
		<?php else : ?>
			<table class="widefat striped kseo-audit-table">
				<thead><tr><th><?php esc_html_e( 'Type', 'kk-seo' ); ?></th><th><?php esc_html_e( 'Count', 'kk-seo' ); ?></th><th><?php esc_html_e( 'Time', 'kk-seo' ); ?></th></tr></thead>
				<tbody>
					<?php foreach ( $recent_generated as $entry ) : ?>
						<tr>
							<td><?php echo esc_html( str_replace( '_', ' ', ucfirst( $entry['type'] ) ) ); ?></td>
							<td><?php echo esc_html( (string) $entry['count'] ); ?></td>
							<td><?php echo esc_html( $entry['timestamp'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
	</section>
</div>
