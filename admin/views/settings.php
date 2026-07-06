<?php
/**
 * Admin settings view.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="wrap kseo-wrap">
	<h1><?php esc_html_e( 'KK-SEO Settings', 'kk-seo' ); ?></h1>

	<form method="post" action="options.php">
		<?php settings_fields( 'kseo_settings_group' ); ?>

		<div class="kseo-settings-panel">
			<h2><?php esc_html_e( 'General', 'kk-seo' ); ?></h2>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">
						<label for="kseo-mode"><?php esc_html_e( 'Plugin Mode', 'kk-seo' ); ?></label>
					</th>
					<td>
						<select id="kseo-mode" name="kseo_settings[mode]">
							<option value="companion" <?php selected( $settings['mode'], 'companion' ); ?>>
								<?php esc_html_e( 'Companion Mode', 'kk-seo' ); ?>
							</option>
							<option value="standalone" <?php selected( $settings['mode'], 'standalone' ); ?>>
								<?php esc_html_e( 'Standalone Mode', 'kk-seo' ); ?>
							</option>
						</select>
						<p class="description"><?php esc_html_e( 'Use Companion Mode when Rank Math, Yoast, SEOPress, AIOSEO, or another SEO plugin already handles frontend SEO tags.', 'kk-seo' ); ?></p>
						<?php if ( ! empty( $seo_plugins ) ) : ?>
							<p class="description">
								<?php
								printf(
									/* translators: %s: comma-separated SEO plugin names. */
									esc_html__( 'Detected active SEO plugin: %s.', 'kk-seo' ),
									esc_html( implode( ', ', $seo_plugins ) )
								);
								?>
							</p>
						<?php endif; ?>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="kseo-batch-size"><?php esc_html_e( 'Audit Batch Size', 'kk-seo' ); ?></label>
					</th>
					<td>
						<select id="kseo-batch-size" name="kseo_settings[audit][batch_size]">
							<?php foreach ( $batch_sizes as $batch_size ) : ?>
								<option value="<?php echo esc_attr( (string) $batch_size ); ?>" <?php selected( (int) $settings['audit']['batch_size'], $batch_size ); ?>>
									<?php echo esc_html( (string) $batch_size ); ?>
								</option>
							<?php endforeach; ?>
						</select>
						<p class="description"><?php esc_html_e( 'Future audit scans will process this many pages per batch.', 'kk-seo' ); ?></p>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="kseo-agency-name"><?php esc_html_e( 'Agency Name', 'kk-seo' ); ?></label>
					</th>
					<td>
						<input
							type="text"
							id="kseo-agency-name"
							class="regular-text"
							name="kseo_settings[reporting][agency_name]"
							value="<?php echo esc_attr( $settings['reporting']['agency_name'] ); ?>"
						/>
						<p class="description"><?php esc_html_e( 'Prepared now for white-label reporting in later phases.', 'kk-seo' ); ?></p>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="kseo-report-footer"><?php esc_html_e( 'Report Footer', 'kk-seo' ); ?></label>
					</th>
					<td>
						<input
							type="text"
							id="kseo-report-footer"
							class="regular-text"
							name="kseo_settings[reporting][footer_text]"
							value="<?php echo esc_attr( $settings['reporting']['footer_text'] ); ?>"
						/>
					</td>
				</tr>
			</table>
		</div>

		<div class="kseo-settings-panel">
			<h2><?php esc_html_e( 'Meta Engine', 'kk-seo' ); ?></h2>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">
						<label for="kseo-title-separator"><?php esc_html_e( 'Title Separator', 'kk-seo' ); ?></label>
					</th>
					<td>
						<input
							type="text"
							id="kseo-title-separator"
							class="small-text"
							name="kseo_settings[meta][title_separator]"
							value="<?php echo esc_attr( $settings['meta']['title_separator'] ); ?>"
						/>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="kseo-title-template"><?php esc_html_e( 'Default Title Template', 'kk-seo' ); ?></label>
					</th>
					<td>
						<input
							type="text"
							id="kseo-title-template"
							class="large-text"
							name="kseo_settings[meta][default_title_template]"
							value="<?php echo esc_attr( $settings['meta']['default_title_template'] ); ?>"
						/>
						<p class="description"><?php esc_html_e( 'Available variables include %post_title%, %site_name%, %site_tagline%, %sep%, %post_excerpt%, %post_category%, %author_name%, %current_year%, and %parent_title%.', 'kk-seo' ); ?></p>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="kseo-description-template"><?php esc_html_e( 'Default Description Template', 'kk-seo' ); ?></label>
					</th>
					<td>
						<input
							type="text"
							id="kseo-description-template"
							class="large-text"
							name="kseo_settings[meta][default_description_template]"
							value="<?php echo esc_attr( $settings['meta']['default_description_template'] ); ?>"
						/>
					</td>
				</tr>

				<tr>
					<th scope="row"><?php esc_html_e( 'Social Tags', 'kk-seo' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="kseo_settings[meta][enable_open_graph]" value="1" <?php checked( ! empty( $settings['meta']['enable_open_graph'] ) ); ?> />
							<?php esc_html_e( 'Enable Open Graph tags', 'kk-seo' ); ?>
						</label>
						<br />
						<label>
							<input type="checkbox" name="kseo_settings[meta][enable_twitter_cards]" value="1" <?php checked( ! empty( $settings['meta']['enable_twitter_cards'] ) ); ?> />
							<?php esc_html_e( 'Enable Twitter/X Card tags', 'kk-seo' ); ?>
						</label>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="kseo-default-social-image"><?php esc_html_e( 'Default Social Image URL', 'kk-seo' ); ?></label>
					</th>
					<td>
						<input
							type="url"
							id="kseo-default-social-image"
							class="large-text"
							name="kseo_settings[meta][default_social_image]"
							value="<?php echo esc_attr( $settings['meta']['default_social_image'] ); ?>"
						/>
					</td>
				</tr>
			</table>
		</div>

		<div class="kseo-settings-panel">
			<h2><?php esc_html_e( 'Schema Engine', 'kk-seo' ); ?></h2>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Schema Output', 'kk-seo' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="kseo_settings[schema][enable_output]" value="1" <?php checked( ! empty( $settings['schema']['enable_output'] ) ); ?> />
							<?php esc_html_e( 'Enable JSON-LD schema output', 'kk-seo' ); ?>
						</label>
						<br />
						<label>
							<input type="checkbox" name="kseo_settings[schema][enable_breadcrumbs]" value="1" <?php checked( ! empty( $settings['schema']['enable_breadcrumbs'] ) ); ?> />
							<?php esc_html_e( 'Enable breadcrumb schema', 'kk-seo' ); ?>
						</label>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="kseo-org-name"><?php esc_html_e( 'Organization Name', 'kk-seo' ); ?></label>
					</th>
					<td>
						<input
							type="text"
							id="kseo-org-name"
							class="regular-text"
							name="kseo_settings[schema][organization_name]"
							value="<?php echo esc_attr( $settings['schema']['organization_name'] ); ?>"
						/>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="kseo-org-url"><?php esc_html_e( 'Organization URL', 'kk-seo' ); ?></label>
					</th>
					<td>
						<input
							type="url"
							id="kseo-org-url"
							class="regular-text"
							name="kseo_settings[schema][organization_url]"
							value="<?php echo esc_attr( $settings['schema']['organization_url'] ); ?>"
						/>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="kseo-org-logo"><?php esc_html_e( 'Organization Logo URL', 'kk-seo' ); ?></label>
					</th>
					<td>
						<input
							type="url"
							id="kseo-org-logo"
							class="large-text"
							name="kseo_settings[schema][organization_logo]"
							value="<?php echo esc_attr( $settings['schema']['organization_logo'] ); ?>"
						/>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="kseo-same-as"><?php esc_html_e( 'SameAs URLs', 'kk-seo' ); ?></label>
					</th>
					<td>
						<textarea
							id="kseo-same-as"
							class="large-text"
							rows="4"
							name="kseo_settings[schema][same_as]"
						><?php echo esc_textarea( $settings['schema']['same_as'] ); ?></textarea>
						<p class="description"><?php esc_html_e( 'Add one official profile URL per line.', 'kk-seo' ); ?></p>
					</td>
				</tr>
			</table>
		</div>

		<div class="kseo-settings-panel">
			<h2><?php esc_html_e( 'Automation', 'kk-seo' ); ?></h2>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Default Behavior', 'kk-seo' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="kseo_settings[automation][auto_description_on_save]" value="1" <?php checked( ! empty( $settings['automation']['auto_description_on_save'] ) ); ?> />
							<?php esc_html_e( 'Generate missing descriptions on save', 'kk-seo' ); ?>
						</label>
						<br />
						<label>
							<input type="checkbox" name="kseo_settings[automation][auto_fill_on_upload]" value="1" <?php checked( ! empty( $settings['automation']['auto_fill_on_upload'] ) ); ?> />
							<?php esc_html_e( 'Generate missing alt text on upload', 'kk-seo' ); ?>
						</label>
						<br />
						<label>
							<input type="checkbox" name="kseo_settings[automation][overwrite_existing_values]" value="1" <?php checked( ! empty( $settings['automation']['overwrite_existing_values'] ) ); ?> />
							<?php esc_html_e( 'Overwrite existing SEO values', 'kk-seo' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="kseo-description-max-length"><?php esc_html_e( 'Description Max Length', 'kk-seo' ); ?></label>
					</th>
					<td>
						<input
							type="number"
							id="kseo-description-max-length"
							class="small-text"
							min="80"
							max="320"
							name="kseo_settings[automation][description_max_length]"
							value="<?php echo esc_attr( (string) $settings['automation']['description_max_length'] ); ?>"
						/>
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="kseo-image-alt-template"><?php esc_html_e( 'Image Alt Template', 'kk-seo' ); ?></label>
					</th>
					<td>
						<input
							type="text"
							id="kseo-image-alt-template"
							class="large-text"
							name="kseo_settings[automation][image_alt_template]"
							value="<?php echo esc_attr( $settings['automation']['image_alt_template'] ); ?>"
						/>
						<p class="description"><?php esc_html_e( 'Use %post_title% for parent page context.', 'kk-seo' ); ?></p>
					</td>
				</tr>
			</table>
		</div>

		<div class="kseo-settings-panel">
			<h2><?php esc_html_e( 'Sitemap And Robots.txt', 'kk-seo' ); ?></h2>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Enabled Post Types', 'kk-seo' ); ?></th>
					<td>
						<?php foreach ( $post_types as $post_type ) : ?>
							<?php $post_type_object = get_post_type_object( $post_type ); ?>
							<label>
								<input
									type="checkbox"
									name="kseo_settings[sitemap][enabled_post_types][]"
									value="<?php echo esc_attr( $post_type ); ?>"
									<?php checked( empty( $settings['sitemap']['enabled_post_types'] ) || in_array( $post_type, $settings['sitemap']['enabled_post_types'], true ) ); ?>
								/>
								<?php echo esc_html( $post_type_object ? $post_type_object->labels->name : $post_type ); ?>
							</label>
							<br />
						<?php endforeach; ?>
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="kseo-robots-disallow"><?php esc_html_e( 'Robots Disallow Paths', 'kk-seo' ); ?></label>
					</th>
					<td>
						<textarea
							id="kseo-robots-disallow"
							class="large-text"
							rows="4"
							name="kseo_settings[sitemap][robots_disallow]"
						><?php echo esc_textarea( $settings['sitemap']['robots_disallow'] ); ?></textarea>
						<p class="description"><?php esc_html_e( 'Add one path per line. KK-SEO adds the sitemap reference automatically.', 'kk-seo' ); ?></p>
					</td>
				</tr>
			</table>
		</div>

		<div class="kseo-settings-panel">
			<h2><?php esc_html_e( 'llms.txt', 'kk-seo' ); ?></h2>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">
						<label for="kseo-llms-summary"><?php esc_html_e( 'Site Summary', 'kk-seo' ); ?></label>
					</th>
					<td>
						<textarea
							id="kseo-llms-summary"
							class="large-text"
							rows="3"
							name="kseo_settings[llms][site_summary]"
						><?php echo esc_textarea( $settings['llms']['site_summary'] ); ?></textarea>
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="kseo-llms-pages"><?php esc_html_e( 'Important Page IDs', 'kk-seo' ); ?></label>
					</th>
					<td>
						<input
							type="text"
							id="kseo-llms-pages"
							class="regular-text"
							name="kseo_settings[llms][important_pages]"
							value="<?php echo esc_attr( $settings['llms']['important_pages'] ); ?>"
						/>
						<p class="description"><?php esc_html_e( 'Comma-separated page IDs. Leave empty to auto-select published pages.', 'kk-seo' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="kseo-llms-policy"><?php esc_html_e( 'AI Crawler Policy', 'kk-seo' ); ?></label>
					</th>
					<td>
						<textarea
							id="kseo-llms-policy"
							class="large-text"
							rows="3"
							name="kseo_settings[llms][crawler_policy]"
						><?php echo esc_textarea( $settings['llms']['crawler_policy'] ); ?></textarea>
					</td>
				</tr>
			</table>
		</div>

		<div class="kseo-settings-panel">
			<h2><?php esc_html_e( 'Modules', 'kk-seo' ); ?></h2>
			<p><?php esc_html_e( 'Enable only the features this site needs. Disabled modules remain dormant.', 'kk-seo' ); ?></p>

			<div class="kseo-toggle-grid">
				<?php foreach ( $modules as $module_key => $module_label ) : ?>
					<label class="kseo-toggle">
						<input
							type="checkbox"
							name="kseo_settings[modules][<?php echo esc_attr( $module_key ); ?>]"
							value="1"
							<?php checked( ! empty( $settings['modules'][ $module_key ] ) ); ?>
						/>
						<span><?php echo esc_html( $module_label ); ?></span>
					</label>
				<?php endforeach; ?>
			</div>
		</div>

		<?php submit_button( __( 'Save Settings', 'kk-seo' ) ); ?>
	</form>
</div>
