<?php
/**
 * Blocs dynamiques (éditeur de blocs) + shortcodes équivalents.
 */

defined( 'ABSPATH' ) || exit;

function yej_blocks_config() {
	$resources = array( '0' => 'Ressource principale (réglages)' );
	if ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		foreach ( get_posts( array( 'post_type' => 'yej_resource', 'posts_per_page' => 100, 'post_status' => array( 'publish', 'draft' ), 'lang' => '' ) ) as $r ) {
			$resources[ (string) $r->ID ] = $r->post_title . ( function_exists( 'pll_get_post_language' ) ? ' (' . strtoupper( (string) pll_get_post_language( $r->ID ) ) . ')' : '' );
		}
	}
	$icons = array();
	foreach ( array_keys( yej_icons() ) as $k ) {
		$icons[ $k ] = $k;
	}
	return array(
		'icon'            => array(
			'title'    => 'Icône',
			'icon'     => 'star-filled',
			'desc'     => 'Pictogramme de la charte (cartes d’expertise, valeurs, étapes).',
			'attrs'    => array(
				'name'  => array( 'type' => 'string', 'default' => 'sprout', 'control' => 'select', 'label' => 'Icône', 'options' => $icons ),
				'style' => array( 'type' => 'string', 'default' => 'badge', 'control' => 'select', 'label' => 'Style', 'options' => array( 'badge' => 'Pastille', 'plain' => 'Simple' ) ),
			),
		),
		'offers'          => array(
			'title' => 'Grille d’offres',
			'icon'  => 'portfolio',
			'desc'  => 'Cartes alimentées automatiquement par la rubrique Offres.',
			'attrs' => array(
				'count'    => array( 'type' => 'number', 'default' => 3, 'control' => 'number', 'label' => 'Nombre maximum (-1 = toutes)' ),
				'featured' => array( 'type' => 'boolean', 'default' => false, 'control' => 'toggle', 'label' => 'Uniquement les offres « mises en avant sur l’accueil »' ),
				'kind'     => array( 'type' => 'string', 'default' => 'main', 'control' => 'select', 'label' => 'Offres affichées', 'options' => array( 'main' => 'Offres principales', 'complement' => 'Offres complémentaires', 'all' => 'Toutes' ) ),
				'layout'   => array( 'type' => 'string', 'default' => 'cards', 'control' => 'select', 'label' => 'Présentation', 'options' => array( 'cards' => 'Cartes', 'detailed' => 'Détaillée (composantes)' ) ),
			),
		),
		'latest-posts'    => array(
			'title' => 'Articles récents',
			'icon'  => 'admin-post',
			'desc'  => 'Derniers articles publiés (mise à jour automatique).',
			'attrs' => array(
				'count' => array( 'type' => 'number', 'default' => 3, 'control' => 'number', 'label' => 'Nombre d’articles' ),
			),
		),
		'timeline'        => array(
			'title' => 'Chronologie du parcours',
			'icon'  => 'backup',
			'desc'  => 'Étapes gérées dans « Parcours (chronologie) ».',
			'attrs' => array(
				'category' => array( 'type' => 'string', 'default' => '', 'control' => 'select', 'label' => 'Rubrique', 'options' => array_merge( array( '' => 'Toutes' ), yej_milestone_categories() ) ),
				'grouped'  => array( 'type' => 'boolean', 'default' => true, 'control' => 'toggle', 'label' => 'Regrouper par rubrique' ),
			),
		),
		'achievements'    => array(
			'title' => 'Réalisations & références',
			'icon'  => 'awards',
			'desc'  => 'Cartes gérées dans « Réalisations & références ».',
			'attrs' => array(
				'place' => array( 'type' => 'string', 'default' => '', 'control' => 'select', 'label' => 'Filtrer par emplacement', 'options' => array( '' => 'Toutes', 'home' => 'Accueil', 'about' => 'À propos', 'method' => 'Méthode EPANWE' ) ),
				'count' => array( 'type' => 'number', 'default' => -1, 'control' => 'number', 'label' => 'Nombre maximum (-1 = toutes)' ),
			),
		),
		'resource-promo'  => array(
			'title' => 'Mise en avant d’une ressource',
			'icon'  => 'download',
			'desc'  => 'Encart lead magnet relié à une ressource (par défaut : ressource principale).',
			'attrs' => array(
				'resource' => array( 'type' => 'string', 'default' => '0', 'control' => 'select', 'label' => 'Ressource', 'options' => $resources ),
				'title'    => array( 'type' => 'string', 'default' => '', 'control' => 'text', 'label' => 'Titre (vide = titre de la ressource)' ),
				'text'     => array( 'type' => 'string', 'default' => '', 'control' => 'textarea', 'label' => 'Texte (vide = sous-titre)' ),
				'button'   => array( 'type' => 'string', 'default' => '', 'control' => 'text', 'label' => 'Texte du bouton' ),
			),
		),
		'resources-grid'  => array(
			'title' => 'Liste des ressources',
			'icon'  => 'grid-view',
			'desc'  => 'Toutes les ressources publiées dans la langue de la page.',
			'attrs' => array(),
		),
		'lead-form'       => array(
			'title' => 'Formulaire lead magnet',
			'icon'  => 'feedback',
			'desc'  => 'Formulaire de téléchargement relié à une ressource et au CRM.',
			'attrs' => array(
				'resource' => array( 'type' => 'string', 'default' => '0', 'control' => 'select', 'label' => 'Ressource', 'options' => $resources ),
			),
		),
		'contact-form'    => array(
			'title' => 'Formulaire de contact',
			'icon'  => 'email',
			'desc'  => 'Formulaire relié au CRM (objets modifiables dans Réglages > Formulaires).',
			'attrs' => array(),
		),
		'contact-info'    => array(
			'title' => 'Coordonnées',
			'icon'  => 'location',
			'desc'  => 'Email, téléphone, localisation et réseaux (Réglages du site).',
			'attrs' => array(),
		),
		'social-links'    => array(
			'title' => 'Réseaux sociaux',
			'icon'  => 'share',
			'desc'  => 'Icônes affichées uniquement si le lien est renseigné.',
			'attrs' => array(),
		),
		'cookie-settings' => array(
			'title' => 'Bouton préférences cookies',
			'icon'  => 'shield',
			'desc'  => 'Rouvre le panneau de consentement.',
			'attrs' => array(),
		),
	);
}

add_action(
	'init',
	function () {
		$cfg = yej_blocks_config();
		wp_register_script( 'yej-blocks', YEJ_URL . 'assets/blocks.js', array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-server-side-render', 'wp-i18n' ), YEJ_VERSION, true );
		foreach ( $cfg as $name => $b ) {
			$attrs = array(
				'className' => array( 'type' => 'string' ),
			);
			foreach ( $b['attrs'] as $k => $a ) {
				$attrs[ $k ] = array(
					'type'    => $a['type'],
					'default' => $a['default'],
				);
			}
			register_block_type(
				'yej/' . $name,
				array(
					'api_version'     => 3,
					'title'           => $b['title'],
					'category'        => 'yej',
					'editor_script'   => 'yej-blocks',
					'attributes'      => $attrs,
					'supports'        => array(
						'html'  => false,
						'align' => array( 'wide', 'full' ),
					),
					'render_callback' => function ( $atts ) use ( $name ) {
						$fn  = 'yej_block_' . str_replace( '-', '_', $name );
						$cls = ! empty( $atts['className'] ) ? ' ' . $atts['className'] : '';
						if ( ! empty( $atts['align'] ) ) {
							$cls .= ' align' . $atts['align'];
						}
						$html = function_exists( $fn ) ? call_user_func( $fn, $atts ) : '';
						if ( '' === $html ) {
							if ( ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || is_admin() ) {
								return '<div class="yej-empty">Bloc « ' . esc_html( $name ) . ' » : aucun contenu à afficher pour le moment.</div>';
							}
							return '';
						}
						return '<div class="yej-block yej-block--' . esc_attr( $name ) . esc_attr( $cls ) . '">' . $html . '</div>';
					},
				)
			);
			add_shortcode(
				'yej_' . str_replace( '-', '_', $name ),
				function ( $atts ) use ( $name, $b ) {
					$defaults = array();
					foreach ( $b['attrs'] as $k => $a ) {
						$defaults[ $k ] = $a['default'];
					}
					$atts = shortcode_atts( $defaults, $atts );
					$fn   = 'yej_block_' . str_replace( '-', '_', $name );
					return '<div class="yej-block yej-block--' . esc_attr( $name ) . '">' . call_user_func( $fn, $atts ) . '</div>';
				}
			);
		}
	}
);

add_action(
	'enqueue_block_editor_assets',
	function () {
		$cfg = yej_blocks_config();
		wp_localize_script( 'yej-blocks', 'YEJ_BLOCKS', $cfg );
	}
);

add_filter(
	'block_categories_all',
	function ( $cats ) {
		array_unshift(
			$cats,
			array(
				'slug'  => 'yej',
				'title' => 'Younes El Jaouhari',
				'icon'  => null,
			)
		);
		return $cats;
	}
);

/* -------------------------------------------------------------------------
 * Rendus
 * ---------------------------------------------------------------------- */

function yej_block_icon( $a ) {
	$style = isset( $a['style'] ) ? $a['style'] : 'badge';
	return '<span class="yej-icon-wrap yej-icon-wrap--' . esc_attr( $style ) . '">' . yej_icon( isset( $a['name'] ) ? $a['name'] : 'spark' ) . '</span>';
}

function yej_offer_cta( $offer, $lang ) {
	$label = get_post_meta( $offer->ID, '_yej_cta_label', true );
	$url   = get_post_meta( $offer->ID, '_yej_cta_url', true );
	if ( ! $url ) {
		$url = add_query_arg( 'offre', $offer->ID, yej_page_url( 'contact', $lang ) ) . '#yej-form';
	}
	return array(
		'label' => $label ? $label : yej_opt( 'cta_label', $lang ),
		'url'   => $url,
	);
}

function yej_block_offers( $a ) {
	$lang = yej_lang();
	$kind = isset( $a['kind'] ) ? $a['kind'] : 'main';
	$args = array(
		'count'    => isset( $a['count'] ) ? (int) $a['count'] : 3,
		'featured' => ! empty( $a['featured'] ),
	);
	if ( 'all' !== $kind ) {
		$args['complement'] = ( 'complement' === $kind );
	}
	if ( is_singular( 'yej_offer' ) ) {
		$args['exclude'] = array( get_the_ID() );
	}
	$offers = yej_get_offers( $args );
	if ( ! $offers ) {
		return '';
	}
	$detailed = isset( $a['layout'] ) && 'detailed' === $a['layout'];
	$o        = '<div class="yej-offers yej-offers--' . ( $detailed ? 'detailed' : 'cards' ) . ' yej-count-' . count( $offers ) . '">';
	foreach ( $offers as $i => $offer ) {
		$icon     = get_post_meta( $offer->ID, '_yej_icon', true );
		$kicker   = get_post_meta( $offer->ID, '_yej_kicker', true );
		$audience = get_post_meta( $offer->ID, '_yej_audience', true );
		$link     = get_permalink( $offer );
		$o       .= '<article class="yej-offer-card yej-reveal">';
		$o       .= '<div class="yej-offer-card__top">';
		if ( has_post_thumbnail( $offer ) && ! $detailed ) {
			$o .= '<div class="yej-offer-card__media">' . get_the_post_thumbnail( $offer, 'medium_large', array( 'loading' => 'lazy' ) ) . '</div>';
		} else {
			$o .= '<span class="yej-offer-card__num">' . esc_html( $kicker ? $kicker : sprintf( '%02d', $i + 1 ) ) . '</span>';
			$o .= '<span class="yej-icon-wrap yej-icon-wrap--badge">' . yej_icon( $icon ? $icon : 'spark' ) . '</span>';
		}
		$o .= '</div>';
		$o .= '<h3 class="yej-offer-card__title"><a href="' . esc_url( $link ) . '">' . esc_html( get_the_title( $offer ) ) . '</a></h3>';
		if ( has_excerpt( $offer ) ) {
			$o .= '<p class="yej-offer-card__text">' . esc_html( get_the_excerpt( $offer ) ) . '</p>';
		}
		if ( $audience ) {
			$o .= '<p class="yej-offer-card__audience"><span>' . esc_html( yej_t( 'audience', $lang ) ) . '</span>' . esc_html( $audience ) . '</p>';
		}
		if ( $detailed ) {
			$comp = yej_meta_lines( $offer->ID, '_yej_components' );
			if ( $comp ) {
				$o .= '<ul class="yej-checklist">';
				foreach ( $comp as $c ) {
					$o .= '<li>' . esc_html( $c ) . '</li>';
				}
				$o .= '</ul>';
			}
		}
		$o  .= '<div class="yej-offer-card__actions"><a class="yej-link-arrow" href="' . esc_url( $link ) . '">' . esc_html( yej_t( 'discover', $lang ) ) . '<span class="screen-reader-text"> : ' . esc_html( get_the_title( $offer ) ) . '</span></a>';
		if ( $detailed ) {
			$cta = yej_offer_cta( $offer, $lang );
			$o  .= '<a class="yej-btn yej-btn--primary yej-btn--sm" href="' . esc_url( $cta['url'] ) . '">' . esc_html( $cta['label'] ) . '</a>';
		}
		$o .= '</div></article>';
	}
	return $o . '</div>';
}

function yej_post_card( $p, $lang, $class = '' ) {
	$cats = get_the_category( $p->ID );
	$cat  = $cats ? $cats[0] : null;
	$o    = '<article class="yej-post-card yej-reveal ' . esc_attr( $class ) . '">';
	$o   .= '<a class="yej-post-card__media" href="' . esc_url( get_permalink( $p ) ) . '" tabindex="-1" aria-hidden="true">';
	if ( has_post_thumbnail( $p ) ) {
		$o .= get_the_post_thumbnail( $p, 'medium_large', array( 'loading' => 'lazy', 'alt' => '' ) );
	} else {
		$o .= '<span class="yej-post-card__ph"></span>';
	}
	$o .= '</a><div class="yej-post-card__body"><p class="yej-post-card__meta">';
	if ( $cat ) {
		$o .= '<a class="yej-tag" href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
	}
	$o .= '<time datetime="' . esc_attr( get_the_date( 'c', $p ) ) . '">' . esc_html( yej_date( $p, $lang ) ) . '</time>';
	if ( yej_opt( 'reading_time' ) ) {
		$o .= '<span>' . (int) yej_reading_time( $p ) . ' ' . esc_html( yej_t( 'min_read', $lang ) ) . '</span>';
	}
	$o .= '</p><h3 class="yej-post-card__title"><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></h3>';
	$o .= '<p class="yej-post-card__excerpt">' . esc_html( wp_trim_words( get_the_excerpt( $p ), 26 ) ) . '</p>';
	$o .= '<a class="yej-link-arrow" href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( yej_t( 'read_article', $lang ) ) . '<span class="screen-reader-text"> : ' . esc_html( get_the_title( $p ) ) . '</span></a>';
	return $o . '</div></article>';
}

function yej_date( $p, $lang ) {
	$ts = get_post_timestamp( $p );
	if ( 'en' === $lang ) {
		return wp_date( 'F j, Y', $ts );
	}
	$months = array( '', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre' );
	return wp_date( 'j', $ts ) . ' ' . $months[ (int) wp_date( 'n', $ts ) ] . ' ' . wp_date( 'Y', $ts );
}

function yej_reading_time( $p ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $p ) ) );
	return max( 1, (int) ceil( $words / 220 ) );
}

function yej_block_latest_posts( $a ) {
	$lang  = yej_lang();
	$q     = array(
		'post_type'           => 'post',
		'posts_per_page'      => max( 1, (int) ( isset( $a['count'] ) ? $a['count'] : 3 ) ),
		'ignore_sticky_posts' => true,
		'post_status'         => 'publish',
	);
	if ( function_exists( 'pll_current_language' ) ) {
		$q['lang'] = $lang;
	}
	$posts = get_posts( $q );
	if ( ! $posts ) {
		return '';
	}
	$o = '<div class="yej-posts-grid">';
	foreach ( $posts as $p ) {
		$o .= yej_post_card( $p, $lang );
	}
	$o .= '</div>';
	$blog = get_option( 'page_for_posts' );
	if ( function_exists( 'pll_get_post' ) && $blog ) {
		$blog = pll_get_post( $blog, $lang );
	}
	if ( $blog ) {
		$o .= '<p class="yej-center"><a class="yej-btn yej-btn--outline" href="' . esc_url( get_permalink( $blog ) ) . '">' . esc_html( yej_t( 'all_articles', $lang ) ) . '</a></p>';
	}
	return $o;
}

function yej_block_timeline( $a ) {
	$lang = yej_lang();
	$q    = array(
		'post_type'      => 'yej_milestone',
		'posts_per_page' => -1,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
		'post_status'    => 'publish',
	);
	if ( function_exists( 'pll_current_language' ) ) {
		$q['lang'] = $lang;
	}
	if ( ! empty( $a['category'] ) ) {
		$q['meta_key']   = '_yej_category'; // phpcs:ignore WordPress.DB.SlowDBQuery
		$q['meta_value'] = $a['category']; // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	$items = get_posts( $q );
	if ( ! $items ) {
		return '';
	}
	$groups = array();
	foreach ( $items as $it ) {
		$cat              = ! empty( $a['grouped'] ) ? (string) get_post_meta( $it->ID, '_yej_category', true ) : '';
		$groups[ $cat ][] = $it;
	}
	$o = '<div class="yej-timeline">';
	foreach ( $groups as $cat => $list ) {
		$o .= '<section class="yej-timeline__group">';
		if ( $cat && ! empty( $a['grouped'] ) ) {
			$o .= '<h3 class="yej-timeline__group-title">' . esc_html( yej_milestone_category_label( $cat, $lang ) ) . '</h3>';
		}
		$o .= '<ol class="yej-timeline__list">';
		foreach ( $list as $it ) {
			$period = get_post_meta( $it->ID, '_yej_period', true );
			$org    = get_post_meta( $it->ID, '_yej_org', true );
			$logo   = (int) get_post_meta( $it->ID, '_yej_logo_id', true );
			$o     .= '<li class="yej-timeline__item yej-reveal"><span class="yej-timeline__dot" aria-hidden="true"></span><div class="yej-timeline__card">';
			if ( has_post_thumbnail( $it ) ) {
				$o .= '<div class="yej-timeline__photo">' . get_the_post_thumbnail( $it, 'medium', array( 'loading' => 'lazy' ) ) . '</div>';
			}
			$o .= '<div class="yej-timeline__body">';
			if ( $period ) {
				$o .= '<p class="yej-timeline__period">' . esc_html( $period ) . '</p>';
			}
			$o .= '<h4 class="yej-timeline__title">' . esc_html( get_the_title( $it ) ) . '</h4>';
			if ( $org || $logo ) {
				$o .= '<p class="yej-timeline__org">' . ( $logo ? wp_get_attachment_image( $logo, 'thumbnail', false, array( 'class' => 'yej-timeline__logo', 'loading' => 'lazy' ) ) : '' ) . esc_html( $org ) . '</p>';
			}
			$txt = has_excerpt( $it ) ? get_the_excerpt( $it ) : wp_strip_all_tags( $it->post_content );
			if ( $txt ) {
				$o .= '<p class="yej-timeline__text">' . esc_html( $txt ) . '</p>';
			}
			$o .= '</div></div></li>';
		}
		$o .= '</ol></section>';
	}
	return $o . '</div>';
}

function yej_block_achievements( $a ) {
	$lang = yej_lang();
	$q    = array(
		'post_type'      => 'yej_achievement',
		'posts_per_page' => isset( $a['count'] ) ? (int) $a['count'] : -1,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		'post_status'    => 'publish',
	);
	if ( function_exists( 'pll_current_language' ) ) {
		$q['lang'] = $lang;
	}
	$items = get_posts( $q );
	if ( ! empty( $a['place'] ) ) {
		$items = array_values(
			array_filter(
				$items,
				function ( $p ) use ( $a ) {
					$places = (array) get_post_meta( $p->ID, '_yej_places', true );
					return in_array( $a['place'], $places, true );
				}
			)
		);
	}
	if ( ! $items ) {
		return '';
	}
	$o = '<div class="yej-achievements">';
	foreach ( $items as $it ) {
		$period = get_post_meta( $it->ID, '_yej_period', true );
		$org    = get_post_meta( $it->ID, '_yej_org', true );
		$fig    = get_post_meta( $it->ID, '_yej_figure', true );
		$figl   = get_post_meta( $it->ID, '_yej_figure_label', true );
		$logo   = (int) get_post_meta( $it->ID, '_yej_logo_id', true );
		$icon   = get_post_meta( $it->ID, '_yej_icon', true );
		$o     .= '<article class="yej-achievement yej-reveal">';
		if ( has_post_thumbnail( $it ) ) {
			$o .= '<div class="yej-achievement__media">' . get_the_post_thumbnail( $it, 'medium_large', array( 'loading' => 'lazy' ) ) . '</div>';
		}
		$o .= '<div class="yej-achievement__body">';
		if ( $logo ) {
			$o .= wp_get_attachment_image( $logo, 'thumbnail', false, array( 'class' => 'yej-achievement__logo', 'loading' => 'lazy' ) );
		} elseif ( ! has_post_thumbnail( $it ) ) {
			$o .= '<span class="yej-icon-wrap yej-icon-wrap--badge">' . yej_icon( $icon ? $icon : 'star' ) . '</span>';
		}
		if ( $fig ) {
			$o .= '<p class="yej-achievement__figure"><strong>' . esc_html( $fig ) . '</strong>' . ( $figl ? '<span>' . esc_html( $figl ) . '</span>' : '' ) . '</p>';
		}
		$meta = array_filter( array( $period, $org ) );
		if ( $meta ) {
			$o .= '<p class="yej-achievement__meta">' . esc_html( implode( ' · ', $meta ) ) . '</p>';
		}
		$o .= '<h3 class="yej-achievement__title">' . esc_html( get_the_title( $it ) ) . '</h3>';
		$txt = has_excerpt( $it ) ? get_the_excerpt( $it ) : wp_strip_all_tags( $it->post_content );
		if ( $txt ) {
			$o .= '<p class="yej-achievement__text">' . esc_html( $txt ) . '</p>';
		}
		$o .= '</div></article>';
	}
	return $o . '</div>';
}

function yej_resolve_resource( $id ) {
	$id   = (int) $id;
	$lang = yej_lang();
	if ( ! $id ) {
		$id = (int) yej_opt( 'main_resource', $lang );
	}
	if ( $id && function_exists( 'pll_get_post' ) ) {
		$tr = pll_get_post( $id, $lang );
		if ( $tr ) {
			$id = $tr;
		}
	}
	if ( ! $id ) {
		$q  = array(
			'post_type'      => 'yej_resource',
			'posts_per_page' => 1,
			'post_status'    => 'publish',
			'orderby'        => 'date',
			'order'          => 'ASC',
		);
		if ( function_exists( 'pll_current_language' ) ) {
			$q['lang'] = $lang;
		}
		$r  = get_posts( $q );
		$id = $r ? $r[0]->ID : 0;
	}
	$p = $id ? get_post( $id ) : null;
	return ( $p && 'publish' === $p->post_status ) ? $p : null;
}

function yej_resource_cover( $r, $size = 'large' ) {
	if ( has_post_thumbnail( $r ) ) {
		return get_the_post_thumbnail( $r, $size, array( 'class' => 'yej-cover__img', 'loading' => 'lazy' ) );
	}
	return '<div class="yej-cover__ph"><span>' . esc_html( get_the_title( $r ) ) . '</span></div>';
}

function yej_block_resource_promo( $a ) {
	$r = yej_resolve_resource( isset( $a['resource'] ) ? $a['resource'] : 0 );
	if ( ! $r ) {
		return '';
	}
	$lang  = yej_lang();
	$title = ! empty( $a['title'] ) ? $a['title'] : get_the_title( $r );
	$text  = ! empty( $a['text'] ) ? $a['text'] : get_post_meta( $r->ID, '_yej_subtitle', true );
	$btn   = ! empty( $a['button'] ) ? $a['button'] : yej_t( 'download_guide', $lang );
	$badge = get_post_meta( $r->ID, '_yej_badge', true );
	$o     = '<div class="yej-promo">';
	$o    .= '<div class="yej-promo__cover yej-cover">' . yej_resource_cover( $r ) . '</div>';
	$o    .= '<div class="yej-promo__body">';
	$o    .= '<p class="yej-eyebrow">' . esc_html( $badge ? $badge : yej_t( 'free_guide', $lang ) ) . '</p>';
	$o    .= '<h2 class="yej-promo__title">' . esc_html( $title ) . '</h2>';
	if ( $text ) {
		$o .= '<p class="yej-promo__text">' . esc_html( $text ) . '</p>';
	}
	$o .= '<p><a class="yej-btn yej-btn--lime" href="' . esc_url( get_permalink( $r ) ) . '#yej-form">' . esc_html( $btn ) . '</a></p>';
	return $o . '</div></div>';
}

function yej_block_resources_grid( $a ) {
	$lang = yej_lang();
	$q    = array(
		'post_type'      => 'yej_resource',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'DESC',
	);
	if ( function_exists( 'pll_current_language' ) ) {
		$q['lang'] = $lang;
	}
	$items = get_posts( $q );
	if ( ! $items ) {
		return '';
	}
	$o = '<div class="yej-resources">';
	foreach ( $items as $r ) {
		$badge = get_post_meta( $r->ID, '_yej_badge', true );
		$sub   = get_post_meta( $r->ID, '_yej_subtitle', true );
		$o    .= '<article class="yej-resource-card yej-reveal"><a class="yej-resource-card__cover yej-cover" href="' . esc_url( get_permalink( $r ) ) . '" tabindex="-1" aria-hidden="true">' . yej_resource_cover( $r, 'medium_large' ) . '</a><div class="yej-resource-card__body">';
		$o    .= '<p class="yej-eyebrow">' . esc_html( $badge ? $badge : yej_t( 'free_guide', $lang ) ) . '</p>';
		$o    .= '<h3><a href="' . esc_url( get_permalink( $r ) ) . '">' . esc_html( get_the_title( $r ) ) . '</a></h3>';
		if ( $sub ) {
			$o .= '<p>' . esc_html( $sub ) . '</p>';
		}
		$o .= '<a class="yej-btn yej-btn--primary yej-btn--sm" href="' . esc_url( get_permalink( $r ) ) . '#yej-form">' . esc_html( yej_t( 'get_guide', $lang ) ) . '</a></div></article>';
	}
	return $o . '</div>';
}

function yej_block_lead_form( $a ) {
	$r = yej_resolve_resource( isset( $a['resource'] ) ? $a['resource'] : 0 );
	return $r ? yej_render_lead_form( $r->ID ) : '';
}

function yej_block_contact_form( $a ) {
	return yej_render_contact_form( $a );
}

function yej_block_contact_info( $a ) {
	$lang  = yej_lang();
	$email = yej_opt( 'email' );
	$phone = yej_opt( 'phone' );
	$loc   = yej_opt( 'location', $lang );
	$o     = '<ul class="yej-contact-info">';
	if ( $email ) {
		$o .= '<li><span class="yej-contact-info__label">Email</span><a href="mailto:' . esc_attr( antispambot( $email ) ) . '">' . esc_html( antispambot( $email ) ) . '</a></li>';
	}
	if ( $phone ) {
		$o .= '<li><span class="yej-contact-info__label">' . esc_html( yej_t( 'phone', $lang ) ) . '</span><a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ) . '">' . esc_html( $phone ) . '</a></li>';
	}
	if ( $loc ) {
		$o .= '<li><span class="yej-contact-info__label">' . ( 'en' === $lang ? 'Location' : 'Localisation' ) . '</span><span>' . esc_html( $loc ) . '</span></li>';
	}
	$o     .= '</ul>';
	$social = yej_block_social_links( array() );
	if ( $social ) {
		$o .= '<p class="yej-contact-info__label">' . esc_html( yej_t( 'follow', $lang ) ) . '</p>' . $social;
	}
	return $o;
}

function yej_block_social_links( $a ) {
	$s = yej_socials();
	if ( ! $s ) {
		return '';
	}
	$o = '<ul class="yej-social">';
	foreach ( $s as $k => $n ) {
		$o .= '<li><a href="' . esc_url( $n['url'] ) . '" target="_blank" rel="noopener me" aria-label="' . esc_attr( $n['label'] ) . '">' . yej_social_icon( $k ) . '</a></li>';
	}
	return $o . '</ul>';
}

function yej_block_cookie_settings( $a ) {
	return '<button type="button" class="yej-btn yej-btn--outline" data-yej-cookies-open>' . esc_html( yej_t( 'cookies_manage' ) ) . '</button>';
}
