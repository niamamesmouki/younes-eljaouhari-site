<?php
/**
 * Bilinguisme (FR/EN) — intégration Polylang.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Rend les contenus personnalisés traduisibles.
 */
add_filter(
	'pll_get_post_types',
	function ( $types, $is_settings ) {
		foreach ( array( 'yej_offer', 'yej_resource', 'yej_milestone', 'yej_achievement' ) as $t ) {
			$types[ $t ] = $t;
		}
		return $types;
	},
	10,
	2
);

/**
 * Les métadonnées propres à chaque langue ne sont jamais synchronisées
 * (une modification FR n'écrase pas la version EN).
 */
add_filter(
	'pll_copy_post_metas',
	function ( $metas ) {
		return array_values(
			array_filter(
				(array) $metas,
				function ( $m ) {
					return 0 !== strpos( $m, '_yej_' );
				}
			)
		);
	}
);

/**
 * Sélecteur de langue FR | EN conservant la page consultée.
 */
function yej_language_switcher( $class = 'yej-lang' ) {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return '';
	}
	$langs = pll_the_languages(
		array(
			'raw'                    => 1,
			'hide_if_empty'          => 0,
			'hide_if_no_translation' => 0,
			'force_home'             => 0,
		)
	);
	if ( empty( $langs ) ) {
		return '';
	}
	$items = array();
	foreach ( $langs as $l ) {
		$label = strtoupper( $l['slug'] );
		if ( ! empty( $l['current_lang'] ) ) {
			$items[] = '<span class="' . esc_attr( $class ) . '__item is-current" aria-current="true" lang="' . esc_attr( $l['slug'] ) . '"><abbr title="' . esc_attr( $l['name'] ) . '">' . esc_html( $label ) . '</abbr></span>';
		} else {
			$items[] = '<a class="' . esc_attr( $class ) . '__item" href="' . esc_url( $l['url'] ) . '" hreflang="' . esc_attr( $l['slug'] ) . '" lang="' . esc_attr( $l['slug'] ) . '"><abbr title="' . esc_attr( $l['name'] ) . '">' . esc_html( $label ) . '</abbr></a>';
		}
	}
	return '<nav class="' . esc_attr( $class ) . '" aria-label="Language">' . implode( '<span class="' . esc_attr( $class ) . '__sep" aria-hidden="true">|</span>', $items ) . '</nav>';
}

/**
 * Colonne "traduction à mettre à jour" : signale quand la version FR a été modifiée
 * après la version EN (ou inversement).
 */
add_action(
	'save_post',
	function ( $post_id, $post ) {
		if ( wp_is_post_revision( $post_id ) || 'auto-draft' === $post->post_status ) {
			return;
		}
		update_post_meta( $post_id, '_yej_content_updated', time() );
	},
	10,
	2
);

function yej_translation_outdated( $post_id ) {
	if ( ! function_exists( 'pll_get_post_translations' ) ) {
		return false;
	}
	$tr   = pll_get_post_translations( $post_id );
	$mine = (int) get_post_meta( $post_id, '_yej_content_updated', true );
	foreach ( $tr as $lang => $id ) {
		if ( (int) $id === (int) $post_id ) {
			continue;
		}
		$other = (int) get_post_meta( $id, '_yej_content_updated', true );
		if ( $other && $mine && ( $other - $mine ) > 60 ) {
			return $lang;
		}
	}
	return false;
}

foreach ( array( 'page', 'post', 'yej_offer', 'yej_resource' ) as $yej_pt ) {
	add_filter(
		"manage_{$yej_pt}_posts_columns",
		function ( $cols ) {
			if ( function_exists( 'pll_get_post_translations' ) ) {
				$cols['yej_tr'] = 'Traduction';
			}
			return $cols;
		},
		20
	);
	add_action(
		"manage_{$yej_pt}_posts_custom_column",
		function ( $col, $post_id ) {
			if ( 'yej_tr' !== $col ) {
				return;
			}
			$tr = function_exists( 'pll_get_post_translations' ) ? pll_get_post_translations( $post_id ) : array();
			if ( count( $tr ) < 2 ) {
				echo '<span class="yej-badge yej-badge--warn">Non traduite</span>';
				return;
			}
			$outdated = yej_translation_outdated( $post_id );
			if ( $outdated ) {
				echo '<span class="yej-badge yej-badge--info">À mettre à jour (' . esc_html( strtoupper( $outdated ) ) . ' modifiée)</span>';
			} else {
				echo '<span class="yej-badge yej-badge--ok">À jour</span>';
			}
		},
		10,
		2
	);
}

/**
 * Notice dans l'éditeur si la traduction associée est plus récente.
 */
add_action(
	'admin_notices',
	function () {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'post' !== $screen->base || empty( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$post_id  = absint( $_GET['post'] ); // phpcs:ignore WordPress.Security.NonceVerification
		$outdated = yej_translation_outdated( $post_id );
		if ( $outdated ) {
			echo '<div class="notice notice-info"><p>La version <strong>' . esc_html( strtoupper( $outdated ) ) . '</strong> de ce contenu a été modifiée plus récemment. Pensez à vérifier si cette traduction doit être mise à jour.</p></div>';
		}
	}
);

/**
 * URL identiques d'une langue à l'autre (ex. /fr/contact/ et /en/contact/) :
 * autorise le même slug pour des pages de langues différentes…
 */
add_filter(
	'wp_unique_post_slug',
	function ( $slug, $post_id, $status, $type, $parent, $original ) {
		if ( 'page' !== $type || $slug === $original || ! function_exists( 'pll_get_post_language' ) || ! $post_id ) {
			return $slug;
		}
		$lang = pll_get_post_language( $post_id );
		if ( ! $lang ) {
			return $slug;
		}
		global $wpdb;
		$ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM $wpdb->posts WHERE post_name = %s AND post_type = 'page' AND ID != %d AND post_parent = %d AND post_status NOT IN ('trash','auto-draft','inherit')", $original, $post_id, $parent ) );
		foreach ( $ids as $id ) {
			if ( pll_get_post_language( $id ) === $lang ) {
				return $slug;
			}
		}
		return $original;
	},
	10,
	6
);

/**
 * … et résout la bonne page selon la langue de l'URL.
 */
add_filter(
	'request',
	function ( $qv ) {
		if ( empty( $qv['pagename'] ) || empty( $qv['lang'] ) || ! function_exists( 'pll_get_post_language' ) ) {
			return $qv;
		}
		$path  = trim( $qv['pagename'], '/' );
		$parts = explode( '/', $path );
		$slug  = end( $parts );
		global $wpdb;
		$ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM $wpdb->posts WHERE post_name = %s AND post_type = 'page' AND post_status IN ('publish','private','draft','pending','future')", $slug ) );
		if ( count( $ids ) < 2 ) {
			return $qv;
		}
		foreach ( $ids as $id ) {
			if ( pll_get_post_language( $id ) === $qv['lang'] && trim( get_page_uri( $id ), '/' ) === $path ) {
				$qv['page_id'] = (int) $id;
				unset( $qv['pagename'] );
				break;
			}
		}
		return $qv;
	},
	5
);
