<?php
/**
 * Mise à jour ponctuelle des 3 articles du blog (FR/EN) — décembre 2026.
 *
 * Exécuté par le conteneur d'installation : wp eval-file tools/update-articles.php
 * Ne modifie que les 6 articles (titre, contenu, extrait, slug, SEO) et ajoute
 * 2 photos à la médiathèque. Ne s'exécute qu'une fois (option yej_articles_rev).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$yej_rev = '2026-12-17';
if ( get_option( 'yej_articles_rev' ) === $yej_rev && ! getenv( 'YEJ_FORCE_ARTICLES' ) ) {
	echo "ARTICLES: deja a jour ($yej_rev)\n";
	return;
}

wp_set_current_user( 1 );
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$yej_data = json_decode( file_get_contents( __DIR__ . '/articles-2026-12.json' ), true );
if ( ! $yej_data ) {
	fwrite( STDERR, "ARTICLES: JSON illisible\n" );
	exit( 1 );
}

// 1. Photos (une seule fois, réutilisées ensuite).
$yej_photo_ids = get_option( 'yej_article_photos', array() );
foreach ( $yej_data['_photos'] as $yej_key => $yej_p ) {
	if ( ! empty( $yej_photo_ids[ $yej_key ] ) && get_post( $yej_photo_ids[ $yej_key ] ) ) {
		continue;
	}
	$yej_tmp = download_url( $yej_p['url'], 120 );
	if ( is_wp_error( $yej_tmp ) ) {
		fwrite( STDERR, "ARTICLES: telechargement $yej_key impossible : " . $yej_tmp->get_error_message() . "\n" );
		exit( 1 );
	}
	$yej_id = media_handle_sideload( array( 'name' => $yej_p['file'], 'tmp_name' => $yej_tmp ), 0, $yej_p['title'] );
	if ( is_wp_error( $yej_id ) ) {
		@unlink( $yej_tmp );
		fwrite( STDERR, "ARTICLES: import $yej_key impossible : " . $yej_id->get_error_message() . "\n" );
		exit( 1 );
	}
	$yej_photo_ids[ $yej_key ] = $yej_id;
	update_option( 'yej_article_photos', $yej_photo_ids, false );
	echo "ARTICLES: photo $yej_key importee (#$yej_id)\n";
}

// 2. Liens des boutons.
function yej_upd_link( $kind, $lang ) {
	if ( 'guide' === $kind ) {
		$slug = 'fr' === $lang ? '5-questions-essentielles-programme-jeunesse' : '5-essential-questions-youth-programme';
		$p    = get_page_by_path( $slug, OBJECT, 'yej_resource' );
		return $p ? get_permalink( $p ) : yej_page_url( 'resources', $lang );
	}
	return yej_page_url( 'method' === $kind ? 'method' : 'contact', $lang );
}

// 3. Blocs.
function yej_upd_img( $id, $alt, $caption ) {
	$id  = (int) $id;
	$src = wp_get_attachment_image_src( $id, 'large' );
	if ( ! $src ) {
		return '';
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	$cap = $caption ? '<figcaption class="wp-element-caption">' . $caption . '</figcaption>' : '';
	if ( $src[2] > $src[1] * 1.1 ) {
		// Photo verticale : largeur limitée et centrée pour ne pas envahir la page.
		return '<!-- wp:image {"id":' . $id . ',"width":"560px","sizeSlug":"large","linkDestination":"none","align":"center"} -->' . "\n"
			. '<figure class="wp-block-image aligncenter size-large is-resized"><img src="' . esc_url( $src[0] ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . $id . '" style="width:560px"/>' . $cap . "</figure>\n<!-- /wp:image -->";
	}
	return '<!-- wp:image {"id":' . $id . ',"sizeSlug":"large","linkDestination":"none"} -->' . "\n"
		. '<figure class="wp-block-image size-large"><img src="' . esc_url( $src[0] ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . $id . '"/>' . $cap . "</figure>\n<!-- /wp:image -->";
}

function yej_upd_blocks( $blocks, $lang, $photos, &$btn_n ) {
	$out = '';
	foreach ( $blocks as $b ) {
		switch ( $b[0] ) {
			case 'h2':
				$out .= YEJ_B::h( $b[1], 2 );
				break;
			case 'h3':
				$out .= YEJ_B::h( $b[1], 3 );
				break;
			case 'p':
				$out .= YEJ_B::p( $b[1] );
				break;
			case 'ul':
				$out .= YEJ_B::ul( $b[1] );
				break;
			case 'img':
				$out .= yej_upd_img( isset( $photos[ $b[1] ] ) ? $photos[ $b[1] ] : 0, $b[2], $b[3] );
				break;
			case 'sign':
				$out .= YEJ_B::p( '<strong>' . esc_html( $b[1][0] ) . '</strong><br>' . esc_html( $b[1][1] ) . '<br>' . esc_html( $b[1][2] ), 'yej-article-cta__sign' );
				break;
			case 'button':
				$cls  = 0 === $btn_n ? 'yej-btn-lime' : 'yej-btn-outline';
				$out .= YEJ_B::buttons( array( array( esc_html( $b[1] ), yej_upd_link( $b[2], $lang ), $cls ) ) );
				$btn_n++;
				break;
		}
	}
	return $out;
}

$yej_map = get_option( 'yej_setup_map', array() );
foreach ( array( 'post-0', 'post-1', 'post-2' ) as $yej_key ) {
	foreach ( array( 'fr', 'en' ) as $yej_l ) {
		$yej_a  = $yej_data[ $yej_key ][ $yej_l ];
		$yej_id = isset( $yej_map[ $yej_key ][ $yej_l ] ) ? (int) $yej_map[ $yej_key ][ $yej_l ] : 0;
		if ( ! $yej_id || 'post' !== get_post_type( $yej_id ) ) {
			fwrite( STDERR, "ARTICLES: article $yej_key/$yej_l introuvable\n" );
			exit( 1 );
		}
		$yej_btn = 0;
		$yej_html = yej_upd_blocks( $yej_a['blocks'], $yej_l, $yej_photo_ids, $yej_btn );
		$yej_cta  = YEJ_B::h( esc_html( $yej_a['cta']['title'] ), 2 ) . yej_upd_blocks( $yej_a['cta']['blocks'], $yej_l, $yej_photo_ids, $yej_btn );
		$yej_html .= '<!-- wp:group {"className":"yej-article-cta","style":{"spacing":{"padding":{"top":"2.25rem","right":"2.25rem","bottom":"2.25rem","left":"2.25rem"}},"border":{"radius":"16px"}},"backgroundColor":"navy","textColor":"ivory","layout":{"type":"constrained"}} -->' . "\n"
			. '<div class="wp-block-group yej-article-cta has-ivory-color has-navy-background-color has-text-color has-background" style="border-radius:16px;padding-top:2.25rem;padding-right:2.25rem;padding-bottom:2.25rem;padding-left:2.25rem">'
			. $yej_cta . "</div>\n<!-- /wp:group -->";

		$yej_args = array(
			'ID'           => $yej_id,
			'post_title'   => $yej_a['title'],
			'post_excerpt' => $yej_a['excerpt'],
			'post_content' => $yej_html,
		);
		if ( ! empty( $yej_a['slug'] ) ) {
			$yej_args['post_name'] = $yej_a['slug'];
		}
		$yej_r = wp_update_post( wp_slash( $yej_args ), true );
		if ( is_wp_error( $yej_r ) ) {
			fwrite( STDERR, "ARTICLES: $yej_key/$yej_l : " . $yej_r->get_error_message() . "\n" );
			exit( 1 );
		}
		if ( ! empty( $yej_a['seo_title'] ) ) {
			update_post_meta( $yej_id, '_yej_seo_title', $yej_a['seo_title'] );
		}
		if ( ! empty( $yej_a['seo_desc'] ) ) {
			update_post_meta( $yej_id, '_yej_seo_desc', $yej_a['seo_desc'] );
		}
		update_post_meta( $yej_id, '_yej_content_updated', time() );
		echo "ARTICLES: $yej_key/$yej_l -> " . get_permalink( $yej_id ) . "\n";
	}
}
update_option( 'yej_articles_rev', $yej_rev, false );
echo "ARTICLES-OK\n";
