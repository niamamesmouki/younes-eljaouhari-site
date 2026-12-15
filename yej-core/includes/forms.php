<?php
/**
 * Formulaires : contact & lead magnets. Validation, anti-abus, CRM, emails.
 */

defined( 'ABSPATH' ) || exit;

class YEJ_Forms {

	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
		add_action( 'admin_post_nopriv_yej_form', array( __CLASS__, 'fallback' ) );
		add_action( 'admin_post_yej_form', array( __CLASS__, 'fallback' ) );
	}

	public static function routes() {
		register_rest_route(
			'yej/v1',
			'/submit',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'rest' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	public static function rest( WP_REST_Request $req ) {
		$res = self::process( $req->get_params() );
		return new WP_REST_Response( $res, $res['ok'] ? 200 : 422 );
	}

	/**
	 * Soumission sans JavaScript.
	 */
	public static function fallback() {
		$res  = self::process( wp_unslash( $_POST ) ); // phpcs:ignore WordPress.Security.NonceVerification
		$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
		$back = remove_query_arg( array( 'yej_ok', 'yej_err' ), $back );
		if ( $res['ok'] ) {
			$back = add_query_arg( 'yej_ok', rawurlencode( $res['message'] ), $back );
		} else {
			$back = add_query_arg( 'yej_err', rawurlencode( $res['message'] ), $back );
		}
		wp_safe_redirect( $back . '#yej-form' );
		exit;
	}

	/**
	 * Jeton temporel signé (anti-robots, compatible cache de page).
	 */
	public static function stamp() {
		$t = time();
		return $t . '.' . substr( hash_hmac( 'sha256', (string) $t, wp_salt( 'nonce' ) ), 0, 16 );
	}

	private static function check_stamp( $stamp ) {
		$parts = explode( '.', (string) $stamp );
		if ( 2 !== count( $parts ) ) {
			return false;
		}
		list( $t, $sig ) = $parts;
		if ( ! hash_equals( substr( hash_hmac( 'sha256', (string) $t, wp_salt( 'nonce' ) ), 0, 16 ), $sig ) ) {
			return false;
		}
		$age = time() - (int) $t;
		return $age >= 2 && $age < DAY_IN_SECONDS * 2;
	}

	private static function rate_limited() {
		$key   = 'yej_rl_' . yej_ip_hash();
		$count = (int) get_transient( $key );
		$max   = max( 1, (int) yej_opt( 'rate_limit' ) );
		if ( $count >= $max ) {
			return true;
		}
		set_transient( $key, $count + 1, 10 * MINUTE_IN_SECONDS );
		return false;
	}

	private static function clean( $p, $key, $max = 190 ) {
		return isset( $p[ $key ] ) && is_scalar( $p[ $key ] ) ? mb_substr( sanitize_text_field( (string) $p[ $key ] ), 0, $max ) : '';
	}

	/**
	 * Traitement commun.
	 *
	 * @return array{ok: bool, message: string, errors?: array}
	 */
	public static function process( $p ) {
		$lang = ( isset( $p['lang'] ) && 'en' === $p['lang'] ) ? 'en' : 'fr';
		$type = isset( $p['form'] ) && 'lead' === $p['form'] ? 'lead' : 'contact';

		// Pot de miel + jeton temporel.
		if ( ! empty( $p['website_url'] ) || ! self::check_stamp( isset( $p['stamp'] ) ? $p['stamp'] : '' ) ) {
			return array(
				'ok'      => false,
				'message' => yej_t( 'err_generic', $lang ),
			);
		}

		$d = array(
			'first_name'   => self::clean( $p, 'first_name', 100 ),
			'last_name'    => self::clean( $p, 'last_name', 100 ),
			'email'        => isset( $p['email'] ) ? strtolower( trim( sanitize_email( (string) $p['email'] ) ) ) : '',
			'phone'        => self::clean( $p, 'phone', 50 ),
			'organization' => self::clean( $p, 'organization' ),
			'job_title'    => self::clean( $p, 'job_title' ),
			'country'      => self::clean( $p, 'country', 100 ),
			'utm_source'   => self::clean( $p, 'utm_source' ),
			'utm_medium'   => self::clean( $p, 'utm_medium' ),
			'utm_campaign' => self::clean( $p, 'utm_campaign' ),
		);
		$source_url = isset( $p['source_url'] ) ? esc_url_raw( (string) $p['source_url'] ) : '';
		$errors     = array();

		if ( '' === $d['first_name'] ) {
			$errors['first_name'] = yej_t( 'err_required', $lang );
		}
		$raw_email = isset( $p['email'] ) ? trim( (string) $p['email'] ) : '';
		if ( '' === $raw_email ) {
			$errors['email'] = yej_t( 'err_required', $lang );
		} elseif ( ! is_email( $d['email'] ) || ! preg_match( '/\.[a-z]{2,}$/i', $d['email'] ) ) {
			$errors['email'] = yej_t( 'err_email', $lang );
		}

		$resource = null;
		if ( 'contact' === $type ) {
			if ( '' === $d['last_name'] ) {
				$errors['last_name'] = yej_t( 'err_required', $lang );
			}
			$subjects = yej_contact_subjects( $lang );
			$subject  = self::clean( $p, 'subject' );
			if ( '' === $subject || ! isset( $subjects[ $subject ] ) ) {
				$errors['subject'] = yej_t( 'err_required', $lang );
			}
			$message = isset( $p['message'] ) && is_scalar( $p['message'] ) ? mb_substr( sanitize_textarea_field( (string) $p['message'] ), 0, 5000 ) : '';
			if ( '' === trim( $message ) ) {
				$errors['message'] = yej_t( 'err_required', $lang );
			}
			if ( empty( $p['privacy'] ) ) {
				$errors['privacy'] = yej_t( 'err_consent', $lang );
			}
		} else {
			$rid      = isset( $p['resource'] ) ? absint( $p['resource'] ) : 0;
			$resource = $rid ? get_post( $rid ) : null;
			if ( ! $resource || 'yej_resource' !== $resource->post_type || 'publish' !== $resource->post_status ) {
				return array(
					'ok'      => false,
					'message' => yej_t( 'err_generic', $lang ),
				);
			}
			$lang = yej_lang( $resource->ID );
		}

		if ( $errors ) {
			return array(
				'ok'      => false,
				'message' => yej_t( 'err_form', $lang ),
				'errors'  => $errors,
			);
		}

		if ( self::rate_limited() ) {
			return array(
				'ok'      => false,
				'message' => yej_t( 'err_rate', $lang ),
			);
		}

		// Consentement marketing (jamais pré-coché, distinct de l'envoi de la ressource).
		if ( ! empty( $p['marketing'] ) ) {
			$d['marketing_consent'] = 1;
			$d['consent_text']      = yej_opt( 'marketing_label', $lang );
			$d['consent_source']    = $source_url;
		}

		$contact_id = YEJ_CRM::upsert_contact( $d, 'contact' === $type ? 'contact' : 'lead_magnet', $lang );
		if ( ! $contact_id ) {
			return array(
				'ok'      => false,
				'message' => yej_t( 'err_generic', $lang ),
			);
		}

		$vars = array( 'first_name' => esc_html( $d['first_name'] ) );

		if ( 'contact' === $type ) {
			$interaction = YEJ_CRM::add_interaction(
				$contact_id,
				'contact_form',
				array(
					'subject'    => $subject,
					'message'    => $message,
					'lang'       => $lang,
					'source_url' => $source_url,
					'data'       => array(
						'subject_label'   => $subjects[ $subject ],
						'source_url'      => $source_url,
						'privacy_ack'     => 1,
						'privacy_ack_at'  => current_time( 'mysql' ),
						'marketing'       => ! empty( $p['marketing'] ) ? 1 : 0,
						'utm'             => array_filter( array( $d['utm_source'], $d['utm_medium'], $d['utm_campaign'] ) ),
						'offer'           => self::clean( $p, 'offer' ),
					),
				)
			);
			$notify = sanitize_email( yej_opt( 'notify_email' ) );
			if ( $notify ) {
				YEJ_Mailer::queue(
					array(
						'contact_id'     => $contact_id,
						'interaction_id' => $interaction,
						'type'           => 'admin_notify',
						'lang'           => $lang,
						'recipient'      => $notify,
					)
				);
			}
			YEJ_Mailer::queue(
				array(
					'contact_id'     => $contact_id,
					'interaction_id' => $interaction,
					'type'           => 'contact_ack',
					'lang'           => $lang,
					'recipient'      => $d['email'],
				)
			);
			do_action( 'yej_contact_submitted', $contact_id, $interaction );
			return array(
				'ok'      => true,
				'message' => yej_replace_vars( yej_opt( 'contact_confirm', $lang ), $vars ),
			);
		}

		$interaction = YEJ_CRM::add_interaction(
			$contact_id,
			'lead_magnet',
			array(
				'resource_id' => $resource->ID,
				'subject'     => $resource->post_title,
				'lang'        => $lang,
				'source_url'  => $source_url,
				'data'        => array(
					'campaign'  => get_post_meta( $resource->ID, '_yej_campaign', true ),
					'marketing' => ! empty( $p['marketing'] ) ? 1 : 0,
					'utm'       => array_filter( array( $d['utm_source'], $d['utm_medium'], $d['utm_campaign'] ) ),
				),
			)
		);
		YEJ_Mailer::send_lead( $contact_id, $resource->ID, $lang, $interaction );
		do_action( 'yej_lead_submitted', $contact_id, $resource->ID, $interaction );

		$confirm = get_post_meta( $resource->ID, '_yej_confirm', true );
		if ( ! $confirm ) {
			$confirm = 'en' === $lang
				? 'Thank you, {first_name}! Your guide is on its way to your inbox. Please check your email.'
				: 'Merci {prenom} ! Votre guide vient d’être envoyé à votre adresse email. Pensez à vérifier votre boîte de réception.';
		}
		return array(
			'ok'      => true,
			'message' => yej_replace_vars( $confirm, $vars ),
			'help'    => yej_opt( 'lead_not_received', $lang ),
		);
	}
}
YEJ_Forms::init();

/**
 * Champs cachés communs.
 */
function yej_form_hidden( $form, $lang, $extra = array() ) {
	$h  = '<input type="hidden" name="action" value="yej_form">';
	$h .= '<input type="hidden" name="form" value="' . esc_attr( $form ) . '">';
	$h .= '<input type="hidden" name="lang" value="' . esc_attr( $lang ) . '">';
	$h .= '<input type="hidden" name="stamp" value="' . esc_attr( YEJ_Forms::stamp() ) . '">';
	$h .= '<input type="hidden" name="source_url" value="">';
	foreach ( array( 'utm_source', 'utm_medium', 'utm_campaign' ) as $u ) {
		$h .= '<input type="hidden" name="' . $u . '" value="">';
	}
	foreach ( $extra as $k => $v ) {
		$h .= '<input type="hidden" name="' . esc_attr( $k ) . '" value="' . esc_attr( $v ) . '">';
	}
	$h .= '<div class="yej-hp" aria-hidden="true"><label>Website<input type="text" name="website_url" tabindex="-1" autocomplete="off"></label></div>';
	return $h;
}

function yej_field( $name, $label, $args = array() ) {
	$a        = wp_parse_args(
		$args,
		array(
			'type'         => 'text',
			'required'     => false,
			'autocomplete' => '',
			'lang'         => yej_lang(),
			'options'      => array(),
			'value'        => '',
			'class'        => '',
		)
	);
	$id       = 'yej-' . $name . '-' . wp_rand( 100, 999999 );
	$req      = $a['required'] ? ' <span class="yej-req" aria-hidden="true">*</span>' : ' <span class="yej-opt">(' . esc_html( yej_t( 'optional', $a['lang'] ) ) . ')</span>';
	$req_attr = $a['required'] ? ' required aria-required="true"' : '';
	$ac       = $a['autocomplete'] ? ' autocomplete="' . esc_attr( $a['autocomplete'] ) . '"' : '';
	$out      = '<div class="yej-form__field ' . esc_attr( $a['class'] ) . '" data-field="' . esc_attr( $name ) . '">';
	$out     .= '<label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . $req . '</label>';
	$desc     = ' aria-describedby="' . esc_attr( $id ) . '-err"';
	if ( 'textarea' === $a['type'] ) {
		$out .= '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="6"' . $req_attr . $desc . '>' . esc_textarea( $a['value'] ) . '</textarea>';
	} elseif ( 'select' === $a['type'] ) {
		$out .= '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '"' . $req_attr . $desc . '><option value="">' . esc_html( yej_t( 'choose', $a['lang'] ) ) . '</option>';
		foreach ( $a['options'] as $k => $l ) {
			$out .= '<option value="' . esc_attr( $k ) . '"' . selected( $a['value'], $k, false ) . '>' . esc_html( $l ) . '</option>';
		}
		$out .= '</select>';
	} else {
		$out .= '<input id="' . esc_attr( $id ) . '" type="' . esc_attr( $a['type'] ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $a['value'] ) . '"' . $req_attr . $ac . $desc . '>';
	}
	$out .= '<p class="yej-form__error" id="' . esc_attr( $id ) . '-err" aria-live="polite"></p></div>';
	return $out;
}

function yej_form_notice_from_query() {
	$out = '';
	if ( ! empty( $_GET['yej_ok'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$out .= '<div class="yej-form__success" role="status"><p>' . esc_html( sanitize_text_field( wp_unslash( $_GET['yej_ok'] ) ) ) . '</p></div>'; // phpcs:ignore WordPress.Security.NonceVerification
	}
	if ( ! empty( $_GET['yej_err'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$out .= '<div class="yej-form__alert" role="alert"><p>' . esc_html( sanitize_text_field( wp_unslash( $_GET['yej_err'] ) ) ) . '</p></div>'; // phpcs:ignore WordPress.Security.NonceVerification
	}
	return $out;
}

function yej_privacy_link( $lang ) {
	$url = yej_page_url( 'privacy', $lang );
	return '<a href="' . esc_url( $url ) . '">' . esc_html( yej_t( 'privacy_link', $lang ) ) . '</a>';
}

/**
 * Formulaire de contact.
 */
function yej_render_contact_form( $args = array() ) {
	$lang     = yej_lang();
	$subjects = yej_contact_subjects( $lang );
	$pre      = isset( $_GET['objet'] ) ? sanitize_title( wp_unslash( $_GET['objet'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$offer    = isset( $_GET['offre'] ) ? sanitize_text_field( wp_unslash( $_GET['offre'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$prefill  = '';
	if ( $offer ) {
		$o = get_post( absint( $offer ) );
		if ( $o && 'yej_offer' === $o->post_type ) {
			$prefill = ( 'en' === $lang ? 'Regarding: ' : 'Au sujet de : ' ) . $o->post_title . "\n\n";
		}
	}

	$o  = '<form class="yej-form yej-form--contact" id="yej-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" novalidate data-yej-form>';
	$o .= yej_form_notice_from_query();
	$o .= yej_form_hidden( 'contact', $lang, array( 'offer' => $offer ) );
	$o .= '<p class="yej-form__legend">' . sprintf( 'en' === $lang ? 'Fields marked %s are required.' : 'Les champs marqués %s sont obligatoires.', '<span class="yej-req">*</span>' ) . '</p>';
	$o .= '<div class="yej-form__grid">';
	$o .= yej_field( 'first_name', yej_t( 'first_name', $lang ), array( 'required' => true, 'autocomplete' => 'given-name', 'lang' => $lang ) );
	$o .= yej_field( 'last_name', yej_t( 'last_name', $lang ), array( 'required' => true, 'autocomplete' => 'family-name', 'lang' => $lang ) );
	$o .= yej_field( 'email', yej_t( 'pro_email', $lang ), array( 'type' => 'email', 'required' => true, 'autocomplete' => 'email', 'lang' => $lang ) );
	$o .= yej_field( 'phone', yej_t( 'phone', $lang ), array( 'type' => 'tel', 'autocomplete' => 'tel', 'lang' => $lang ) );
	$o .= yej_field( 'organization', yej_t( 'organization', $lang ), array( 'autocomplete' => 'organization', 'lang' => $lang ) );
	$o .= yej_field( 'job_title', yej_t( 'job', $lang ), array( 'autocomplete' => 'organization-title', 'lang' => $lang ) );
	$o .= yej_field( 'subject', yej_t( 'subject', $lang ), array( 'type' => 'select', 'required' => true, 'options' => $subjects, 'value' => $pre, 'lang' => $lang, 'class' => 'is-wide' ) );
	$o .= yej_field( 'message', yej_t( 'message', $lang ), array( 'type' => 'textarea', 'required' => true, 'value' => $prefill, 'lang' => $lang, 'class' => 'is-wide' ) );
	$o .= '</div>';
	$o .= '<div class="yej-form__notice"><p>' . esc_html( yej_opt( 'privacy_notice', $lang ) ) . ' ' . yej_privacy_link( $lang ) . '</p></div>';
	$o .= '<div class="yej-form__field yej-form__check" data-field="privacy"><label><input type="checkbox" name="privacy" value="1" required aria-required="true"> <span>' . esc_html( yej_t( 'privacy_accept', $lang ) ) . ' <span class="yej-req" aria-hidden="true">*</span></span></label><p class="yej-form__error" aria-live="polite"></p></div>';
	$o .= '<div class="yej-form__field yej-form__check" data-field="marketing"><label><input type="checkbox" name="marketing" value="1"> <span>' . esc_html( yej_opt( 'marketing_label', $lang ) ) . '</span></label></div>';
	$o .= '<div class="yej-form__actions"><button type="submit" class="yej-btn yej-btn--primary" data-label="' . esc_attr( yej_t( 'send', $lang ) ) . '" data-sending="' . esc_attr( yej_t( 'sending', $lang ) ) . '">' . esc_html( yej_t( 'send', $lang ) ) . '</button></div>';
	$o .= '<div class="yej-form__status" role="status" aria-live="polite"></div>';
	$o .= '</form>';
	return $o;
}

/**
 * Formulaire de téléchargement d'une ressource.
 */
function yej_render_lead_form( $resource_id, $args = array() ) {
	$res = get_post( $resource_id );
	if ( ! $res ) {
		return '';
	}
	$lang   = yej_lang( $resource_id );
	$title  = get_post_meta( $resource_id, '_yej_form_title', true );
	$button = get_post_meta( $resource_id, '_yej_form_button', true );
	$extra  = (array) get_post_meta( $resource_id, '_yej_form_fields', true );
	$button = $button ? $button : yej_t( 'get_guide', $lang );

	$o  = '<form class="yej-form yej-form--lead" id="yej-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" novalidate data-yej-form>';
	if ( $title && empty( $args['hide_title'] ) ) {
		$o .= '<h3 class="yej-form__title">' . esc_html( $title ) . '</h3>';
	}
	$o .= yej_form_notice_from_query();
	$o .= yej_form_hidden( 'lead', $lang, array( 'resource' => $resource_id ) );
	$o .= '<div class="yej-form__grid">';
	$o .= yej_field( 'first_name', yej_t( 'first_name', $lang ), array( 'required' => true, 'autocomplete' => 'given-name', 'lang' => $lang ) );
	$o .= yej_field( 'email', yej_t( 'email', $lang ), array( 'type' => 'email', 'required' => true, 'autocomplete' => 'email', 'lang' => $lang ) );
	if ( in_array( 'last_name', $extra, true ) ) {
		$o .= yej_field( 'last_name', yej_t( 'last_name', $lang ), array( 'autocomplete' => 'family-name', 'lang' => $lang ) );
	}
	if ( in_array( 'organization', $extra, true ) ) {
		$o .= yej_field( 'organization', yej_t( 'organization', $lang ), array( 'autocomplete' => 'organization', 'lang' => $lang ) );
	}
	if ( in_array( 'job_title', $extra, true ) ) {
		$o .= yej_field( 'job_title', yej_t( 'job', $lang ), array( 'autocomplete' => 'organization-title', 'lang' => $lang ) );
	}
	if ( in_array( 'country', $extra, true ) ) {
		$o .= yej_field( 'country', yej_t( 'country', $lang ), array( 'autocomplete' => 'country-name', 'lang' => $lang ) );
	}
	$o .= '</div>';
	$o .= '<div class="yej-form__field yej-form__check" data-field="marketing"><label><input type="checkbox" name="marketing" value="1"> <span>' . esc_html( yej_opt( 'marketing_label', $lang ) ) . '</span></label></div>';
	$o .= '<div class="yej-form__actions"><button type="submit" class="yej-btn yej-btn--primary" data-label="' . esc_attr( $button ) . '" data-sending="' . esc_attr( yej_t( 'sending', $lang ) ) . '">' . esc_html( $button ) . '</button></div>';
	$o .= '<div class="yej-form__notice yej-form__notice--small"><p>' . esc_html( yej_opt( 'privacy_notice', $lang ) ) . ' ' . yej_privacy_link( $lang ) . '</p></div>';
	$o .= '<div class="yej-form__status" role="status" aria-live="polite"></div>';
	$o .= '</form>';
	return $o;
}
