<?php
/**
 * Emails automatiques : modèles, expéditeur, SMTP, test, historique des envois.
 */

defined( 'ABSPATH' ) || exit;

function yej_emails_schema() {
	return array(
		'Expéditeur'                                  => array(
			'mail_from_name'  => array( 'Nom d’expéditeur', 'text' ),
			'mail_from_email' => array( 'Adresse d’expédition (domaine authentifié SPF/DKIM)', 'email' ),
			'mail_reply_to'   => array( 'Adresse de réponse (vide = email professionnel)', 'email' ),
			'notify_email'    => array( 'Notification des nouvelles demandes envoyée à', 'email' ),
		),
		'Mise en forme'                               => array(
			'mail_logo_id'   => array( 'Logo de l’en-tête (vide = nom en texte)', 'media' ),
			'mail_color'     => array( 'Couleur de l’en-tête', 'color' ),
			'mail_accent'    => array( 'Couleur des boutons et liens', 'color' ),
			'mail_signature' => array( 'Signature', 'html', true ),
		),
		'Lead magnet — modèle par défaut'             => array(
			'mail_lead_subject' => array( 'Objet ({prenom} / {first_name}, {titre} / {title})', 'text', true ),
			'mail_lead_body'    => array( 'Contenu HTML ({prenom}, {titre}, {bouton} = bouton, {lien} = lien brut)', 'html', true ),
			'mail_lead_button'  => array( 'Texte du bouton', 'text', true ),
		),
		'Accusé de réception — formulaire de contact' => array(
			'mail_ack_subject' => array( 'Objet', 'text', true ),
			'mail_ack_body'    => array( 'Contenu HTML ({prenom}, {objet} / {subject})', 'html', true ),
		),
		'Notification interne'                        => array(
			'mail_notify_subject' => array( 'Objet ({prenom}, {nom}, {objet})', 'text' ),
		),
		'Service d’envoi (SMTP)'                      => array(
			'smtp_enabled' => array( 'Utiliser un serveur SMTP (recommandé)', 'checkbox' ),
			'smtp_host'    => array( 'Serveur SMTP', 'text' ),
			'smtp_port'    => array( 'Port', 'number' ),
			'smtp_secure'  => array( 'Chiffrement', 'select', false, array( 'tls' => 'TLS (587)', 'ssl' => 'SSL (465)', '' => 'Aucun' ) ),
			'smtp_user'    => array( 'Identifiant', 'text' ),
			'smtp_pass'    => array( 'Mot de passe', 'password' ),
		),
	);
}

add_action(
	'admin_post_yej_save_emails',
	function () {
		check_admin_referer( 'yej_emails' );
		if ( ! current_user_can( 'yej_manage_emails' ) ) {
			wp_die( 'Permission refusée.' );
		}
		$input = isset( $_POST['yej'] ) ? wp_unslash( $_POST['yej'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		yej_save_sections( yej_emails_schema(), (array) $input );
		yej_audit( 'emails_settings_saved' );
		wp_safe_redirect( admin_url( 'admin.php?page=yej-emails&tab=templates&updated=1' ) );
		exit;
	}
);

function yej_emails_page() {
	if ( ! current_user_can( 'yej_manage_emails' ) ) {
		wp_die( 'Permission refusée.' );
	}
	global $wpdb;
	$tab = isset( $_GET['tab'] ) && 'templates' === $_GET['tab'] ? 'templates' : 'log'; // phpcs:ignore WordPress.Security.NonceVerification
	echo '<div class="wrap yej-wrap"><h1>Emails automatiques</h1>';
	if ( ! empty( $_GET['updated'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success is-dismissible"><p>Modèles enregistrés.</p></div>';
	}
	if ( ! empty( $_GET['resent'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success is-dismissible"><p>Email renvoyé.</p></div>';
	}
	echo '<nav class="nav-tab-wrapper"><a class="nav-tab' . ( 'log' === $tab ? ' nav-tab-active' : '' ) . '" href="' . esc_url( admin_url( 'admin.php?page=yej-emails' ) ) . '">Historique des envois</a><a class="nav-tab' . ( 'templates' === $tab ? ' nav-tab-active' : '' ) . '" href="' . esc_url( admin_url( 'admin.php?page=yej-emails&tab=templates' ) ) . '">Modèles & configuration</a></nav>';

	if ( 'templates' === $tab ) {
		echo '<p class="description yej-help">Chaque ressource peut aussi avoir son propre objet et contenu (fiche de la ressource › « Email automatique »). Les modèles ci-dessous servent par défaut.</p>';
		echo '<div class="yej-card"><h2>Envoyer un email de test</h2><div class="yej-test-email"><input type="email" class="regular-text" placeholder="adresse@exemple.com" value="' . esc_attr( wp_get_current_user()->user_email ) . '"> ';
		echo '<select class="yej-test-email__kind"><option value="lead_magnet">Lead magnet (ressource principale)</option><option value="contact_ack">Accusé de réception contact</option><option value="test">Test de configuration</option></select> ';
		echo '<select class="yej-test-email__lang"><option value="fr">FR</option><option value="en">EN</option></select> ';
		echo '<button type="button" class="button button-primary yej-test-email__send" data-nonce="' . esc_attr( wp_create_nonce( 'yej_test_email' ) ) . '">Envoyer le test</button> <span class="yej-test-email__result" aria-live="polite"></span></div></div>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'yej_emails' );
		echo '<input type="hidden" name="action" value="yej_save_emails">';
		yej_render_settings_sections( yej_emails_schema(), yej_settings() );
		submit_button( 'Enregistrer' );
		echo '</form></div>';
		return;
	}

	$t      = YEJ_CRM::t( 'emails' );
	$status = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$where  = $status ? $wpdb->prepare( 'WHERE status = %s', $status ) : '';
	$rows   = $wpdb->get_results( "SELECT * FROM $t $where ORDER BY id DESC LIMIT 200" ); // phpcs:ignore WordPress.DB.PreparedSQL
	$counts = $wpdb->get_results( "SELECT status, COUNT(*) n FROM $t GROUP BY status", OBJECT_K ); // phpcs:ignore WordPress.DB.PreparedSQL
	echo '<ul class="subsubsub"><li><a href="' . esc_url( admin_url( 'admin.php?page=yej-emails' ) ) . '"' . ( $status ? '' : ' class="current"' ) . '>Tous</a></li>';
	foreach ( array( 'sent', 'retry', 'failed', 'invalid', 'pending' ) as $s ) {
		$n = isset( $counts[ $s ] ) ? (int) $counts[ $s ]->n : 0;
		echo ' | <li><a href="' . esc_url( admin_url( 'admin.php?page=yej-emails&status=' . $s ) ) . '"' . ( $status === $s ? ' class="current"' : '' ) . '>' . esc_html( yej_mail_status_label( $s ) ) . ' <span class="count">(' . (int) $n . ')</span></a></li>';
	}
	echo '</ul><table class="widefat striped yej-table"><thead><tr><th>Date</th><th>Type</th><th>Destinataire</th><th>Objet</th><th>État</th><th>Tentatives</th><th>Téléch.</th><th></th></tr></thead><tbody>';
	$types = array(
		'lead_magnet'  => 'Guide (lead magnet)',
		'contact_ack'  => 'Accusé de réception',
		'admin_notify' => 'Notification interne',
	);
	foreach ( $rows as $r ) {
		echo '<tr><td>' . esc_html( mysql2date( 'd/m/Y H:i:s', $r->created_at ) ) . '</td><td>' . esc_html( isset( $types[ $r->type ] ) ? $types[ $r->type ] : $r->type ) . ' <span class="description">' . esc_html( strtoupper( $r->lang ) ) . '</span></td>';
		echo '<td>' . ( $r->contact_id && 'admin_notify' !== $r->type ? '<a href="' . esc_url( yej_crm_url( array( 'contact' => $r->contact_id ) ) ) . '">' . esc_html( $r->recipient ) . '</a>' : esc_html( $r->recipient ) ) . '</td>';
		echo '<td>' . esc_html( $r->subject ) . '</td><td><span class="yej-mail-status yej-mail-status--' . esc_attr( $r->status ) . '">' . esc_html( yej_mail_status_label( $r->status ) ) . '</span>' . ( $r->last_error ? '<br><span class="description">' . esc_html( $r->last_error ) . '</span>' : '' ) . '</td>';
		echo '<td>' . (int) $r->attempts . '</td><td>' . ( 'lead_magnet' === $r->type ? (int) $r->downloads : '—' ) . '</td><td>';
		if ( 'admin_notify' !== $r->type ) {
			echo '<a class="button button-small" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=yej_resend&email=' . $r->id ), 'yej_resend_' . $r->id ) ) . '">Renvoyer</a>';
		}
		echo '</td></tr>';
	}
	if ( ! $rows ) {
		echo '<tr><td colspan="8">Aucun envoi pour le moment.</td></tr>';
	}
	echo '</tbody></table><p class="description">Les envois en échec temporaire sont automatiquement retentés toutes les 5 minutes (4 tentatives maximum). Un même guide n’est jamais renvoyé deux fois en moins de 10 minutes à la même personne.</p></div>';
}
