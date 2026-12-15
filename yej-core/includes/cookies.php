<?php
/**
 * Bandeau de consentement aux cookies + chargement conditionnel des outils d'analyse.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_script( 'yej-front', YEJ_URL . 'assets/front.js', array(), YEJ_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
		$lang = yej_lang();
		wp_localize_script(
			'yej-front',
			'YEJ',
			array(
				'rest'      => esc_url_raw( rest_url( 'yej/v1/' ) ),
				'lang'      => $lang,
				'postId'    => is_singular() ? get_queried_object_id() : 0,
				'stats'     => ( yej_opt( 'internal_stats' ) && ! current_user_can( 'edit_posts' ) ) ? 1 : 0,
				'ga4'       => preg_replace( '/[^A-Z0-9\-]/', '', strtoupper( (string) yej_opt( 'ga4_id' ) ) ),
				'gtm'       => preg_replace( '/[^A-Z0-9\-]/', '', strtoupper( (string) yej_opt( 'gtm_id' ) ) ),
				'pixel'     => preg_replace( '/[^0-9]/', '', (string) yej_opt( 'meta_pixel_id' ) ),
				'i18n'      => array(
					'required' => yej_t( 'err_required', $lang ),
					'email'    => yej_t( 'err_email', $lang ),
					'consent'  => yej_t( 'err_consent', $lang ),
					'generic'  => yej_t( 'err_generic', $lang ),
					'form'     => yej_t( 'err_form', $lang ),
				),
			)
		);
	}
);

function yej_needs_cookie_banner() {
	return (bool) ( yej_opt( 'ga4_id' ) || yej_opt( 'gtm_id' ) || yej_opt( 'meta_pixel_id' ) );
}

add_action(
	'wp_footer',
	function () {
		$lang = yej_lang();
		$show = yej_needs_cookie_banner();
		?>
		<div class="yej-cookies" id="yej-cookies" role="dialog" aria-modal="false" aria-labelledby="yej-cookies-title" data-autoshow="<?php echo $show ? '1' : '0'; ?>" hidden>
			<div class="yej-cookies__inner">
				<p class="yej-cookies__title" id="yej-cookies-title"><?php echo esc_html( yej_opt( 'cookie_title', $lang ) ); ?></p>
				<p class="yej-cookies__text"><?php echo esc_html( yej_opt( 'cookie_text', $lang ) ); ?> <a href="<?php echo esc_url( yej_page_url( 'cookies', $lang ) ); ?>"><?php echo 'en' === $lang ? 'Cookie policy' : 'Politique cookies'; ?></a></p>
				<div class="yej-cookies__prefs" hidden>
					<label class="yej-cookies__opt"><input type="checkbox" checked disabled> <?php echo esc_html( yej_t( 'cookies_necessary', $lang ) ); ?></label>
					<label class="yej-cookies__opt"><input type="checkbox" name="analytics"> <?php echo esc_html( yej_t( 'cookies_analytics', $lang ) ); ?></label>
					<label class="yej-cookies__opt"><input type="checkbox" name="marketing"> <?php echo esc_html( yej_t( 'cookies_marketing', $lang ) ); ?></label>
				</div>
				<div class="yej-cookies__actions">
					<button type="button" class="yej-btn yej-btn--outline-light yej-btn--sm" data-yej-cookies="refuse"><?php echo esc_html( yej_t( 'cookies_refuse', $lang ) ); ?></button>
					<button type="button" class="yej-btn yej-btn--outline-light yej-btn--sm" data-yej-cookies="custom"><?php echo esc_html( yej_t( 'cookies_custom', $lang ) ); ?></button>
					<button type="button" class="yej-btn yej-btn--outline-light yej-btn--sm" data-yej-cookies="save" hidden><?php echo esc_html( yej_t( 'cookies_save', $lang ) ); ?></button>
					<button type="button" class="yej-btn yej-btn--lime yej-btn--sm" data-yej-cookies="accept"><?php echo esc_html( yej_t( 'cookies_accept', $lang ) ); ?></button>
				</div>
			</div>
		</div>
		<?php
	},
	50
);
