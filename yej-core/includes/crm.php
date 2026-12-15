<?php
/**
 * CRM : couche de données (contacts, interactions, doublons, segmentation).
 */

defined( 'ABSPATH' ) || exit;

class YEJ_CRM {

	public static function t( $name ) {
		global $wpdb;
		return $wpdb->prefix . 'yej_' . $name;
	}

	/**
	 * Crée ou met à jour un contact identifié par son email (pas de doublon).
	 * Les champs vides n'écrasent jamais une information existante.
	 *
	 * @return int ID du contact.
	 */
	public static function upsert_contact( array $d, $source, $lang ) {
		global $wpdb;
		$email = strtolower( sanitize_email( $d['email'] ) );
		$now   = current_time( 'mysql' );
		$row   = self::get_by_email( $email );

		$fields = array( 'first_name', 'last_name', 'phone', 'organization', 'job_title', 'country' );
		$utm    = array( 'utm_source', 'utm_medium', 'utm_campaign' );

		if ( $row ) {
			$update = array( 'last_activity_at' => $now );
			foreach ( array_merge( $fields, $utm ) as $f ) {
				if ( ! empty( $d[ $f ] ) && ( empty( $row->$f ) || in_array( $f, $fields, true ) ) ) {
					$update[ $f ] = $d[ $f ];
				}
			}
			if ( ! empty( $d['marketing_consent'] ) && ! (int) $row->marketing_consent ) {
				$update['marketing_consent'] = 1;
				$update['consent_at']        = $now;
				$update['consent_text']      = isset( $d['consent_text'] ) ? $d['consent_text'] : '';
				$update['consent_source']    = isset( $d['consent_source'] ) ? $d['consent_source'] : '';
			}
			$wpdb->update( self::t( 'contacts' ), $update, array( 'id' => $row->id ) );
			return (int) $row->id;
		}

		$insert = array(
			'email'            => $email,
			'lang'             => $lang,
			'source'           => $source,
			'status'           => array_key_first( yej_statuses() ),
			'created_at'       => $now,
			'last_activity_at' => $now,
		);
		foreach ( array_merge( $fields, $utm ) as $f ) {
			$insert[ $f ] = isset( $d[ $f ] ) ? $d[ $f ] : '';
		}
		if ( ! empty( $d['marketing_consent'] ) ) {
			$insert['marketing_consent'] = 1;
			$insert['consent_at']        = $now;
			$insert['consent_text']      = isset( $d['consent_text'] ) ? $d['consent_text'] : '';
			$insert['consent_source']    = isset( $d['consent_source'] ) ? $d['consent_source'] : '';
		}
		$wpdb->insert( self::t( 'contacts' ), $insert );
		$id = (int) $wpdb->insert_id;
		do_action( 'yej_contact_created', $id, $insert );
		return $id;
	}

	public static function get_by_email( $email ) {
		global $wpdb;
		return $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . self::t( 'contacts' ) . ' WHERE email = %s', strtolower( $email ) ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	}

	public static function get( $id ) {
		global $wpdb;
		return $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . self::t( 'contacts' ) . ' WHERE id = %d', $id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	}

	public static function update( $id, array $data ) {
		global $wpdb;
		return $wpdb->update( self::t( 'contacts' ), $data, array( 'id' => (int) $id ) );
	}

	public static function add_interaction( $contact_id, $type, array $args = array() ) {
		global $wpdb;
		$wpdb->insert(
			self::t( 'interactions' ),
			array(
				'contact_id'  => (int) $contact_id,
				'type'        => $type,
				'resource_id' => isset( $args['resource_id'] ) ? (int) $args['resource_id'] : 0,
				'subject'     => isset( $args['subject'] ) ? mb_substr( $args['subject'], 0, 190 ) : '',
				'message'     => isset( $args['message'] ) ? $args['message'] : '',
				'data'        => isset( $args['data'] ) ? wp_json_encode( $args['data'] ) : '',
				'source_url'  => isset( $args['source_url'] ) ? mb_substr( $args['source_url'], 0, 255 ) : '',
				'lang'        => isset( $args['lang'] ) ? $args['lang'] : '',
				'user_id'     => get_current_user_id(),
				'created_at'  => current_time( 'mysql' ),
			)
		);
		$wpdb->update( self::t( 'contacts' ), array( 'last_activity_at' => current_time( 'mysql' ) ), array( 'id' => (int) $contact_id ) );
		return (int) $wpdb->insert_id;
	}

	public static function interactions( $contact_id ) {
		global $wpdb;
		return $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . self::t( 'interactions' ) . ' WHERE contact_id = %d ORDER BY created_at DESC, id DESC', $contact_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	}

	public static function emails( $contact_id ) {
		global $wpdb;
		return $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . self::t( 'emails' ) . ' WHERE contact_id = %d ORDER BY created_at DESC, id DESC', $contact_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	}

	public static function resources_of( $contact_id ) {
		global $wpdb;
		return $wpdb->get_results( $wpdb->prepare( 'SELECT resource_id, MIN(created_at) AS first_at, COUNT(*) AS n FROM ' . self::t( 'interactions' ) . " WHERE contact_id = %d AND type = 'lead_magnet' GROUP BY resource_id", $contact_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	}

	public static function count_resource_requests( $resource_id ) {
		global $wpdb;
		return (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM ' . self::t( 'interactions' ) . " WHERE type = 'lead_magnet' AND resource_id = %d", $resource_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	}

	/**
	 * Segmentation / recherche.
	 *
	 * @return array{rows: array, total: int}
	 */
	public static function query( array $f, $page = 1, $per_page = 30 ) {
		global $wpdb;
		$c     = self::t( 'contacts' );
		$i     = self::t( 'interactions' );
		$where = array( '1=1' );
		$args  = array();

		if ( ! empty( $f['s'] ) ) {
			$like    = '%' . $wpdb->esc_like( $f['s'] ) . '%';
			$where[] = '(c.email LIKE %s OR c.first_name LIKE %s OR c.last_name LIKE %s OR c.organization LIKE %s OR c.phone LIKE %s)';
			array_push( $args, $like, $like, $like, $like, $like );
		}
		foreach ( array( 'source', 'status', 'lang' ) as $k ) {
			if ( ! empty( $f[ $k ] ) ) {
				$where[] = "c.$k = %s";
				$args[]  = $f[ $k ];
			}
		}
		if ( ! empty( $f['organization'] ) ) {
			$where[] = 'c.organization LIKE %s';
			$args[]  = '%' . $wpdb->esc_like( $f['organization'] ) . '%';
		}
		if ( isset( $f['consent'] ) && '' !== $f['consent'] ) {
			$where[] = 'c.marketing_consent = %d';
			$args[]  = (int) $f['consent'];
		}
		if ( ! empty( $f['owner'] ) ) {
			$where[] = 'c.owner_id = %d';
			$args[]  = (int) $f['owner'];
		}
		if ( ! empty( $f['from'] ) ) {
			$where[] = 'c.created_at >= %s';
			$args[]  = $f['from'] . ' 00:00:00';
		}
		if ( ! empty( $f['to'] ) ) {
			$where[] = 'c.created_at <= %s';
			$args[]  = $f['to'] . ' 23:59:59';
		}
		if ( ! empty( $f['resource'] ) ) {
			$where[] = "EXISTS (SELECT 1 FROM $i x WHERE x.contact_id = c.id AND x.type = 'lead_magnet' AND x.resource_id = %d)";
			$args[]  = (int) $f['resource'];
		}
		if ( ! empty( $f['subject'] ) ) {
			$where[] = "EXISTS (SELECT 1 FROM $i x WHERE x.contact_id = c.id AND x.type = 'contact_form' AND x.subject = %s)";
			$args[]  = $f['subject'];
		}
		if ( ! empty( $f['followup'] ) ) {
			$where[] = 'c.follow_up IS NOT NULL AND c.follow_up <= %s';
			$args[]  = current_time( 'Y-m-d' );
		}

		$orderby = 'c.last_activity_at DESC';
		$allowed = array(
			'created'  => 'c.created_at',
			'activity' => 'c.last_activity_at',
			'name'     => 'c.last_name',
			'email'    => 'c.email',
			'status'   => 'c.status',
		);
		if ( ! empty( $f['orderby'] ) && isset( $allowed[ $f['orderby'] ] ) ) {
			$orderby = $allowed[ $f['orderby'] ] . ( ( isset( $f['order'] ) && 'asc' === strtolower( $f['order'] ) ) ? ' ASC' : ' DESC' );
		}

		$sql_where = implode( ' AND ', $where );
		$count_sql = "SELECT COUNT(*) FROM $c c WHERE $sql_where";
		$total     = (int) ( $args ? $wpdb->get_var( $wpdb->prepare( $count_sql, $args ) ) : $wpdb->get_var( $count_sql ) ); // phpcs:ignore WordPress.DB.PreparedSQL

		$limit = '';
		if ( $per_page > 0 ) {
			$limit = $wpdb->prepare( ' LIMIT %d OFFSET %d', $per_page, max( 0, ( $page - 1 ) * $per_page ) );
		}
		$sql  = "SELECT c.* FROM $c c WHERE $sql_where ORDER BY $orderby" . $limit;
		$rows = $args ? $wpdb->get_results( $wpdb->prepare( $sql, $args ) ) : $wpdb->get_results( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL

		return array(
			'rows'  => $rows,
			'total' => $total,
		);
	}

	/**
	 * Suppression complète d'un contact (droit à l'effacement).
	 */
	public static function delete( $id ) {
		global $wpdb;
		$wpdb->delete( self::t( 'interactions' ), array( 'contact_id' => (int) $id ) );
		$wpdb->delete( self::t( 'emails' ), array( 'contact_id' => (int) $id ) );
		return $wpdb->delete( self::t( 'contacts' ), array( 'id' => (int) $id ) );
	}

	public static function interaction_label( $type ) {
		$l = array(
			'contact_form'  => 'Message (formulaire de contact)',
			'lead_magnet'   => 'Demande de ressource',
			'note'          => 'Note',
			'status_change' => 'Changement de statut',
			'download'      => 'Téléchargement du fichier',
			'email_resent'  => 'Relance manuelle d’email',
			'form'          => 'Formulaire',
		);
		return isset( $l[ $type ] ) ? $l[ $type ] : $type;
	}
}

/**
 * Purge automatique des contacts inactifs au-delà de la durée de conservation définie.
 */
add_action(
	'yej_daily',
	function () {
		global $wpdb;
		$months = (int) yej_opt( 'crm_retention_months' );
		if ( $months < 1 ) {
			return;
		}
		$limit = gmdate( 'Y-m-d H:i:s', strtotime( "-$months months" ) );
		$ids   = $wpdb->get_col( $wpdb->prepare( 'SELECT id FROM ' . YEJ_CRM::t( 'contacts' ) . ' WHERE last_activity_at < %s', $limit ) ); // phpcs:ignore WordPress.DB.PreparedSQL
		foreach ( $ids as $id ) {
			YEJ_CRM::delete( $id );
		}
		if ( $ids ) {
			yej_audit( 'crm_retention_purge', count( $ids ) . ' contact(s) supprimé(s) (durée de conservation)' );
		}
	}
);
