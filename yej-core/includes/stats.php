<?php
/**
 * Statistiques internes respectueuses de la vie privée (sans cookie, agrégées par jour).
 * Complètent Google Analytics (soumis au consentement).
 */

defined( 'ABSPATH' ) || exit;

class YEJ_Stats {

	public static function init() {
		add_action(
			'rest_api_init',
			function () {
				register_rest_route(
					'yej/v1',
					'/hit',
					array(
						'methods'             => 'POST',
						'callback'            => array( __CLASS__, 'hit' ),
						'permission_callback' => '__return_true',
					)
				);
			}
		);
	}

	public static function hit( WP_REST_Request $r ) {
		if ( ! yej_opt( 'internal_stats' ) ) {
			return new WP_REST_Response( null, 204 );
		}
		$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) ) : '';
		if ( '' === $ua || preg_match( '/bot|crawl|spider|slurp|preview|headless|lighthouse|pingdom|monitor/', $ua ) ) {
			return new WP_REST_Response( null, 204 );
		}
		global $wpdb;
		$path = mb_substr( (string) wp_parse_url( esc_url_raw( (string) $r->get_param( 'path' ) ), PHP_URL_PATH ), 0, 190 );
		$ref  = (string) wp_parse_url( esc_url_raw( (string) $r->get_param( 'ref' ) ), PHP_URL_HOST );
		$home = (string) wp_parse_url( home_url(), PHP_URL_HOST );
		if ( $ref === $home ) {
			$ref = '';
		}
		$ref    = mb_substr( preg_replace( '/^www\./', '', $ref ), 0, 120 );
		$w      = (int) $r->get_param( 'w' );
		$device = $w && $w < 768 ? 'mobile' : ( $w && $w < 1100 ? 'tablet' : 'desktop' );
		$lang   = 'en' === $r->get_param( 'lang' ) ? 'en' : 'fr';
		$obj    = absint( $r->get_param( 'post' ) );
		$visit  = $r->get_param( 'visit' ) ? 1 : 0;
		$utm    = sanitize_text_field( (string) $r->get_param( 'utm' ) );
		if ( $utm && ! $ref ) {
			$ref = mb_substr( 'utm:' . $utm, 0, 120 );
		}
		$t = $wpdb->prefix . 'yej_stats';
		$wpdb->query(
			$wpdb->prepare(
				"INSERT INTO $t (day, object_id, path, lang, device, referrer, views, visitors) VALUES (%s, %d, %s, %s, %s, %s, 1, %d) ON DUPLICATE KEY UPDATE views = views + 1, visitors = visitors + %d", // phpcs:ignore WordPress.DB.PreparedSQL
				current_time( 'Y-m-d' ),
				$obj,
				$path ? $path : '/',
				$lang,
				$device,
				$ref,
				$visit,
				$visit
			)
		);
		return new WP_REST_Response( null, 204 );
	}

	public static function views_for( $post_id, $days = 30 ) {
		global $wpdb;
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT SUM(views) FROM {$wpdb->prefix}yej_stats WHERE object_id = %d AND day >= %s", $post_id, gmdate( 'Y-m-d', strtotime( "-$days days" ) ) ) );
	}
}
YEJ_Stats::init();
