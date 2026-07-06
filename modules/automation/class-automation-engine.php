<?php
/**
 * Automation engine for metadata, image alt text, and coverage summaries.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Builds automation queues and applies generated SEO values.
 */
class KSEO_Automation_Engine {

	const GENERATED_LOG_OPTION = 'kseo_generated_log';

	/**
	 * Gets automation coverage metrics for the console.
	 *
	 * @return array<string,int|string>
	 */
	public static function get_coverage_summary() {
		$post_ids          = self::get_content_post_ids();
		$total_posts       = count( $post_ids );
		$missing_titles    = 0;
		$missing_desc      = 0;
		$schema_disabled   = 0;
		$noindex_count     = 0;
		$review_candidates = 0;

		foreach ( $post_ids as $post_id ) {
			$values = KSEO_Meta_Manager::get_post_values( $post_id );

			if ( '' === trim( $values['title'] ) ) {
				$missing_titles++;
			}

			if ( '' === trim( $values['description'] ) ) {
				$missing_desc++;
			}

			if ( ! empty( $values['disable_schema'] ) ) {
				$schema_disabled++;
			}

			if ( 'noindex' === $values['robots'] ) {
				$noindex_count++;
			}
		}

		$missing_alt       = self::count_missing_image_alt();
		$review_candidates = $missing_titles + $missing_desc + $missing_alt + $schema_disabled;
		$metadata_ready    = $total_posts > 0 ? (int) round( ( ( $total_posts - $missing_desc ) / $total_posts ) * 100 ) : 100;
		$schema_ready      = $total_posts > 0 ? (int) round( ( ( $total_posts - $schema_disabled ) / $total_posts ) * 100 ) : 100;

		return array(
			'total_content'       => $total_posts,
			'metadata_coverage'   => $metadata_ready,
			'schema_coverage'     => $schema_ready,
			'missing_titles'      => $missing_titles,
			'missing_descriptions'=> $missing_desc,
			'missing_image_alt'   => $missing_alt,
			'schema_disabled'     => $schema_disabled,
			'sitemap_excluded'    => $noindex_count,
			'pages_needing_review'=> $review_candidates,
			'generated_this_week' => self::get_generated_this_week_count(),
		);
	}

	/**
	 * Gets posts that can receive generated metadata.
	 *
	 * @param int $limit Maximum candidates.
	 * @return array<int,array<string,mixed>>
	 */
	public static function get_metadata_candidates( $limit = 25 ) {
		$candidates = array();
		$limit      = max( 1, absint( $limit ) );

		foreach ( self::get_content_post_ids() as $post_id ) {
			$values = KSEO_Meta_Manager::get_post_values( $post_id );

			if ( '' !== trim( $values['title'] ) && '' !== trim( $values['description'] ) ) {
				continue;
			}

			$generated = KSEO_Meta_Manager::generate_description(
				$post_id,
				(int) KSEO_Helpers::get_settings()['automation']['description_max_length']
			);
			$generated_title = KSEO_Meta_Manager::generate_title( $post_id );

			if ( '' === $generated && '' === $generated_title ) {
				continue;
			}

			$candidates[] = array(
				'post_id'     => $post_id,
				'title'       => get_the_title( $post_id ),
				'type'        => get_post_type( $post_id ),
				'edit_url'    => get_edit_post_link( $post_id, '' ),
				'preview'     => $generated,
				'seo_title'   => $generated_title,
				'permalink'   => get_permalink( $post_id ),
			);

			if ( count( $candidates ) >= $limit ) {
				break;
			}
		}

		return $candidates;
	}

	/**
	 * Applies generated metadata for selected posts.
	 *
	 * @param array<int,int> $post_ids Selected post IDs.
	 * @return int Number of posts updated.
	 */
	public static function apply_metadata_generation( $post_ids ) {
		$settings  = KSEO_Helpers::get_settings();
		$overwrite = ! empty( $settings['automation']['overwrite_existing_values'] );
		$updated   = 0;

		foreach ( array_map( 'absint', (array) $post_ids ) as $post_id ) {
			if ( ! $post_id || ! in_array( get_post_type( $post_id ), KSEO_Meta_Manager::get_supported_post_types(), true ) ) {
				continue;
			}

			$values      = KSEO_Meta_Manager::get_post_values( $post_id );
			$title       = KSEO_Meta_Manager::generate_title( $post_id );
			$description = KSEO_Meta_Manager::generate_description( $post_id, (int) $settings['automation']['description_max_length'] );

			if ( '' === $title && '' === $description ) {
				continue;
			}

			if ( $overwrite || '' === trim( $values['title'] ) ) {
				$values['title'] = $title;
			}

			if ( '' !== $description && ( $overwrite || '' === trim( $values['description'] ) ) ) {
				$values['description'] = $description;
			}

			if ( $overwrite || '' === trim( $values['og_title'] ) ) {
				$values['og_title'] = $title;
			}

			if ( $overwrite || '' === trim( $values['og_description'] ) ) {
				$values['og_description'] = $description;
			}

			if ( $overwrite || '' === trim( $values['twitter_title'] ) ) {
				$values['twitter_title'] = $title;
			}

			if ( $overwrite || '' === trim( $values['twitter_description'] ) ) {
				$values['twitter_description'] = $description;
			}

			KSEO_Meta_Manager::save_post_values( $post_id, $values );
			$updated++;
		}

		if ( $updated > 0 ) {
			self::add_generated_log_entry( 'metadata', $updated );
		}

		return $updated;
	}

	/**
	 * Gets media items missing alt text.
	 *
	 * @param int $limit Maximum candidates.
	 * @return array<int,array<string,mixed>>
	 */
	public static function get_image_candidates( $limit = 25 ) {
		$query = new WP_Query(
			array(
				'post_type'              => 'attachment',
				'post_status'            => 'inherit',
				'post_mime_type'         => 'image',
				'posts_per_page'         => max( 1, absint( $limit ) ),
				'fields'                 => 'ids',
				'meta_query'             => array(
					'relation' => 'OR',
					array(
						'key'     => '_wp_attachment_image_alt',
						'compare' => 'NOT EXISTS',
					),
					array(
						'key'     => '_wp_attachment_image_alt',
						'value'   => '',
						'compare' => '=',
					),
				),
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);

		$candidates = array();

		foreach ( array_map( 'absint', $query->posts ) as $attachment_id ) {
			$candidates[] = array(
				'attachment_id' => $attachment_id,
				'title'         => get_the_title( $attachment_id ),
				'preview'       => self::generate_image_alt_text( $attachment_id ),
				'edit_url'      => get_edit_post_link( $attachment_id, '' ),
				'thumb'         => wp_get_attachment_image_url( $attachment_id, 'thumbnail' ),
			);
		}

		return $candidates;
	}

	/**
	 * Applies generated alt text for selected attachments.
	 *
	 * @param array<int,int> $attachment_ids Attachment IDs.
	 * @return int Number of images updated.
	 */
	public static function apply_image_alt_generation( $attachment_ids ) {
		$settings  = KSEO_Helpers::get_settings();
		$overwrite = ! empty( $settings['automation']['overwrite_existing_values'] );
		$updated   = 0;

		foreach ( array_map( 'absint', (array) $attachment_ids ) as $attachment_id ) {
			if ( ! $attachment_id || ! wp_attachment_is_image( $attachment_id ) ) {
				continue;
			}

			$current = (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
			if ( ! $overwrite && '' !== trim( $current ) ) {
				continue;
			}

			$alt = self::generate_image_alt_text( $attachment_id );
			if ( '' === $alt ) {
				continue;
			}

			update_post_meta( $attachment_id, '_wp_attachment_image_alt', $alt );
			$updated++;
		}

		if ( $updated > 0 ) {
			self::add_generated_log_entry( 'image_alt', $updated );
		}

		return $updated;
	}

	/**
	 * Generates a missing description when content is saved and automation is enabled.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post Post object.
	 * @return void
	 */
	public static function maybe_generate_description_on_save( $post_id, $post ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
			return;
		}

		if ( ! $post instanceof WP_Post || ! in_array( $post->post_type, KSEO_Meta_Manager::get_supported_post_types(), true ) ) {
			return;
		}

		$settings = KSEO_Helpers::get_settings();
		if ( empty( $settings['automation']['auto_description_on_save'] ) ) {
			return;
		}

		$values = KSEO_Meta_Manager::get_post_values( $post_id );
		if (
			empty( $settings['automation']['overwrite_existing_values'] )
			&& '' !== trim( $values['title'] )
			&& '' !== trim( $values['description'] )
		) {
			return;
		}

		$title       = KSEO_Meta_Manager::generate_title( $post_id );
		$description = KSEO_Meta_Manager::generate_description( $post_id, (int) $settings['automation']['description_max_length'] );
		if ( '' === $title && '' === $description ) {
			return;
		}

		if ( ! empty( $settings['automation']['overwrite_existing_values'] ) || '' === trim( $values['title'] ) ) {
			$values['title'] = $title;
		}

		if ( '' !== $description && ( ! empty( $settings['automation']['overwrite_existing_values'] ) || '' === trim( $values['description'] ) ) ) {
			$values['description'] = $description;
		}

		KSEO_Meta_Manager::save_post_values( $post_id, $values );
		self::add_generated_log_entry( 'metadata', 1 );
	}

	/**
	 * Generates missing alt text when an image is uploaded and automation is enabled.
	 *
	 * @param int $attachment_id Attachment ID.
	 * @return void
	 */
	public static function maybe_generate_alt_on_upload( $attachment_id ) {
		$settings = KSEO_Helpers::get_settings();
		if ( empty( $settings['automation']['auto_fill_on_upload'] ) || ! wp_attachment_is_image( $attachment_id ) ) {
			return;
		}

		$current = (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
		if ( empty( $settings['automation']['overwrite_existing_values'] ) && '' !== trim( $current ) ) {
			return;
		}

		$alt = self::generate_image_alt_text( $attachment_id );
		if ( '' === $alt ) {
			return;
		}

		update_post_meta( $attachment_id, '_wp_attachment_image_alt', $alt );
		self::add_generated_log_entry( 'image_alt', 1 );
	}

	/**
	 * Generates a practical alt text suggestion for an image.
	 *
	 * @param int $attachment_id Attachment ID.
	 * @return string
	 */
	public static function generate_image_alt_text( $attachment_id ) {
		$attachment = get_post( $attachment_id );
		if ( ! $attachment ) {
			return '';
		}

		$title = trim( wp_strip_all_tags( $attachment->post_title ) );
		if ( '' !== $title && ! preg_match( '/^(img|image|photo|screenshot|untitled)[-_ ]?\d*$/i', $title ) ) {
			return self::normalize_alt_text( $title );
		}

		if ( $attachment->post_parent ) {
			$parent_title = get_the_title( $attachment->post_parent );
			if ( '' !== $parent_title ) {
				return self::normalize_alt_text(
					str_replace( '%post_title%', $parent_title, KSEO_Helpers::get_settings()['automation']['image_alt_template'] )
				);
			}
		}

		$file = get_attached_file( $attachment_id );
		$name = $file ? pathinfo( $file, PATHINFO_FILENAME ) : '';
		$name = preg_replace( '/[-_]+/', ' ', (string) $name );
		$name = preg_replace( '/\b\d{2,}\b/', '', (string) $name );

		return self::normalize_alt_text( (string) $name );
	}

	/**
	 * Gets recent generated activity.
	 *
	 * @param int $limit Maximum entries.
	 * @return array<int,array<string,mixed>>
	 */
	public static function get_recent_generated( $limit = 8 ) {
		$log = get_option( self::GENERATED_LOG_OPTION, array() );
		$log = is_array( $log ) ? $log : array();

		return array_slice( array_reverse( $log ), 0, max( 1, absint( $limit ) ) );
	}

	/**
	 * Gets a count of generated fields in the past week.
	 *
	 * @return int
	 */
	public static function get_generated_this_week_count() {
		$log       = get_option( self::GENERATED_LOG_OPTION, array() );
		$log       = is_array( $log ) ? $log : array();
		$threshold = time() - WEEK_IN_SECONDS;
		$count     = 0;

		foreach ( $log as $entry ) {
			$timestamp = isset( $entry['timestamp'] ) ? strtotime( (string) $entry['timestamp'] ) : 0;
			if ( $timestamp >= $threshold ) {
				$count += isset( $entry['count'] ) ? absint( $entry['count'] ) : 0;
			}
		}

		return $count;
	}

	/**
	 * Gets public content post IDs that KK-SEO should automate.
	 *
	 * @return array<int,int>
	 */
	private static function get_content_post_ids() {
		$post_types = KSEO_Meta_Manager::get_supported_post_types();
		if ( empty( $post_types ) ) {
			return array();
		}

		$query = new WP_Query(
			array(
				'post_type'              => $post_types,
				'post_status'            => 'publish',
				'posts_per_page'         => -1,
				'fields'                 => 'ids',
				'orderby'                => 'ID',
				'order'                  => 'ASC',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);

		return array_map( 'absint', $query->posts );
	}

	/**
	 * Counts images missing alt text.
	 *
	 * @return int
	 */
	private static function count_missing_image_alt() {
		$query = new WP_Query(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'post_mime_type' => 'image',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_query'     => array(
					'relation' => 'OR',
					array(
						'key'     => '_wp_attachment_image_alt',
						'compare' => 'NOT EXISTS',
					),
					array(
						'key'     => '_wp_attachment_image_alt',
						'value'   => '',
						'compare' => '=',
					),
				),
			)
		);

		return (int) $query->found_posts;
	}

	/**
	 * Adds a generated activity entry.
	 *
	 * @param string $type Entry type.
	 * @param int    $count Count generated.
	 * @return void
	 */
	private static function add_generated_log_entry( $type, $count ) {
		$log   = get_option( self::GENERATED_LOG_OPTION, array() );
		$log   = is_array( $log ) ? $log : array();
		$log[] = array(
			'type'      => sanitize_key( $type ),
			'count'     => absint( $count ),
			'timestamp' => current_time( 'mysql' ),
		);

		update_option( self::GENERATED_LOG_OPTION, array_slice( $log, -100 ), false );
	}

	/**
	 * Normalizes generated alt text.
	 *
	 * @param string $text Raw text.
	 * @return string
	 */
	private static function normalize_alt_text( $text ) {
		$text = wp_strip_all_tags( $text );
		$text = preg_replace( '/\s+/', ' ', (string) $text );
		$text = trim( (string) $text );

		if ( '' === $text ) {
			return '';
		}

		return ucfirst( strtolower( $text ) );
	}
}
