<?php
/**
 * Page de téléchargement du guide : photo du colloque dans la section auteur (FR/EN).
 * Modifiable ensuite dans la fiche de la ressource (champ « Photo de l’auteur »).
 * Ne s'exécute qu'une fois (option yej_guide_photo_rev).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$yej_rev = '2026-12-17';
if ( get_option( 'yej_guide_photo_rev' ) === $yej_rev && ! getenv( 'YEJ_FORCE_GUIDE_PHOTO' ) ) {
	echo "GUIDE-PHOTO: deja a jour ($yej_rev)\n";
	return;
}
$yej_ph  = get_option( 'yej_article_photos', array() );
$yej_map = get_option( 'yej_setup_map', array() );
if ( empty( $yej_ph['photoA'] ) || empty( $yej_map['resource-guide-5-questions'] ) ) {
	fwrite( STDERR, "GUIDE-PHOTO: photo ou guide introuvable\n" );
	exit( 1 );
}
foreach ( $yej_map['resource-guide-5-questions'] as $yej_l => $yej_id ) {
	update_post_meta( (int) $yej_id, '_yej_author_photo', (int) $yej_ph['photoA'] );
	echo "GUIDE-PHOTO: $yej_l #$yej_id -> #{$yej_ph['photoA']}\n";
}
update_option( 'yej_guide_photo_rev', $yej_rev, false );
echo "GUIDE-PHOTO-OK\n";
