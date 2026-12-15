<?php
/**
 * SEO : titres et meta descriptions administrables, Open Graph, données structurées,
 * indexation. Se désactive automatiquement si Yoast SEO / Rank Math / SEOPress est actif.
 */

defined( 'ABSPATH' ) || exit;

function yej_seo_active() {
	if ( yej_opt( 'seo_disable' ) ) {
		return false;
	}
	return ! ( defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'SEOPRESS_VERSION' ) );
}

function yej_seo_types() {
	return array( 'page', 'post', 'yej_offer', 'yej_resource' );
}

add_action(
	'add_meta_boxes',
	function () {
		if ( ! yej_seo_active() ) {
			return;
		}
		foreach ( yej_seo_types() as $pt ) {
			add_meta_box( 'yej_seo', 'SEO & partage', 'yej_seo_box', $pt, 'normal', 'low' );
		}
	}
);

function yej_seo_box( $post ) {
	wp_nonce_field( 'yej_seo', 'yej_seo_nonce' );
	$title = get_post_meta( $post->ID, '_yej_seo_title', true );
	$desc  = get_post_meta( $post->ID, '_yej_seo_desc', true );
	$img   = (int) get_post_meta( $post->ID, '_yej_seo_image', true );
	$noidx = get_post_meta( $post->ID, '_yej_noindex', true );
	echo '<div class="yej-fields">';
	echo '<div class="yej-field"><label for="yej_seo_title"><strong>Titre SEO</strong> <span class="description">(≈ 60 caractères — vide = titre du contenu)</span></label><input type="text" class="widefat" id="yej_seo_title" name="_yej_seo_title" value="' . esc_attr( $title ) . '" maxlength="120" data-count="60"></div>';
	echo '<div class="yej-field"><label for="yej_seo_desc"><strong>Meta description</strong> <span class="description">(≈ 155 caractères — vide = extrait)</span></label><textarea class="widefat" id="yej_seo_desc" name="_yej_seo_desc" rows="3" maxlength="300" data-count="155">' . esc_textarea( $desc ) . '</textarea></div>';
	$url = $img ? wp_get_attachment_url( $img ) : '';
	echo '<div class="yej-field"><label><strong>Image de partage (Open Graph)</strong></label><div class="yej-media" data-library="image"><input type="hidden" class="yej-media__id" name="_yej_seo_image" value="' . esc_attr( $img ) . '"><span class="yej-media__name">' . ( $url ? '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( basename( $url ) ) . '</a>' : '<em>Image à la une par défaut</em>' ) . '</span> <button type="button" class="button yej-media__pick">Choisir</button> <button type="button" class="button-link-delete yej-media__clear">Retirer</button></div></div>';
	echo '<div class="yej-field"><label><input type="checkbox" name="_yej_noindex" value="1"' . checked( $noidx, '1', false ) . '> Ne pas indexer ce contenu dans les moteurs de recherche</label></div>';
	echo '<p class="description">L’URL (slug) se modifie dans le panneau de droite de l’éditeur, rubrique « Lien ».</p>';
	echo '</div>';
}

add_action(
	'save_post',
	function ( $post_id ) {
		if ( ! isset( $_POST['yej_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['yej_seo_nonce'] ) ), 'yej_seo' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		update_post_meta( $post_id, '_yej_seo_title', isset( $_POST['_yej_seo_title'] ) ? sanitize_text_field( wp_unslash( $_POST['_yej_seo_title'] ) ) : '' );
		update_post_meta( $post_id, '_yej_seo_desc', isset( $_POST['_yej_seo_desc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['_yej_seo_desc'] ) ) : '' );
		update_post_meta( $post_id, '_yej_seo_image', isset( $_POST['_yej_seo_image'] ) ? absint( $_POST['_yej_seo_image'] ) : 0 );
		update_post_meta( $post_id, '_yej_noindex', isset( $_POST['_yej_noindex'] ) ? '1' : '' );
	}
);

/**
 * Champs SEO sur les catégories.
 */
add_filter(
	'pre_get_document_title',
	function ( $title ) {
		if ( ! yej_seo_active() ) {
			return $title;
		}
		$lang = yej_lang();
		if ( is_front_page() ) {
			$id     = get_queried_object_id();
			$custom = $id ? get_post_meta( $id, '_yej_seo_title', true ) : '';
			return $custom ? $custom : yej_opt( 'seo_title', $lang );
		}
		if ( is_singular() ) {
			$custom = get_post_meta( get_queried_object_id(), '_yej_seo_title', true );
			if ( $custom ) {
				return $custom;
			}
		}
		return $title;
	},
	20
);

add_filter(
	'document_title_separator',
	function () {
		return '—';
	}
);

function yej_meta_description() {
	$lang = yej_lang();
	if ( is_singular() ) {
		$id   = get_queried_object_id();
		$desc = get_post_meta( $id, '_yej_seo_desc', true );
		if ( ! $desc && ! is_front_page() ) {
			$p    = get_post( $id );
			$desc = has_excerpt( $id ) ? get_the_excerpt( $id ) : ( $p ? wp_trim_words( wp_strip_all_tags( strip_shortcodes( do_blocks( $p->post_content ) ) ), 30, '…' ) : '' );
			if ( 'yej_resource' === get_post_type( $id ) && get_post_meta( $id, '_yej_subtitle', true ) ) {
				$desc = get_post_meta( $id, '_yej_subtitle', true );
			}
		}
		if ( $desc ) {
			return $desc;
		}
	}
	if ( is_category() ) {
		$d = term_description();
		if ( $d ) {
			return wp_strip_all_tags( $d );
		}
	}
	return yej_opt( 'seo_description', $lang );
}

add_action(
	'wp_head',
	function () {
		if ( ! yej_seo_active() ) {
			return;
		}
		$lang  = yej_lang();
		$desc  = trim( preg_replace( '/\s+/', ' ', (string) yej_meta_description() ) );
		$title = wp_get_document_title();
		$url   = is_singular() ? get_permalink() : ( is_front_page() ? yej_page_url( 'home', $lang ) : '' );
		if ( ! $url ) {
			global $wp;
			$url = home_url( add_query_arg( array(), $wp->request ) );
		}
		$img = 0;
		if ( is_singular() ) {
			$img = (int) get_post_meta( get_queried_object_id(), '_yej_seo_image', true );
			if ( ! $img ) {
				$img = (int) get_post_thumbnail_id( get_queried_object_id() );
			}
		}
		if ( ! $img ) {
			$img = (int) yej_opt( 'seo_image_id' );
		}
		$img_url = $img ? wp_get_attachment_image_url( $img, 'large' ) : '';

		echo "\n<!-- SEO -->\n";
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:site_name" content="' . esc_attr( yej_opt( 'site_name' ) ) . '">' . "\n";
		echo '<meta property="og:locale" content="' . ( 'en' === $lang ? 'en_GB' : 'fr_FR' ) . '">' . "\n";
		echo '<meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
		if ( $img_url ) {
			echo '<meta property="og:image" content="' . esc_url( $img_url ) . '">' . "\n";
		}
		echo '<meta name="twitter:card" content="' . ( $img_url ? 'summary_large_image' : 'summary' ) . '">' . "\n";
		if ( yej_opt( 'gsc_verification' ) ) {
			echo '<meta name="google-site-verification" content="' . esc_attr( yej_opt( 'gsc_verification' ) ) . '">' . "\n";
		}

		// Données structurées.
		$person = array(
			'@type'    => 'Person',
			'@id'      => home_url( '/#person' ),
			'name'     => yej_opt( 'person_name' ),
			'jobTitle' => yej_opt( 'job_title', $lang ),
			'url'      => yej_page_url( 'home', $lang ),
			'sameAs'   => array_values( wp_list_pluck( yej_socials(), 'url' ) ),
			'worksFor' => array(
				'@type' => 'Organization',
				'name'  => 'EPANWE',
			),
		);
		$portrait = (int) yej_opt( 'portrait_id' );
		if ( $portrait ) {
			$person['image'] = wp_get_attachment_image_url( $portrait, 'large' );
		}
		$graph = array( $person );
		if ( is_front_page() ) {
			$graph[] = array(
				'@type'      => 'WebSite',
				'@id'        => home_url( '/#website' ),
				'url'        => yej_page_url( 'home', $lang ),
				'name'       => yej_opt( 'site_name' ),
				'inLanguage' => 'en' === $lang ? 'en' : 'fr',
				'publisher'  => array( '@id' => home_url( '/#person' ) ),
			);
		}
		if ( is_singular( 'post' ) ) {
			$graph[] = array(
				'@type'         => 'Article',
				'headline'      => get_the_title(),
				'datePublished' => get_the_date( 'c' ),
				'dateModified'  => get_the_modified_date( 'c' ),
				'author'        => array( '@id' => home_url( '/#person' ) ),
				'image'         => $img_url,
				'inLanguage'    => 'en' === $lang ? 'en' : 'fr',
				'mainEntityOfPage' => get_permalink(),
			);
		}
		if ( is_singular( 'yej_offer' ) ) {
			$graph[] = array(
				'@type'       => 'Service',
				'name'        => get_the_title(),
				'description' => $desc,
				'provider'    => array( '@id' => home_url( '/#person' ) ),
				'areaServed'  => 'MA',
			);
		}
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	},
	2
);

/**
 * Indexation : noindex par contenu.
 */
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( is_singular() && get_post_meta( get_queried_object_id(), '_yej_noindex', true ) ) {
			$robots['noindex']  = true;
			$robots['nofollow'] = true;
		}
		if ( is_search() || isset( $_GET['yej_ok'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$robots['noindex'] = true;
		}
		return $robots;
	}
);

/**
 * Plan du site XML : exclut les contenus marqués noindex.
 */
add_filter(
	'wp_sitemaps_posts_query_args',
	function ( $args ) {
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			'relation' => 'OR',
			array( 'key' => '_yej_noindex', 'compare' => 'NOT EXISTS' ),
			array( 'key' => '_yej_noindex', 'value' => '1', 'compare' => '!=' ),
		);
		return $args;
	}
);
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);

/**
 * robots.txt adapté.
 */
add_filter(
	'robots_txt',
	function ( $out, $public ) {
		if ( ! $public ) {
			return "User-agent: *\nDisallow: /\n";
		}
		$out  = "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\nDisallow: /?yej_dl=\nDisallow: /*?s=\n";
		$out .= 'Sitemap: ' . home_url( '/wp-sitemap.xml' ) . "\n";
		return $out;
	},
	10,
	2
);

/**
 * Redirections : enregistre automatiquement l'ancienne URL lorsqu'un slug change
 * (complète le mécanisme natif _wp_old_slug pour les pages).
 */
add_action(
	'post_updated',
	function ( $post_id, $after, $before ) {
		if ( 'publish' !== $before->post_status || $after->post_name === $before->post_name || 'page' !== $after->post_type ) {
			return;
		}
		$old = wp_make_link_relative( get_permalink( $before ) );
		$map = get_option( 'yej_redirects', array() );
		if ( $old ) {
			$map[ untrailingslashit( $old ) ] = $post_id;
			update_option( 'yej_redirects', $map, false );
		}
	},
	10,
	3
);

add_action(
	'template_redirect',
	function () {
		if ( ! is_404() ) {
			return;
		}
		$path = isset( $_SERVER['REQUEST_URI'] ) ? untrailingslashit( strtok( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), '?' ) ) : '';
		$map  = get_option( 'yej_redirects', array() );
		if ( $path && isset( $map[ $path ] ) && get_post_status( $map[ $path ] ) === 'publish' ) {
			wp_safe_redirect( get_permalink( $map[ $path ] ), 301 );
			exit;
		}
	}
);
