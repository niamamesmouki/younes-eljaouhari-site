<?php
/**
 * Thème Younes El Jaouhari.
 */

defined( 'ABSPATH' ) || exit;

define( 'YEJT_VERSION', '1.0.0.1' );

/* Compatibilité si l'extension YEJ Core est désactivée. */
if ( ! function_exists( 'yej_opt' ) ) {
	function yej_opt( $k, $l = null ) {
		$d = array(
			'site_name'      => get_bloginfo( 'name' ),
			'cta_label'      => 'Contact',
			'copyright'      => '© Younes EL JAOUHARI - Tous droits réservés.',
			'color_navy'     => '#0E1A2E',
			'color_ivory'    => '#F7F3EA',
			'color_beige'    => '#D9C3A0',
			'color_teal'     => '#2A8D84',
			'color_lime'     => '#C8F23C',
			'color_text'     => '#202A35',
		);
		return isset( $d[ $k ] ) ? $d[ $k ] : '';
	}
	function yej_t( $k, $l = null ) {
		return $k;
	}
	function yej_lang() {
		return 'fr';
	}
	function yej_page_url( $r, $l = null ) {
		return home_url( '/' );
	}
	function yej_language_switcher() {
		return '';
	}
	function yej_socials() {
		return array();
	}
	add_action(
		'admin_notices',
		function () {
			echo '<div class="notice notice-error"><p>Le thème Younes El Jaouhari nécessite l’extension <strong>YEJ Core</strong>.</p></div>';
		}
	);
}

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'custom-logo' );
		remove_theme_support( 'core-block-patterns' );
		add_editor_style( array( 'assets/css/fonts.css', 'assets/css/main.css', 'assets/css/editor.css' ) );
		register_nav_menus(
			array(
				'primary' => 'Navigation principale',
				'footer'  => 'Pied de page — navigation',
				'legal'   => 'Pied de page — informations légales',
			)
		);
		add_image_size( 'yej-card', 720, 450, true );
		add_image_size( 'yej-portrait', 900, 1125, true );
	}
);

/**
 * Feuilles de style et scripts (polices auto-hébergées, aucun appel externe).
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		$dir = get_template_directory_uri();
		wp_enqueue_style( 'yejt-fonts', $dir . '/assets/css/fonts.css', array(), YEJT_VERSION );
		wp_enqueue_style( 'yejt-main', $dir . '/assets/css/main.css', array( 'yejt-fonts' ), YEJT_VERSION );
		wp_add_inline_style( 'yejt-main', yejt_root_css() );
		wp_enqueue_script( 'yejt-main', $dir . '/assets/js/main.js', array(), YEJT_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_dequeue_style( 'classic-theme-styles' );
	}
);

add_action(
	'wp_head',
	function () {
		$dir = get_template_directory_uri();
		echo '<link rel="preload" href="' . esc_url( $dir . '/assets/fonts/inter-latin-wght-normal.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	},
	1
);

add_action(
	'enqueue_block_editor_assets',
	function () {
		wp_add_inline_style( 'wp-block-library', yejt_root_css() );
	}
);
add_filter(
	'block_editor_settings_all',
	function ( $s ) {
		$s['styles'][] = array( 'css' => yejt_root_css() );
		return $s;
	}
);

/**
 * Variables CSS issues des réglages (couleurs, typographies, arrondis).
 */
function yejt_font_stack( $key ) {
	$stacks = array(
		'inter'        => '"Inter", "Inter Variable", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif',
		'manrope'      => '"Manrope", "Inter", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif',
		'source-serif' => '"Source Serif 4", "Source Serif", Georgia, "Times New Roman", serif',
		'system'       => 'system-ui, -apple-system, "Segoe UI", Roboto, sans-serif',
	);
	return isset( $stacks[ $key ] ) ? $stacks[ $key ] : $stacks['inter'];
}

function yejt_root_css() {
	$radius = array(
		'none'  => '0px',
		'soft'  => '14px',
		'round' => '24px',
	);
	$r      = yej_opt( 'radius' );
	$css    = ':root{';
	$css   .= '--yej-font-heading:' . yejt_font_stack( yej_opt( 'font_heading' ) ) . ';';
	$css   .= '--yej-font-body:' . yejt_font_stack( yej_opt( 'font_body' ) ) . ';';
	$css   .= '--yej-font-quote:' . yejt_font_stack( yej_opt( 'font_quote' ) ? yej_opt( 'font_quote' ) : 'source-serif' ) . ';';
	$css   .= '--yej-radius:' . ( isset( $radius[ $r ] ) ? $radius[ $r ] : '14px' ) . ';';
	foreach ( array( 'navy', 'ivory', 'beige', 'teal', 'lime', 'text' ) as $c ) {
		$v = sanitize_hex_color( yej_opt( 'color_' . $c ) );
		if ( $v ) {
			$css .= '--wp--preset--color--' . ( 'text' === $c ? 'ink' : $c ) . ':' . $v . ';';
		}
	}
	$css .= '}';
	if ( ! yej_opt( 'animations' ) ) {
		$css .= '.yej-reveal{opacity:1!important;transform:none!important}';
	}
	return $css;
}

/**
 * La palette de l'éditeur suit les couleurs des réglages.
 */
add_filter(
	'wp_theme_json_data_theme',
	function ( $theme_json ) {
		if ( ! function_exists( 'yej_settings' ) ) {
			return $theme_json;
		}
		$names   = array(
			'navy'  => 'Bleu nuit',
			'ivory' => 'Ivoire',
			'beige' => 'Beige chaud',
			'teal'  => 'Vert-bleu EPANWE',
			'lime'  => 'Vert fluo (accent)',
			'text'  => 'Texte principal',
		);
		$palette = array();
		foreach ( $names as $slug => $name ) {
			$palette[] = array(
				'slug'  => 'text' === $slug ? 'ink' : $slug,
				'name'  => $name,
				'color' => yej_opt( 'color_' . $slug ),
			);
		}
		$palette[] = array(
			'slug'  => 'white',
			'name'  => 'Blanc',
			'color' => '#FFFFFF',
		);
		return $theme_json->update_with(
			array(
				'version'  => 3,
				'settings' => array( 'color' => array( 'palette' => $palette ) ),
			)
		);
	}
);

add_filter(
	'excerpt_length',
	function () {
		return 32;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

/**
 * Classes du body : en-tête sombre sur les pages composées.
 */
add_filter(
	'body_class',
	function ( $c ) {
		if ( is_page_template( 'template-composed.php' ) || is_front_page() ) {
			$c[] = 'yej-composed';
		}
		return $c;
	}
);

/**
 * Menu de secours si aucun menu n'est attribué.
 */
function yejt_fallback_menu() {
	echo '<ul class="yej-nav__list"><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Accueil', 'younes-eljaouhari' ) . '</a></li></ul>';
}

function yejt_cta_url() {
	$u = yej_opt( 'cta_url' );
	return $u ? $u : yej_page_url( 'contact' );
}

/**
 * Logo ou nom typographique.
 */
function yejt_brand() {
	$logo = (int) yej_opt( 'logo_id' );
	$home = function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
	echo '<a class="yej-brand" href="' . esc_url( $home ) . '" rel="home">';
	if ( $logo ) {
		echo wp_get_attachment_image( $logo, 'medium', false, array( 'class' => 'yej-brand__logo', 'alt' => esc_attr( yej_opt( 'site_name' ) ) ) );
	} else {
		echo '<span class="yej-brand__name">' . esc_html( yej_opt( 'person_name' ) ? yej_opt( 'person_name' ) : yej_opt( 'site_name' ) ) . '</span><span class="yej-brand__dot" aria-hidden="true"></span>';
	}
	echo '</a>';
}

/**
 * Partage social (sans script tiers).
 */
function yejt_share_links() {
	$url   = rawurlencode( get_permalink() );
	$title = rawurlencode( get_the_title() );
	$links = array(
		'linkedin' => array( 'LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url ),
		'facebook' => array( 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $url ),
		'x'        => array( 'X', 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title ),
		'whatsapp' => array( 'WhatsApp', 'https://wa.me/?text=' . $title . '%20' . $url ),
		'email'    => array( 'Email', 'mailto:?subject=' . $title . '&body=' . $url ),
	);
	echo '<div class="yej-share"><span class="yej-share__label">' . esc_html( yej_t( 'share' ) ) . '</span><ul>';
	foreach ( $links as $k => $l ) {
		echo '<li><a href="' . esc_url( $l[1] ) . '" target="_blank" rel="noopener" class="yej-share__' . esc_attr( $k ) . '">' . esc_html( $l[0] ) . '</a></li>';
	}
	echo '<li><button type="button" class="yej-share__copy" data-copy="' . esc_attr( get_permalink() ) . '" data-done="' . esc_attr( 'en' === yej_lang() ? 'Link copied' : 'Lien copié' ) . '">' . esc_html( 'en' === yej_lang() ? 'Copy link' : 'Copier le lien' ) . '</button></li>';
	echo '</ul></div>';
}

/**
 * Bandeau de titre des pages standards.
 */
function yejt_page_header( $title, $eyebrow = '', $intro = '' ) {
	echo '<header class="yej-page-header"><div class="yej-container">';
	if ( $eyebrow ) {
		echo '<p class="yej-eyebrow">' . esc_html( $eyebrow ) . '</p>';
	}
	echo '<h1 class="yej-page-header__title">' . esc_html( $title ) . '</h1>';
	if ( $intro ) {
		echo '<p class="yej-page-header__intro">' . esc_html( $intro ) . '</p>';
	}
	echo '</div></header>';
}

/**
 * Bloc CTA de fin de page.
 */
function yejt_cta_band( $title, $button = '', $url = '' ) {
	$button = $button ? $button : yej_opt( 'cta_label' );
	$url    = $url ? $url : yejt_cta_url();
	echo '<section class="yej-cta-band"><div class="yej-container"><h2 class="yej-cta-band__title">' . esc_html( $title ) . '</h2><a class="yej-btn yej-btn--lime" href="' . esc_url( $url ) . '">' . esc_html( $button ) . '</a></div></section>';
}
