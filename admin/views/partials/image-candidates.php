<?php
/**
 * Image alt candidates partial.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<?php if ( empty( $image_candidates ) ) : ?>
	<div class="kseo-empty-state"><p><?php esc_html_e( 'No media library images are missing alt text.', 'kk-seo' ); ?></p></div>
<?php else : ?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="kseo_apply_image_alt_generation" />
		<input type="hidden" name="redirect_page" value="<?php echo esc_attr( isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : 'kk-seo-automation' ); ?>" />
		<?php wp_nonce_field( 'kseo_apply_image_alt_generation' ); ?>
		<div class="kseo-queue-list">
			<?php foreach ( $image_candidates as $candidate ) : ?>
				<label class="kseo-queue-row kseo-image-row">
					<input type="checkbox" name="attachment_ids[]" value="<?php echo esc_attr( (string) $candidate['attachment_id'] ); ?>" checked />
					<?php if ( ! empty( $candidate['thumb'] ) ) : ?>
						<img src="<?php echo esc_url( $candidate['thumb'] ); ?>" alt="" />
					<?php endif; ?>
					<span>
						<strong><?php echo esc_html( $candidate['title'] ); ?></strong>
						<em><?php echo esc_html( $candidate['preview'] ); ?></em>
					</span>
					<a href="<?php echo esc_url( $candidate['edit_url'] ); ?>"><?php esc_html_e( 'Edit', 'kk-seo' ); ?></a>
				</label>
			<?php endforeach; ?>
		</div>
		<p class="kseo-actions"><?php submit_button( __( 'Apply selected alt text', 'kk-seo' ), 'primary', 'submit', false ); ?></p>
	</form>
<?php endif; ?>
