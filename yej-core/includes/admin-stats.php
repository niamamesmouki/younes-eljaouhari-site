<?php
/**
 * Statistiques : trafic (interne, sans cookie), contenus, acquisition, CRM.
 */

defined( 'ABSPATH' ) || exit;

function yej_stats_bars( $rows, $label_cb, $value_key = 'n' ) {
	if ( ! $rows ) {
		return '<p class="description">Pas encore de données.</p>';
	}
	$max = 0;
	foreach ( $rows as $r ) {
		$max = max( $max, (int) $r->$value_key );
	}
	$o = '<table class="yej-bars"><tbody>';
	foreach ( $rows as $r ) {
		$v   = (int) $r->$value_key;
		$pct = $max ? round( 100 * $v / $max ) : 0;
		$o  .= '<tr><th scope="row">' . call_user_func( $label_cb, $r ) . '</th><td><span class="yej-bar" style="width:' . (int) $pct . '%"></span></td><td class="yej-bars__v">' . number_format_i18n( $v ) . '</td></tr>';
	}
	return $o . '</tbody></table>';
}

function yej_stats_page() {
	if ( ! current_user_can( 'yej_view_stats' ) ) {
		wp_die( 'Permission refusée.' );
	}
	global $wpdb;
	$days  = isset( $_GET['days'] ) ? max( 1, min( 730, absint( $_GET['days'] ) ) ) : 30; // phpcs:ignore WordPress.Security.NonceVerification
	$since = gmdate( 'Y-m-d', strtotime( "-$days days" ) );
	$s     = $wpdb->prefix . 'yej_stats';
	$c     = YEJ_CRM::t( 'contacts' );
	$i     = YEJ_CRM::t( 'interactions' );

	$views    = (int) $wpdb->get_var( $wpdb->prepare( "SELECT SUM(views) FROM $s WHERE day >= %s", $since ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	$sessions = (int) $wpdb->get_var( $wpdb->prepare( "SELECT SUM(visitors) FROM $s WHERE day >= %s", $since ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	$contacts = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $c WHERE created_at >= %s", $since ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	$forms    = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $i WHERE type IN ('contact_form','lead_magnet') AND created_at >= %s", $since ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	$msgs     = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $i WHERE type = 'contact_form' AND created_at >= %s", $since ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	$leads    = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $i WHERE type = 'lead_magnet' AND created_at >= %s", $since ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	$qualif   = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $c WHERE status IN ('qualifie','rdv','proposition','gagne')" ); // phpcs:ignore WordPress.DB.PreparedSQL

	echo '<div class="wrap yej-wrap"><h1>Statistiques</h1><form method="get" class="yej-filters"><input type="hidden" name="page" value="yej-stats"><label>Période ';
	yej_select( 'days', array( '7' => '7 derniers jours', '30' => '30 derniers jours', '90' => '90 derniers jours', '365' => '12 derniers mois' ), (string) $days );
	echo '</label> <button class="button">Afficher</button></form>';

	echo '<div class="yej-kpis">';
	foreach ( array(
		array( $views, 'Pages vues' ),
		array( $sessions, 'Visites' ),
		array( $forms, 'Formulaires soumis' ),
		array( $contacts, 'Contacts créés' ),
		array( $msgs, 'Demandes de contact' ),
		array( $leads, 'Guides demandés' ),
		array( $qualif, 'Contacts qualifiés (total)' ),
	) as $k ) {
		echo '<div class="yej-kpi"><strong>' . esc_html( number_format_i18n( $k[0] ) ) . '</strong><span>' . esc_html( $k[1] ) . '</span></div>';
	}
	echo '</div>';

	echo '<div class="yej-grid-2">';
	// Pages les plus consultées.
	$top = $wpdb->get_results( $wpdb->prepare( "SELECT path, object_id, SUM(views) n FROM $s WHERE day >= %s GROUP BY path, object_id ORDER BY n DESC LIMIT 10", $since ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	echo '<div class="yej-card"><h2>Pages les plus consultées</h2>' . yej_stats_bars( // phpcs:ignore WordPress.Security.EscapeOutput
		$top,
		function ( $r ) {
			$t = $r->object_id ? get_the_title( $r->object_id ) : '';
			return esc_html( $t ? $t : $r->path ) . '<br><span class="description">' . esc_html( $r->path ) . '</span>';
		}
	) . '</div>';

	$ref = $wpdb->get_results( $wpdb->prepare( "SELECT IF(referrer='', 'Accès direct / interne', referrer) label, SUM(visitors) n FROM $s WHERE day >= %s GROUP BY label ORDER BY n DESC LIMIT 10", $since ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	echo '<div class="yej-card"><h2>Sources de trafic (visites)</h2>' . yej_stats_bars( // phpcs:ignore WordPress.Security.EscapeOutput
		$ref,
		function ( $r ) {
			return esc_html( $r->label );
		}
	) . '</div>';

	$dev = $wpdb->get_results( $wpdb->prepare( "SELECT device label, SUM(views) n FROM $s WHERE day >= %s GROUP BY device ORDER BY n DESC", $since ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	echo '<div class="yej-card"><h2>Appareils</h2>' . yej_stats_bars( // phpcs:ignore WordPress.Security.EscapeOutput
		$dev,
		function ( $r ) {
			$l = array( 'desktop' => 'Ordinateur', 'tablet' => 'Tablette', 'mobile' => 'Smartphone' );
			return esc_html( isset( $l[ $r->label ] ) ? $l[ $r->label ] : $r->label );
		}
	) . '</div>';

	$lng = $wpdb->get_results( $wpdb->prepare( "SELECT lang label, SUM(views) n FROM $s WHERE day >= %s GROUP BY lang ORDER BY n DESC", $since ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	echo '<div class="yej-card"><h2>Langue consultée</h2>' . yej_stats_bars( // phpcs:ignore WordPress.Security.EscapeOutput
		$lng,
		function ( $r ) {
			return 'en' === $r->label ? 'Anglais' : 'Français';
		}
	) . '</div>';

	// Articles & offres.
	foreach ( array( 'post' => 'Articles les plus consultés', 'yej_offer' => 'Pages d’offres consultées' ) as $pt => $title ) {
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT s.object_id, SUM(s.views) n FROM $s s JOIN {$wpdb->posts} p ON p.ID = s.object_id WHERE p.post_type = %s AND s.day >= %s GROUP BY s.object_id ORDER BY n DESC LIMIT 8", $pt, $since ) ); // phpcs:ignore WordPress.DB.PreparedSQL
		echo '<div class="yej-card"><h2>' . esc_html( $title ) . '</h2>' . yej_stats_bars( // phpcs:ignore WordPress.Security.EscapeOutput
			$rows,
			function ( $r ) {
				return esc_html( get_the_title( $r->object_id ) );
			}
		) . '</div>';
	}
	echo '</div>';

	// Ressources : demandes et conversion.
	$res = get_posts( array( 'post_type' => 'yej_resource', 'posts_per_page' => 100, 'post_status' => 'any', 'lang' => '' ) );
	echo '<div class="yej-card"><h2>Ressources : demandes et taux de conversion</h2><table class="widefat striped"><thead><tr><th>Ressource</th><th>Langue</th><th>Vues de la page</th><th>Demandes</th><th>Conversion</th><th>Téléchargements</th></tr></thead><tbody>';
	foreach ( $res as $r ) {
		$v   = YEJ_Stats::views_for( $r->ID, $days );
		$n   = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $i WHERE type='lead_magnet' AND resource_id = %d AND created_at >= %s", $r->ID, $since ) ); // phpcs:ignore WordPress.DB.PreparedSQL
		$dl  = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM ' . YEJ_CRM::t( 'emails' ) . " WHERE resource_id = %d AND downloads > 0 AND created_at >= %s", $r->ID, $since ) ); // phpcs:ignore WordPress.DB.PreparedSQL
		$lng = function_exists( 'pll_get_post_language' ) ? strtoupper( (string) pll_get_post_language( $r->ID ) ) : '';
		echo '<tr><td><a href="' . esc_url( get_edit_post_link( $r->ID ) ) . '">' . esc_html( $r->post_title ) . '</a></td><td>' . esc_html( $lng ) . '</td><td>' . (int) $v . '</td><td><a href="' . esc_url( yej_crm_url( array( 'resource' => $r->ID ) ) ) . '">' . (int) $n . '</a></td><td>' . ( $v ? esc_html( round( 100 * $n / $v, 1 ) ) . ' %' : '—' ) . '</td><td>' . (int) $dl . '</td></tr>';
	}
	echo '</tbody></table></div>';

	// CRM.
	echo '<div class="yej-grid-2">';
	$src = $wpdb->get_results( $wpdb->prepare( "SELECT source, COUNT(*) n FROM $c WHERE created_at >= %s GROUP BY source ORDER BY n DESC", $since ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	echo '<div class="yej-card"><h2>Nouveaux contacts par source</h2>' . yej_stats_bars( // phpcs:ignore WordPress.Security.EscapeOutput
		$src,
		function ( $r ) {
			$l = yej_sources();
			return esc_html( isset( $l[ $r->source ] ) ? $l[ $r->source ] : $r->source );
		}
	) . '</div>';
	$pipe = array();
	$cnt  = $wpdb->get_results( "SELECT status, COUNT(*) n FROM $c GROUP BY status", OBJECT_K ); // phpcs:ignore WordPress.DB.PreparedSQL
	foreach ( yej_statuses() as $k => $l ) {
		$pipe[] = (object) array(
			'label' => $l,
			'n'     => isset( $cnt[ $k ] ) ? (int) $cnt[ $k ]->n : 0,
		);
	}
	echo '<div class="yej-card"><h2>Pipeline commercial</h2>' . yej_stats_bars( // phpcs:ignore WordPress.Security.EscapeOutput
		$pipe,
		function ( $r ) {
			return esc_html( $r->label );
		}
	) . '</div></div>';

	echo '<p class="description">Les statistiques internes sont anonymes et agrégées (aucun cookie). Pour les pays, la durée des sessions et le suivi des campagnes, renseignez Google Analytics 4 dans Réglages du site › SEO, statistiques & cookies et consultez son interface.</p></div>';
}
