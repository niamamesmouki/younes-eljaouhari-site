<?php
/**
 * Installation du contenu initial (FR/EN) et modèles de sections.
 *
 * L'installateur est idempotent : il crée ce qui manque et ne touche pas
 * aux contenus déjà modifiés, sauf si l'option « rétablir » est cochée.
 *
 * @package YEJ_Core
 */

defined( 'ABSPATH' ) || exit;

require_once YEJ_DIR . 'includes/content.php';

/* -------------------------------------------------------------------------
 * Page d'administration
 * ---------------------------------------------------------------------- */

function yej_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Accès refusé.', 'yej-core' ) );
	}
	$done  = get_option( 'yej_setup_done' );
	$pll   = function_exists( 'PLL' ) && function_exists( 'pll_set_post_language' );
	$log   = get_transient( 'yej_setup_log_' . get_current_user_id() );
	?>
	<div class="wrap yej-admin">
		<h1>Installation du contenu</h1>
		<p class="yej-admin__lead">Crée en une fois les langues (FR/EN), les pages, les menus, les offres, la ressource gratuite, le parcours, les réalisations, les catégories et trois articles d’exemple. Tout reste ensuite modifiable depuis le back-office.</p>

		<?php if ( ! $pll ) : ?>
			<div class="notice notice-warning"><p><strong>Polylang n’est pas actif.</strong> Installez et activez l’extension gratuite « Polylang » (Extensions › Ajouter) pour obtenir le site bilingue. Sans elle, seul le contenu français est créé.</p></div>
		<?php endif; ?>

		<?php if ( $log ) : ?>
			<div class="notice notice-success"><p><strong>Installation terminée.</strong></p><ul style="list-style:disc;margin-left:1.5em">
			<?php
			foreach ( $log as $line ) {
				echo '<li>' . esc_html( $line ) . '</li>';
			}
			?>
			</ul></div>
			<?php delete_transient( 'yej_setup_log_' . get_current_user_id() ); ?>
		<?php endif; ?>

		<div class="yej-panel">
			<?php if ( $done ) : ?>
				<p>Le contenu a déjà été installé le <?php echo esc_html( wp_date( 'd/m/Y à H:i', (int) $done ) ); ?>. Relancer l’installation ne recrée que les éléments supprimés.</p>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="yej_setup">
				<?php wp_nonce_field( 'yej_setup' ); ?>
				<?php if ( $done ) : ?>
					<p><label><input type="checkbox" name="reset" value="1"> Rétablir le texte d’origine des pages principales (écrase les modifications faites sur ces pages)</label></p>
				<?php endif; ?>
				<p><button class="button button-primary button-hero"><?php echo $done ? 'Relancer l’installation' : 'Installer le contenu'; ?></button></p>
			</form>
		</div>
	</div>
	<?php
}

add_action(
	'admin_post_yej_setup',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Accès refusé.', 'yej-core' ) );
		}
		check_admin_referer( 'yej_setup' );
		$log = yej_setup_run( ! empty( $_POST['reset'] ) );
		set_transient( 'yej_setup_log_' . get_current_user_id(), $log, 600 );
		yej_audit( 'setup', 'Installation du contenu' );
		wp_safe_redirect( admin_url( 'admin.php?page=yej-setup' ) );
		exit;
	}
);

/**
 * Notice tant que le contenu n'est pas installé.
 */
add_action(
	'admin_notices',
	function () {
		if ( get_option( 'yej_setup_done' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( $screen && false !== strpos( $screen->id, 'yej-setup' ) ) {
			return;
		}
		echo '<div class="notice notice-info"><p><strong>Site Younes El Jaouhari :</strong> le contenu initial n’est pas encore installé. <a class="button button-primary" href="' . esc_url( admin_url( 'admin.php?page=yej-setup' ) ) . '">Installer le contenu</a></p></div>';
	}
);

/**
 * Après l'installation, recalcule une fois le cache des langues Polylang
 * (les URL d'accueil /fr/ et /en/ dépendent des permaliens).
 */
add_action(
	'init',
	function () {
		if ( get_option( 'yej_pll_clean' ) && function_exists( 'PLL' ) && isset( PLL()->model ) ) {
			PLL()->model->clean_languages_cache();
			delete_option( 'yej_pll_clean' );
		}
	},
	1
);

/* -------------------------------------------------------------------------
 * Outils
 * ---------------------------------------------------------------------- */

function yej_setup_langs() {
	return function_exists( 'pll_set_post_language' ) ? array( 'fr', 'en' ) : array( 'fr' );
}

/**
 * Langues Polylang : français (par défaut) et anglais.
 */
function yej_setup_languages( &$log ) {
	if ( ! function_exists( 'PLL' ) || ! isset( PLL()->model ) ) {
		return;
	}
	$model = PLL()->model;
	$want  = array(
		array( 'locale' => 'fr_FR', 'name' => 'Français', 'slug' => 'fr', 'flag' => 'fr', 'term_group' => 0 ),
		array( 'locale' => 'en_GB', 'name' => 'English', 'slug' => 'en', 'flag' => 'gb', 'term_group' => 1 ),
	);
	foreach ( $want as $l ) {
		if ( ! $model->get_language( $l['slug'] ) ) {
			$r = isset( $model->languages ) ? $model->languages->add( $l ) : $model->add_language( $l );
			if ( is_wp_error( $r ) ) {
				$log[] = 'Langue ' . $l['name'] . ' : ' . $r->get_error_message();
			} else {
				$log[] = 'Langue ajoutée : ' . $l['name'];
			}
			$model->clean_languages_cache();
		}
	}
	$opts = PLL()->options;
	$set  = array(
		'default_lang' => 'fr',
		'force_lang'   => 1,
		'hide_default' => false,
		'rewrite'      => true,
		'redirect_lang' => true,
		'browser'      => false,
	);
	foreach ( $set as $k => $v ) {
		if ( is_object( $opts ) && method_exists( $opts, 'set' ) ) {
			$opts->set( $k, $v );
		} else {
			$opts[ $k ] = $v;
		}
	}
	if ( is_object( $opts ) && method_exists( $opts, 'save' ) ) {
		$opts->save();
	}
	$model->clean_languages_cache();
	// Contenus existants sans langue -> français.
	if ( method_exists( $model, 'set_language_in_mass' ) ) {
		$model->set_language_in_mass( 'fr' );
	}
}

/**
 * Importe un fichier du dossier assets/img dans la médiathèque (une seule fois).
 */
function yej_setup_media( $key, $file, $title, $alt = '' ) {
	$map = get_option( 'yej_setup_media', array() );
	if ( ! empty( $map[ $key ] ) && get_post( $map[ $key ] ) ) {
		return (int) $map[ $key ];
	}
	$src = YEJ_DIR . 'assets/img/' . $file;
	if ( ! file_exists( $src ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	$up = wp_upload_bits( $file, null, file_get_contents( $src ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $up['error'] ) ) {
		return 0;
	}
	$type = wp_check_filetype( $up['file'] );
	$id   = wp_insert_attachment(
		array(
			'post_title'     => $title,
			'post_mime_type' => $type['type'],
			'post_status'    => 'inherit',
		),
		$up['file']
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	$map[ $key ] = $id;
	update_option( 'yej_setup_media', $map, false );
	return $id;
}

/**
 * Crée (ou met à jour si $reset) un contenu, suivi par une clé stable.
 *
 * @return int ID.
 */
function yej_setup_post( $key, $lang, $args, $meta = array(), $reset = false ) {
	$map    = get_option( 'yej_setup_map', array() );
	$id     = isset( $map[ $key ][ $lang ] ) ? (int) $map[ $key ][ $lang ] : 0;
	$exists = $id && get_post( $id ) && 'trash' !== get_post_status( $id );
	$slug   = isset( $args['post_name'] ) ? $args['post_name'] : '';

	if ( $exists && ! $reset ) {
		return $id;
	}
	$args = wp_parse_args(
		$args,
		array(
			'post_status' => 'publish',
			'post_author' => get_current_user_id() ? get_current_user_id() : 1,
		)
	);
	if ( $exists ) {
		$args['ID'] = $id;
		wp_update_post( wp_slash( $args ) );
	} else {
		$id = wp_insert_post( wp_slash( $args ), true );
		if ( is_wp_error( $id ) ) {
			return 0;
		}
	}
	if ( function_exists( 'pll_set_post_language' ) ) {
		pll_set_post_language( $id, $lang );
		// Même slug possible dans les deux langues (une fois la langue connue).
		if ( $slug && get_post_field( 'post_name', $id ) !== $slug ) {
			wp_update_post( array( 'ID' => $id, 'post_name' => $slug ) );
		}
	}
	foreach ( $meta as $k => $v ) {
		update_post_meta( $id, $k, $v );
	}
	update_post_meta( $id, '_yej_content_updated', time() );
	$map[ $key ][ $lang ] = $id;
	update_option( 'yej_setup_map', $map, false );
	return $id;
}

function yej_setup_link( $ids ) {
	if ( function_exists( 'pll_save_post_translations' ) && count( array_filter( $ids ) ) > 1 ) {
		pll_save_post_translations( array_filter( $ids ) );
	}
}

/**
 * Un terme de catégorie par langue, liés entre eux.
 */
function yej_setup_term( $name_fr, $name_en ) {
	$ids = array();
	foreach ( yej_setup_langs() as $l ) {
		$name = 'fr' === $l ? $name_fr : $name_en;
		$slug = sanitize_title( $name ) . ( 'en' === $l && sanitize_title( $name_fr ) === sanitize_title( $name_en ) ? '-en' : '' );
		$t    = get_term_by( 'slug', $slug, 'category' );
		if ( ! $t ) {
			$r = wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
			if ( is_wp_error( $r ) ) {
				continue;
			}
			$tid = (int) $r['term_id'];
		} else {
			$tid = (int) $t->term_id;
		}
		if ( function_exists( 'pll_set_term_language' ) ) {
			pll_set_term_language( $tid, $l );
		}
		$ids[ $l ] = $tid;
	}
	if ( function_exists( 'pll_save_term_translations' ) && count( $ids ) > 1 ) {
		pll_save_term_translations( $ids );
	}
	return $ids;
}

/* -------------------------------------------------------------------------
 * Contenu de la ressource gratuite
 * ---------------------------------------------------------------------- */

function yej_content_resources() {
	return array(
		array(
			'key'  => 'guide-5-questions',
			'pdf'  => 'guide-5-questions-%s.pdf',
			'cover' => 'guide-cover-%s.jpg',
			'fr'   => array(
				'title'    => '5 questions essentielles avant de lancer un programme destiné aux jeunes',
				'slug'     => '5-questions-essentielles-programme-jeunesse',
				'excerpt'  => 'Un guide court et pratique pour poser les bonnes bases avant de concevoir un programme jeunesse à impact.',
				'subtitle' => 'Vous préparez un programme pour les jeunes ? Découvrez les cinq questions essentielles à vous poser avant de commencer.',
				'badge'    => 'Guide gratuit',
				'audience' => 'Directions RSE, fondations, institutions, organisations de développement et responsables de programmes.',
				'btitle'   => 'Ce que vous découvrirez',
				'benefits' => "Les questions à poser avant de démarrer\nL’importance de comprendre les bénéficiaires\nLa définition des objectifs\nLa construction d’un parcours\nLes enjeux de suivi et d’évaluation",
				'author'   => 'Expert en développement humain et en épanouissement des jeunes, Younes El Jaouhari est le fondateur de la méthode EPANWE. Il accompagne institutions, fondations et entreprises dans la conception de programmes jeunesse à impact.',
				'ftitle'   => 'Recevez le guide par email',
				'fbutton'  => 'Recevoir le guide',
				'confirm'  => 'Merci {prenom} ! Votre guide vient d’être envoyé à votre adresse email. Pensez à vérifier votre boîte de réception.',
				'campaign' => 'guide-5-questions',
				'content'  => YEJ_B::p( 'Avant de lancer un programme destiné aux jeunes, quelques questions simples permettent d’éviter les erreurs les plus fréquentes : objectifs flous, bénéficiaires mal identifiés, parcours sans cohérence, résultats impossibles à mesurer.' ) . YEJ_B::p( 'Ce guide de quelques pages vous propose une démarche structurée, issue de l’expérience de terrain et des travaux de recherche qui fondent la méthode EPANWE.' ),
			),
			'en'   => array(
				'title'    => '5 Essential Questions Before Launching a Youth Development Programme',
				'slug'     => '5-essential-questions-youth-programme',
				'excerpt'  => 'A short, practical guide to lay the right foundations before designing an impactful youth programme.',
				'subtitle' => 'Planning a programme for young people? Discover the five essential questions to ask before you begin.',
				'badge'    => 'Free guide',
				'audience' => 'CSR departments, foundations, institutions, development organizations and programme managers.',
				'btitle'   => 'What You Will Discover',
				'benefits' => "The questions to ask before you start\nWhy understanding beneficiaries matters\nHow to define objectives\nHow to build a pathway\nWhat is at stake in monitoring and evaluation",
				'author'   => 'An expert in human development and youth development, Younes El Jaouhari is the founder of the EPANWE method. He supports institutions, foundations and companies in designing impactful youth programmes.',
				'ftitle'   => 'Get the guide by email',
				'fbutton'  => 'Get the guide',
				'confirm'  => 'Thank you, {prenom}! Your guide is on its way to your inbox. Please check your email.',
				'campaign' => 'guide-5-questions',
				'content'  => YEJ_B::p( 'Before launching a programme for young people, a few simple questions help avoid the most common mistakes: unclear objectives, poorly identified beneficiaries, incoherent pathways and results that cannot be measured.' ) . YEJ_B::p( 'This short guide offers a structured approach, drawn from field experience and from the research behind the EPANWE method.' ),
			),
		),
	);
}

/* -------------------------------------------------------------------------
 * Installation
 * ---------------------------------------------------------------------- */

/**
 * Lance l'installation complète.
 *
 * @param bool $reset Rétablir le contenu d'origine des pages principales.
 * @return string[] Journal.
 */
function yej_setup_run( $reset = false ) {
	$log = array();
	@set_time_limit( 300 ); // phpcs:ignore

	// Rôles, tables, etc. (au cas où l'activation n'a pas tout fait).
	YEJ_Install::activate();

	yej_setup_languages( $log );
	$langs = yej_setup_langs();

	// Permaliens : /fr/articles/mon-article/.
	global $wp_rewrite;
	if ( '/articles/%postname%/' !== get_option( 'permalink_structure' ) ) {
		$wp_rewrite->set_permalink_structure( '/articles/%postname%/' );
		$log[] = 'Permaliens configurés (/articles/nom-de-l-article/).';
	}
	update_option( 'blogname', 'Younes El Jaouhari' );
	update_option( 'blogdescription', 'Développement humain & épanouissement des jeunes' );
	update_option( 'timezone_string', 'Africa/Casablanca' );
	update_option( 'date_format', 'j F Y' );
	update_option( 'default_comment_status', 'closed' );
	update_option( 'default_ping_status', 'closed' );
	update_option( 'posts_per_page', 9 );

	// Médias.
	$m = array(
		'portrait' => yej_setup_media( 'portrait', 'portrait.jpg', 'Portrait — Younes El Jaouhari (à remplacer)', 'Portrait de Younes El Jaouhari' ),
		'founder'  => yej_setup_media( 'founder', 'founder.jpg', 'Fondateur — visuel (à remplacer)', '' ),
		'method'   => yej_setup_media( 'method', 'method.jpg', 'Méthode EPANWE — visuel (à remplacer)', '' ),
		'article1' => yej_setup_media( 'article1', 'article1.jpg', 'Article — visuel 1', '' ),
		'article2' => yej_setup_media( 'article2', 'article2.jpg', 'Article — visuel 2', '' ),
		'article3' => yej_setup_media( 'article3', 'article3.jpg', 'Article — visuel 3', '' ),
		'og'       => yej_setup_media( 'og', 'og.jpg', 'Image de partage par défaut', 'Younes El Jaouhari' ),
	);
	$log[] = 'Médias importés : ' . count( array_filter( $m ) ) . '.';

	// Catégories.
	$cats = array();
	foreach ( yej_content_categories() as $i => $c ) {
		$cats[ $i ] = yej_setup_term( $c[0], $c[1] );
	}
	$log[] = 'Catégories : ' . count( $cats ) . ' (FR/EN).';

	// Offres.
	foreach ( yej_content_offers() as $i => $o ) {
		$ids = array();
		foreach ( $langs as $l ) {
			$d         = $o[ $l ];
			$ids[ $l ] = yej_setup_post(
				'offer-' . $i,
				$l,
				array(
					'post_type'    => 'yej_offer',
					'post_title'   => $d[0],
					'post_name'    => $d[1],
					'post_excerpt' => $d[2],
					'menu_order'   => $i,
					'post_content' => '',
				),
				array(
					'_yej_kicker'      => $d[3],
					'_yej_icon'        => $o['icon'],
					'_yej_audience'    => $d[4],
					'_yej_objective'   => $d[5],
					'_yej_components'  => $d[6],
					'_yej_format'      => $d[7],
					'_yej_deliverable' => $d[8],
					'_yej_cta_label'   => $d[9],
					'_yej_featured'    => $o['featured'] ? '1' : '',
					'_yej_complement'  => $o['complement'] ? '1' : '',
				)
			);
		}
		yej_setup_link( $ids );
	}
	$log[] = 'Offres : ' . count( yej_content_offers() ) . ' (FR/EN).';

	// Ressources (lead magnets).
	$main_res = array();
	foreach ( yej_content_resources() as $i => $r ) {
		$ids = array();
		foreach ( $langs as $l ) {
			$d     = $r[ $l ];
			$pdf   = yej_setup_media( $r['key'] . '-pdf-' . $l, sprintf( $r['pdf'], $l ), $d['title'] . ' (PDF)' );
			$cover = yej_setup_media( $r['key'] . '-cover-' . $l, sprintf( $r['cover'], $l ), $d['title'], $d['title'] );
			$ids[ $l ] = yej_setup_post(
				'resource-' . $r['key'],
				$l,
				array(
					'post_type'    => 'yej_resource',
					'post_title'   => $d['title'],
					'post_name'    => $d['slug'],
					'post_excerpt' => $d['excerpt'],
					'post_content' => $d['content'],
					'menu_order'   => $i,
				),
				array(
					'_yej_subtitle'       => $d['subtitle'],
					'_yej_badge'          => $d['badge'],
					'_yej_audience'       => $d['audience'],
					'_yej_benefits_title' => $d['btitle'],
					'_yej_benefits'       => $d['benefits'],
					'_yej_author_text'    => $d['author'],
					'_yej_pdf_id'         => $pdf,
					'_yej_form_title'     => $d['ftitle'],
					'_yej_form_button'    => $d['fbutton'],
					'_yej_form_fields'    => array( 'last_name', 'organization', 'job_title', 'country' ),
					'_yej_confirm'        => $d['confirm'],
					'_yej_campaign'       => $d['campaign'],
				)
			);
			if ( $cover && $ids[ $l ] ) {
				set_post_thumbnail( $ids[ $l ], $cover );
			}
			if ( 0 === $i ) {
				$main_res[ $l ] = $ids[ $l ];
			}
		}
		yej_setup_link( $ids );
	}
	$log[] = 'Ressource gratuite créée avec son PDF (FR/EN).';

	// Parcours.
	foreach ( yej_content_milestones() as $i => $ms ) {
		$ids = array();
		foreach ( $langs as $l ) {
			$ids[ $l ] = yej_setup_post(
				'milestone-' . $i,
				$l,
				array(
					'post_type'    => 'yej_milestone',
					'post_title'   => $ms[ $l ][0],
					'post_content' => $ms[ $l ][1],
					'menu_order'   => $i,
				),
				array( '_yej_category' => $ms[0] )
			);
		}
		yej_setup_link( $ids );
	}
	// Réalisations.
	foreach ( yej_content_achievements() as $i => $a ) {
		$ids = array();
		foreach ( $langs as $l ) {
			$ids[ $l ] = yej_setup_post(
				'achievement-' . $i,
				$l,
				array(
					'post_type'    => 'yej_achievement',
					'post_title'   => $a[ $l ][0],
					'post_content' => $a[ $l ][1],
					'post_status'  => $a[2],
					'menu_order'   => $i,
				),
				array(
					'_yej_icon'   => $a[0],
					'_yej_places' => $a[1],
				)
			);
		}
		yej_setup_link( $ids );
	}
	$log[] = 'Parcours (' . count( yej_content_milestones() ) . ' étapes) et réalisations (' . count( yej_content_achievements() ) . ') créés.';

	// Pages : 1re passe (création), 2e passe (contenu avec les bons liens).
	$pages     = yej_content_pages();
	$composed  = array( 'home', 'about', 'expertise', 'method', 'resources', 'contact' );
	$page_ids  = get_option( 'yej_pages', array() );
	$wp_rewrite->init(); // Liens des pages calculés avec les permaliens définitifs.
	$map_before = get_option( 'yej_setup_map', array() );
	foreach ( $pages as $role => $p ) {
		$ids = array();
		foreach ( $langs as $l ) {
			$ids[ $l ] = yej_setup_post(
				'page-' . $role,
				$l,
				array(
					'post_type'    => 'page',
					'post_title'   => $p[ $l ][0],
					'post_name'    => $p[ $l ][1],
					'post_content' => '',
				)
			);
			if ( in_array( $role, $composed, true ) ) {
				update_post_meta( $ids[ $l ], '_wp_page_template', 'template-composed.php' );
			}
			$page_ids[ $role ][ $l ] = $ids[ $l ];
		}
		yej_setup_link( $ids );
	}
	update_option( 'yej_pages', $page_ids );

	foreach ( $langs as $l ) {
		$u = array();
		foreach ( $pages as $role => $p ) {
			$u[ $role ] = get_permalink( $page_ids[ $role ][ $l ] );
		}
		foreach ( $pages as $role => $p ) {
			if ( 'articles' === $role ) {
				continue;
			}
			$id    = $page_ids[ $role ][ $l ];
			$isnew = empty( $map_before[ 'page-' . $role ][ $l ] );
			if ( $isnew || $reset || '' === trim( get_post_field( 'post_content', $id ) ) ) {
				wp_update_post(
					wp_slash(
						array(
							'ID'           => $id,
							'post_content' => yej_content_page_body( $role, $l, $u, $m ),
						)
					)
				);
			}
		}
	}
	$log[] = 'Pages créées : ' . count( $pages ) . ' par langue.';

	// Page d'accueil et page des articles.
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $page_ids['home']['fr'] );
	update_option( 'page_for_posts', $page_ids['articles']['fr'] );
	update_option( 'wp_page_for_privacy_policy', $page_ids['privacy']['fr'] );

	// Articles.
	foreach ( yej_content_posts() as $i => $post ) {
		$ids = array();
		foreach ( $langs as $l ) {
			$d   = $post[ $l ];
			$cat = isset( $cats[ $post['cat'] ][ $l ] ) ? $cats[ $post['cat'] ][ $l ] : 0;
			$ids[ $l ] = yej_setup_post(
				'post-' . $i,
				$l,
				array(
					'post_type'     => 'post',
					'post_title'    => $d[0],
					'post_excerpt'  => $d[1],
					'post_content'  => $d[2],
					'post_date'     => wp_date( 'Y-m-d H:i:s', time() - $post['days'] * DAY_IN_SECONDS ),
					'post_category' => $cat ? array( $cat ) : array(),
				)
			);
			if ( ! empty( $m[ $post['img'] ] ) ) {
				set_post_thumbnail( $ids[ $l ], $m[ $post['img'] ] );
			}
		}
		yej_setup_link( $ids );
	}
	$log[] = 'Articles d’exemple : ' . count( yej_content_posts() ) . ' (FR/EN).';

	// Supprimer l'article et la page d'exemple de WordPress.
	foreach ( array( 'post' => array( 'hello-world', 'bonjour-tout-le-monde' ), 'page' => array( 'sample-page', 'page-d-exemple' ) ) as $type => $slugs ) {
		foreach ( $slugs as $slug ) {
			$p = get_page_by_path( $slug, OBJECT, $type );
			if ( $p && (int) $p->ID <= 3 ) {
				wp_trash_post( $p->ID );
			}
		}
	}

	// Menus.
	yej_setup_menus( $page_ids, $langs, $log );

	// Réglages.
	$s = get_option( 'yej_settings', array() );
	foreach ( $langs as $l ) {
		if ( empty( $s[ 'main_resource_' . $l ] ) && ! empty( $main_res[ $l ] ) ) {
			$s[ 'main_resource_' . $l ] = $main_res[ $l ];
		}
	}
	if ( empty( $s['portrait_id'] ) ) {
		$s['portrait_id'] = $m['portrait'];
	}
	if ( empty( $s['seo_image_id'] ) ) {
		$s['seo_image_id'] = $m['og'];
	}
	update_option( 'yej_settings', $s );

	update_option( 'yej_setup_done', time() );
	update_option( 'yej_flush_rewrite', 1 );
	update_option( 'yej_pll_clean', 1 );
	if ( function_exists( 'PLL' ) && isset( PLL()->model ) ) {
		PLL()->model->clean_languages_cache();
	}
	flush_rewrite_rules( false );
	$log[] = 'Menus, page d’accueil et réglages configurés.';
	return $log;
}

/**
 * Menus principaux, de pied de page et légaux, par langue.
 */
function yej_setup_menus( $page_ids, $langs, &$log ) {
	$def = array(
		'primary' => array( 'about', 'expertise', 'method', 'articles', 'resources', 'contact' ),
		'footer'  => array( 'home', 'about', 'expertise', 'method', 'articles', 'resources', 'contact' ),
		'legal'   => array( 'legal', 'privacy', 'cookies', 'cookieprefs' ),
	);
	$names = array(
		'primary' => 'Navigation principale',
		'footer'  => 'Pied de page',
		'legal'   => 'Informations légales',
	);
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$theme     = get_option( 'stylesheet' );
	$pll_menus = array();

	foreach ( $def as $loc => $roles ) {
		foreach ( $langs as $l ) {
			$name = $names[ $loc ] . ' (' . strtoupper( $l ) . ')';
			$menu = wp_get_nav_menu_object( $name );
			if ( $menu ) {
				$menu_id = (int) $menu->term_id;
			} else {
				$menu_id = wp_create_nav_menu( $name );
				if ( is_wp_error( $menu_id ) ) {
					continue;
				}
				foreach ( $roles as $i => $role ) {
					if ( empty( $page_ids[ $role ][ $l ] ) ) {
						continue;
					}
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-object-id' => $page_ids[ $role ][ $l ],
							'menu-item-object'    => 'page',
							'menu-item-type'      => 'post_type',
							'menu-item-status'    => 'publish',
							'menu-item-position'  => $i + 1,
						)
					);
				}
			}
			if ( 'fr' === $l ) {
				$locations[ $loc ] = $menu_id;
			}
			$pll_menus[ $loc ][ $l ] = $menu_id;
		}
	}
	set_theme_mod( 'nav_menu_locations', $locations );

	if ( function_exists( 'PLL' ) && isset( PLL()->options ) ) {
		$opts = PLL()->options;
		$nav  = is_object( $opts ) && method_exists( $opts, 'get' ) ? (array) $opts->get( 'nav_menus' ) : (array) ( $opts['nav_menus'] ?? array() );
		$nav[ $theme ] = $pll_menus;
		if ( is_object( $opts ) && method_exists( $opts, 'set' ) ) {
			$opts->set( 'nav_menus', $nav );
			$opts->save();
		} else {
			$opts['nav_menus'] = $nav;
			update_option( 'polylang', $opts );
		}
	}
	$log[] = 'Menus créés (principal, pied de page, légal) pour chaque langue.';
}

/* -------------------------------------------------------------------------
 * Modèles de sections (block patterns) pour l'éditeur
 * ---------------------------------------------------------------------- */

add_action(
	'init',
	function () {
		if ( ! function_exists( 'register_block_pattern' ) ) {
			return;
		}
		register_block_pattern_category( 'yej', array( 'label' => 'Younes El Jaouhari' ) );
		$B   = 'YEJ_B';
		$img = 0;
		$set = get_option( 'yej_settings', array() );
		if ( ! empty( $set['portrait_id'] ) ) {
			$img = (int) $set['portrait_id'];
		}
		$photo = $img ? $B::image( $img, '', 'yej-rounded', 'large' ) : $B::p( '[Image]' );
		$patterns = array(
			'hero'         => array(
				'Grand bandeau (titre, texte, boutons, photo)',
				$B::section(
					$B::columns(
						array(
							$B::column( $B::p( 'SUR-TITRE', 'yej-eyebrow' ) . $B::h( 'Un titre fort et clair', 1 ) . $B::p( 'Un paragraphe d’introduction qui présente la promesse en une ou deux phrases.', 'yej-lead' ) . $B::buttons( array( array( 'Bouton principal', '#', 'yej-btn-lime' ), array( 'Bouton secondaire', '#', 'yej-btn-outline' ) ) ), '58%', '', 'center' ),
							$B::column( $photo, '42%', '', 'center' ),
						)
					),
					'navy',
					'yej-hero'
				),
			),
			'text-image'   => array(
				'Texte et image',
				$B::section( $B::columns( array( $B::column( $B::head( 'Sur-titre', 'Titre de la section', 'Texte de présentation. Remplacez ce contenu par le vôtre.' ) . $B::buttons( array( array( 'En savoir plus', '#' ) ) ), '55%', '', 'center' ), $B::column( $photo, '45%', '', 'center' ) ) ), 'ivory' ),
			),
			'image-text'   => array(
				'Image et texte',
				$B::section( $B::columns( array( $B::column( $photo, '45%', '', 'center' ), $B::column( $B::head( 'Sur-titre', 'Titre de la section', 'Texte de présentation. Remplacez ce contenu par le vôtre.' ), '55%', '', 'center' ) ) ), 'white' ),
			),
			'cards'        => array(
				'Grille de cartes avec icônes',
				$B::section( $B::head( 'Sur-titre', 'Titre de la grille', '', true ) . $B::grid( array( $B::card( 'Carte 1', 'Texte court.', 'sprout' ), $B::card( 'Carte 2', 'Texte court.', 'compass' ), $B::card( 'Carte 3', 'Texte court.', 'users' ) ) ), 'ivory' ),
			),
			'offers'       => array(
				'Grille des offres (automatique)',
				$B::section( $B::head( 'Expertise', 'Solutions & accompagnement', '', true ) . $B::dyn( 'offers', array( 'align' => 'wide' ) ), 'white' ),
			),
			'quote'        => array(
				'Citation mise en avant',
				$B::section( $B::quote( 'Une phrase forte qui résume une conviction.', 'Younes El Jaouhari' ), 'navy' ),
			),
			'stats'        => array(
				'Chiffres clés',
				$B::section( $B::grid( array( $B::h( '120+', 3 ) . $B::p( 'Libellé du chiffre' ), $B::h( '15', 3 ) . $B::p( 'Libellé du chiffre' ), $B::h( '8', 3 ) . $B::p( 'Libellé du chiffre' ) ), '12rem', 'yej-stats' ), 'beige' ),
			),
			'timeline'     => array(
				'Chronologie du parcours (automatique)',
				$B::section( $B::head( 'Parcours', 'Les grandes étapes', '', true ) . $B::dyn( 'timeline' ), 'ivory' ),
			),
			'achievements' => array(
				'Réalisations (automatique)',
				$B::section( $B::head( 'Réalisations', 'Quelques repères', '', true ) . $B::dyn( 'achievements', array( 'align' => 'wide' ) ), 'white' ),
			),
			'video'        => array(
				'Vidéo YouTube',
				$B::section( $B::head( 'Vidéo', 'Titre de la vidéo', '', true ) . "<!-- wp:embed {\"type\":\"video\",\"providerNameSlug\":\"youtube\",\"responsive\":true} /-->", 'ivory' ),
			),
			'testimonials' => array(
				'Témoignages',
				$B::section( $B::head( 'Témoignages', 'Ils en parlent', '', true ) . $B::grid( array( $B::quote( 'Témoignage à compléter après validation.', 'Nom, fonction', 'yej-quote yej-quote--card' ), $B::quote( 'Témoignage à compléter après validation.', 'Nom, fonction', 'yej-quote yej-quote--card' ) ), '20rem' ), 'white' ),
			),
			'cta'          => array(
				'Bandeau d’appel à l’action',
				$B::cta( 'Vous avez un projet destiné aux jeunes ?', 'Échangeons sur vos enjeux.', 'Parlons de votre projet', '#' ),
			),
			'faq'          => array(
				'Questions fréquentes',
				$B::section( $B::head( 'FAQ', 'Questions fréquentes', '', true ) . $B::details( 'Question 1 ?', 'Réponse.' ) . $B::details( 'Question 2 ?', 'Réponse.' ), 'ivory' ),
			),
			'steps'        => array(
				'Étapes numérotées',
				$B::section( $B::head( 'Démarche', 'Comment nous travaillons', '', true ) . $B::grid( array( $B::card( '01 — Comprendre', 'Texte court.' ), $B::card( '02 — Concevoir', 'Texte court.' ), $B::card( '03 — Déployer', 'Texte court.' ), $B::card( '04 — Mesurer', 'Texte court.' ) ), '13rem' ), 'white' ),
			),
			'resource'     => array(
				'Mise en avant d’une ressource (automatique)',
				$B::section( $B::dyn( 'resource-promo', array( 'resource' => '0' ) ), 'beige' ),
			),
			'lead-form'    => array(
				'Formulaire de téléchargement',
				$B::section( $B::dyn( 'lead-form', array( 'resource' => '0' ) ), 'ivory' ),
			),
		);
		foreach ( $patterns as $slug => $p ) {
			register_block_pattern(
				'yej/' . $slug,
				array(
					'title'      => $p[0],
					'categories' => array( 'yej' ),
					'content'    => $p[1],
				)
			);
		}
	},
	20
);
