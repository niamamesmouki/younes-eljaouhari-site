/* Administration : sélecteurs de médias, couleurs, compteurs SEO, email de test. */
jQuery( function ( $ ) {
	$( '.yej-color' ).wpColorPicker();

	$( document ).on( 'click', '.yej-media__pick', function ( e ) {
		e.preventDefault();
		var box = $( this ).closest( '.yej-media' );
		var lib = box.data( 'library' );
		var frame = wp.media( { title: 'Choisir un fichier', multiple: false, library: lib ? { type: lib } : {} } );
		frame.on( 'select', function () {
			var a = frame.state().get( 'selection' ).first().toJSON();
			box.find( '.yej-media__id' ).val( a.id ).trigger( 'change' );
			var html = a.type === 'image' ? '<img class="yej-media__thumb" alt="" src="' + ( a.sizes && a.sizes.thumbnail ? a.sizes.thumbnail.url : a.url ) + '">' : '<a href="' + a.url + '" target="_blank" rel="noopener">' + a.filename + '</a>';
			box.find( '.yej-media__name' ).html( html );
		} );
		frame.open();
	} );
	$( document ).on( 'click', '.yej-media__clear', function ( e ) {
		e.preventDefault();
		var box = $( this ).closest( '.yej-media' );
		box.find( '.yej-media__id' ).val( '' );
		box.find( '.yej-media__name' ).html( '<em>Aucun fichier</em>' );
	} );

	$( '[data-count]' ).each( function () {
		var f = $( this ), max = parseInt( f.data( 'count' ), 10 );
		var c = $( '<span class="yej-counter"></span>' ).insertAfter( f );
		var up = function () {
			var n = f.val().length;
			c.text( n + ' / ' + max + ' caractères' ).toggleClass( 'is-over', n > max );
		};
		f.on( 'input', up );
		up();
	} );

	$( document ).on( 'change', 'select[name="_yej_icon"]', function () {
		var p = $( this ).siblings( '.yej-icon-preview' );
		p.text( '' );
	} );

	$( document ).on( 'click', '.yej-test-email__send', function ( e ) {
		e.preventDefault();
		var box = $( this ).closest( '.yej-test-email' );
		var out = box.find( '.yej-test-email__result' ).text( 'Envoi…' );
		$.post( YEJ_ADMIN.ajax, {
			action: 'yej_test_email',
			nonce: $( this ).data( 'nonce' ) || YEJ_ADMIN.nonce,
			to: box.find( 'input[type=email]' ).val(),
			post: box.find( 'input[type=email]' ).data( 'post' ) || 0,
			kind: box.find( '.yej-test-email__kind' ).val() || '',
			lang: box.find( '.yej-test-email__lang' ).val() || 'fr'
		} ).done( function ( r ) {
			out.text( r.data || '' ).toggleClass( 'is-error', ! r.success );
		} ).fail( function () {
			out.text( 'Erreur réseau.' ).addClass( 'is-error' );
		} );
	} );
} );
