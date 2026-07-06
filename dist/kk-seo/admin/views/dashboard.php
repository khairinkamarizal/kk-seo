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
	<h1><?php esc_html_e( 'KK-SEO', 'kk-seo' ); ?></h1>
	<p class="kseo-lede"><?php esc_html_e( 'Your SEO command center foundation now includes metadata controls, schema output, audits, and reports.', 'kk-seo' ); ?></p>

	<div class="kseo-dashboard-grid">
		<div class="kseo-card">
			<h2><?php esc_html_e( 'Pages Scanned', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $audit_summary['pages_scanned'] ); ?></p>
			<p><?php esc_html_e( 'Run the basic audit to populate page scores and issue counts.', 'kk-seo' ); ?></p>
		</div>

		<div class="kseo-card">
			<h2><?php esc_html_e( 'Critical Issues', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $audit_summary['critical'] ); ?></p>
			<p><?php esc_html_e( 'Critical checks currently cover missing titles, missing H1 tags, and multiple H1 tags.', 'kk-seo' ); ?></p>
		</div>

		<div class="kseo-card">
			<h2><?php esc_html_e( 'Plugin Mode', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( ucfirst( $settings['mode'] ) ); ?></p>
			<p><?php esc_html_e( 'Companion mode avoids duplicate SEO output when another SEO plugin is active. Standalone mode is prepared for future metadata output.', 'kk-seo' ); ?></p>
		</div>

		<div class="kseo-card">
			<h2><?php esc_html_e( 'Database', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php esc_html_e( 'Installed', 'kk-seo' ); ?></p>
			<p>
				<?php
				printf(
					/* translators: %s: database schema version. */
					esc_html__( 'Schema version %s is registered for audit, issue, redirect, 404, and internal link tables.', 'kk-seo' ),
					esc_html( get_option( 'kseo_db_version', '1.0.0' ) )
				);
				?>
			</p>
		</div>

		<div class="kseo-card">
			<h2><?php esc_html_e( 'Audit Batch Size', 'kk-seo' ); ?></h2>
			<p class="kseo-metric"><?php echo esc_html( (string) $settings['audit']['batch_size'] ); ?></p>
			<p><?php esc_html_e( 'Future scans will use this default batch size to reduce timeout risk.', 'kk-seo' ); ?></p>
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

	<p class="kseo-actions">
		<a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=kk-seo-audit' ) ); ?>">
			<?php esc_html_e( 'Open Audit', 'kk-seo' ); ?>
		</a>
		<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=kk-seo-reports' ) ); ?>">
			<?php esc_html_e( 'Open Reports', 'kk-seo' ); ?>
		</a>
		<a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=kk-seo-settings' ) ); ?>">
			<?php esc_html_e( 'Open Settings', 'kk-seo' ); ?>
		</a>
	</p>
</div>
