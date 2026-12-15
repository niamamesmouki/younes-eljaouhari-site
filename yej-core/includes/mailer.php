<?php
/**
 * Emails transactionnels : envoi immédiat, journal, relances automatiques,
 * liens de téléchargement sécurisés, SMTP.
 */

defined( 'ABSPATH' ) || exit;

class YEJ_Mailer {

	private static $last_error = '';

	public static function init() {
		add_action( 'wp_mail_failed', array( __CLASS__, 'capture_error' ) );
		add_action( 'phpmailer_init', array( __CLASS__, 'smtp' ) );
		add_action( 'yej_retry_emails', array( __CLASS__, 'retry' ) );
		add_action( 'template_redirect', array( __CLASS__, 'download' ), 1 );
		add_action( 'wp_ajax_yej_test_email', array( __CLASS__, 'ajax_test' ) );
	}

	public static function capture_error( $err ) {
		self::$last_error = is_wp_error( $err ) ? $err->get_error_message() : 'Erreur inconnue';
	}

	public static function smtp( $phpmailer ) {
		if ( ! yej_opt( 'smtp_enabled' ) || ! yej_opt( 'smtp_host' ) ) {
			return;
		}
		$phpmailer->isSMTP();
		$phpmailer->Host       = yej_opt( 'smtp_host' );
		$phpmailer->Port       = (int) yej_opt( 'smtp_port' );
		$phpmailer->SMTPSecure = in_array( yej_opt( 'smtp_secure' ), array( 'tls', 'ssl' ), true ) ? yej_opt( 'smtp_secure' ) : '';
		$phpmailer->SMTPAuth   = (bool) yej_opt( 'smtp_user' );
		$phpmailer->Username   = yej_opt( 'smtp_user' );
		$phpmailer->Password   = yej_opt( 'smtp_pass' );
		$phpmailer->Timeout    = 20;
	}

	/**
	 * Gabarit HTML des emails (couleurs, logo et signature administrables).
	 */
	public static function layout( $inner, $lang, $preheader = '' ) {
		$navy    = yej_opt( 'mail_color' ) ? yej_opt( 'mail_color' ) : '#0E1A2E';
		$accent  = yej_opt( 'mail_accent' ) ? yej_opt( 'mail_accent' ) : '#2A8D84';
		$logo_id = (int) yej_opt( 'mail_logo_id' );
		$logo    = $logo_id ? wp_get_attachment_image_url( $logo_id, 'medium' ) : '';
		$name    = yej_opt( 'person_name' );
		$home    = yej_page_url( 'home', $lang );
		$sig     = yej_opt( 'mail_signature', $lang );
		$brand   = $logo ? '<img src="' . esc_url( $logo ) . '" alt="' . esc_attr( $name ) . '" style="max-height:48px;border:0">' : '<span style="font:700 13px/1 Arial,sans-serif;letter-spacing:3px;color:#F7F3EA;text-transform:uppercase">' . esc_html( $name ) . '</span>';
		$inner   = preg_replace( '/<a (?![^>]*style=)/', '<a style="color:' . esc_attr( $accent ) . '" ', $inner );

		return '<!DOCTYPE html><html lang="' . esc_attr( $lang ) . '"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>' . esc_html( $name ) . '</title></head>'
			. '<body style="margin:0;padding:0;background:#F7F3EA">'
			. '<span style="display:none!important;opacity:0;height:0;width:0;overflow:hidden">' . esc_html( $preheader ) . '</span>'
			. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F7F3EA"><tr><td align="center" style="padding:32px 16px">'
			. '<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:14px;overflow:hidden">'
			. '<tr><td style="background:' . esc_attr( $navy ) . ';padding:28px 36px">' . $brand . '</td></tr>'
			. '<tr><td style="padding:36px;font:16px/1.65 Arial,Helvetica,sans-serif;color:#202A35">' . $inner
			. '<div style="margin-top:28px;padding-top:20px;border-top:3px solid #C8F23C;width:48px"></div>'
			. '<div style="font:15px/1.6 Arial,Helvetica,sans-serif;color:#202A35">' . wp_kses_post( $sig ) . '</div></td></tr>'
			. '<tr><td style="background:#F2ECDF;padding:20px 36px;font:12px/1.6 Arial,Helvetica,sans-serif;color:#5b6470"><a href="' . esc_url( $home ) . '" style="color:' . esc_attr( $navy ) . ';text-decoration:none;font-weight:bold">' . esc_html( wp_parse_url( $home, PHP_URL_HOST ) ) . '</a></td></tr>'
			. '</table></td></tr></table></body></html>';
	}

	public static function button( $url, $label ) {
		$accent = yej_opt( 'mail_accent' ) ? yej_opt( 'mail_accent' ) : '#2A8D84';
		return '<a href="' . esc_url( $url ) . '" style="display:inline-block;background:' . esc_attr( $accent ) . ';color:#ffffff;text-decoration:none;font:bold 15px/1 Arial,sans-serif;padding:16px 26px;border-radius:999px">' . esc_html( $label ) . '</a>';
	}

	private static function headers() {
		$h        = array( 'Content-Type: text/html; charset=UTF-8' );
		$from     = sanitize_email( yej_opt( 'mail_from_email' ) );
		$fromname = str_replace( array( "\r", "\n", '"' ), '', yej_opt( 'mail_from_name' ) );
		if ( $from ) {
			$h[] = 'From: "' . $fromname . '" <' . $from . '>';
		}
		$reply = sanitize_email( yej_opt( 'mail_reply_to' ) );
		if ( ! $reply ) {
			$reply = sanitize_email( yej_opt( 'email' ) );
		}
		if ( $reply ) {
			$h[] = 'Reply-To: ' . $reply;
		}
		return $h;
	}

	/**
	 * Crée une entrée du journal puis envoie immédiatement.
	 */
	public static function queue( array $row, $send_now = true ) {
		global $wpdb;
		$row = wp_parse_args(
			$row,
			array(
				'contact_id'     => 0,
				'interaction_id' => 0,
				'resource_id'    => 0,
				'type'           => 'generic',
				'lang'           => 'fr',
				'recipient'      => '',
				'subject'        => '',
				'token'          => '',
				'status'         => 'pending',
				'attempts'       => 0,
				'created_at'     => current_time( 'mysql' ),
			)
		);
		$wpdb->insert( YEJ_CRM::t( 'emails' ), $row );
		$id = (int) $wpdb->insert_id;
		if ( $send_now ) {
			self::deliver( $id );
		}
		return $id;
	}

	/**
	 * Construit le contenu d'un email à partir de son type (toujours à jour : PDF, modèles).
	 */
	public static function build( $row ) {
		$lang    = $row->lang ? $row->lang : 'fr';
		$contact = $row->contact_id ? YEJ_CRM::get( $row->contact_id ) : null;
		$vars    = array(
			'first_name' => $contact ? $contact->first_name : ( 'en' === $lang ? 'First name' : 'Prénom' ),
			'last_name'  => $contact ? $contact->last_name : '',
			'email'      => $contact ? $contact->email : '',
			'site_url'   => yej_page_url( 'home', $lang ),
		);

		if ( 'lead_magnet' === $row->type ) {
			$res   = get_post( $row->resource_id );
			$title = $res ? $res->post_title : '';
			$link  = add_query_arg( 'yej_dl', $row->token, home_url( '/' ) );
			$label = $res && get_post_meta( $res->ID, '_yej_email_button', true ) ? get_post_meta( $res->ID, '_yej_email_button', true ) : yej_opt( 'mail_lead_button', $lang );

			$subject = $res ? get_post_meta( $res->ID, '_yej_email_subject', true ) : '';
			$body    = $res ? get_post_meta( $res->ID, '_yej_email_body', true ) : '';
			$subject = $subject ? $subject : yej_opt( 'mail_lead_subject', $lang );
			$body    = $body ? $body : yej_opt( 'mail_lead_body', $lang );

			$vars['title']  = $title;
			$vars['link']   = esc_url( $link );
			$vars['button'] = self::button( $link, $label );
			$vars['bouton'] = $vars['button'];
			$html           = yej_replace_vars( wpautop( $body ), $vars );
			// Si le modèle ne contient pas de bouton, on l'ajoute.
			if ( false === strpos( $html, $link ) && false === strpos( $html, esc_url( $link ) ) ) {
				$html .= '<p>' . self::button( $link, $label ) . '</p>';
			}
			return array(
				'subject' => wp_strip_all_tags( yej_replace_vars( $subject, $vars ) ),
				'html'    => self::layout( $html, $lang, $title ),
			);
		}

		$data = array();
		if ( $row->interaction_id ) {
			global $wpdb;
			$it = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . YEJ_CRM::t( 'interactions' ) . ' WHERE id = %d', $row->interaction_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
			if ( $it ) {
				$data            = json_decode( (string) $it->data, true );
				$data            = is_array( $data ) ? $data : array();
				$vars['subject'] = isset( $data['subject_label'] ) ? $data['subject_label'] : $it->subject;
				$vars['message'] = nl2br( esc_html( $it->message ) );
			}
		}

		if ( 'contact_ack' === $row->type ) {
			return array(
				'subject' => wp_strip_all_tags( yej_replace_vars( yej_opt( 'mail_ack_subject', $lang ), $vars ) ),
				'html'    => self::layout( yej_replace_vars( wpautop( yej_opt( 'mail_ack_body', $lang ) ), array_map( 'esc_html', $vars ) ), $lang ),
			);
		}

		if ( 'admin_notify' === $row->type && $contact ) {
			$lines = array(
				'Prénom'       => $contact->first_name,
				'Nom'          => $contact->last_name,
				'Email'        => $contact->email,
				'Téléphone'    => $contact->phone,
				'Organisation' => $contact->organization,
				'Fonction'     => $contact->job_title,
				'Objet'        => isset( $vars['subject'] ) ? $vars['subject'] : '',
				'Langue'       => strtoupper( $lang ),
				'Page'         => isset( $data['source_url'] ) ? $data['source_url'] : '',
			);
			$html = '<p><strong>Nouvelle demande reçue depuis le site.</strong></p><table cellpadding="6" style="border-collapse:collapse;font:14px Arial,sans-serif">';
			foreach ( $lines as $k => $v ) {
				if ( '' !== (string) $v ) {
					$html .= '<tr><td style="color:#5b6470">' . esc_html( $k ) . '</td><td><strong>' . esc_html( $v ) . '</strong></td></tr>';
				}
			}
			$html .= '</table><p><strong>Message :</strong><br>' . ( isset( $vars['message'] ) ? $vars['message'] : '' ) . '</p>';
			$html .= '<p>' . self::button( admin_url( 'admin.php?page=yej-crm&contact=' . $contact->id ), 'Ouvrir la fiche dans le CRM' ) . '</p>';
			return array(
				'subject' => wp_strip_all_tags( yej_replace_vars( yej_opt( 'mail_notify_subject' ), $vars ) ),
				'html'    => self::layout( $html, 'fr' ),
			);
		}

		if ( 'test' === $row->type ) {
			return array(
				'subject' => $row->subject,
				'html'    => self::layout( '<p>Ceci est un email de test envoyé depuis l’administration du site.</p><p>Si vous le recevez, la configuration d’envoi fonctionne.</p>', $lang ),
			);
		}

		return array(
			'subject' => $row->subject,
			'html'    => self::layout( '', $lang ),
		);
	}

	/**
	 * Envoi effectif + journalisation de l'état.
	 */
	public static function deliver( $id ) {
		global $wpdb;
		$t   = YEJ_CRM::t( 'emails' );
		$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE id = %d", $id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
		if ( ! $row || 'sent' === $row->status ) {
			return false;
		}
		if ( ! is_email( $row->recipient ) ) {
			$wpdb->update( $t, array( 'status' => 'invalid', 'last_error' => 'Adresse email invalide' ), array( 'id' => $id ) );
			return false;
		}
		$mail = self::build( $row );
		self::$last_error = '';
		$ok               = wp_mail( $row->recipient, $mail['subject'], $mail['html'], self::headers() );
		$attempts         = (int) $row->attempts + 1;

		if ( $ok ) {
			$wpdb->update(
				$t,
				array(
					'status'     => 'sent',
					'attempts'   => $attempts,
					'subject'    => mb_substr( $mail['subject'], 0, 255 ),
					'sent_at'    => current_time( 'mysql' ),
					'last_error' => '',
				),
				array( 'id' => $id )
			);
			return true;
		}

		$err    = self::$last_error ? self::$last_error : 'Échec d’envoi';
		$status = ( false !== stripos( $err, 'invalid address' ) || false !== stripos( $err, 'adresse' ) ) ? 'invalid' : ( $attempts >= 4 ? 'failed' : 'retry' );
		$wpdb->update(
			$t,
			array(
				'status'     => $status,
				'attempts'   => $attempts,
				'subject'    => mb_substr( $mail['subject'], 0, 255 ),
				'last_error' => mb_substr( $err, 0, 1000 ),
			),
			array( 'id' => $id )
		);
		return false;
	}

	/**
	 * Relance automatique des envois temporairement en échec (toutes les 5 minutes).
	 */
	public static function retry() {
		global $wpdb;
		$t   = YEJ_CRM::t( 'emails' );
		$ids = $wpdb->get_col( "SELECT id FROM $t WHERE status IN ('retry','pending') AND attempts < 4 AND created_at > DATE_SUB(NOW(), INTERVAL 2 DAY) ORDER BY id ASC LIMIT 20" ); // phpcs:ignore WordPress.DB.PreparedSQL
		foreach ( $ids as $id ) {
			self::deliver( $id );
		}
	}

	/**
	 * Relance manuelle depuis le CRM (crée un nouvel envoi, l'historique est conservé).
	 */
	public static function resend( $email_id ) {
		global $wpdb;
		$t   = YEJ_CRM::t( 'emails' );
		$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE id = %d", $email_id ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL
		if ( ! $row ) {
			return false;
		}
		unset( $row['id'], $row['sent_at'], $row['last_error'] );
		$row['status']     = 'pending';
		$row['attempts']   = 0;
		$row['downloads']  = 0;
		$row['created_at'] = current_time( 'mysql' );
		if ( 'lead_magnet' === $row['type'] ) {
			$row['token'] = self::token();
		}
		$new = self::queue( $row );
		if ( $row['contact_id'] ) {
			YEJ_CRM::add_interaction( $row['contact_id'], 'email_resent', array( 'subject' => $row['subject'] ) );
		}
		return $new;
	}

	public static function token() {
		return bin2hex( random_bytes( 20 ) );
	}

	/**
	 * Envoi du guide d'un lead magnet (anti-doublon : pas de second envoi identique en moins de 10 minutes).
	 */
	public static function send_lead( $contact_id, $resource_id, $lang, $interaction_id ) {
		global $wpdb;
		$t      = YEJ_CRM::t( 'emails' );
		$recent = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE contact_id = %d AND resource_id = %d AND type = 'lead_magnet' AND status IN ('sent','pending','retry') AND created_at > %s ORDER BY id DESC LIMIT 1", $contact_id, $resource_id, gmdate( 'Y-m-d H:i:s', current_time( 'timestamp' ) - 600 ) ) ); // phpcs:ignore WordPress.DB.PreparedSQL,WordPress.DateTime.CurrentTimeTimestamp.Requested
		if ( $recent ) {
			return (int) $recent->id;
		}
		$contact = YEJ_CRM::get( $contact_id );
		return self::queue(
			array(
				'contact_id'     => $contact_id,
				'interaction_id' => $interaction_id,
				'resource_id'    => $resource_id,
				'type'           => 'lead_magnet',
				'lang'           => $lang,
				'recipient'      => $contact->email,
				'token'          => self::token(),
			)
		);
	}

	/**
	 * Lien de téléchargement : ?yej_dl=TOKEN → fichier PDF actuel de la ressource.
	 */
	public static function download() {
		if ( empty( $_GET['yej_dl'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		global $wpdb;
		$token = preg_replace( '/[^a-f0-9]/', '', sanitize_text_field( wp_unslash( $_GET['yej_dl'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
		$t     = YEJ_CRM::t( 'emails' );
		$row   = $token ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE token = %s AND type = 'lead_magnet'", $token ) ) : null; // phpcs:ignore WordPress.DB.PreparedSQL
		$pdf   = $row ? (int) get_post_meta( $row->resource_id, '_yej_pdf_id', true ) : 0;
		$url   = $pdf ? wp_get_attachment_url( $pdf ) : '';
		if ( ! $url ) {
			wp_safe_redirect( yej_page_url( 'resources' ) );
			exit;
		}
		$wpdb->query( $wpdb->prepare( "UPDATE $t SET downloads = downloads + 1 WHERE id = %d", $row->id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
		if ( 0 === (int) $row->downloads && $row->contact_id ) {
			YEJ_CRM::add_interaction( $row->contact_id, 'download', array( 'resource_id' => $row->resource_id, 'subject' => get_the_title( $row->resource_id ) ) );
		}
		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow' );
		wp_redirect( $url ); // phpcs:ignore WordPress.Security.SafeRedirect -- URL de la médiathèque.
		exit;
	}

	/**
	 * Email de test (lead magnet ou modèles généraux).
	 */
	public static function ajax_test() {
		check_ajax_referer( 'yej_test_email', 'nonce' );
		if ( ! current_user_can( 'yej_manage_emails' ) && ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( 'Permission refusée.' );
		}
		$to   = isset( $_POST['to'] ) ? sanitize_email( wp_unslash( $_POST['to'] ) ) : '';
		$post = isset( $_POST['post'] ) ? absint( $_POST['post'] ) : 0;
		$kind = isset( $_POST['kind'] ) ? sanitize_key( $_POST['kind'] ) : '';
		$lang = isset( $_POST['lang'] ) && 'en' === $_POST['lang'] ? 'en' : 'fr';
		if ( ! is_email( $to ) ) {
			wp_send_json_error( 'Adresse invalide.' );
		}
		// Contact fictif pour l'aperçu.
		$fake = (object) array(
			'first_name' => 'Prénom',
			'last_name'  => 'Test',
			'email'      => $to,
		);
		if ( $post ) {
			$lang = yej_lang( $post );
			$row  = (object) array(
				'type'           => 'lead_magnet',
				'lang'           => $lang,
				'resource_id'    => $post,
				'token'          => 'test',
				'contact_id'     => 0,
				'interaction_id' => 0,
				'subject'        => '',
			);
		} else {
			$row = (object) array(
				'type'           => in_array( $kind, array( 'contact_ack', 'lead_magnet' ), true ) ? $kind : 'test',
				'lang'           => $lang,
				'resource_id'    => (int) yej_opt( 'main_resource', $lang ),
				'token'          => 'test',
				'contact_id'     => 0,
				'interaction_id' => 0,
				'subject'        => '[Test] Configuration des emails',
			);
		}
		$mail             = self::build( $row );
		$mail['subject']  = '[TEST] ' . str_replace( array( '{prenom}', '{first_name}' ), $fake->first_name, $mail['subject'] );
		$mail['html']     = str_replace( array( '{prenom}', '{first_name}' ), $fake->first_name, $mail['html'] );
		self::$last_error = '';
		$ok               = wp_mail( $to, $mail['subject'], $mail['html'], self::headers() );
		yej_audit( 'email_test', $to );
		if ( $ok ) {
			wp_send_json_success( 'Email de test envoyé à ' . $to );
		}
		wp_send_json_error( 'Échec : ' . ( self::$last_error ? self::$last_error : 'vérifiez la configuration SMTP.' ) );
	}
}
YEJ_Mailer::init();
