<?php
/**
 * Database schema installer.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Creates and upgrades KK-SEO database tables.
 */
class KSEO_Schema {

	/**
	 * Installs plugin tables.
	 *
	 * @return void
	 */
	public static function install() {
		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$charset_collate = $wpdb->get_charset_collate();
		$tables          = self::get_table_names();

		$sql = array(
			"CREATE TABLE {$tables['audit_results']} (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				post_id bigint(20) unsigned DEFAULT NULL,
				url text NOT NULL,
				object_type varchar(50) NOT NULL,
				score int(11) DEFAULT 0,
				status varchar(30) DEFAULT 'pending',
				issues longtext NULL,
				recommendations longtext NULL,
				scan_hash varchar(64) DEFAULT NULL,
				created_at datetime NOT NULL,
				updated_at datetime NOT NULL,
				PRIMARY KEY  (id),
				KEY post_id (post_id),
				KEY object_type (object_type),
				KEY status (status)
			) {$charset_collate};",
			"CREATE TABLE {$tables['audit_issues']} (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				audit_id bigint(20) unsigned NOT NULL,
				post_id bigint(20) unsigned DEFAULT NULL,
				issue_key varchar(100) NOT NULL,
				issue_type varchar(50) NOT NULL,
				severity varchar(20) NOT NULL,
				message text NOT NULL,
				recommendation text NULL,
				status varchar(20) DEFAULT 'open',
				created_at datetime NOT NULL,
				updated_at datetime NOT NULL,
				PRIMARY KEY  (id),
				KEY audit_id (audit_id),
				KEY post_id (post_id),
				KEY issue_key (issue_key),
				KEY severity (severity),
				KEY status (status)
			) {$charset_collate};",
			"CREATE TABLE {$tables['redirects']} (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				source_url text NOT NULL,
				target_url text NOT NULL,
				status_code int(11) DEFAULT 301,
				hit_count bigint(20) unsigned DEFAULT 0,
				is_active tinyint(1) DEFAULT 1,
				created_at datetime NOT NULL,
				updated_at datetime NOT NULL,
				PRIMARY KEY  (id),
				KEY status_code (status_code),
				KEY is_active (is_active)
			) {$charset_collate};",
			"CREATE TABLE {$tables['logs_404']} (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				url text NOT NULL,
				referrer text NULL,
				user_agent text NULL,
				ip_hash varchar(100) DEFAULT NULL,
				hit_count bigint(20) unsigned DEFAULT 1,
				last_hit datetime NOT NULL,
				created_at datetime NOT NULL,
				PRIMARY KEY  (id),
				KEY ip_hash (ip_hash),
				KEY last_hit (last_hit)
			) {$charset_collate};",
			"CREATE TABLE {$tables['internal_links']} (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				source_post_id bigint(20) unsigned NOT NULL,
				target_post_id bigint(20) unsigned DEFAULT NULL,
				target_url text NOT NULL,
				anchor_text text NULL,
				link_type varchar(30) DEFAULT 'internal',
				created_at datetime NOT NULL,
				PRIMARY KEY  (id),
				KEY source_post_id (source_post_id),
				KEY target_post_id (target_post_id),
				KEY link_type (link_type)
			) {$charset_collate};",
		);

		foreach ( $sql as $statement ) {
			dbDelta( $statement );
		}

		update_option( 'kseo_db_version', KSEO_DB_VERSION, false );
	}

	/**
	 * Gets plugin table names.
	 *
	 * @return array<string,string>
	 */
	public static function get_table_names() {
		global $wpdb;

		return array(
			'audit_results'  => $wpdb->prefix . 'kseo_audit_results',
			'audit_issues'   => $wpdb->prefix . 'kseo_audit_issues',
			'redirects'      => $wpdb->prefix . 'kseo_redirects',
			'logs_404'       => $wpdb->prefix . 'kseo_404_logs',
			'internal_links' => $wpdb->prefix . 'kseo_internal_links',
		);
	}
}
