<?php
/**
 * Administration : menu, réglages du site (identité, coordonnées, apparence,
 * formulaires, SEO, statistiques & cookies), journal d'activité.
 */

defined( 'ABSPATH' ) || exit;

function yej_settings_schema() {
	$resources = array( 0 => '— Première ressource publiée —' );
	foreach ( get_posts( array( 'post_type' => 'yej_resource', 'posts_per_page' => 100, 'lang' => '' ) ) as $r ) {
		$resources[ $r->ID ] = $r->post_title . ( function_exists( 'pll_get_post_language' ) ? ' (' . strtoupper( (string) pll_get_post_language( $r->ID ) ) . ')' : '' );
	}
	$fonts = array(
		'inter'        => 'Inter (contemporaine)',
		'manrope'      => 'Manrope (si installée) / Inter',
		'source-serif' => 'Source Serif (éditoriale)',
		'system'       => 'Police système',
	);
	return array(
		'identity'   => array(
			'title'    => 'Identité',
			'sections' => array(
				'Identité principale' => array(
					'site_name'   => array( 'Nom du site', 'text' ),
					'person_name' => array( 'Nom complet', 'text' ),
					'job_title'   => array( 'Titre professionnel', 'text', true ),
					'tagline'     => array( 'Signature principale', 'textarea', true ),
					'signature2'  => array( 'Signature secondaire', 'textarea', true ),
					'short_bio'   => array( 'Biographie courte (auteur, ressources)', 'textarea', true ),
				),
				'Visuels'             => array(
					'logo_id'     => array( 'Logo ou signature graphique (vide = nom en texte)', 'media' ),
					'portrait_id' => array( 'Photographie principale (bloc auteur, données structurées)', 'media' ),
				),
			),
			'help'     => 'Le favicon se règle dans Apparence > Personnaliser > Identité du site.',
		),
		'contact'    => array(
			'title'    => 'Coordonnées & réseaux',
			'sections' => array(
				'Coordonnées'      => array(
					'email'    => array( 'Email professionnel (cliquable)', 'email' ),
					'phone'    => array( 'Téléphone professionnel (cliquable)', 'text' ),
					'location' => array( 'Localisation', 'text', true ),
				),
				'Réseaux sociaux'  => array(
					'social_linkedin'  => array( 'LinkedIn', 'url' ),
					'social_instagram' => array( 'Instagram', 'url' ),
					'social_facebook'  => array( 'Facebook', 'url' ),
					'social_youtube'   => array( 'YouTube', 'url' ),
					'social_x'         => array( 'X (Twitter)', 'url' ),
				),
			),
			'help'     => 'Les icônes des réseaux n’apparaissent que lorsqu’un lien est renseigné. Aucune adresse personnelle n’est publiée.',
		),
		'comms'      => array(
			'title'    => 'Communication',
			'sections' => array(
				'Bouton principal du menu' => array(
					'cta_label' => array( 'Texte du bouton', 'text', true ),
					'cta_url'   => array( 'Lien (vide = page Contact)', 'url', true ),
				),
				'Pied de page'             => array(
					'footer_text' => array( 'Texte de présentation', 'textarea', true ),
					'copyright'   => array( 'Mention de copyright', 'text', true ),
				),
				'Ressource principale'     => array(
					'main_resource' => array( 'Ressource mise en avant (accueil)', 'select', true, $resources ),
				),
			),
		),
		'appearance' => array(
			'title'    => 'Apparence',
			'sections' => array(
				'Couleurs globales'  => array(
					'color_navy'  => array( 'Bleu nuit — couleur principale', 'color' ),
					'color_ivory' => array( 'Ivoire — fonds clairs', 'color' ),
					'color_beige' => array( 'Beige chaud — sections secondaires', 'color' ),
					'color_teal'  => array( 'Vert-bleu EPANWE — liens et boutons', 'color' ),
					'color_lime'  => array( 'Vert fluo — accent énergie (filets, pastilles)', 'color' ),
					'color_text'  => array( 'Texte principal', 'color' ),
				),
				'Typographies'       => array(
					'font_heading' => array( 'Titres', 'select', false, $fonts ),
					'font_body'    => array( 'Textes', 'select', false, $fonts ),
					'font_quote'   => array( 'Citations', 'select', false, $fonts ),
				),
				'Style'              => array(
					'radius'       => array( 'Arrondis', 'select', false, array( 'none' => 'Aucun', 'soft' => 'Doux', 'round' => 'Prononcés' ) ),
					'animations'   => array( 'Animations discrètes à l’apparition des sections', 'checkbox' ),
					'reading_time' => array( 'Afficher le temps de lecture des articles', 'checkbox' ),
				),
			),
			'help'     => 'Les couleurs s’appliquent à tout le site et à la palette de l’éditeur de blocs. Les menus se gèrent dans Apparence > Menus.',
		),
		'forms'      => array(
			'title'    => 'Formulaires',
			'sections' => array(
				'Formulaire de contact'   => array(
					'contact_subjects' => array( 'Objets de la demande (un par ligne, même ordre en FR et EN)', 'textarea', true ),
					'contact_confirm'  => array( 'Message de confirmation ({prenom} / {first_name})', 'textarea', true ),
				),
				'Données personnelles'    => array(
					'privacy_notice'  => array( 'Information sur le traitement des données (affichée sous les formulaires)', 'textarea', true ),
					'marketing_label' => array( 'Case de consentement marketing (jamais pré-cochée)', 'textarea', true ),
				),
				'Lead magnets'            => array(
					'lead_not_received' => array( 'Aide si le guide n’arrive pas', 'textarea', true ),
				),
				'CRM'                     => array(
					'crm_statuses'         => array( 'Statuts du pipeline (clé|Libellé, un par ligne, dans l’ordre)', 'textarea' ),
					'crm_retention_months' => array( 'Durée de conservation des contacts inactifs (mois, 0 = illimitée)', 'number' ),
					'rate_limit'           => array( 'Soumissions maximum par visiteur / 10 min (anti-abus)', 'number' ),
				),
			),
		),
		'seo'        => array(
			'title'    => 'SEO, statistiques & cookies',
			'sections' => array(
				'SEO global'               => array(
					'seo_title'       => array( 'Titre SEO de l’accueil', 'text', true ),
					'seo_description' => array( 'Description par défaut', 'textarea', true ),
					'seo_image_id'    => array( 'Image de partage par défaut', 'media' ),
					'seo_disable'     => array( 'Désactiver le module SEO intégré (si une extension SEO est utilisée)', 'checkbox' ),
				),
				'Outils de mesure'         => array(
					'ga4_id'           => array( 'Google Analytics 4 (G-XXXXXXX)', 'text' ),
					'gtm_id'           => array( 'Google Tag Manager (GTM-XXXXXX)', 'text' ),
					'meta_pixel_id'    => array( 'Pixel Meta (identifiant)', 'text' ),
					'gsc_verification' => array( 'Google Search Console — code de vérification', 'text' ),
					'internal_stats'   => array( 'Statistiques internes sans cookie (pages vues, sources, appareils)', 'checkbox' ),
				),
				'Bandeau cookies'          => array(
					'cookie_title' => array( 'Titre', 'text', true ),
					'cookie_text'  => array( 'Texte', 'textarea', true ),
				),
			),
			'help'     => 'Les outils de mesure ne sont chargés qu’après consentement du visiteur. L’indexation globale se règle dans Réglages > Lecture (à désactiver sur l’environnement de test).',
		),
	);
}

add_action( 'admin_menu', 'yej_admin_menu', 9 );

function yej_admin_menu() {
	add_menu_page( 'CRM & Contacts', 'CRM & Contacts', 'yej_view_crm', 'yej-crm', 'yej_crm_page', 'dashicons-groups', 3 );
	add_submenu_page( 'yej-crm', 'Contacts', 'Contacts', 'yej_view_crm', 'yej-crm', 'yej_crm_page' );
	add_submenu_page( 'yej-crm', 'Pipeline commercial', 'Pipeline', 'yej_view_crm', 'yej-pipeline', 'yej_pipeline_page' );
	add_submenu_page( 'yej-crm', 'Emails automatiques', 'Emails automatiques', 'yej_manage_emails', 'yej-emails', 'yej_emails_page' );
	add_submenu_page( 'yej-crm', 'Formulaires', 'Formulaires', 'yej_manage_settings', 'yej-settings&tab=forms', '__return_null' );
	add_submenu_page( 'yej-crm', 'Statistiques', 'Statistiques', 'yej_view_stats', 'yej-stats', 'yej_stats_page' );

	add_menu_page( 'Réglages du site', 'Réglages du site', 'yej_manage_settings', 'yej-settings', 'yej_settings_page', 'dashicons-admin-customizer', 59 );
	add_submenu_page( 'yej-settings', 'Réglages du site', 'Paramètres généraux', 'yej_manage_settings', 'yej-settings', 'yej_settings_page' );
	add_submenu_page( 'yej-settings', 'Journal d’activité', 'Journal d’activité', 'yej_view_audit', 'yej-audit', 'yej_audit_page' );
	add_submenu_page( 'yej-settings', 'Installation du contenu', 'Installation du contenu', 'manage_options', 'yej-setup', 'yej_setup_page' );

	// Raccourci « Méthode EPANWE ».
	$method = yej_page_id( 'method', 'fr' );
	if ( $method ) {
		add_menu_page( 'Méthode EPANWE', 'Méthode EPANWE', 'edit_pages', 'post.php?post=' . $method . '&action=edit', '', 'dashicons-chart-area', 21 );
	}
}

/* Correction du lien de sous-menu « Formulaires ». */
add_action(
	'admin_head',
	function () {
		global $submenu;
		if ( isset( $submenu['yej-crm'] ) ) {
			foreach ( $submenu['yej-crm'] as &$item ) {
				if ( 'yej-settings&tab=forms' === $item[2] ) {
					$item[2] = admin_url( 'admin.php?page=yej-settings&tab=forms' );
				}
			}
		}
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		wp_enqueue_style( 'yej-admin', YEJ_URL . 'assets/admin.css', array(), YEJ_VERSION );
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_media();
		wp_enqueue_script( 'yej-admin', YEJ_URL . 'assets/admin.js', array( 'jquery', 'wp-color-picker' ), YEJ_VERSION, true );
		wp_localize_script(
			'yej-admin',
			'YEJ_ADMIN',
			array(
				'ajax'  => admin_url( 'admin-ajax.php' ),
				'nonce' => wp_create_nonce( 'yej_test_email' ),
			)
		);
	}
);

function yej_settings_page() {
	if ( ! current_user_can( 'yej_manage_settings' ) ) {
		wp_die( 'Permission refusée.' );
	}
	$schema = yej_settings_schema();
	$tab    = isset( $_GET['tab'] ) && isset( $schema[ sanitize_key( $_GET['tab'] ) ] ) ? sanitize_key( $_GET['tab'] ) : 'identity'; // phpcs:ignore WordPress.Security.NonceVerification
	$s      = yej_settings();
	echo '<div class="wrap yej-wrap"><h1>Réglages du site</h1>';
	if ( ! empty( $_GET['updated'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success is-dismissible"><p>Réglages enregistrés. Les modifications sont appliquées sur tout le site.</p></div>';
	}
	echo '<nav class="nav-tab-wrapper">';
	foreach ( $schema as $k => $t ) {
		echo '<a class="nav-tab' . ( $k === $tab ? ' nav-tab-active' : '' ) . '" href="' . esc_url( admin_url( 'admin.php?page=yej-settings&tab=' . $k ) ) . '">' . esc_html( $t['title'] ) . '</a>';
	}
	echo '</nav>';
	if ( ! empty( $schema[ $tab ]['help'] ) ) {
		echo '<p class="description yej-help">' . esc_html( $schema[ $tab ]['help'] ) . '</p>';
	}
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	wp_nonce_field( 'yej_settings' );
	echo '<input type="hidden" name="action" value="yej_save_settings"><input type="hidden" name="tab" value="' . esc_attr( $tab ) . '">';
	yej_render_settings_sections( $schema[ $tab ]['sections'], $s );
	submit_button( 'Enregistrer les réglages' );
	echo '</form></div>';
}

/**
 * Rendu générique des champs (utilisé aussi par la page Emails).
 */
function yej_render_settings_sections( $sections, $s ) {
	foreach ( $sections as $title => $fields ) {
		echo '<div class="yej-card"><h2>' . esc_html( $title ) . '</h2><table class="form-table" role="presentation">';
		foreach ( $fields as $key => $f ) {
			$label   = $f[0];
			$type    = $f[1];
			$i18n    = ! empty( $f[2] );
			$options = isset( $f[3] ) ? $f[3] : array();
			echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>';
			if ( $i18n ) {
				echo '<div class="yej-i18n">';
				foreach ( yej_languages() as $lang => $lname ) {
					$k = $key . '_' . $lang;
					echo '<div class="yej-i18n__col"><span class="yej-i18n__flag">' . esc_html( strtoupper( $lang ) ) . '</span>';
					yej_render_setting_input( $k, $type, isset( $s[ $k ] ) ? $s[ $k ] : '', $options );
					echo '</div>';
				}
				echo '</div>';
			} else {
				yej_render_setting_input( $key, $type, isset( $s[ $key ] ) ? $s[ $key ] : '', $options );
			}
			echo '</td></tr>';
		}
		echo '</table></div>';
	}
}

function yej_render_setting_input( $key, $type, $val, $options ) {
	$name = 'yej[' . $key . ']';
	switch ( $type ) {
		case 'textarea':
			echo '<textarea class="large-text" rows="4" name="' . esc_attr( $name ) . '">' . esc_textarea( $val ) . '</textarea>';
			break;
		case 'html':
			echo '<textarea class="large-text code" rows="9" name="' . esc_attr( $name ) . '">' . esc_textarea( $val ) . '</textarea>';
			break;
		case 'color':
			echo '<input type="text" class="yej-color" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '" data-default-color="' . esc_attr( yej_default_settings()[ $key ] ) . '">';
			break;
		case 'checkbox':
			echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="0"><label><input type="checkbox" name="' . esc_attr( $name ) . '" value="1"' . checked( (int) $val, 1, false ) . '> Activé</label>';
			break;
		case 'select':
			echo '<select name="' . esc_attr( $name ) . '">';
			foreach ( $options as $k => $l ) {
				echo '<option value="' . esc_attr( $k ) . '"' . selected( (string) $val, (string) $k, false ) . '>' . esc_html( $l ) . '</option>';
			}
			echo '</select>';
			break;
		case 'media':
			$url = $val ? wp_get_attachment_url( $val ) : '';
			echo '<div class="yej-media" data-library="image"><input type="hidden" class="yej-media__id" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '"><span class="yej-media__name">' . ( $url ? '<img src="' . esc_url( $url ) . '" alt="" class="yej-media__thumb">' : '<em>Aucune image</em>' ) . '</span> <button type="button" class="button yej-media__pick">Choisir</button> <button type="button" class="button-link-delete yej-media__clear">Retirer</button></div>';
			break;
		case 'number':
			echo '<input type="number" class="small-text" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '">';
			break;
		case 'password':
			echo '<input type="password" class="regular-text" name="' . esc_attr( $name ) . '" value="" autocomplete="new-password" placeholder="' . ( $val ? '•••••••• (inchangé)' : '' ) . '">';
			break;
		default:
			$t = in_array( $type, array( 'email', 'url' ), true ) ? $type : 'text';
			echo '<input type="' . esc_attr( $t ) . '" class="regular-text" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '">';
	}
}

function yej_sanitize_setting( $type, $v ) {
	switch ( $type ) {
		case 'textarea':
			return sanitize_textarea_field( $v );
		case 'html':
			return wp_kses_post( $v );
		case 'color':
			return sanitize_hex_color( $v ) ? sanitize_hex_color( $v ) : '';
		case 'checkbox':
			return (int) (bool) $v;
		case 'media':
		case 'number':
			return (int) $v;
		case 'email':
			return sanitize_email( $v );
		case 'url':
			return esc_url_raw( $v );
		default:
			return sanitize_text_field( $v );
	}
}

/**
 * Enregistrement d'un ensemble de sections.
 */
function yej_save_sections( $sections, $input ) {
	$current = get_option( 'yej_settings', array() );
	$current = is_array( $current ) ? $current : array();
	foreach ( $sections as $fields ) {
		foreach ( $fields as $key => $f ) {
			$keys = ! empty( $f[2] ) ? array_map(
				function ( $l ) use ( $key ) {
					return $key . '_' . $l;
				},
				array_keys( yej_languages() )
			) : array( $key );
			foreach ( $keys as $k ) {
				if ( ! array_key_exists( $k, $input ) ) {
					continue;
				}
				if ( 'password' === $f[1] && '' === $input[ $k ] ) {
					continue;
				}
				$current[ $k ] = yej_sanitize_setting( $f[1], $input[ $k ] );
			}
		}
	}
	update_option( 'yej_settings', $current );
}

add_action(
	'admin_post_yej_save_settings',
	function () {
		check_admin_referer( 'yej_settings' );
		if ( ! current_user_can( 'yej_manage_settings' ) ) {
			wp_die( 'Permission refusée.' );
		}
		$schema = yej_settings_schema();
		$tab    = isset( $_POST['tab'] ) ? sanitize_key( $_POST['tab'] ) : '';
		if ( ! isset( $schema[ $tab ] ) ) {
			wp_die( 'Onglet inconnu.' );
		}
		$input = isset( $_POST['yej'] ) ? wp_unslash( $_POST['yej'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		yej_save_sections( $schema[ $tab ]['sections'], (array) $input );
		yej_audit( 'settings_saved', $tab );
		wp_safe_redirect( admin_url( 'admin.php?page=yej-settings&tab=' . $tab . '&updated=1' ) );
		exit;
	}
);

/**
 * Journal d'activité.
 */
function yej_audit_page() {
	global $wpdb;
	if ( ! current_user_can( 'yej_view_audit' ) ) {
		wp_die( 'Permission refusée.' );
	}
	$rows = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}yej_audit ORDER BY id DESC LIMIT 300" );
	echo '<div class="wrap yej-wrap"><h1>Journal d’activité</h1><p class="description">Opérations administratives importantes : connexions, exports, suppressions, modifications de réglages et de rôles (300 dernières).</p>';
	echo '<table class="widefat striped"><thead><tr><th>Date</th><th>Utilisateur</th><th>Action</th><th>Détails</th></tr></thead><tbody>';
	foreach ( $rows as $r ) {
		$u = $r->user_id ? get_userdata( $r->user_id ) : null;
		echo '<tr><td>' . esc_html( mysql2date( 'd/m/Y H:i', $r->created_at ) ) . '</td><td>' . esc_html( $u ? $u->display_name : '—' ) . '</td><td><code>' . esc_html( $r->action ) . '</code></td><td>' . esc_html( $r->details ) . '</td></tr>';
	}
	if ( ! $rows ) {
		echo '<tr><td colspan="4">Aucune entrée.</td></tr>';
	}
	echo '</tbody></table></div>';
}

/**
 * Tableau de bord : widget de synthèse.
 */
add_action(
	'wp_dashboard_setup',
	function () {
		if ( current_user_can( 'yej_view_crm' ) || current_user_can( 'yej_view_stats' ) ) {
			wp_add_dashboard_widget( 'yej_dashboard', 'Younes El Jaouhari — Synthèse', 'yej_dashboard_widget' );
			global $wp_meta_boxes;
			$w = $wp_meta_boxes['dashboard']['normal']['core']['yej_dashboard'];
			unset( $wp_meta_boxes['dashboard']['normal']['core']['yej_dashboard'] );
			$wp_meta_boxes['dashboard']['normal']['high']['yej_dashboard'] = $w; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		}
		remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );
	}
);

function yej_dashboard_widget() {
	global $wpdb;
	$c      = $wpdb->prefix . 'yej_contacts';
	$i      = $wpdb->prefix . 'yej_interactions';
	$since  = gmdate( 'Y-m-d', strtotime( '-30 days' ) );
	$new    = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $c WHERE created_at >= %s", $since ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	$leads  = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $i WHERE type = 'lead_magnet' AND created_at >= %s", $since ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	$msgs   = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $i WHERE type = 'contact_form' AND created_at >= %s", $since ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	$views  = (int) $wpdb->get_var( $wpdb->prepare( "SELECT SUM(views) FROM {$wpdb->prefix}yej_stats WHERE day >= %s", $since ) );
	$follow = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $c WHERE follow_up IS NOT NULL AND follow_up <= %s", current_time( 'Y-m-d' ) ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	echo '<div class="yej-kpis yej-kpis--small">';
	echo '<div class="yej-kpi"><strong>' . (int) $views . '</strong><span>pages vues (30 j)</span></div>';
	echo '<div class="yej-kpi"><strong>' . (int) $new . '</strong><span>nouveaux contacts</span></div>';
	echo '<div class="yej-kpi"><strong>' . (int) $msgs . '</strong><span>demandes de contact</span></div>';
	echo '<div class="yej-kpi"><strong>' . (int) $leads . '</strong><span>guides demandés</span></div>';
	echo '</div>';
	if ( $follow ) {
		echo '<p class="yej-alert-line">⏰ <a href="' . esc_url( admin_url( 'admin.php?page=yej-crm&followup=1' ) ) . '">' . (int) $follow . ' contact(s) à relancer aujourd’hui</a></p>';
	}
	echo '<p><a class="button button-primary" href="' . esc_url( admin_url( 'admin.php?page=yej-crm' ) ) . '">Ouvrir le CRM</a> <a class="button" href="' . esc_url( admin_url( 'admin.php?page=yej-stats' ) ) . '">Statistiques</a> <a class="button" href="' . esc_url( admin_url( 'post-new.php' ) ) . '">Écrire un article</a></p>';
}

/**
 * Lien vers les réglages depuis la liste des extensions.
 */
add_filter(
	'plugin_action_links_' . plugin_basename( YEJ_FILE ),
	function ( $l ) {
		array_unshift( $l, '<a href="' . esc_url( admin_url( 'admin.php?page=yej-settings' ) ) . '">Réglages</a>' );
		return $l;
	}
);
