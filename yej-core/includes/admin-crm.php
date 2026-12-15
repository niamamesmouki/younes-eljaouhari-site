<?php
/**
 * CRM : liste, segmentation, fiche contact, pipeline, export.
 */

defined( 'ABSPATH' ) || exit;

function yej_crm_filters_from_request() {
	$f = array();
	foreach ( array( 's', 'source', 'status', 'lang', 'organization', 'consent', 'resource', 'subject', 'from', 'to', 'owner', 'orderby', 'order', 'followup' ) as $k ) {
		if ( isset( $_REQUEST[ $k ] ) && '' !== $_REQUEST[ $k ] ) { // phpcs:ignore WordPress.Security.NonceVerification
			$f[ $k ] = sanitize_text_field( wp_unslash( $_REQUEST[ $k ] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		}
	}
	return $f;
}

function yej_crm_url( $args = array() ) {
	return add_query_arg( $args, admin_url( 'admin.php?page=yej-crm' ) );
}

function yej_crm_owners() {
	$users = get_users( array( 'capability' => 'yej_manage_crm', 'fields' => array( 'ID', 'display_name' ) ) );
	$o     = array();
	foreach ( $users as $u ) {
		$o[ $u->ID ] = $u->display_name;
	}
	return $o;
}

function yej_crm_page() {
	if ( ! current_user_can( 'yej_view_crm' ) ) {
		wp_die( 'Permission refusée.' );
	}
	if ( ! empty( $_GET['contact'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		yej_crm_contact_page( absint( $_GET['contact'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	if ( ! empty( $_GET['new'] ) && current_user_can( 'yej_manage_crm' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		yej_crm_new_page();
		return;
	}
	$f      = yej_crm_filters_from_request();
	$page   = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification
	$res    = YEJ_CRM::query( $f, $page, 30 );
	$status = yej_statuses();

	echo '<div class="wrap yej-wrap"><h1 class="wp-heading-inline">CRM & Contacts</h1>';
	if ( current_user_can( 'yej_manage_crm' ) ) {
		echo ' <a class="page-title-action" href="' . esc_url( yej_crm_url( array( 'new' => 1 ) ) ) . '">Ajouter un contact</a>';
	}
	if ( current_user_can( 'yej_export_crm' ) ) {
		echo ' <a class="page-title-action" href="' . esc_url( wp_nonce_url( add_query_arg( array_merge( $f, array( 'action' => 'yej_export' ) ), admin_url( 'admin-post.php' ) ), 'yej_export' ) ) . '">Exporter la sélection (CSV)</a>';
	}
	echo '<hr class="wp-header-end">';
	if ( ! empty( $_GET['deleted'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success"><p>Contact supprimé définitivement.</p></div>';
	}

	// Filtres (segmentation).
	$resources = get_posts( array( 'post_type' => 'yej_resource', 'posts_per_page' => 100, 'post_status' => 'any', 'lang' => '' ) );
	echo '<form class="yej-filters" method="get"><input type="hidden" name="page" value="yej-crm">';
	echo '<input type="search" name="s" placeholder="Nom, email, organisation…" value="' . esc_attr( isset( $f['s'] ) ? $f['s'] : '' ) . '">';
	yej_select( 'source', array( '' => 'Toutes sources' ) + yej_sources(), isset( $f['source'] ) ? $f['source'] : '' );
	$ropts = array( '' => 'Toutes ressources' );
	foreach ( $resources as $r ) {
		$ropts[ $r->ID ] = $r->post_title;
	}
	yej_select( 'resource', $ropts, isset( $f['resource'] ) ? $f['resource'] : '' );
	yej_select( 'subject', array( '' => 'Tous objets' ) + yej_contact_subjects( 'fr' ), isset( $f['subject'] ) ? $f['subject'] : '' );
	yej_select( 'status', array( '' => 'Tous statuts' ) + $status, isset( $f['status'] ) ? $f['status'] : '' );
	yej_select( 'lang', array( '' => 'FR + EN', 'fr' => 'Français', 'en' => 'Anglais' ), isset( $f['lang'] ) ? $f['lang'] : '' );
	yej_select( 'consent', array( '' => 'Consentement : tous', '1' => 'Marketing : oui', '0' => 'Marketing : non' ), isset( $f['consent'] ) ? $f['consent'] : '' );
	yej_select( 'owner', array( '' => 'Tous responsables' ) + yej_crm_owners(), isset( $f['owner'] ) ? $f['owner'] : '' );
	echo '<input type="text" name="organization" placeholder="Organisation" value="' . esc_attr( isset( $f['organization'] ) ? $f['organization'] : '' ) . '">';
	echo '<label>Du <input type="date" name="from" value="' . esc_attr( isset( $f['from'] ) ? $f['from'] : '' ) . '"></label>';
	echo '<label>au <input type="date" name="to" value="' . esc_attr( isset( $f['to'] ) ? $f['to'] : '' ) . '"></label>';
	echo '<label><input type="checkbox" name="followup" value="1"' . checked( ! empty( $f['followup'] ), true, false ) . '> À relancer</label>';
	echo '<button class="button button-primary">Filtrer</button> <a class="button-link" href="' . esc_url( yej_crm_url() ) . '">Réinitialiser</a></form>';

	echo '<p class="yej-count"><strong>' . (int) $res['total'] . '</strong> contact(s)</p>';
	echo '<table class="widefat striped yej-table"><thead><tr>';
	$cols = array(
		'name'     => 'Contact',
		'org'      => 'Organisation',
		'source'   => 'Source',
		'status'   => 'Statut',
		'consent'  => 'Marketing',
		'lang'     => 'Langue',
		'created'  => 'Création',
		'activity' => 'Dernière activité',
	);
	foreach ( $cols as $k => $label ) {
		if ( in_array( $k, array( 'name', 'status', 'created', 'activity' ), true ) ) {
			$ord = ( isset( $f['orderby'] ) && $f['orderby'] === $k && isset( $f['order'] ) && 'asc' === $f['order'] ) ? 'desc' : 'asc';
			echo '<th><a href="' . esc_url( yej_crm_url( array_merge( $f, array( 'orderby' => $k, 'order' => $ord ) ) ) ) . '">' . esc_html( $label ) . '</a></th>';
		} else {
			echo '<th>' . esc_html( $label ) . '</th>';
		}
	}
	echo '</tr></thead><tbody>';
	foreach ( $res['rows'] as $r ) {
		$name = trim( $r->first_name . ' ' . $r->last_name );
		echo '<tr><td><a class="row-title" href="' . esc_url( yej_crm_url( array( 'contact' => $r->id ) ) ) . '">' . esc_html( $name ? $name : $r->email ) . '</a><br><span class="description">' . esc_html( $r->email ) . '</span></td>';
		echo '<td>' . esc_html( $r->organization ) . ( $r->job_title ? '<br><span class="description">' . esc_html( $r->job_title ) . '</span>' : '' ) . '</td>';
		echo '<td>' . esc_html( isset( yej_sources()[ $r->source ] ) ? yej_sources()[ $r->source ] : $r->source ) . '</td>';
		echo '<td><span class="yej-status yej-status--' . esc_attr( $r->status ) . '">' . esc_html( yej_status_label( $r->status ) ) . '</span>' . ( $r->follow_up ? '<br><span class="description">Relance : ' . esc_html( mysql2date( 'd/m/Y', $r->follow_up ) ) . '</span>' : '' ) . '</td>';
		echo '<td>' . ( $r->marketing_consent ? '<span class="yej-badge yej-badge--ok">Oui</span>' : '<span class="yej-badge">Non</span>' ) . '</td>';
		echo '<td>' . esc_html( strtoupper( $r->lang ) ) . '</td>';
		echo '<td>' . esc_html( mysql2date( 'd/m/Y H:i', $r->created_at ) ) . '</td>';
		echo '<td>' . esc_html( mysql2date( 'd/m/Y H:i', $r->last_activity_at ) ) . '</td></tr>';
	}
	if ( ! $res['rows'] ) {
		echo '<tr><td colspan="8">Aucun contact ne correspond à ces critères.</td></tr>';
	}
	echo '</tbody></table>';
	$pages = (int) ceil( $res['total'] / 30 );
	if ( $pages > 1 ) {
		echo '<div class="tablenav"><div class="tablenav-pages">' . wp_kses_post(
			paginate_links(
				array(
					'base'    => add_query_arg( 'paged', '%#%' ),
					'format'  => '',
					'current' => $page,
					'total'   => $pages,
				)
			)
		) . '</div></div>';
	}
	echo '</div>';
}

function yej_select( $name, $opts, $val ) {
	echo '<select name="' . esc_attr( $name ) . '">';
	foreach ( $opts as $k => $l ) {
		echo '<option value="' . esc_attr( $k ) . '"' . selected( (string) $val, (string) $k, false ) . '>' . esc_html( $l ) . '</option>';
	}
	echo '</select>';
}

function yej_crm_new_page() {
	echo '<div class="wrap yej-wrap"><h1>Ajouter un contact</h1><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="yej-card">';
	wp_nonce_field( 'yej_crm_new' );
	echo '<input type="hidden" name="action" value="yej_crm_new"><table class="form-table">';
	foreach ( array( 'email' => 'Email *', 'first_name' => 'Prénom', 'last_name' => 'Nom', 'phone' => 'Téléphone', 'organization' => 'Organisation', 'job_title' => 'Fonction', 'country' => 'Pays' ) as $k => $l ) {
		echo '<tr><th><label for="n-' . esc_attr( $k ) . '">' . esc_html( $l ) . '</label></th><td><input class="regular-text" id="n-' . esc_attr( $k ) . '" name="' . esc_attr( $k ) . '" type="' . ( 'email' === $k ? 'email' : 'text' ) . '"' . ( 'email' === $k ? ' required' : '' ) . '></td></tr>';
	}
	echo '<tr><th>Langue</th><td>';
	yej_select( 'lang', array( 'fr' => 'Français', 'en' => 'Anglais' ), 'fr' );
	echo '</td></tr></table>';
	submit_button( 'Créer le contact' );
	echo '</form></div>';
}

add_action(
	'admin_post_yej_crm_new',
	function () {
		check_admin_referer( 'yej_crm_new' );
		if ( ! current_user_can( 'yej_manage_crm' ) ) {
			wp_die( 'Permission refusée.' );
		}
		$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		if ( ! is_email( $email ) ) {
			wp_die( 'Email invalide.' );
		}
		$d = array( 'email' => $email );
		foreach ( array( 'first_name', 'last_name', 'phone', 'organization', 'job_title', 'country' ) as $k ) {
			$d[ $k ] = isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : '';
		}
		$lang = isset( $_POST['lang'] ) && 'en' === $_POST['lang'] ? 'en' : 'fr';
		$id   = YEJ_CRM::upsert_contact( $d, 'manual', $lang );
		yej_audit( 'crm_contact_created', $email, $id );
		wp_safe_redirect( yej_crm_url( array( 'contact' => $id ) ) );
		exit;
	}
);

function yej_crm_contact_page( $id ) {
	$c = YEJ_CRM::get( $id );
	if ( ! $c ) {
		echo '<div class="wrap"><p>Contact introuvable.</p></div>';
		return;
	}
	$can  = current_user_can( 'yej_manage_crm' );
	$name = trim( $c->first_name . ' ' . $c->last_name );
	echo '<div class="wrap yej-wrap"><p><a href="' . esc_url( yej_crm_url() ) . '">← Tous les contacts</a></p>';
	echo '<h1>' . esc_html( $name ? $name : $c->email ) . ' <span class="yej-status yej-status--' . esc_attr( $c->status ) . '">' . esc_html( yej_status_label( $c->status ) ) . '</span></h1>';
	if ( ! empty( $_GET['saved'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success is-dismissible"><p>Fiche mise à jour.</p></div>';
	}
	if ( ! empty( $_GET['resent'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success is-dismissible"><p>Email renvoyé. Consultez son état dans l’historique des envois.</p></div>';
	}
	echo '<div class="yej-contact">';

	// Colonne gauche : informations.
	echo '<div class="yej-contact__main">';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="yej-card">';
	wp_nonce_field( 'yej_crm_save_' . $id );
	echo '<input type="hidden" name="action" value="yej_crm_save"><input type="hidden" name="id" value="' . (int) $id . '">';
	echo '<h2>Informations</h2><table class="form-table yej-form-compact">';
	$fields = array(
		'first_name'   => 'Prénom',
		'last_name'    => 'Nom',
		'email'        => 'Email',
		'phone'        => 'Téléphone',
		'organization' => 'Organisation',
		'job_title'    => 'Fonction',
		'country'      => 'Pays',
	);
	foreach ( $fields as $k => $l ) {
		echo '<tr><th>' . esc_html( $l ) . '</th><td>';
		if ( $can ) {
			echo '<input class="regular-text" name="' . esc_attr( $k ) . '" value="' . esc_attr( $c->$k ) . '"' . ( 'email' === $k ? ' type="email"' : '' ) . '>';
		} else {
			echo esc_html( $c->$k );
		}
		if ( 'email' === $k ) {
			echo ' <a href="mailto:' . esc_attr( $c->email ) . '">Écrire</a>';
		}
		if ( 'phone' === $k && $c->phone ) {
			echo ' <a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $c->phone ) ) . '">Appeler</a>';
		}
		echo '</td></tr>';
	}
	echo '<tr><th>Statut</th><td>';
	if ( $can ) {
		yej_select( 'status', yej_statuses(), $c->status );
	} else {
		echo esc_html( yej_status_label( $c->status ) );
	}
	echo '</td></tr><tr><th>Responsable</th><td>';
	if ( $can ) {
		yej_select( 'owner_id', array( '0' => '— Non attribué —' ) + yej_crm_owners(), $c->owner_id );
	} else {
		$u = $c->owner_id ? get_userdata( $c->owner_id ) : null;
		echo esc_html( $u ? $u->display_name : '—' );
	}
	echo '</td></tr><tr><th>Date de relance</th><td>' . ( $can ? '<input type="date" name="follow_up" value="' . esc_attr( $c->follow_up ) . '">' : esc_html( $c->follow_up ) ) . '</td></tr>';
	echo '<tr><th>Langue</th><td>' . ( $can ? '' : esc_html( strtoupper( $c->lang ) ) );
	if ( $can ) {
		yej_select( 'lang', array( 'fr' => 'Français', 'en' => 'Anglais' ), $c->lang );
	}
	echo '</td></tr>';
	echo '<tr><th>Observations commerciales</th><td>' . ( $can ? '<textarea name="notes" rows="5" class="large-text">' . esc_textarea( $c->notes ) . '</textarea>' : nl2br( esc_html( $c->notes ) ) ) . '</td></tr>';
	echo '</table>';
	if ( $can ) {
		submit_button( 'Enregistrer la fiche', 'primary', 'submit', false );
	}
	echo '</form>';

	// Note rapide.
	if ( $can ) {
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="yej-card">';
		wp_nonce_field( 'yej_crm_note_' . $id );
		echo '<input type="hidden" name="action" value="yej_crm_note"><input type="hidden" name="id" value="' . (int) $id . '">';
		echo '<h2>Ajouter une note de suivi</h2><textarea name="note" rows="3" class="large-text" required placeholder="Ex. Appel du 12/01 : intéressé par un programme pilote pour la rentrée."></textarea><p>';
		submit_button( 'Ajouter la note', 'secondary', 'submit', false );
		echo '</p></form>';
	}

	// Historique.
	echo '<div class="yej-card"><h2>Historique des interactions</h2><ol class="yej-history">';
	foreach ( YEJ_CRM::interactions( $id ) as $it ) {
		$u = $it->user_id ? get_userdata( $it->user_id ) : null;
		echo '<li class="yej-history__item yej-history__item--' . esc_attr( $it->type ) . '"><div class="yej-history__head"><strong>' . esc_html( YEJ_CRM::interaction_label( $it->type ) ) . '</strong> <span class="description">' . esc_html( mysql2date( 'd/m/Y H:i', $it->created_at ) ) . ( $u ? ' · ' . esc_html( $u->display_name ) : '' ) . ( $it->lang ? ' · ' . esc_html( strtoupper( $it->lang ) ) : '' ) . '</span></div>';
		$data = json_decode( (string) $it->data, true );
		if ( 'contact_form' === $it->type ) {
			echo '<p><em>' . esc_html( isset( $data['subject_label'] ) ? $data['subject_label'] : $it->subject ) . '</em></p>';
		} elseif ( $it->subject ) {
			echo '<p>' . esc_html( $it->subject ) . '</p>';
		}
		if ( $it->message ) {
			echo '<div class="yej-history__msg">' . nl2br( esc_html( $it->message ) ) . '</div>';
		}
		if ( $it->source_url ) {
			echo '<p class="description">Source : ' . esc_html( $it->source_url ) . '</p>';
		}
		if ( ! empty( $data['campaign'] ) ) {
			echo '<p class="description">Campagne : ' . esc_html( $data['campaign'] ) . '</p>';
		}
		echo '</li>';
	}
	echo '</ol></div>';
	echo '</div>';

	// Colonne droite.
	echo '<aside class="yej-contact__side">';
	echo '<div class="yej-card"><h2>Origine</h2><ul class="yej-dl">';
	echo '<li><span>Identifiant</span>#' . (int) $c->id . '</li>';
	echo '<li><span>Source</span>' . esc_html( isset( yej_sources()[ $c->source ] ) ? yej_sources()[ $c->source ] : $c->source ) . '</li>';
	echo '<li><span>Création</span>' . esc_html( mysql2date( 'd/m/Y H:i', $c->created_at ) ) . '</li>';
	echo '<li><span>Dernière activité</span>' . esc_html( mysql2date( 'd/m/Y H:i', $c->last_activity_at ) ) . '</li>';
	if ( $c->utm_source || $c->utm_campaign ) {
		echo '<li><span>UTM</span>' . esc_html( implode( ' / ', array_filter( array( $c->utm_source, $c->utm_medium, $c->utm_campaign ) ) ) ) . '</li>';
	}
	echo '</ul></div>';

	echo '<div class="yej-card"><h2>Consentement marketing</h2>';
	if ( $c->marketing_consent ) {
		echo '<p><span class="yej-badge yej-badge--ok">Accordé</span> le ' . esc_html( mysql2date( 'd/m/Y H:i', $c->consent_at ) ) . '</p><p class="description">Preuve : « ' . esc_html( $c->consent_text ) . ' »<br>Page : ' . esc_html( $c->consent_source ) . '</p>';
		if ( $can ) {
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
			wp_nonce_field( 'yej_crm_unsub_' . $id );
			echo '<input type="hidden" name="action" value="yej_crm_unsub"><input type="hidden" name="id" value="' . (int) $id . '"><button class="button">Enregistrer un retrait du consentement</button></form>';
		}
	} else {
		echo '<p><span class="yej-badge">Non accordé</span></p><p class="description">Ce contact ne doit pas recevoir de communications promotionnelles.</p>';
	}
	echo '</div>';

	echo '<div class="yej-card"><h2>Ressources demandées</h2><ul class="yej-dl">';
	$rs = YEJ_CRM::resources_of( $id );
	foreach ( $rs as $r ) {
		echo '<li><span>' . esc_html( mysql2date( 'd/m/Y', $r->first_at ) ) . '</span>' . esc_html( get_the_title( $r->resource_id ) ) . ( $r->n > 1 ? ' (×' . (int) $r->n . ')' : '' ) . '</li>';
	}
	if ( ! $rs ) {
		echo '<li>Aucune</li>';
	}
	echo '</ul></div>';

	echo '<div class="yej-card"><h2>Emails envoyés</h2><ul class="yej-emails">';
	foreach ( YEJ_CRM::emails( $id ) as $e ) {
		if ( 'admin_notify' === $e->type ) {
			continue;
		}
		echo '<li><span class="yej-mail-status yej-mail-status--' . esc_attr( $e->status ) . '">' . esc_html( yej_mail_status_label( $e->status ) ) . '</span> ' . esc_html( $e->subject ? $e->subject : $e->type ) . '<br><span class="description">' . esc_html( mysql2date( 'd/m/Y H:i', $e->created_at ) ) . ( $e->downloads ? ' · téléchargé ' . (int) $e->downloads . '×' : '' ) . ( $e->last_error ? ' · ' . esc_html( $e->last_error ) : '' ) . '</span>';
		if ( $can && in_array( $e->type, array( 'lead_magnet', 'contact_ack' ), true ) ) {
			echo ' <a href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=yej_resend&email=' . $e->id ), 'yej_resend_' . $e->id ) ) . '">Renvoyer</a>';
		}
		echo '</li>';
	}
	echo '</ul></div>';

	if ( current_user_can( 'yej_delete_crm' ) ) {
		echo '<div class="yej-card yej-card--danger"><h2>Droit à l’effacement</h2><p class="description">Supprime définitivement le contact, ses messages et l’historique des envois.</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" onsubmit="return confirm(\'Supprimer définitivement ce contact ?\');">';
		wp_nonce_field( 'yej_crm_delete_' . $id );
		echo '<input type="hidden" name="action" value="yej_crm_delete"><input type="hidden" name="id" value="' . (int) $id . '"><button class="button button-link-delete">Supprimer le contact</button></form></div>';
	}
	echo '</aside></div></div>';
}

function yej_mail_status_label( $s ) {
	$l = array(
		'pending' => 'En attente',
		'sent'    => 'Envoyé',
		'retry'   => 'Nouvelle tentative prévue',
		'failed'  => 'Échec',
		'invalid' => 'Adresse invalide',
	);
	return isset( $l[ $s ] ) ? $l[ $s ] : $s;
}

/* Actions. */
add_action(
	'admin_post_yej_crm_save',
	function () {
		$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
		check_admin_referer( 'yej_crm_save_' . $id );
		if ( ! current_user_can( 'yej_manage_crm' ) ) {
			wp_die( 'Permission refusée.' );
		}
		$c = YEJ_CRM::get( $id );
		if ( ! $c ) {
			wp_die( 'Contact introuvable.' );
		}
		$data = array();
		foreach ( array( 'first_name', 'last_name', 'phone', 'organization', 'job_title', 'country' ) as $k ) {
			$data[ $k ] = isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : '';
		}
		$email = isset( $_POST['email'] ) ? strtolower( sanitize_email( wp_unslash( $_POST['email'] ) ) ) : '';
		if ( is_email( $email ) && $email !== $c->email && ! YEJ_CRM::get_by_email( $email ) ) {
			$data['email'] = $email;
		}
		$status = isset( $_POST['status'] ) ? sanitize_key( $_POST['status'] ) : $c->status;
		if ( isset( yej_statuses()[ $status ] ) ) {
			$data['status'] = $status;
		}
		$data['owner_id']  = isset( $_POST['owner_id'] ) ? absint( $_POST['owner_id'] ) : 0;
		$fu                = isset( $_POST['follow_up'] ) ? sanitize_text_field( wp_unslash( $_POST['follow_up'] ) ) : '';
		$data['follow_up'] = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $fu ) ? $fu : null;
		$data['lang']      = isset( $_POST['lang'] ) && 'en' === $_POST['lang'] ? 'en' : 'fr';
		$data['notes']     = isset( $_POST['notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['notes'] ) ) : '';
		YEJ_CRM::update( $id, $data );
		if ( isset( $data['status'] ) && $data['status'] !== $c->status ) {
			YEJ_CRM::add_interaction( $id, 'status_change', array( 'subject' => yej_status_label( $c->status ) . ' → ' . yej_status_label( $data['status'] ) ) );
		}
		wp_safe_redirect( yej_crm_url( array( 'contact' => $id, 'saved' => 1 ) ) );
		exit;
	}
);

add_action(
	'admin_post_yej_crm_note',
	function () {
		$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
		check_admin_referer( 'yej_crm_note_' . $id );
		if ( ! current_user_can( 'yej_manage_crm' ) ) {
			wp_die( 'Permission refusée.' );
		}
		$note = isset( $_POST['note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['note'] ) ) : '';
		if ( $note ) {
			YEJ_CRM::add_interaction( $id, 'note', array( 'message' => $note ) );
		}
		wp_safe_redirect( yej_crm_url( array( 'contact' => $id, 'saved' => 1 ) ) );
		exit;
	}
);

add_action(
	'admin_post_yej_crm_unsub',
	function () {
		$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
		check_admin_referer( 'yej_crm_unsub_' . $id );
		if ( ! current_user_can( 'yej_manage_crm' ) ) {
			wp_die( 'Permission refusée.' );
		}
		YEJ_CRM::update( $id, array( 'marketing_consent' => 0 ) );
		YEJ_CRM::add_interaction( $id, 'note', array( 'message' => 'Retrait du consentement marketing enregistré.' ) );
		yej_audit( 'crm_unsubscribe', '', $id );
		wp_safe_redirect( yej_crm_url( array( 'contact' => $id, 'saved' => 1 ) ) );
		exit;
	}
);

add_action(
	'admin_post_yej_crm_delete',
	function () {
		$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
		check_admin_referer( 'yej_crm_delete_' . $id );
		if ( ! current_user_can( 'yej_delete_crm' ) ) {
			wp_die( 'Permission refusée.' );
		}
		$c = YEJ_CRM::get( $id );
		YEJ_CRM::delete( $id );
		yej_audit( 'crm_contact_deleted', $c ? 'Contact #' . $id : '', $id );
		wp_safe_redirect( yej_crm_url( array( 'deleted' => 1 ) ) );
		exit;
	}
);

add_action(
	'admin_post_yej_resend',
	function () {
		$id = isset( $_GET['email'] ) ? absint( $_GET['email'] ) : 0;
		check_admin_referer( 'yej_resend_' . $id );
		if ( ! current_user_can( 'yej_manage_crm' ) && ! current_user_can( 'yej_manage_emails' ) ) {
			wp_die( 'Permission refusée.' );
		}
		global $wpdb;
		$contact = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT contact_id FROM ' . YEJ_CRM::t( 'emails' ) . ' WHERE id = %d', $id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
		YEJ_Mailer::resend( $id );
		$back = wp_get_referer() ? wp_get_referer() : yej_crm_url( array( 'contact' => $contact ) );
		wp_safe_redirect( add_query_arg( 'resent', 1, $back ) );
		exit;
	}
);

/* Mise à jour rapide du statut depuis le pipeline. */
add_action(
	'admin_post_yej_pipeline_status',
	function () {
		check_admin_referer( 'yej_pipeline' );
		if ( ! current_user_can( 'yej_manage_crm' ) ) {
			wp_die( 'Permission refusée.' );
		}
		$id     = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
		$status = isset( $_POST['status'] ) ? sanitize_key( $_POST['status'] ) : '';
		$c      = YEJ_CRM::get( $id );
		if ( $c && isset( yej_statuses()[ $status ] ) && $status !== $c->status ) {
			YEJ_CRM::update( $id, array( 'status' => $status ) );
			YEJ_CRM::add_interaction( $id, 'status_change', array( 'subject' => yej_status_label( $c->status ) . ' → ' . yej_status_label( $status ) ) );
		}
		wp_safe_redirect( admin_url( 'admin.php?page=yej-pipeline' ) );
		exit;
	}
);

/**
 * Export CSV (compatible Excel), selon les filtres et les permissions.
 */
add_action(
	'admin_post_yej_export',
	function () {
		check_admin_referer( 'yej_export' );
		if ( ! current_user_can( 'yej_export_crm' ) ) {
			wp_die( 'Vous n’avez pas la permission d’exporter les contacts.', 403 );
		}
		$f    = yej_crm_filters_from_request();
		$res  = YEJ_CRM::query( $f, 1, 0 );
		$file = 'contacts-' . gmdate( 'Y-m-d-His' ) . '.csv';
		yej_audit( 'crm_export', count( $res['rows'] ) . ' contact(s) — filtres : ' . wp_json_encode( $f ) );
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=' . $file );
		$out = fopen( 'php://output', 'w' );
		fwrite( $out, "\xEF\xBB\xBF" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		fputcsv( $out, array( 'ID', 'Prénom', 'Nom', 'Email', 'Téléphone', 'Organisation', 'Fonction', 'Pays', 'Langue', 'Source', 'Ressources demandées', 'Statut', 'Responsable', 'Relance', 'Consentement marketing', 'Date consentement', 'UTM source', 'UTM medium', 'UTM campagne', 'Création', 'Dernière activité' ), ';' );
		foreach ( $res['rows'] as $c ) {
			$owner = $c->owner_id ? get_userdata( $c->owner_id ) : null;
			$rs    = array_map(
				function ( $r ) {
					return get_the_title( $r->resource_id );
				},
				YEJ_CRM::resources_of( $c->id )
			);
			$row   = array( $c->id, $c->first_name, $c->last_name, $c->email, $c->phone, $c->organization, $c->job_title, $c->country, strtoupper( $c->lang ), isset( yej_sources()[ $c->source ] ) ? yej_sources()[ $c->source ] : $c->source, implode( ' | ', $rs ), yej_status_label( $c->status ), $owner ? $owner->display_name : '', $c->follow_up, $c->marketing_consent ? 'oui' : 'non', $c->consent_at, $c->utm_source, $c->utm_medium, $c->utm_campaign, $c->created_at, $c->last_activity_at );
			// Neutralise les formules (injection CSV).
			$row = array_map(
				function ( $v ) {
					$v = (string) $v;
					return preg_match( '/^[=+\-@\t\r]/', $v ) ? "'" . $v : $v;
				},
				$row
			);
			fputcsv( $out, $row, ';' );
		}
		fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}
);

/**
 * Pipeline commercial (vue en colonnes).
 */
function yej_pipeline_page() {
	if ( ! current_user_can( 'yej_view_crm' ) ) {
		wp_die( 'Permission refusée.' );
	}
	global $wpdb;
	$statuses = yej_statuses();
	$rows     = $wpdb->get_results( 'SELECT * FROM ' . YEJ_CRM::t( 'contacts' ) . ' ORDER BY last_activity_at DESC LIMIT 1000' ); // phpcs:ignore WordPress.DB.PreparedSQL
	$by       = array();
	foreach ( $rows as $r ) {
		$by[ isset( $statuses[ $r->status ] ) ? $r->status : array_key_first( $statuses ) ][] = $r;
	}
	$can = current_user_can( 'yej_manage_crm' );
	echo '<div class="wrap yej-wrap"><h1>Pipeline commercial</h1><p class="description">Faites évoluer le statut de chaque contact. Les statuts se modifient dans Réglages du site › Formulaires.</p><div class="yej-pipeline">';
	foreach ( $statuses as $k => $label ) {
		$list = isset( $by[ $k ] ) ? $by[ $k ] : array();
		echo '<section class="yej-pipeline__col"><h2>' . esc_html( $label ) . ' <span class="count">' . count( $list ) . '</span></h2>';
		foreach ( $list as $r ) {
			$name = trim( $r->first_name . ' ' . $r->last_name );
			echo '<div class="yej-pipeline__card"><a href="' . esc_url( yej_crm_url( array( 'contact' => $r->id ) ) ) . '"><strong>' . esc_html( $name ? $name : $r->email ) . '</strong></a>';
			if ( $r->organization ) {
				echo '<br><span>' . esc_html( $r->organization ) . '</span>';
			}
			echo '<br><span class="description">' . esc_html( mysql2date( 'd/m/Y', $r->last_activity_at ) ) . '</span>';
			if ( $can ) {
				echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
				wp_nonce_field( 'yej_pipeline' );
				echo '<input type="hidden" name="action" value="yej_pipeline_status"><input type="hidden" name="id" value="' . (int) $r->id . '"><select name="status" onchange="this.form.submit()" aria-label="Statut">';
				foreach ( $statuses as $sk => $sl ) {
					echo '<option value="' . esc_attr( $sk ) . '"' . selected( $sk, $k, false ) . '>' . esc_html( $sl ) . '</option>';
				}
				echo '</select><noscript><button class="button button-small">OK</button></noscript></form>';
			}
			echo '</div>';
		}
		echo '</section>';
	}
	echo '</div></div>';
}
