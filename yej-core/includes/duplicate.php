<?php
/**
 * Duplication de pages, articles, offres et ressources (copie en brouillon, indépendante).
 */

defined( 'ABSPATH' ) || exit;

function yej_duplicable_types() {
	return array( 'page', 'post', 'yej_offer', 'yej_resource', 'yej_milestone', 'yej_achievement' );
}

function yej_duplicate_url( $post_id ) {
	return wp_nonce_url( admin_url( 'admin-post.php?action=yej_duplicate&post=' . (int) $post_id ), 'yej_duplicate_' . (int) $post_id );
}

foreach ( array( 'post_row_actions', 'page_row_actions' ) as $yej_hook ) {
	add_filter(
		$yej_hook,
		function ( $actions, $post ) {
			if ( in_array( $post->post_type, yej_duplicable_types(), true ) && current_user_can( 'edit_posts' ) ) {
				$actions['yej_duplicate'] = '<a href="' . esc_url( yej_duplicate_url( $post->ID ) ) . '">Dupliquer</a>';
			}
			return $actions;
		},
		10,
		2
	);
}

add_action(
	'admin_post_yej_duplicate',
	function () {
		$id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
		check_admin_referer( 'yej_duplicate_' . $id );
		if ( ! $id || ! current_user_can( 'edit_post', $id ) ) {
			wp_die( 'Permission refusée.' );
		}
		$new = yej_duplicate_post( $id );
		if ( is_wp_error( $new ) ) {
			wp_die( esc_html( $new->get_error_message() ) );
		}
		wp_safe_redirect( admin_url( 'post.php?action=edit&post=' . $new . '&yej_duplicated=1' ) );
		exit;
	}
);

/**
 * Copie un contenu : structure, blocs, réglages visuels, métadonnées (SEO, formulaires,
 * emails), taxonomies et langue. La copie est un brouillon avec une URL unique.
 */
function yej_duplicate_post( $id ) {
	$src = get_post( $id );
	if ( ! $src ) {
		return new WP_Error( 'yej', 'Contenu introuvable.' );
	}
	$lang   = function_exists( 'pll_get_post_language' ) ? pll_get_post_language( $id ) : '';
	$suffix = 'en' === $lang ? ' (copy)' : ' (copie)';
	$new_id = wp_insert_post(
		wp_slash(
			array(
				'post_type'      => $src->post_type,
				'post_status'    => 'draft',
				'post_title'     => $src->post_title . $suffix,
				'post_name'      => wp_unique_post_slug( $src->post_name . '-copie', 0, 'draft', $src->post_type, $src->post_parent ),
				'post_content'   => $src->post_content,
				'post_excerpt'   => $src->post_excerpt,
				'post_parent'    => $src->post_parent,
				'menu_order'     => $src->menu_order,
				'post_author'    => get_current_user_id(),
				'comment_status' => $src->comment_status,
				'ping_status'    => $src->ping_status,
			)
		),
		true
	);
	if ( is_wp_error( $new_id ) ) {
		return $new_id;
	}
	$skip = array( '_edit_lock', '_edit_last', '_wp_old_slug', '_yej_content_updated', '_wp_trash_meta_status', '_wp_trash_meta_time' );
	foreach ( get_post_meta( $id ) as $key => $values ) {
		if ( in_array( $key, $skip, true ) ) {
			continue;
		}
		foreach ( $values as $v ) {
			add_post_meta( $new_id, $key, maybe_unserialize( $v ) );
		}
	}
	// Une ressource dupliquée reçoit son propre identifiant de campagne.
	if ( 'yej_resource' === $src->post_type ) {
		update_post_meta( $new_id, '_yej_campaign', get_post_field( 'post_name', $new_id ) );
	}
	// SEO à vérifier : les métadonnées sont copiées mais marquées.
	update_post_meta( $new_id, '_yej_seo_review', '1' );

	foreach ( get_object_taxonomies( $src->post_type ) as $tax ) {
		if ( in_array( $tax, array( 'language', 'post_translations' ), true ) ) {
			continue;
		}
		$terms = wp_get_object_terms( $id, $tax, array( 'fields' => 'ids' ) );
		if ( ! is_wp_error( $terms ) ) {
			wp_set_object_terms( $new_id, $terms, $tax );
		}
	}
	if ( $lang && function_exists( 'pll_set_post_language' ) ) {
		pll_set_post_language( $new_id, $lang );
	}
	yej_audit( 'duplicate', get_the_title( $id ) . ' → #' . $new_id, $new_id );
	return $new_id;
}

add_action(
	'admin_notices',
	function () {
		if ( ! empty( $_GET['yej_duplicated'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			echo '<div class="notice notice-success is-dismissible"><p>Copie créée en <strong>brouillon</strong>. Vérifiez le titre, l’URL et les métadonnées SEO avant publication.</p></div>';
		}
	}
);

/**
 * Bouton « Dupliquer » dans l'éditeur de blocs + rappel SEO sur les copies.
 */
add_action(
	'enqueue_block_editor_assets',
	function () {
		$post = get_post();
		if ( ! $post || ! in_array( $post->post_type, yej_duplicable_types(), true ) ) {
			return;
		}
		wp_enqueue_script( 'yej-editor', YEJ_URL . 'assets/editor.js', array( 'wp-plugins', 'wp-element', 'wp-components', 'wp-data', 'wp-editor' ), YEJ_VERSION, true );
		wp_localize_script(
			'yej-editor',
			'YEJ_EDITOR',
			array(
				'duplicateUrl' => yej_duplicate_url( $post->ID ),
				'seoReview'    => (bool) get_post_meta( $post->ID, '_yej_seo_review', true ),
				'isDuplicated' => ! empty( $_GET['yej_duplicated'] ), // phpcs:ignore WordPress.Security.NonceVerification
			)
		);
	}
);

add_action(
	'transition_post_status',
	function ( $new, $old, $post ) {
		if ( 'publish' === $new && 'publish' !== $old ) {
			delete_post_meta( $post->ID, '_yej_seo_review' );
		}
	},
	10,
	3
);
