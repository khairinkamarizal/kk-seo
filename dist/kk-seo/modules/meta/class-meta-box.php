<?php
/**
 * Page-level SEO meta box.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds and saves the SEO editor meta box.
 */
class KSEO_Meta_Box {

	/**
	 * Registers admin hooks.
	 *
	 * @return void
	 */
	public function run() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'save_post', array( $this, 'save' ), 10, 2 );
	}

	/**
	 * Adds the meta box to public post types.
	 *
	 * @return void
	 */
	public function add_meta_box() {
		if ( ! KSEO_Helpers::is_module_enabled( 'meta' ) ) {
			return;
		}

		foreach ( KSEO_Meta_Manager::get_supported_post_types() as $post_type ) {
			add_meta_box(
				'kseo-meta-box',
				__( 'KK-SEO', 'kk-seo' ),
				array( $this, 'render' ),
				$post_type,
				'normal',
				'high'
			);
		}
	}

	/**
	 * Renders the SEO fields.
	 *
	 * @param WP_Post $post Post object.
	 * @return void
	 */
	public function render( $post ) {
		$values  = KSEO_Meta_Manager::get_post_values( $post->ID );
		$plugins = KSEO_Helpers::get_active_seo_plugins();

		wp_nonce_field( 'kseo_save_meta', 'kseo_meta_nonce' );
		?>
		<div class="kseo-meta-box">
			<?php if ( ! empty( $plugins ) ) : ?>
				<p class="description">
					<?php
					printf(
						/* translators: %s: comma-separated SEO plugin names. */
						esc_html__( 'Companion mode detected: %s. KK-SEO will not output duplicate frontend tags unless override is enabled for this page.', 'kk-seo' ),
						esc_html( implode( ', ', $plugins ) )
					);
					?>
				</p>
			<?php endif; ?>

			<p>
				<label for="kseo-title"><strong><?php esc_html_e( 'SEO Title', 'kk-seo' ); ?></strong></label>
				<input type="text" id="kseo-title" class="widefat" name="kseo_meta[title]" value="<?php echo esc_attr( $values['title'] ); ?>" />
			</p>

			<p>
				<label for="kseo-description"><strong><?php esc_html_e( 'SEO Description', 'kk-seo' ); ?></strong></label>
				<textarea id="kseo-description" class="widefat" rows="3" name="kseo_meta[description]"><?php echo esc_textarea( $values['description'] ); ?></textarea>
			</p>

			<p>
				<label for="kseo-canonical"><strong><?php esc_html_e( 'Canonical URL', 'kk-seo' ); ?></strong></label>
				<input type="url" id="kseo-canonical" class="widefat" name="kseo_meta[canonical]" value="<?php echo esc_attr( $values['canonical'] ); ?>" placeholder="<?php echo esc_attr( get_permalink( $post ) ); ?>" />
			</p>

			<p>
				<label for="kseo-robots"><strong><?php esc_html_e( 'Robots', 'kk-seo' ); ?></strong></label>
				<select id="kseo-robots" name="kseo_meta[robots]">
					<option value="index" <?php selected( $values['robots'], 'index' ); ?>><?php esc_html_e( 'Index', 'kk-seo' ); ?></option>
					<option value="noindex" <?php selected( $values['robots'], 'noindex' ); ?>><?php esc_html_e( 'Noindex', 'kk-seo' ); ?></option>
				</select>
			</p>

			<hr />

			<p>
				<label for="kseo-og-title"><strong><?php esc_html_e( 'Open Graph Title', 'kk-seo' ); ?></strong></label>
				<input type="text" id="kseo-og-title" class="widefat" name="kseo_meta[og_title]" value="<?php echo esc_attr( $values['og_title'] ); ?>" />
			</p>

			<p>
				<label for="kseo-og-description"><strong><?php esc_html_e( 'Open Graph Description', 'kk-seo' ); ?></strong></label>
				<textarea id="kseo-og-description" class="widefat" rows="2" name="kseo_meta[og_description]"><?php echo esc_textarea( $values['og_description'] ); ?></textarea>
			</p>

			<p>
				<label for="kseo-og-image"><strong><?php esc_html_e( 'Open Graph Image URL', 'kk-seo' ); ?></strong></label>
				<input type="url" id="kseo-og-image" class="widefat" name="kseo_meta[og_image]" value="<?php echo esc_attr( $values['og_image'] ); ?>" />
			</p>

			<p>
				<label for="kseo-twitter-title"><strong><?php esc_html_e( 'Twitter/X Title', 'kk-seo' ); ?></strong></label>
				<input type="text" id="kseo-twitter-title" class="widefat" name="kseo_meta[twitter_title]" value="<?php echo esc_attr( $values['twitter_title'] ); ?>" />
			</p>

			<p>
				<label for="kseo-twitter-description"><strong><?php esc_html_e( 'Twitter/X Description', 'kk-seo' ); ?></strong></label>
				<textarea id="kseo-twitter-description" class="widefat" rows="2" name="kseo_meta[twitter_description]"><?php echo esc_textarea( $values['twitter_description'] ); ?></textarea>
			</p>

			<p>
				<label>
					<input type="checkbox" name="kseo_meta[override_output]" value="1" <?php checked( ! empty( $values['override_output'] ) ); ?> />
					<?php esc_html_e( 'Allow KK-SEO frontend output for this page even in Companion Mode.', 'kk-seo' ); ?>
				</label>
			</p>

			<p>
				<label>
					<input type="checkbox" name="kseo_meta[disable_schema]" value="1" <?php checked( ! empty( $values['disable_schema'] ) ); ?> />
					<?php esc_html_e( 'Disable KK-SEO schema output for this page.', 'kk-seo' ); ?>
				</label>
			</p>

			<?php if ( class_exists( 'KSEO_Schema_Manager' ) && KSEO_Helpers::is_module_enabled( 'schema' ) ) : ?>
				<details class="kseo-schema-preview">
					<summary><?php esc_html_e( 'Schema Preview', 'kk-seo' ); ?></summary>
					<pre><?php echo esc_html( wp_json_encode( KSEO_Schema_Manager::build_graph( $post->ID ), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ); ?></pre>
				</details>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Saves the SEO meta box.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post Post object.
	 * @return void
	 */
	public function save( $post_id, $post ) {
		if ( ! isset( $_POST['kseo_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kseo_meta_nonce'] ) ), 'kseo_save_meta' ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
			return;
		}

		if ( ! in_array( $post->post_type, KSEO_Meta_Manager::get_supported_post_types(), true ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$input = isset( $_POST['kseo_meta'] ) && is_array( $_POST['kseo_meta'] ) ? $_POST['kseo_meta'] : array();

		KSEO_Meta_Manager::save_post_values( $post_id, $input );
	}
}
