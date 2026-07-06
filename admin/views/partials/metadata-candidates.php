<?php
/**
 * Metadata candidates partial.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<?php if ( empty( $metadata_candidates ) ) : ?>
	<div class="kseo-empty-state"><p><?php esc_html_e( 'No missing descriptions are ready for generation.', 'kk-seo' ); ?></p></div>
<?php else : ?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="kseo_apply_metadata_generation" />
		<input type="hidden" name="redirect_page" value="<?php echo esc_attr( isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : 'kk-seo-automation' ); ?>" />
		<?php wp_nonce_field( 'kseo_apply_metadata_generation' ); ?>
		<div class="kseo-queue-list">
			<?php foreach ( $metadata_candidates as $candidate ) : ?>
				<label class="kseo-queue-row">
					<input type="checkbox" name="post_ids[]" value="<?php echo esc_attr( (string) $candidate['post_id'] ); ?>" checked />
					<span>
						<strong><?php echo esc_html( $candidate['title'] ); ?></strong>
						<em><?php printf( esc_html__( 'Title: %s', 'kk-seo' ), esc_html( $candidate['seo_title'] ) ); ?></em>
						<?php if ( '' !== $candidate['preview'] ) : ?>
							<em><?php printf( esc_html__( 'Description: %s', 'kk-seo' ), esc_html( $candidate['preview'] ) ); ?></em>
						<?php endif; ?>
					</span>
					<a href="<?php echo esc_url( $candidate['edit_url'] ); ?>"><?php esc_html_e( 'Edit', 'kk-seo' ); ?></a>
				</label>
			<?php endforeach; ?>
		</div>
		<p class="kseo-actions"><?php submit_button( __( 'Apply selected descriptions', 'kk-seo' ), 'primary', 'submit', false ); ?></p>
	</form>
<?php endif; ?>
