<?php
/**
 * Photos des pages Accueil et À propos — décembre 2026.
 *
 * - Visuel du hero (Accueil + À propos, FR/EN) : portrait en extérieur (photoB).
 * - Section « Le fondateur » de l'accueil (FR/EN) : photo du colloque de Tunis (photoA).
 * Ne touche qu'à ces blocs image. Ne s'exécute qu'une fois (option yej_photos_rev).
 * Les photos sont celles importées par update-articles.php (option yej_article_photos).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$yej_rev = '2026-12-17';
if ( get_option( 'yej_photos_rev' ) === $yej_rev && ! getenv( 'YEJ_FORCE_PHOTOS' ) ) {
	echo "PHOTOS: deja a jour ($yej_rev)\n";
	return;
}
wp_set_current_user( 1 );

$yej_ph = get_option( 'yej_article_photos', array() );
if ( empty( $yej_ph['photoA'] ) || empty( $yej_ph['photoB'] ) ) {
	fwrite( STDERR, "PHOTOS: photos introuvables\n" );
	exit( 1 );
}

$yej_alts = array(
	'portrait' => array( 'fr' => 'Portrait de Younes El Jaouhari', 'en' => 'Portrait of Younes El Jaouhari' ),
	'founder'  => array( 'fr' => 'Younes El Jaouhari lors d’un colloque international à Tunis', 'en' => 'Younes El Jaouhari at an international colloquium in Tunis' ),
);

/**
 * Remplace les blocs image dont la classe contient $class.
 */
function yej_swap_image( $content, $class, $id, $alt ) {
	$n   = 0;
	$out = preg_replace_callback(
		'#<!-- wp:image (\{.*?\}) -->.*?<!-- /wp:image -->#s',
		function ( $m ) use ( $class, $id, $alt, &$n ) {
			$a = json_decode( $m[1], true );
			if ( empty( $a['className'] ) || ! in_array( $class, explode( ' ', $a['className'] ), true ) ) {
				return $m[0];
			}
			$n++;
			$size = isset( $a['sizeSlug'] ) ? $a['sizeSlug'] : 'large';
			return YEJ_B::image( $id, $alt, $a['className'], $size );
		},
		$content
	);
	return array( $out, $n );
}

$yej_map = get_option( 'yej_setup_map', array() );
$yej_jobs = array(
	array( 'page-home', 'yej-portrait', $yej_ph['photoB'], 'portrait' ),
	array( 'page-about', 'yej-portrait', $yej_ph['photoB'], 'portrait' ),
	array( 'page-home', 'yej-img-tall', $yej_ph['photoA'], 'founder' ),
);
$yej_done = array();
foreach ( array( 'fr', 'en' ) as $yej_l ) {
	foreach ( $yej_jobs as $yej_j ) {
		$yej_id = isset( $yej_map[ $yej_j[0] ][ $yej_l ] ) ? (int) $yej_map[ $yej_j[0] ][ $yej_l ] : 0;
		if ( ! $yej_id ) {
			fwrite( STDERR, "PHOTOS: page {$yej_j[0]}/$yej_l introuvable\n" );
			exit( 1 );
		}
		$yej_c                  = isset( $yej_done[ $yej_id ] ) ? $yej_done[ $yej_id ] : get_post_field( 'post_content', $yej_id );
		list( $yej_c, $yej_n )  = yej_swap_image( $yej_c, $yej_j[1], $yej_j[2], $yej_alts[ $yej_j[3] ][ $yej_l ] );
		$yej_done[ $yej_id ]    = $yej_c;
		echo "PHOTOS: {$yej_j[0]}/$yej_l {$yej_j[1]} -> #{$yej_j[2]} ($yej_n bloc)\n";
		if ( 1 !== $yej_n ) {
			fwrite( STDERR, "PHOTOS: bloc {$yej_j[1]} non trouve dans {$yej_j[0]}/$yej_l\n" );
			exit( 1 );
		}
	}
}
foreach ( $yej_done as $yej_id => $yej_c ) {
	$yej_r = wp_update_post( wp_slash( array( 'ID' => $yej_id, 'post_content' => $yej_c ) ), true );
	if ( is_wp_error( $yej_r ) ) {
		fwrite( STDERR, 'PHOTOS: ' . $yej_r->get_error_message() . "\n" );
		exit( 1 );
	}
}
update_option( 'yej_photos_rev', $yej_rev, false );
echo "PHOTOS-OK\n";
