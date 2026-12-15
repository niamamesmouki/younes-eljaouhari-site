<?php
/**
 * Helpers communs.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Langues gérées par le site.
 */
function yej_languages() {
	return array(
		'fr' => 'Français',
		'en' => 'English',
	);
}

/**
 * Langue courante (fr|en).
 */
function yej_lang( $post_id = 0 ) {
	if ( $post_id && function_exists( 'pll_get_post_language' ) ) {
		$l = pll_get_post_language( $post_id );
		if ( $l && isset( yej_languages()[ $l ] ) ) {
			return $l;
		}
	}
	if ( function_exists( 'pll_current_language' ) ) {
		$l = pll_current_language();
		if ( $l && isset( yej_languages()[ $l ] ) ) {
			return $l;
		}
	}
	if ( is_admin() && function_exists( 'pll_default_language' ) ) {
		$l = pll_default_language();
		if ( $l && isset( yej_languages()[ $l ] ) ) {
			return $l;
		}
	}
	return 'fr';
}

/**
 * Tous les réglages (fusionnés avec les valeurs par défaut).
 */
function yej_settings() {
	$saved = get_option( 'yej_settings', array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), yej_default_settings() );
}

/**
 * Lit un réglage. Si une variante linguistique existe (cle_fr / cle_en), elle est utilisée.
 *
 * @param string      $key  Clé.
 * @param string|null $lang Langue (par défaut : langue courante).
 */
function yej_opt( $key, $lang = null ) {
	$all  = yej_settings();
	$lang = $lang ? $lang : yej_lang();
	if ( isset( $all[ $key . '_' . $lang ] ) ) {
		return $all[ $key . '_' . $lang ];
	}
	return isset( $all[ $key ] ) ? $all[ $key ] : '';
}

/**
 * Libellés d'interface traduits (texte court du thème et des formulaires).
 */
function yej_t( $key, $lang = null ) {
	$lang    = $lang ? $lang : yej_lang();
	$strings = yej_ui_strings();
	$custom  = yej_opt( 'ui_' . $key, $lang );
	if ( '' !== $custom && null !== $custom ) {
		return $custom;
	}
	if ( isset( $strings[ $key ][ $lang ] ) ) {
		return $strings[ $key ][ $lang ];
	}
	return isset( $strings[ $key ]['fr'] ) ? $strings[ $key ]['fr'] : $key;
}

/**
 * Pages clés du site (accueil, contact, ...), par langue.
 */
function yej_page_id( $role, $lang = null ) {
	$lang  = $lang ? $lang : yej_lang();
	$pages = get_option( 'yej_pages', array() );
	if ( ! empty( $pages[ $role ][ $lang ] ) && get_post( $pages[ $role ][ $lang ] ) ) {
		return (int) $pages[ $role ][ $lang ];
	}
	if ( ! empty( $pages[ $role ]['fr'] ) && function_exists( 'pll_get_post' ) ) {
		$tr = pll_get_post( $pages[ $role ]['fr'], $lang );
		if ( $tr ) {
			return (int) $tr;
		}
	}
	return 0;
}

function yej_page_url( $role, $lang = null ) {
	$id = yej_page_id( $role, $lang );
	if ( $id ) {
		return get_permalink( $id );
	}
	if ( 'home' === $role ) {
		return function_exists( 'pll_home_url' ) ? pll_home_url( $lang ? $lang : yej_lang() ) : home_url( '/' );
	}
	return home_url( '/' );
}

/**
 * Remplace les variables {prenom}, {first_name}, {titre}, {lien}, ...
 */
function yej_replace_vars( $text, $vars ) {
	$map = array();
	foreach ( $vars as $k => $v ) {
		$map[ '{' . $k . '}' ] = $v;
	}
	// Alias FR / EN.
	$aliases = array(
		'prenom'     => 'first_name',
		'nom'        => 'last_name',
		'titre'      => 'title',
		'lien'       => 'link',
		'site'       => 'site_url',
		'objet'      => 'subject',
	);
	foreach ( $aliases as $fr => $en ) {
		if ( isset( $vars[ $en ] ) && ! isset( $map[ '{' . $fr . '}' ] ) ) {
			$map[ '{' . $fr . '}' ] = $vars[ $en ];
		}
		if ( isset( $vars[ $fr ] ) && ! isset( $map[ '{' . $en . '}' ] ) ) {
			$map[ '{' . $en . '}' ] = $vars[ $fr ];
		}
	}
	// Compat [Prénom] / [First Name] du cahier des charges.
	if ( isset( $map['{first_name}'] ) ) {
		$map['[Prénom]']     = $map['{first_name}'];
		$map['[First Name]'] = $map['{first_name}'];
	}
	return strtr( (string) $text, $map );
}

/**
 * Hash d'IP non réversible (minimisation des données).
 */
function yej_ip_hash() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return $ip ? substr( hash_hmac( 'sha256', $ip, wp_salt( 'auth' ) ), 0, 32 ) : '';
}

/**
 * Liste des statuts du pipeline commercial (clé => libellé).
 */
function yej_statuses() {
	$raw  = (string) yej_opt( 'crm_statuses', 'fr' );
	$out  = array();
	foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		if ( false !== strpos( $line, '|' ) ) {
			list( $k, $label ) = array_map( 'trim', explode( '|', $line, 2 ) );
		} else {
			$label = $line;
			$k     = sanitize_title( $line );
		}
		$out[ sanitize_key( $k ) ] = $label;
	}
	if ( empty( $out ) ) {
		$out = array( 'nouveau' => 'Nouveau contact' );
	}
	return $out;
}

function yej_status_label( $key ) {
	$s = yej_statuses();
	return isset( $s[ $key ] ) ? $s[ $key ] : $key;
}

/**
 * Objets de demande du formulaire de contact (clé => libellé), selon la langue.
 */
function yej_contact_subjects( $lang = null ) {
	$lang = $lang ? $lang : yej_lang();
	$fr   = yej_lines( yej_opt( 'contact_subjects', 'fr' ) );
	$tr   = yej_lines( yej_opt( 'contact_subjects', $lang ) );
	$out  = array();
	foreach ( $fr as $i => $label_fr ) {
		$out[ sanitize_title( $label_fr ) ] = isset( $tr[ $i ] ) ? $tr[ $i ] : $label_fr;
	}
	return $out;
}

function yej_lines( $text ) {
	$lines = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $l ) {
		$l = trim( $l );
		if ( '' !== $l ) {
			$lines[] = $l;
		}
	}
	return $lines;
}

/**
 * Sources de contact.
 */
function yej_sources() {
	return array(
		'contact'     => 'Formulaire de contact',
		'lead_magnet' => 'Ressource / lead magnet',
		'manual'      => 'Saisie manuelle',
		'other'       => 'Autre',
	);
}

/**
 * Icônes disponibles (bloc Icône, cartes d'expertise et d'offres).
 */
function yej_icons() {
	return array(
		'sprout'   => '<path d="M12 21v-8"/><path d="M12 13c0-4 3-7 8-7 0 4-3 7-8 7Z"/><path d="M12 15c0-3-2.5-6-7-6 0 3.5 2.5 6 7 6Z"/>',
		'growth'   => '<path d="M3 17l6-6 4 4 8-8"/><path d="M15 7h6v6"/>',
		'compass'  => '<circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5 5-2Z"/>',
		'strategy' => '<path d="M4 20V10"/><path d="M10 20V4"/><path d="M16 20v-7"/><path d="M22 20H2"/>',
		'users'    => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.5 3.4-5.5 6.5-5.5s5.7 2 6.5 5.5"/><circle cx="17" cy="9" r="2.5"/><path d="M16 14.6c2.6.2 4.6 2 5.4 5"/>',
		'target'   => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.2"/>',
		'route'    => '<circle cx="6" cy="19" r="2.5"/><circle cx="18" cy="5" r="2.5"/><path d="M8.5 19H15a3.5 3.5 0 0 0 0-7H9a3.5 3.5 0 0 1 0-7h6.5"/>',
		'book'     => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"/><path d="M4 20.5A2.5 2.5 0 0 0 6.5 23H20"/>',
		'mic'      => '<rect x="9" y="2.5" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0 0 14 0"/><path d="M12 18v3.5"/>',
		'chart'    => '<path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/>',
		'shield'   => '<path d="M12 2.5 4 6v6c0 5 3.4 8.6 8 9.5 4.6-.9 8-4.5 8-9.5V6z"/><path d="m8.5 12 2.5 2.5 4.5-5"/>',
		'spark'    => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M5.6 5.6l2.8 2.8M15.6 15.6l2.8 2.8M5.6 18.4l2.8-2.8M15.6 8.4l2.8-2.8"/>',
		'heart'    => '<path d="M12 20s-7.5-4.6-9-9.5C2 7 4.3 4.5 7.2 4.5c2 0 3.6 1.1 4.8 2.8 1.2-1.7 2.8-2.8 4.8-2.8 2.9 0 5.2 2.5 4.2 6C19.5 15.4 12 20 12 20Z"/>',
		'star'     => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
		'flame'    => '<path d="M12 21c-3.9 0-7-2.8-7-6.6 0-3.3 2.4-5.6 4-7.4.3 2 1.4 3.2 2.6 3.6C11.2 7 12.6 4.6 15 3c-.3 3 1.3 4.7 2.6 6.4 1 1.3 1.4 2.8 1.4 4.6 0 3.9-3.1 7-7 7Z"/>',
		'handshake'=> '<path d="m11 17 2 2a1.5 1.5 0 0 0 2-2"/><path d="m14 14 2.5 2.5a1.5 1.5 0 0 0 2-2L14.5 10.5"/><path d="M3 8l4-4 4 2 3-2 3 1 4 4-3 4"/><path d="m3 8 6 7a1.5 1.5 0 0 0 2-2"/>',
		'digital'  => '<rect x="3" y="4" width="18" height="12" rx="1.5"/><path d="M8 20h8M12 16v4"/>',
		'school'   => '<path d="m2 9 10-5 10 5-10 5z"/><path d="M6 11v5c0 1.5 2.7 3 6 3s6-1.5 6-3v-5"/>',
		'building' => '<path d="M3 21h18"/><path d="M5 21V8l7-4 7 4v13"/><path d="M9 21v-5h6v5"/><path d="M9 11h.01M15 11h.01"/>',
		'globe'    => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3Z"/>',
		'check'    => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
	);
}

function yej_icon( $name, $class = 'yej-icon' ) {
	$icons = yej_icons();
	if ( ! isset( $icons[ $name ] ) ) {
		$name = 'spark';
	}
	return '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>';
}

/**
 * Journal d'audit des opérations administratives.
 */
function yej_audit( $action, $details = '', $object_id = 0 ) {
	global $wpdb;
	$wpdb->insert(
		$wpdb->prefix . 'yej_audit',
		array(
			'user_id'    => get_current_user_id(),
			'action'     => substr( $action, 0, 64 ),
			'object_id'  => (int) $object_id,
			'details'    => is_scalar( $details ) ? (string) $details : wp_json_encode( $details ),
			'ip_hash'    => yej_ip_hash(),
			'created_at' => current_time( 'mysql' ),
		)
	);
}

/**
 * Récupère les textes d'un champ multi-lignes en tableau.
 */
function yej_meta_lines( $post_id, $key ) {
	return yej_lines( get_post_meta( $post_id, $key, true ) );
}

/**
 * Lien social (renvoie '' si vide).
 */
function yej_socials() {
	$out = array();
	foreach ( array( 'linkedin' => 'LinkedIn', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube', 'x' => 'X' ) as $k => $label ) {
		$url = trim( (string) yej_opt( 'social_' . $k ) );
		if ( $url ) {
			$out[ $k ] = array(
				'url'   => $url,
				'label' => $label,
			);
		}
	}
	return $out;
}

function yej_social_icon( $network ) {
	$paths = array(
		'linkedin'  => '<path fill="currentColor" stroke="none" d="M4.98 3.5C4.98 4.88 3.87 6 2.5 6S0 4.88 0 3.5 1.12 1 2.5 1s2.48 1.12 2.48 2.5zM.22 8h4.56v14H.22zM8 8h4.37v1.92h.06c.61-1.15 2.1-2.37 4.32-2.37 4.62 0 5.47 3.04 5.47 7V22h-4.56v-6.6c0-1.58-.03-3.6-2.2-3.6-2.2 0-2.53 1.72-2.53 3.49V22H8z" transform="translate(1 0) scale(.95)"/>',
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor"/>',
		'facebook'  => '<path fill="currentColor" stroke="none" d="M13.5 22v-8h2.7l.4-3.2h-3.1V8.8c0-.9.3-1.6 1.6-1.6h1.7V4.4c-.3 0-1.3-.1-2.5-.1-2.4 0-4.1 1.5-4.1 4.2v2.3H7.5V14h2.7v8z"/>',
		'youtube'   => '<rect x="2.5" y="5.5" width="19" height="13" rx="3.5"/><path fill="currentColor" stroke="none" d="m10 9 5 3-5 3z"/>',
		'x'         => '<path d="M4 4l16 16M20 4 4 20"/>',
	);
	$p = isset( $paths[ $network ] ) ? $paths[ $network ] : '';
	return '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true" focusable="false">' . $p . '</svg>';
}
