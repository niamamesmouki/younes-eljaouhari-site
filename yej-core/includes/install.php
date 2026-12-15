<?php
/**
 * Installation : tables CRM, rôles & permissions, tâches planifiées.
 */

defined( 'ABSPATH' ) || exit;

class YEJ_Install {

	const CAPS = array(
		'yej_view_crm'        => 'Consulter le CRM',
		'yej_manage_crm'      => 'Gérer les contacts du CRM',
		'yej_export_crm'      => 'Exporter les contacts',
		'yej_delete_crm'      => 'Supprimer des contacts',
		'yej_manage_emails'   => 'Gérer les emails automatiques',
		'yej_manage_settings' => 'Gérer les réglages du site',
		'yej_view_stats'      => 'Consulter les statistiques',
		'yej_view_audit'      => 'Consulter le journal d’activité',
	);

	public static function activate() {
		self::create_tables();
		self::roles();
		if ( ! wp_next_scheduled( 'yej_retry_emails' ) ) {
			wp_schedule_event( time() + 300, 'yej_five_minutes', 'yej_retry_emails' );
		}
		if ( ! wp_next_scheduled( 'yej_daily' ) ) {
			wp_schedule_event( time() + 3600, 'daily', 'yej_daily' );
		}
		update_option( 'yej_db_version', YEJ_DB_VERSION );
		update_option( 'yej_flush_rewrite', 1 );
	}

	public static function deactivate() {
		wp_clear_scheduled_hook( 'yej_retry_emails' );
		wp_clear_scheduled_hook( 'yej_daily' );
		flush_rewrite_rules();
	}

	public static function maybe_upgrade() {
		if ( get_option( 'yej_db_version' ) !== YEJ_DB_VERSION ) {
			self::activate();
		}
	}

	public static function create_tables() {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$c = $wpdb->get_charset_collate();
		$p = $wpdb->prefix;

		dbDelta(
			"CREATE TABLE {$p}yej_contacts (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			email varchar(190) NOT NULL,
			first_name varchar(100) NOT NULL DEFAULT '',
			last_name varchar(100) NOT NULL DEFAULT '',
			phone varchar(50) NOT NULL DEFAULT '',
			organization varchar(190) NOT NULL DEFAULT '',
			job_title varchar(190) NOT NULL DEFAULT '',
			country varchar(100) NOT NULL DEFAULT '',
			lang varchar(5) NOT NULL DEFAULT 'fr',
			source varchar(40) NOT NULL DEFAULT 'other',
			status varchar(40) NOT NULL DEFAULT 'nouveau',
			owner_id bigint(20) unsigned NOT NULL DEFAULT 0,
			follow_up date NULL DEFAULT NULL,
			marketing_consent tinyint(1) NOT NULL DEFAULT 0,
			consent_at datetime NULL DEFAULT NULL,
			consent_text text NULL,
			consent_source varchar(190) NOT NULL DEFAULT '',
			utm_source varchar(190) NOT NULL DEFAULT '',
			utm_medium varchar(190) NOT NULL DEFAULT '',
			utm_campaign varchar(190) NOT NULL DEFAULT '',
			notes longtext NULL,
			created_at datetime NOT NULL,
			last_activity_at datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY email (email),
			KEY status (status),
			KEY source (source),
			KEY created_at (created_at)
			) $c;"
		);

		dbDelta(
			"CREATE TABLE {$p}yej_interactions (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			contact_id bigint(20) unsigned NOT NULL,
			type varchar(40) NOT NULL,
			resource_id bigint(20) unsigned NOT NULL DEFAULT 0,
			subject varchar(190) NOT NULL DEFAULT '',
			message longtext NULL,
			data longtext NULL,
			source_url varchar(255) NOT NULL DEFAULT '',
			lang varchar(5) NOT NULL DEFAULT '',
			user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY contact_id (contact_id),
			KEY type (type),
			KEY resource_id (resource_id),
			KEY created_at (created_at)
			) $c;"
		);

		dbDelta(
			"CREATE TABLE {$p}yej_emails (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			contact_id bigint(20) unsigned NOT NULL DEFAULT 0,
			interaction_id bigint(20) unsigned NOT NULL DEFAULT 0,
			resource_id bigint(20) unsigned NOT NULL DEFAULT 0,
			type varchar(40) NOT NULL,
			lang varchar(5) NOT NULL DEFAULT 'fr',
			recipient varchar(190) NOT NULL,
			subject varchar(255) NOT NULL DEFAULT '',
			token varchar(64) NOT NULL DEFAULT '',
			status varchar(20) NOT NULL DEFAULT 'pending',
			attempts smallint(5) unsigned NOT NULL DEFAULT 0,
			last_error text NULL,
			downloads int(10) unsigned NOT NULL DEFAULT 0,
			created_at datetime NOT NULL,
			sent_at datetime NULL DEFAULT NULL,
			PRIMARY KEY  (id),
			KEY contact_id (contact_id),
			KEY status (status),
			KEY token (token)
			) $c;"
		);

		dbDelta(
			"CREATE TABLE {$p}yej_stats (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			day date NOT NULL,
			object_id bigint(20) unsigned NOT NULL DEFAULT 0,
			path varchar(190) NOT NULL DEFAULT '',
			lang varchar(5) NOT NULL DEFAULT '',
			device varchar(10) NOT NULL DEFAULT '',
			referrer varchar(120) NOT NULL DEFAULT '',
			country varchar(5) NOT NULL DEFAULT '',
			views int(10) unsigned NOT NULL DEFAULT 0,
			visitors int(10) unsigned NOT NULL DEFAULT 0,
			PRIMARY KEY  (id),
			UNIQUE KEY uniq (day,path,lang,device,referrer),
			KEY object_id (object_id)
			) $c;"
		);

		dbDelta(
			"CREATE TABLE {$p}yej_audit (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			action varchar(64) NOT NULL,
			object_id bigint(20) unsigned NOT NULL DEFAULT 0,
			details text NULL,
			ip_hash varchar(40) NOT NULL DEFAULT '',
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY action (action),
			KEY created_at (created_at)
			) $c;"
		);
	}

	public static function roles() {
		$all = array_keys( self::CAPS );

		$admin = get_role( 'administrator' );
		if ( $admin ) {
			foreach ( $all as $cap ) {
				$admin->add_cap( $cap );
			}
		}

		$editor = get_role( 'editor' );
		if ( $editor ) {
			$editor->add_cap( 'yej_view_stats' );
			$editor->add_cap( 'edit_theme_options' ); // Menus.
		}

		// Responsable marketing : ressources, formulaires, emails, CRM, statistiques.
		remove_role( 'yej_marketing' );
		$editor_caps = $editor ? $editor->capabilities : array( 'read' => true );
		$marketing   = array_merge(
			$editor_caps,
			array(
				'yej_view_crm'      => true,
				'yej_manage_crm'    => true,
				'yej_export_crm'    => true,
				'yej_manage_emails' => true,
				'yej_view_stats'    => true,
			)
		);
		unset( $marketing['edit_theme_options'] );
		add_role( 'yej_marketing', 'Responsable marketing', $marketing );

		// Administrateur du site : contenus, CRM et réglages autorisés (sans gestion technique ni comptes).
		remove_role( 'yej_site_admin' );
		$site_admin = $editor_caps;
		foreach ( $all as $cap ) {
			$site_admin[ $cap ] = true;
		}
		$site_admin['edit_theme_options'] = true;
		add_role( 'yej_site_admin', 'Administrateur', $site_admin );

		// Consultation CRM : lecture seule.
		remove_role( 'yej_crm_viewer' );
		add_role(
			'yej_crm_viewer',
			'Consultation CRM',
			array(
				'read'         => true,
				'yej_view_crm' => true,
			)
		);
	}
}

add_filter(
	'cron_schedules',
	function ( $s ) {
		$s['yej_five_minutes'] = array(
			'interval' => 300,
			'display'  => 'Toutes les 5 minutes',
		);
		return $s;
	}
);

add_action(
	'init',
	function () {
		if ( get_option( 'yej_flush_rewrite' ) ) {
			delete_option( 'yej_flush_rewrite' );
			flush_rewrite_rules();
		}
	},
	99
);

/**
 * Libellés FR des rôles WordPress standards, alignés sur le cahier des charges.
 */
add_action(
	'init',
	function () {
		global $wp_roles;
		if ( ! isset( $wp_roles ) ) {
			return;
		}
		$labels = array(
			'administrator' => 'Super administrateur',
			'editor'        => 'Éditeur',
			'contributor'   => 'Rédacteur (sans publication)',
		);
		foreach ( $labels as $role => $label ) {
			if ( isset( $wp_roles->roles[ $role ] ) ) {
				$wp_roles->roles[ $role ]['name'] = $label;
				$wp_roles->role_names[ $role ]    = $label;
			}
		}
	}
);
