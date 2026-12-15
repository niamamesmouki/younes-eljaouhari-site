<?php
/**
 * Sécurité : limitation des tentatives de connexion, en-têtes HTTP,
 * XML-RPC, énumération des comptes, médias, journal d'activité.
 */

defined( 'ABSPATH' ) || exit;

/* Limitation des tentatives de connexion : 5 échecs / 15 min par IP. */
add_filter(
	'authenticate',
	function ( $user, $username ) {
		$key = 'yej_login_' . yej_ip_hash();
		$n   = (int) get_transient( $key );
		if ( $n >= 5 ) {
			return new WP_Error( 'yej_locked', '<strong>Accès temporairement bloqué</strong> : trop de tentatives de connexion. Réessayez dans 15 minutes.' );
		}
		return $user;
	},
	30,
	2
);

add_action(
	'wp_login_failed',
	function ( $username ) {
		$key = 'yej_login_' . yej_ip_hash();
		$n   = (int) get_transient( $key ) + 1;
		set_transient( $key, $n, 15 * MINUTE_IN_SECONDS );
		yej_audit( 'login_failed', sanitize_user( $username ) );
	}
);

add_action(
	'wp_login',
	function ( $login, $user ) {
		delete_transient( 'yej_login_' . yej_ip_hash() );
		$_uid = get_current_user_id();
		global $wpdb;
		$wpdb->insert(
			$wpdb->prefix . 'yej_audit',
			array(
				'user_id'    => $user->ID,
				'action'     => 'login',
				'details'    => $login,
				'ip_hash'    => yej_ip_hash(),
				'created_at' => current_time( 'mysql' ),
			)
		);
	},
	10,
	2
);

/* Messages d'erreur de connexion génériques. */
add_filter(
	'login_errors',
	function ( $error ) {
		if ( false !== strpos( (string) $error, 'Accès temporairement bloqué' ) ) {
			return $error;
		}
		return '<strong>Erreur</strong> : identifiants incorrects.';
	}
);

/* XML-RPC désactivé (non utilisé). */
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter(
	'wp_headers',
	function ( $h ) {
		unset( $h['X-Pingback'] );
		return $h;
	}
);

/* Version de WordPress masquée. */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/* Énumération des comptes. */
add_filter(
	'rest_endpoints',
	function ( $e ) {
		if ( ! is_user_logged_in() ) {
			unset( $e['/wp/v2/users'], $e['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $e;
	}
);
add_action(
	'template_redirect',
	function () {
		if ( is_author() || ( isset( $_GET['author'] ) && ! is_admin() ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}
);

/* En-têtes de sécurité. */
add_action(
	'send_headers',
	function () {
		if ( headers_sent() ) {
			return;
		}
		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), interest-cohort=()' );
		if ( is_ssl() ) {
			header( 'Strict-Transport-Security: max-age=31536000' );
		}
	}
);

/* Médias : types et tailles autorisés. */
add_filter(
	'upload_mimes',
	function ( $m ) {
		$allowed = array(
			'jpg|jpeg|jpe' => 'image/jpeg',
			'png'          => 'image/png',
			'webp'         => 'image/webp',
			'avif'         => 'image/avif',
			'gif'          => 'image/gif',
			'pdf'          => 'application/pdf',
			'mp4|m4v'      => 'video/mp4',
			'webm'         => 'video/webm',
		);
		return $allowed;
	},
	99
);

add_filter(
	'wp_handle_upload_prefilter',
	function ( $file ) {
		$max_img = 8 * MB_IN_BYTES;
		$max_pdf = 20 * MB_IN_BYTES;
		$max_vid = 100 * MB_IN_BYTES;
		$type    = isset( $file['type'] ) ? $file['type'] : '';
		$size    = isset( $file['size'] ) ? (int) $file['size'] : 0;
		if ( 0 === strpos( $type, 'image/' ) && $size > $max_img ) {
			$file['error'] = 'Image trop lourde (8 Mo maximum). Pensez à la compresser avant import.';
		} elseif ( 'application/pdf' === $type && $size > $max_pdf ) {
			$file['error'] = 'PDF trop lourd (20 Mo maximum).';
		} elseif ( 0 === strpos( $type, 'video/' ) && $size > $max_vid ) {
			$file['error'] = 'Vidéo trop lourde (100 Mo maximum). Privilégiez une intégration YouTube ou Vimeo.';
		}
		// Noms de fichiers propres.
		$info         = pathinfo( $file['name'] );
		$file['name'] = sanitize_title( remove_accents( $info['filename'] ) ) . ( isset( $info['extension'] ) ? '.' . strtolower( $info['extension'] ) : '' );
		return $file;
	}
);

/* Images : redimensionnement des très grandes images, conversion JPEG → WebP. */
add_filter(
	'big_image_size_threshold',
	function () {
		return 2400;
	}
);
add_filter(
	'image_editor_output_format',
	function ( $formats ) {
		if ( wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
			$formats['image/jpeg'] = 'image/webp';
		}
		return $formats;
	}
);

/* Journal : actions sensibles sur les comptes et réglages. */
add_action(
	'set_user_role',
	function ( $user_id, $role, $old ) {
		yej_audit( 'user_role', 'Rôle : ' . implode( ',', (array) $old ) . ' → ' . $role, $user_id );
	},
	10,
	3
);
add_action(
	'delete_user',
	function ( $id ) {
		yej_audit( 'user_deleted', '', $id );
	}
);
add_action(
	'user_register',
	function ( $id ) {
		yej_audit( 'user_created', '', $id );
	}
);
add_action(
	'activated_plugin',
	function ( $plugin ) {
		yej_audit( 'plugin_activated', $plugin );
	}
);
add_action(
	'deactivated_plugin',
	function ( $plugin ) {
		yej_audit( 'plugin_deactivated', $plugin );
	}
);

/* Empêcher les non super-administrateurs de supprimer / modifier un administrateur. */
add_filter(
	'map_meta_cap',
	function ( $caps, $cap, $user_id, $args ) {
		if ( in_array( $cap, array( 'delete_user', 'edit_user', 'promote_user', 'remove_user' ), true ) && ! empty( $args[0] ) ) {
			$target = get_userdata( (int) $args[0] );
			if ( $target && in_array( 'administrator', (array) $target->roles, true ) && ! user_can( $user_id, 'manage_options' ) && (int) $args[0] !== (int) $user_id ) {
				$caps[] = 'do_not_allow';
			}
		}
		return $caps;
	},
	10,
	4
);
