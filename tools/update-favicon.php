<?php
/**
 * Favicon du site (icône de site WordPress) — décembre 2026.
 * Modifiable ensuite dans Apparence > Personnaliser > Identité du site.
 * Ne s'exécute qu'une fois (option yej_favicon_rev).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$yej_rev = '2026-12-17';
if ( get_option( 'yej_favicon_rev' ) === $yej_rev && ! getenv( 'YEJ_FORCE_FAVICON' ) ) {
	echo "FAVICON: deja a jour ($yej_rev)\n";
	return;
}
wp_set_current_user( 1 );
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$yej_tmp = wp_tempnam( 'favicon-yej.png' );
copy( __DIR__ . '/img/favicon-yej.png', $yej_tmp );
$yej_id = media_handle_sideload( array( 'name' => 'favicon-younes-el-jaouhari.png', 'tmp_name' => $yej_tmp ), 0, 'Favicon Younes El Jaouhari' );
if ( is_wp_error( $yej_id ) ) {
	fwrite( STDERR, 'FAVICON: ' . $yej_id->get_error_message() . "\n" );
	exit( 1 );
}
update_post_meta( $yej_id, '_wp_attachment_context', 'site-icon' );
update_option( 'site_icon', $yej_id );
update_option( 'yej_favicon_rev', $yej_rev, false );
echo "FAVICON-OK (#$yej_id)\n";
