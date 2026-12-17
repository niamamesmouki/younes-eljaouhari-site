<?php
/**
 * Types de contenus : Offres, Ressources (lead magnets), Parcours, Réalisations.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'yej_register_cpts', 5 );

function yej_register_cpts() {
	$common = array(
		'show_in_rest' => true,
		'has_archive'  => false,
		'map_meta_cap' => true,
	);

	register_post_type(
		'yej_offer',
		array_merge(
			$common,
			array(
				'labels'        => yej_cpt_labels( 'Offre', 'Offres', 'f' ),
				'public'        => true,
				'menu_icon'     => 'dashicons-portfolio',
				'menu_position' => 21,
				'rewrite'       => array(
					'slug'       => 'expertise',
					'with_front' => false,
				),
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
				'description'   => 'Offres d’accompagnement présentées sur le site (cartes et pages détaillées).',
			)
		)
	);

	register_post_type(
		'yej_resource',
		array_merge(
			$common,
			array(
				'labels'        => yej_cpt_labels( 'Ressource', 'Ressources & Lead Magnets', 'f' ),
				'public'        => true,
				'menu_icon'     => 'dashicons-download',
				'menu_position' => 22,
				'rewrite'       => array(
					'slug'       => 'guides',
					'with_front' => false,
				),
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			)
		)
	);

	register_post_type(
		'yej_milestone',
		array_merge(
			$common,
			array(
				'labels'              => yej_cpt_labels( 'Étape du parcours', 'Parcours (chronologie)', 'f' ),
				'public'              => false,
				'show_ui'             => true,
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'menu_icon'           => 'dashicons-backup',
				'menu_position'       => 23,
				'supports'            => array( 'title', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
			)
		)
	);

	register_post_type(
		'yej_achievement',
		array_merge(
			$common,
			array(
				'labels'              => yej_cpt_labels( 'Réalisation', 'Réalisations & références', 'f' ),
				'public'              => false,
				'show_ui'             => true,
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'menu_icon'           => 'dashicons-awards',
				'menu_position'       => 24,
				'supports'            => array( 'title', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
			)
		)
	);
}

function yej_cpt_labels( $singular, $plural, $gender = 'm' ) {
	$new = 'f' === $gender ? 'Nouvelle' : 'Nouveau';
	$a   = 'f' === $gender ? 'une' : 'un';
	return array(
		'name'               => $plural,
		'singular_name'      => $singular,
		'menu_name'          => $plural,
		'add_new'            => 'Ajouter',
		'add_new_item'       => "Ajouter $a " . mb_strtolower( $singular ),
		'edit_item'          => 'Modifier : ' . mb_strtolower( $singular ),
		'new_item'           => "$new " . mb_strtolower( $singular ),
		'view_item'          => 'Voir',
		'search_items'       => 'Rechercher',
		'not_found'          => 'Aucun élément',
		'not_found_in_trash' => 'Aucun élément dans la corbeille',
		'all_items'          => 'Tous les éléments',
		'featured_image'     => 'Image / couverture',
		'set_featured_image' => 'Choisir l’image',
	);
}

/**
 * Définition des champs administrables par type.
 */
function yej_meta_fields( $post_type ) {
	$icons = array_combine( array_keys( yej_icons() ), array_keys( yej_icons() ) );
	switch ( $post_type ) {
		case 'yej_offer':
			return array(
				'Présentation'  => array(
					'_yej_kicker'      => array( 'type' => 'text', 'label' => 'Sur-titre (ex. « Offre 01 »)' ),
					'_yej_icon'        => array( 'type' => 'select', 'label' => 'Icône', 'options' => $icons ),
					'_yej_audience'    => array( 'type' => 'textarea', 'label' => 'Public cible' ),
					'_yej_objective'   => array( 'type' => 'textarea', 'label' => 'Objectif / promesse' ),
					'_yej_components'  => array( 'type' => 'lines', 'label' => 'Composantes (une par ligne)' ),
					'_yej_format'      => array( 'type' => 'text', 'label' => 'Format (facultatif)' ),
					'_yej_deliverable' => array( 'type' => 'text', 'label' => 'Livrable (facultatif)' ),
				),
				'Bouton d’action' => array(
					'_yej_cta_label'   => array( 'type' => 'text', 'label' => 'Texte du bouton', 'placeholder' => 'Discuter de votre projet' ),
					'_yej_cta_url'     => array( 'type' => 'url', 'label' => 'Lien du bouton (vide = page Contact, avec l’objet pré-rempli)' ),
					'_yej_featured'    => array( 'type' => 'checkbox', 'label' => 'Afficher dans les « Solutions & accompagnement » de l’accueil' ),
					'_yej_complement'  => array( 'type' => 'checkbox', 'label' => 'Offre complémentaire (affichage distinct, ex. Conférences)' ),
				),
			);
		case 'yej_resource':
			return array(
				'Landing page'      => array(
					'_yej_subtitle'    => array( 'type' => 'textarea', 'label' => 'Sous-titre' ),
					'_yej_badge'       => array( 'type' => 'text', 'label' => 'Mention (ex. « Guide gratuit »)' ),
					'_yej_audience'    => array( 'type' => 'text', 'label' => 'Public cible (facultatif)' ),
					'_yej_benefits_title' => array( 'type' => 'text', 'label' => 'Titre de la section bénéfices', 'placeholder' => 'Ce que vous découvrirez' ),
					'_yej_benefits'    => array( 'type' => 'lines', 'label' => 'Bénéfices (un par ligne)' ),
					'_yej_author_text' => array( 'type' => 'textarea', 'label' => 'Présentation de l’auteur (vide = biographie courte des réglages)' ),
					'_yej_author_photo' => array( 'type' => 'media', 'label' => 'Photo de l’auteur (vide = photographie principale des réglages)', 'library' => 'image' ),
				),
				'Fichier'           => array(
					'_yej_pdf_id'      => array( 'type' => 'media', 'label' => 'Fichier PDF envoyé (remplaçable à tout moment)', 'library' => 'application/pdf' ),
				),
				'Formulaire'        => array(
					'_yej_form_title'  => array( 'type' => 'text', 'label' => 'Titre du formulaire', 'placeholder' => 'Recevez le guide par email' ),
					'_yej_form_button' => array( 'type' => 'text', 'label' => 'Texte du bouton', 'placeholder' => 'Recevoir le guide' ),
					'_yej_form_fields' => array(
						'type'    => 'checks',
						'label'   => 'Champs facultatifs affichés (prénom et email sont toujours obligatoires)',
						'options' => array(
							'last_name'    => 'Nom',
							'organization' => 'Organisation',
							'job_title'    => 'Fonction',
							'country'      => 'Pays',
						),
					),
					'_yej_confirm'     => array( 'type' => 'textarea', 'label' => 'Message de confirmation ({prenom} = prénom)' ),
					'_yej_campaign'    => array( 'type' => 'text', 'label' => 'Identifiant de campagne (CRM / statistiques)' ),
				),
				'Email automatique' => array(
					'_yej_email_subject' => array( 'type' => 'text', 'label' => 'Objet ({prenom}, {titre})' ),
					'_yej_email_body'    => array( 'type' => 'editor', 'label' => 'Contenu ({prenom}, {titre}, {bouton} = bouton de téléchargement, {lien} = lien brut)' ),
					'_yej_email_button'  => array( 'type' => 'text', 'label' => 'Texte du bouton de téléchargement' ),
					'_yej_test_email'    => array( 'type' => 'test_email', 'label' => 'Envoyer un email de test' ),
				),
			);
		case 'yej_milestone':
			return array(
				'Détails' => array(
					'_yej_period'   => array( 'type' => 'text', 'label' => 'Date ou période (ex. 2015 – 2019)' ),
					'_yej_org'      => array( 'type' => 'text', 'label' => 'Organisation' ),
					'_yej_category' => array(
						'type'    => 'select',
						'label'   => 'Rubrique',
						'options' => yej_milestone_categories(),
					),
					'_yej_logo_id'  => array( 'type' => 'media', 'label' => 'Logo (facultatif)', 'library' => 'image' ),
				),
			);
		case 'yej_achievement':
			return array(
				'Détails' => array(
					'_yej_period'       => array( 'type' => 'text', 'label' => 'Année ou période' ),
					'_yej_org'          => array( 'type' => 'text', 'label' => 'Organisation' ),
					'_yej_figure'       => array( 'type' => 'text', 'label' => 'Chiffre clé (facultatif, ex. 1 200)' ),
					'_yej_figure_label' => array( 'type' => 'text', 'label' => 'Libellé du chiffre clé (ex. jeunes accompagnés)' ),
					'_yej_logo_id'      => array( 'type' => 'media', 'label' => 'Logo autorisé (facultatif)', 'library' => 'image' ),
					'_yej_icon'         => array( 'type' => 'select', 'label' => 'Icône (si pas d’image)', 'options' => $icons ),
					'_yej_places'       => array(
						'type'    => 'checks',
						'label'   => 'Afficher sur',
						'options' => array(
							'home'   => 'Accueil',
							'about'  => 'À propos',
							'method' => 'Méthode EPANWE',
						),
					),
				),
			);
	}
	return array();
}

function yej_milestone_categories() {
	return array(
		'formation'      => 'Formation et expertise',
		'entrepreneuriat'=> 'Entrepreneuriat',
		'institutionnel' => 'Engagement institutionnel',
		'epanwe'         => 'EPANWE',
	);
}

function yej_milestone_category_label( $key, $lang ) {
	$labels = array(
		'formation'       => array( 'fr' => 'Formation et expertise', 'en' => 'Education & expertise' ),
		'entrepreneuriat' => array( 'fr' => 'Entrepreneuriat', 'en' => 'Entrepreneurship' ),
		'institutionnel'  => array( 'fr' => 'Engagement institutionnel', 'en' => 'Institutional commitment' ),
		'epanwe'          => array( 'fr' => 'EPANWE', 'en' => 'EPANWE' ),
	);
	return isset( $labels[ $key ][ $lang ] ) ? $labels[ $key ][ $lang ] : '';
}

add_action(
	'add_meta_boxes',
	function () {
		foreach ( array( 'yej_offer', 'yej_resource', 'yej_milestone', 'yej_achievement' ) as $pt ) {
			foreach ( yej_meta_fields( $pt ) as $group => $fields ) {
				add_meta_box(
					'yej_' . sanitize_key( $group ),
					$group,
					'yej_render_metabox',
					$pt,
					'normal',
					'high',
					array( 'fields' => $fields )
				);
			}
		}
		add_meta_box( 'yej_resource_stats', 'Suivi des demandes', 'yej_resource_stats_box', 'yej_resource', 'side' );
	}
);

function yej_render_metabox( $post, $box ) {
	wp_nonce_field( 'yej_meta', 'yej_meta_nonce' );
	echo '<div class="yej-fields">';
	foreach ( $box['args']['fields'] as $key => $f ) {
		$val = get_post_meta( $post->ID, $key, true );
		$id  = 'f' . $key;
		echo '<div class="yej-field yej-field--' . esc_attr( $f['type'] ) . '">';
		if ( 'checkbox' !== $f['type'] ) {
			echo '<label for="' . esc_attr( $id ) . '"><strong>' . esc_html( $f['label'] ) . '</strong></label>';
		}
		$ph = isset( $f['placeholder'] ) ? $f['placeholder'] : '';
		switch ( $f['type'] ) {
			case 'text':
			case 'url':
				printf( '<input type="%s" class="widefat" id="%s" name="%s" value="%s" placeholder="%s">', 'url' === $f['type'] ? 'url' : 'text', esc_attr( $id ), esc_attr( $key ), esc_attr( $val ), esc_attr( $ph ) );
				break;
			case 'textarea':
			case 'lines':
				printf( '<textarea class="widefat" rows="%d" id="%s" name="%s" placeholder="%s">%s</textarea>', 'lines' === $f['type'] ? 6 : 3, esc_attr( $id ), esc_attr( $key ), esc_attr( $ph ), esc_textarea( $val ) );
				break;
			case 'select':
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '"><option value="">—</option>';
				foreach ( $f['options'] as $k => $l ) {
					printf( '<option value="%s"%s>%s</option>', esc_attr( $k ), selected( $val, $k, false ), esc_html( $l ) );
				}
				echo '</select>';
				if ( '_yej_icon' === $key ) {
					echo '<span class="yej-icon-preview">' . ( $val ? yej_icon( $val ) : '' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
				}
				break;
			case 'checkbox':
				printf( '<label><input type="checkbox" name="%s" value="1"%s> %s</label>', esc_attr( $key ), checked( $val, '1', false ), esc_html( $f['label'] ) );
				break;
			case 'checks':
				$val = is_array( $val ) ? $val : array();
				foreach ( $f['options'] as $k => $l ) {
					printf( '<label class="yej-check"><input type="checkbox" name="%s[]" value="%s"%s> %s</label> ', esc_attr( $key ), esc_attr( $k ), checked( in_array( $k, $val, true ), true, false ), esc_html( $l ) );
				}
				echo '<input type="hidden" name="' . esc_attr( $key ) . '[]" value="">';
				break;
			case 'media':
				$url = $val ? wp_get_attachment_url( $val ) : '';
				echo '<div class="yej-media" data-library="' . esc_attr( isset( $f['library'] ) ? $f['library'] : '' ) . '">';
				printf( '<input type="hidden" name="%s" value="%s" class="yej-media__id">', esc_attr( $key ), esc_attr( $val ) );
				echo '<span class="yej-media__name">' . ( $url ? '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( basename( $url ) ) . '</a>' : '<em>Aucun fichier</em>' ) . '</span> ';
				echo '<button type="button" class="button yej-media__pick">Choisir / remplacer</button> ';
				echo '<button type="button" class="button-link-delete yej-media__clear">Retirer</button>';
				echo '</div>';
				break;
			case 'editor':
				wp_editor(
					(string) $val,
					'yejeditor' . sanitize_key( $key ),
					array(
						'textarea_name' => $key,
						'textarea_rows' => 12,
						'media_buttons' => false,
					)
				);
				break;
			case 'test_email':
				echo '<div class="yej-test-email"><input type="email" class="regular-text" placeholder="adresse@exemple.com" data-post="' . esc_attr( $post->ID ) . '"> <button type="button" class="button yej-test-email__send" data-nonce="' . esc_attr( wp_create_nonce( 'yej_test_email' ) ) . '">Envoyer le test</button> <span class="yej-test-email__result" aria-live="polite"></span><p class="description">Enregistrez d’abord vos modifications : le test utilise la version enregistrée.</p></div>';
				break;
		}
		echo '</div>';
	}
	echo '</div>';
}

add_action(
	'save_post',
	function ( $post_id, $post ) {
		if ( ! isset( $_POST['yej_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['yej_meta_nonce'] ) ), 'yej_meta' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		foreach ( yej_meta_fields( $post->post_type ) as $fields ) {
			foreach ( $fields as $key => $f ) {
				if ( 'test_email' === $f['type'] ) {
					continue;
				}
				if ( 'checkbox' === $f['type'] ) {
					update_post_meta( $post_id, $key, isset( $_POST[ $key ] ) ? '1' : '' );
					continue;
				}
				if ( ! isset( $_POST[ $key ] ) ) {
					continue;
				}
				$raw = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
				switch ( $f['type'] ) {
					case 'url':
						$v = esc_url_raw( $raw );
						break;
					case 'textarea':
					case 'lines':
						$v = sanitize_textarea_field( $raw );
						break;
					case 'media':
						$v = absint( $raw );
						break;
					case 'checks':
						$v = array_values( array_filter( array_map( 'sanitize_key', (array) $raw ) ) );
						break;
					case 'editor':
						$v = wp_kses_post( $raw );
						break;
					default:
						$v = sanitize_text_field( $raw );
				}
				update_post_meta( $post_id, $key, $v );
			}
		}
	},
	10,
	2
);

/**
 * Colonnes d'administration utiles.
 */
add_filter(
	'manage_yej_resource_posts_columns',
	function ( $c ) {
		$c['yej_pdf']      = 'PDF';
		$c['yej_requests'] = 'Demandes';
		return $c;
	}
);
add_action(
	'manage_yej_resource_posts_custom_column',
	function ( $col, $id ) {
		if ( 'yej_pdf' === $col ) {
			echo get_post_meta( $id, '_yej_pdf_id', true ) ? '<span class="yej-badge yej-badge--ok">PDF ✓</span>' : '<span class="yej-badge yej-badge--warn">Aucun PDF</span>';
		}
		if ( 'yej_requests' === $col ) {
			$n = YEJ_CRM::count_resource_requests( $id );
			echo '<a href="' . esc_url( admin_url( 'admin.php?page=yej-crm&resource=' . $id ) ) . '">' . (int) $n . '</a>';
		}
	},
	10,
	2
);

foreach ( array( 'yej_offer', 'yej_milestone', 'yej_achievement' ) as $yej_pt ) {
	add_filter(
		"manage_{$yej_pt}_posts_columns",
		function ( $c ) {
			$c['yej_order'] = 'Ordre';
			return $c;
		}
	);
	add_action(
		"manage_{$yej_pt}_posts_custom_column",
		function ( $col, $id ) {
			if ( 'yej_order' === $col ) {
				echo (int) get_post_field( 'menu_order', $id );
				$p = get_post_meta( $id, '_yej_period', true );
				if ( $p ) {
					echo ' · ' . esc_html( $p );
				}
			}
		},
		10,
		2
	);
}

/**
 * Tri par ordre d'affichage dans l'administration.
 */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() && $q->is_main_query() && in_array( $q->get( 'post_type' ), array( 'yej_offer', 'yej_milestone', 'yej_achievement' ), true ) && ! $q->get( 'orderby' ) ) {
			$q->set( 'orderby', 'menu_order' );
			$q->set( 'order', 'ASC' );
		}
	}
);

function yej_resource_stats_box( $post ) {
	$requests = YEJ_CRM::count_resource_requests( $post->ID );
	$views    = YEJ_Stats::views_for( $post->ID, 365 );
	$rate     = $views ? round( 100 * $requests / $views, 1 ) : 0;
	echo '<p><strong>' . (int) $requests . '</strong> demande(s)</p>';
	echo '<p><strong>' . (int) $views . '</strong> vue(s) de la page (12 mois)</p>';
	echo '<p>Taux de conversion : <strong>' . esc_html( $rate ) . ' %</strong></p>';
	if ( current_user_can( 'yej_view_crm' ) ) {
		echo '<p><a class="button" href="' . esc_url( admin_url( 'admin.php?page=yej-crm&resource=' . $post->ID ) ) . '">Voir les contacts</a></p>';
	}
	if ( current_user_can( 'yej_export_crm' ) ) {
		echo '<p><a class="button" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=yej_export&resource=' . $post->ID ), 'yej_export' ) ) . '">Exporter (CSV)</a></p>';
	}
}

/**
 * Récupère les offres publiées (ordonnées).
 */
function yej_get_offers( $args = array() ) {
	$q = array(
		'post_type'      => 'yej_offer',
		'posts_per_page' => isset( $args['count'] ) ? (int) $args['count'] : -1,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'ASC',
		),
		'post_status'    => 'publish',
	);
	if ( function_exists( 'pll_current_language' ) ) {
		$q['lang'] = isset( $args['lang'] ) ? $args['lang'] : yej_lang();
	}
	$meta = array();
	if ( ! empty( $args['featured'] ) ) {
		$meta[] = array(
			'key'   => '_yej_featured',
			'value' => '1',
		);
	}
	if ( isset( $args['complement'] ) ) {
		$meta[] = $args['complement']
			? array( 'key' => '_yej_complement', 'value' => '1' )
			: array(
				'relation' => 'OR',
				array( 'key' => '_yej_complement', 'compare' => 'NOT EXISTS' ),
				array( 'key' => '_yej_complement', 'value' => '1', 'compare' => '!=' ),
			);
	}
	if ( isset( $args['exclude'] ) ) {
		$q['post__not_in'] = (array) $args['exclude'];
	}
	if ( $meta ) {
		$q['meta_query'] = $meta; // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	return get_posts( $q );
}
