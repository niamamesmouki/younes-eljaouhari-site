/* Éditeur : bouton « Dupliquer » et rappel SEO. */
( function ( wp, cfg ) {
	if ( ! wp || ! wp.plugins || ! cfg ) {
		return;
	}
	var el = wp.element.createElement;
	var Info = ( wp.editor && wp.editor.PluginPostStatusInfo ) || ( wp.editPost && wp.editPost.PluginPostStatusInfo );
	if ( ! Info ) {
		return;
	}
	wp.plugins.registerPlugin( 'yej-duplicate', {
		render: function () {
			return el(
				Info,
				{ className: 'yej-duplicate-info' },
				el(
					wp.components.Button,
					{
						variant: 'secondary',
						href: cfg.duplicateUrl,
						onClick: function ( e ) {
							var dirty = wp.data.select( 'core/editor' ).isEditedPostDirty();
							if ( dirty && ! window.confirm( 'Des modifications ne sont pas enregistrées. Dupliquer la dernière version enregistrée ?' ) ) {
								e.preventDefault();
							}
						},
					},
					'Dupliquer'
				)
			);
		},
	} );
	if ( cfg.isDuplicated || cfg.seoReview ) {
		wp.domReady && wp.domReady( function () {} );
		setTimeout( function () {
			wp.data.dispatch( 'core/notices' ).createNotice(
				'info',
				'Copie en brouillon : vérifiez le titre, l’URL (panneau « Lien ») et la rubrique « SEO & partage » avant publication.',
				{ isDismissible: true }
			);
		}, 800 );
	}
} )( window.wp, window.YEJ_EDITOR );
